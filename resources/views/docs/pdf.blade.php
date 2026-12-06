<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 30mm 17mm 22mm 17mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10pt;
            line-height: 1.55;
            color: #1f2937;
            margin: 0;
        }

        /* ---------- Cover ---------- */
        .cover {
            page-break-after: always;
            padding-top: 6mm;
        }

        .cover-band {
            height: 7mm;
            background: #0d9488;
            margin: 0 0 26mm 0;
        }

        .cover-eyebrow {
            font-size: 8.5pt;
            letter-spacing: 2.4pt;
            text-transform: uppercase;
            color: #0f766e;
            font-weight: bold;
            margin-bottom: 8mm;
        }

        .cover-title {
            font-size: 27pt;
            line-height: 1.2;
            color: #0f172a;
            font-weight: bold;
            margin: 0 0 6mm 0;
        }

        .cover-subtitle {
            font-size: 13pt;
            color: #475569;
            line-height: 1.45;
            margin: 0 0 14mm 0;
        }

        .cover-rule {
            height: 1.2mm;
            width: 42mm;
            background: #14b8a6;
            margin-bottom: 12mm;
        }

        .cover-meta {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
        }

        .cover-meta td {
            padding: 2.4mm 0;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .cover-meta td.label {
            width: 42mm;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8pt;
            font-size: 7.6pt;
            padding-top: 2.9mm;
        }

        .cover-meta td.value {
            color: #0f172a;
            font-weight: bold;
        }

        .cover-foot {
            margin-top: 34mm;
            font-size: 8.5pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 4mm;
        }

        /* ---------- Table of contents ---------- */
        .toc {
            page-break-after: always;
        }

        .toc h1 {
            border-bottom: 2px solid #0d9488;
        }

        .toc-item {
            border-bottom: 1px solid #e2e8f0;
            padding: 3.4mm 0;
        }

        .toc-num {
            display: inline-block;
            width: 12mm;
            color: #0d9488;
            font-weight: bold;
            font-size: 12pt;
        }

        .toc-name {
            font-size: 11.5pt;
            color: #0f172a;
            font-weight: bold;
        }

        .toc-desc {
            margin-left: 12mm;
            font-size: 8.8pt;
            color: #64748b;
        }

        /* ---------- Content ---------- */
        .doc-section {
            page-break-before: always;
        }

        h1, h2, h3, h4 {
            font-family: "DejaVu Sans", sans-serif;
            page-break-after: avoid;
        }

        h1 {
            font-size: 18pt;
            color: #0f766e;
            margin: 0 0 5mm 0;
            padding-bottom: 2.4mm;
            border-bottom: 2px solid #0d9488;
        }

        h2 {
            font-size: 13pt;
            color: #0f766e;
            margin: 8mm 0 2.6mm 0;
        }

        h3 {
            font-size: 11pt;
            color: #115e59;
            margin: 6mm 0 2mm 0;
        }

        h4 {
            font-size: 10pt;
            color: #134e4a;
            margin: 4mm 0 1.6mm 0;
        }

        p {
            margin: 0 0 3mm 0;
        }

        ul, ol {
            margin: 0 0 3.5mm 0;
            padding-left: 6mm;
        }

        li {
            margin-bottom: 1.4mm;
        }

        strong {
            color: #0f172a;
        }

        a {
            color: #0d9488;
            text-decoration: none;
        }

        hr {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 6mm 0;
        }

        /* ---------- Tables ---------- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 3mm 0 5mm 0;
            font-size: 8.8pt;
            line-height: 1.4;
        }

        thead {
            display: table-header-group;
        }

        th {
            background: #0d9488;
            color: #ffffff;
            text-align: left;
            padding: 2.2mm 2.6mm;
            font-size: 8.4pt;
            border: 1px solid #0d9488;
        }

        td {
            border: 1px solid #dbe3e6;
            padding: 2mm 2.6mm;
            vertical-align: top;
        }

        tbody tr:nth-child(even) td {
            background: #f2fbf9;
        }

        tr {
            page-break-inside: avoid;
        }

        /* ---------- Code ---------- */
        code {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 8.4pt;
            background: #f1f5f9;
            color: #0f172a;
            padding: 0.4mm 1mm;
            border-radius: 1mm;
        }

        pre {
            background: #0f172a;
            color: #e2e8f0;
            padding: 3.4mm 4mm;
            border-radius: 1.4mm;
            font-size: 8pt;
            line-height: 1.45;
            margin: 3mm 0 5mm 0;
            page-break-inside: avoid;
            white-space: pre-wrap;
        }

        pre code {
            background: transparent;
            color: #e2e8f0;
            padding: 0;
            font-size: 8pt;
        }

        blockquote {
            margin: 3.5mm 0;
            padding: 2.6mm 3.6mm;
            background: #f0fdfa;
            border-left: 1.2mm solid #14b8a6;
            color: #334155;
            font-size: 9.2pt;
        }

        blockquote p:last-child {
            margin-bottom: 0;
        }

        .section-label {
            font-size: 7.6pt;
            letter-spacing: 2pt;
            text-transform: uppercase;
            color: #0d9488;
            font-weight: bold;
            margin-bottom: 2mm;
        }
    </style>
</head>
<body>

<div class="cover">
    <div class="cover-band"></div>

    <div class="cover-eyebrow">{{ $eyebrow ?? 'Internship Placement Platform · Documentation' }}</div>
    <div class="cover-title">{{ $coverTitle ?? $title }}</div>
    <div class="cover-subtitle">{{ $subtitle ?? '' }}</div>
    <div class="cover-rule"></div>

    <table class="cover-meta">
        <tr>
            <td class="label">Project</td>
            <td class="value">Student Internship Matching and Placement Management System</td>
        </tr>
        <tr>
            <td class="label">Document</td>
            <td class="value">{{ $documentLabel ?? $title }}</td>
        </tr>
        <tr>
            <td class="label">Version</td>
            <td class="value">1.0</td>
        </tr>
        <tr>
            <td class="label">Date</td>
            <td class="value">{{ $date }}</td>
        </tr>
        <tr>
            <td class="label">Author</td>
            <td class="value">Abinet Endale</td>
        </tr>
        <tr>
            <td class="label">Technology</td>
            <td class="value">Laravel 12 · PHP 8.2 · MySQL 8 · Bootstrap 5 · Chart.js</td>
        </tr>
    </table>

    <div class="cover-foot">
        Prepared for the Internet Programming and Systems Analysis &amp; Design coursework.
        This document is part of the project documentation set; the authoritative source is the
        Markdown file in the repository's <code>docs/</code> directory.
    </div>
</div>

@if (!empty($toc))
    <div class="toc">
        <h1>Contents</h1>
        @foreach ($toc as $entry)
            <div class="toc-item">
                <span class="toc-num">{{ $entry['number'] }}</span>
                <span class="toc-name">{{ $entry['title'] }}</span>
                <div class="toc-desc">{{ $entry['description'] }}</div>
            </div>
        @endforeach
    </div>
@endif

<div class="content">
    {!! $body !!}
</div>

</body>
</html>
