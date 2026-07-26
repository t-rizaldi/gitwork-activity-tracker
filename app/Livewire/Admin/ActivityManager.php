<?php

namespace App\Livewire\Admin;

use App\Models\Activity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class ActivityManager extends Component
{
    public $editModalOpen = false;

    public $editingActivityId;

    public $editingSource;

    #[Validate('required|string|max:255')]
    public $title = '';

    #[Validate('nullable|string')]
    public $description = '';

    public $status = '';

    // Khusus GitHub Override
    public $overriddenMessage = '';

    public function editActivity($id)
    {
        $activity = Activity::with('githubCommit')->findOrFail($id);

        $this->editingActivityId = $activity->id;
        $this->editingSource = $activity->source;
        $this->title = $activity->title;
        $this->description = $activity->description;
        $this->status = $activity->status;

        if ($activity->source === 'github') {
            $this->overriddenMessage = $activity->githubCommit->overridden_message ?? '';
        }

        $this->editModalOpen = true;
    }

    public function updateActivity()
    {
        $this->validate();

        $activity = Activity::findOrFail($this->editingActivityId);

        $activity->update([
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
        ]);

        if ($this->editingSource === 'github') {
            $activity->githubCommit->update([
                'overridden_message' => empty($this->overriddenMessage) ? null : $this->overriddenMessage,
            ]);
        }

        $this->editModalOpen = false;

        $this->dispatch('swal', [
            'title' => 'Sukses!',
            'text' => 'Aktivitas berhasil diperbarui.',
            'icon' => 'success',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.activity-manager', [
            'activities' => Activity::with(['repository', 'githubCommit'])
                ->latest('activity_date')
                ->latest('created_at')
                ->paginate(20),
        ]);
    }
}
