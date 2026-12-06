<?php

namespace App\Console\Commands;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;

class DocsPdfCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'docs:pdf
                            {--only= : Build a single document by number or file name}
                            {--combined : Build only the combined report}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Render the Markdown documentation in docs/ to styled, paginated PDF files';

    /**
     * Document catalogue, in reading order. Files marked with `combined` are
     * included in the single-report build.
     *
     * @var array<string, array<string, string|bool>>
     */
    protected array $documents = [
        '01-requirements.md' => [
            'number' => '01',
            'title' => 'Software Requirements Specification',
            'label' => 'Software Requirements Specification (SRS)',
            'description' => 'Scope, actors, functional and non-functional requirements.',
            'combined' => true,
        ],
        '02-design.md' => [
            'number' => '02',
            'title' => 'System Design Document',
            'label' => 'System Design Document (SDD)',
            'description' => 'Architecture, data model, matching service, and use cases.',
            'combined' => true,
        ],
        '03-deployment.md' => [
            'number' => '03',
            'title' => 'Deployment Guide',
            'label' => 'Deployment Guide (Fly.io)',
            'description' => 'Free-tier production deployment, operations, and troubleshooting.',
            'combined' => true,
        ],
        '04-routes.md' => [
            'number' => '04',
            'title' => 'Route and Endpoint Reference',
            'label' => 'Route and Endpoint Reference',
            'description' => 'Every HTTP route for the student, company, supervisor, and admin areas.',
            'combined' => true,
        ],
        '05-testing.md' => [
            'number' => '05',
            'title' => 'Testing Strategy and Coverage',
            'label' => 'Testing Strategy and Coverage',
            'description' => 'Test suite structure, requirement coverage, and CI.',
            'combined' => true,
        ],
        '06-proposal.md' => [
            'number' => '06',
            'title' => 'Project Proposal',
            'label' => 'Project Proposal',
            'description' => 'Problem statement, objectives, methodology, timeline, and budget.',
            'combined' => true,
        ],
        '07-defense-presentation.md' => [
            'number' => '07',
            'title' => 'Defense Presentation Pack',
            'label' => 'Defense Presentation Pack',
            'description' => 'Slide-by-slide outline, demo script, timing, and anticipated questions.',
            'combined' => true,
        ],
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $docsPath = base_path('docs');

        if (! File::isDirectory($docsPath)) {
            $this->error("Documentation directory not found: {$docsPath}");

            return self::FAILURE;
        }

        $outputPath = $docsPath . DIRECTORY_SEPARATOR . 'pdf';
        File::ensureDirectoryExists($outputPath);

        $converter = $this->makeConverter();
        $only = $this->option('only');
        $combinedOnly = (bool) $this->option('combined');

        $selected = $this->selectDocuments($only);

        if ($selected === []) {
            $this->error("No documentation matched [{$only}].");

            return self::FAILURE;
        }

        $built = [];

        if (! $combinedOnly) {
            foreach ($selected as $file => $meta) {
                $markdown = File::get($docsPath . DIRECTORY_SEPARATOR . $file);

                if ($markdown === '') {
                    $this->warn("Skipping empty document: {$file}");

                    continue;
                }

                $html = $this->renderMarkdown($converter, $markdown);

                $pdf = $this->buildPdf([
                    'title' => $meta['title'],
                    'coverTitle' => $meta['title'],
                    'documentLabel' => $meta['label'],
                    'subtitle' => $meta['description'],
                    'eyebrow' => 'Document ' . $meta['number'] . ' · Internship Placement Platform',
                    'body' => $html,
                    'toc' => [],
                ]);

                $target = $outputPath . DIRECTORY_SEPARATOR . str_replace('.md', '.pdf', $file);
                File::put($target, $pdf);

                $built[] = [$target, File::size($target)];
                $this->line("  <fg=green>✓</> {$file} → docs/pdf/" . basename($target));
            }
        }

        if ($combinedOnly || $only === null) {
            $sections = [];
            $toc = [];

            foreach ($this->documents as $file => $meta) {
                if (($meta['combined'] ?? false) !== true) {
                    continue;
                }

                $path = $docsPath . DIRECTORY_SEPARATOR . $file;

                if (! File::exists($path)) {
                    $this->warn("Combined report skipped missing file: {$file}");

                    continue;
                }

                $toc[] = [
                    'number' => $meta['number'],
                    'title' => $meta['title'],
                    'description' => $meta['description'],
                ];

                $sections[] = view('docs.partials.section', [
                    'number' => $meta['number'],
                    'title' => $meta['title'],
                    'html' => $this->renderMarkdown($converter, File::get($path)),
                ])->render();
            }

            $pdf = $this->buildPdf([
                'title' => 'System Documentation',
                'coverTitle' => 'Student Internship Matching and Placement Management System',
                'documentLabel' => 'Complete System Documentation',
                'subtitle' => 'Requirements, design, deployment, API reference, testing, project proposal, and defense pack.',
                'eyebrow' => 'Systems Analysis & Design · Internet Programming',
                'body' => implode("\n", $sections),
                'toc' => $toc,
            ]);

            $target = $outputPath . DIRECTORY_SEPARATOR . 'internship-system-documentation.pdf';
            File::put($target, $pdf);

            $built[] = [$target, File::size($target)];
            $this->line("  <fg=green>✓</> complete set → docs/pdf/" . basename($target));
        }

        $this->newLine();
        $this->table(
            ['PDF', 'Size'],
            array_map(fn (array $row) => [str_replace(base_path() . DIRECTORY_SEPARATOR, '', $row[0]), $this->humanSize($row[1])], $built)
        );

        $this->info('Documentation PDFs generated in docs/pdf/.');

        return self::SUCCESS;
    }

    /**
     * @return array<string, array<string, string|bool>>
     */
    protected function selectDocuments(?string $only): array
    {
        if ($only === null || $only === '') {
            return $this->documents;
        }

        $needle = strtolower($only);

        return array_filter(
            $this->documents,
            fn (array $meta, string $file) => str_contains(strtolower($file), $needle) || $meta['number'] === $only,
            ARRAY_FILTER_USE_BOTH
        );
    }

    protected function makeConverter(): MarkdownConverter
    {
        $environment = new Environment([
            'html_input' => 'allow',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 50,
        ]);

        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addExtension(new GithubFlavoredMarkdownExtension());

        return new MarkdownConverter($environment);
    }

    /**
     * Convert a Markdown file to HTML ready for print.
     */
    protected function renderMarkdown(MarkdownConverter $converter, string $markdown): string
    {
        // The cover already carries the title, so remove the leading H1.
        $markdown = preg_replace('/\A#\s+[^\r\n]*\R+/', '', $markdown, 1) ?? $markdown;

        $html = (string) $converter->convert($markdown);

        // Cross-document .md links are meaningless in a PDF; keep the label only.
        $html = preg_replace('/<a\s[^>]*href="[^"]*\.md(?:#[^"]*)?"[^>]*>(.*?)<\/a>/is', '$1', $html) ?? $html;

        return $html;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function buildPdf(array $data): string
    {
        $data['date'] = now()->format('F j, Y');

        $pdf = Pdf::loadView('docs.pdf', $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', false)
            ->setOption('isFontSubsettingEnabled', true)
            ->setOption('dpi', 150);

        $pdf->render();

        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();

        $canvas->page_text(48, 806, 'Internship Matching & Placement System · Documentation', 'DejaVu Sans', 7.2, [0.42, 0.47, 0.52]);
        $canvas->page_text(462, 806, 'Page {PAGE_NUM} of {PAGE_COUNT}', 'DejaVu Sans', 7.2, [0.42, 0.47, 0.52]);
        $canvas->page_line(48, 798, 547, 798, [0.85, 0.89, 0.91], 0.5);

        return $dompdf->output();
    }

    protected function humanSize(int $bytes): string
    {
        if ($bytes >= 1024 * 1024) {
            return round($bytes / 1024 / 1024, 1) . ' MB';
        }

        return max(1, (int) round($bytes / 1024)) . ' KB';
    }
}
