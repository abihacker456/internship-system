<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Placement Report - {{ date('Y-m-d') }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #0d9488;
        }
        .header h1 {
            color: #0d9488;
            margin: 0 0 5px 0;
            font-size: 24px;
        }
        .header p {
            color: #64748b;
            margin: 0;
            font-size: 12px;
        }
        .summary {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 15px;
            background: #f1f5f9;
            border-radius: 8px;
        }
        .summary-item {
            text-align: center;
        }
        .summary-value {
            font-size: 24px;
            font-weight: bold;
            color: #0d9488;
        }
        .summary-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #e2e8f0;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background: #0d9488;
            color: white;
            font-weight: 600;
            font-size: 10px;
            text-transform: uppercase;
        }
        td {
            font-size: 10px;
        }
        tr:nth-child(even) td {
            background: #f8fafc;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-active { background: #d1fae5; color: #065f46; }
        .status-completed { background: #cffafe; color: #164e63; }
        .status-terminated { background: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
        }
        .page-number {
            float: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Internship Placement Report</h1>
        <p>Generated on {{ date('F d, Y \a\t H:i') }} | Total Placements: {{ $placements->count() }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <div class="summary-value">{{ $placements->where('status', 'active')->count() }}</div>
            <div class="summary-label">Active</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $placements->where('status', 'completed')->count() }}</div>
            <div class="summary-label">Completed</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $placements->where('status', 'terminated')->count() }}</div>
            <div class="summary-label">Terminated</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $placements->unique('student_id')->count() }}</div>
            <div class="summary-label">Unique Students</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $placements->unique('internship_id')->count() }}</div>
            <div class="summary-label">Internships</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $placements->unique('supervisor_id')->count() }}</div>
            <div class="summary-label">Supervisors</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Student No</th>
                <th>Department</th>
                <th>GPA</th>
                <th>Internship Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>Supervisor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($placements as $index => $placement)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $placement->student->user->name ?? 'N/A' }}</td>
                    <td>{{ $placement->student->student_no ?? 'N/A' }}</td>
                    <td>{{ $placement->student->department ?? 'N/A' }}</td>
                    <td>{{ $placement->student->gpa ?? 'N/A' }}</td>
                    <td>{{ $placement->internship->title ?? 'N/A' }}</td>
                    <td>{{ $placement->internship->company->company_name ?? 'N/A' }}</td>
                    <td>{{ $placement->internship->location ?? 'N/A' }}</td>
                    <td>{{ $placement->start_date?->format('Y-m-d') ?? 'N/A' }}</td>
                    <td>{{ $placement->end_date?->format('Y-m-d') ?? 'Ongoing' }}</td>
                    <td>
                        @php
                            $statusClass = match($placement->status) {
                                'active' => 'status-active',
                                'completed' => 'status-completed',
                                'terminated' => 'status-terminated',
                                default => '',
                            };
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ ucfirst($placement->status) }}</span>
                    </td>
                    <td>{{ $placement->supervisor->name ?? 'Not Assigned' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Internship Matching System - Placement Report</p>
        <p class="page-number">Page 1 of 1</p>
    </div>
</body>
</html>