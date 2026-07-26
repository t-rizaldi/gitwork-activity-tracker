<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\Repository;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PublicFeed extends Component
{
    public $dateFilter;

    public $repositoryFilter = '';

    public function mount()
    {
        $this->dateFilter = Carbon::today()->toDateString();
    }

    public function updatedDateFilter()
    {
        // Akan otomatis me-render ulang saat date filter berubah
    }

    public function setToday()
    {
        $this->dateFilter = Carbon::today()->toDateString();
    }

    public function copyWhatsappFormat()
    {
        $query = Activity::with(['repository', 'githubCommit'])
            ->whereDate('activity_date', $this->dateFilter)
            ->orderBy('repository_id')
            ->orderBy('created_at', 'asc');

        if (! empty($this->repositoryFilter)) {
            $query->where('repository_id', $this->repositoryFilter);
        }

        $activities = $query->get()->groupBy('repository_id');

        if ($activities->isEmpty()) {
            $this->dispatch('swal', [
                'title' => 'Gagal',
                'text' => 'Tidak ada aktivitas untuk disalin pada tanggal ini.',
                'icon' => 'error',
            ]);

            return;
        }

        Carbon::setLocale('id');
        $dateFormatted = Carbon::parse($this->dateFilter)->translatedFormat('l, d F Y');

        $text = "{$dateFormatted}\n\n";

        foreach ($activities as $repoId => $repoActivities) {
            $repo = $repoActivities->first()->repository;
            $text .= "*[{$repo->display_name}]*\n";

            foreach ($repoActivities as $index => $activity) {
                $no = $index + 1;
                $message = $activity->source === 'github' ? $activity->githubCommit->display_message : $activity->title;
                $text .= "{$no}. {$message} - {$activity->status}\n";
            }
            $text .= "\n";
        }

        $this->dispatch('copyToClipboard', ['text' => trim($text)]);
    }

    public function render()
    {
        $repositories = Repository::where('is_active', true)->get();

        $query = Activity::with(['repository', 'githubCommit'])
            ->whereDate('activity_date', $this->dateFilter)
            ->orderBy('created_at', 'desc');

        if (! empty($this->repositoryFilter)) {
            $query->where('repository_id', $this->repositoryFilter);
        }

        // Grouping by Repository ID
        $activities = $query->get()->groupBy('repository_id');

        return view('livewire.public-feed', [
            'activitiesByRepo' => $activities,
            'repositories' => $repositories,
        ]);
    }
}
