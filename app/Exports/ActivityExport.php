<?php

namespace App\Exports;

use App\Models\Activity;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ActivityExport implements FromCollection, WithHeadings, WithMapping
{
    protected $date;

    protected $repoId;

    public function __construct($date, $repoId = null)
    {
        $this->date = $date;
        $this->repoId = $repoId;
    }

    public function collection()
    {
        $query = Activity::with(['repository', 'githubCommit'])
            ->whereDate('activity_date', $this->date)
            ->orderBy('repository_id');

        if (! empty($this->repoId)) {
            $query->where('repository_id', $this->repoId);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Proyek / Repositori',
            'Jenis',
            'Aktivitas / Pesan Commit',
            'Deskripsi',
            'Status',
        ];
    }

    public function map($activity): array
    {
        $message = $activity->source === 'github'
            ? $activity->githubCommit->display_message
            : $activity->title;

        return [
            $activity->activity_date->format('Y-m-d'),
            $activity->repository->display_name,
            strtoupper($activity->source),
            $message,
            $activity->description,
            $activity->status,
        ];
    }
}
