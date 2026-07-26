<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Aktivitas Harian</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 20px;
        }
        .header p {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        .repo-title {
            background-color: #f3f4f6;
            padding: 8px 12px;
            font-weight: bold;
            font-size: 14px;
            margin-top: 20px;
            margin-bottom: 10px;
            border-left: 4px solid #4f46e5;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f9fafb;
            font-weight: bold;
            color: #4b5563;
        }
        .status {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .status.selesai { background-color: #dcfce7; color: #166534; }
        .status.dalam.proses { background-color: #fef9c3; color: #854d0e; }
        .status.pending { background-color: #f3f4f6; color: #374151; }
        .empty {
            text-align: center;
            padding: 30px;
            color: #6b7280;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Aktivitas Pekerjaan</h1>
        <p>Tanggal: {{ $date->translatedFormat('l, d F Y') }}</p>
    </div>

    @if($activitiesByRepo->isEmpty())
        <div class="empty">
            Tidak ada aktivitas yang tercatat pada tanggal ini.
        </div>
    @else
        @foreach($activitiesByRepo as $repoId => $repoActivities)
            @php $repo = $repoActivities->first()->repository; @endphp
            <div class="repo-title">
                Proyek: {{ $repo->display_name }} ({{ $repo->owner }}/{{ $repo->name }})
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 55%">Aktivitas</th>
                        <th style="width: 25%">Deskripsi</th>
                        <th style="width: 15%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($repoActivities as $index => $activity)
                        <tr>
                            <td style="text-align: center">{{ $index + 1 }}</td>
                            <td>
                                <strong>
                                    {{ $activity->source === 'github' ? $activity->githubCommit->display_message : $activity->title }}
                                </strong>
                                @if($activity->source === 'github')
                                    <br><small style="color: #6b7280">Commit: {{ substr($activity->githubCommit->commit_hash, 0, 7) }}</small>
                                @endif
                            </td>
                            <td>{{ Str::limit($activity->description, 100) }}</td>
                            <td style="text-align: center">
                                @php
                                    $statusClass = strtolower(str_replace(' ', '.', $activity->status));
                                @endphp
                                <span class="status {{ $statusClass }}">
                                    {{ $activity->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif
</body>
</html>