<?php

namespace App\Livewire\Admin;

use App\Services\GitHubSyncService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Settings extends Component
{
    public $github_username = '';

    public $github_token = '';

    public function mount()
    {
        $user = Auth::user();
        $this->github_username = $user->github_username ?? '';
        // Kita tidak mengisi token karena fieldnya disembunyikan/terenkripsi, hanya diisi kalau mau diubah
    }

    public function saveSettings(GitHubSyncService $syncService)
    {
        $this->validate([
            'github_username' => 'required|string|max:255',
            'github_token' => 'nullable|string', // Nullable agar bisa di-skip kalau tidak diubah
        ]);

        $user = Auth::user();
        $user->github_username = $this->github_username;

        if (! empty($this->github_token)) {
            // Verifikasi token sebelum disimpan
            $verify = $syncService->verifyToken($this->github_token);
            if (! $verify) {
                $this->addError('github_token', 'Personal Access Token (PAT) tidak valid atau expired.');

                return;
            }

            // Simpan token (otomatis terenkripsi oleh model casts)
            $user->github_token = $this->github_token;
        }

        $user->save();

        // Kosongkan form token demi keamanan
        $this->github_token = '';

        $this->dispatch('swal', [
            'title' => 'Tersimpan!',
            'text' => 'Konfigurasi GitHub berhasil diperbarui.',
            'icon' => 'success',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}
