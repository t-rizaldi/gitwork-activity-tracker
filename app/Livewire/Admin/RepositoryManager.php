<?php

namespace App\Livewire\Admin;

use App\Models\Repository;
use Illuminate\Support\Facades\Http;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class RepositoryManager extends Component
{
    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('required|string|max:255')]
    public $owner = '';

    #[Validate('nullable|string|max:255')]
    public $alias = '';

    public function addRepository()
    {
        $this->validate();

        // Menyisipkan token auth jika ada agar bisa mengecek repo private dimana admin menjadi kolaborator.
        $token = auth()->user()->github_token;

        $request = Http::withHeaders([
            'Accept' => 'application/vnd.github.v3+json',
            'X-GitHub-Api-Version' => '2022-11-28',
        ]);

        if (! empty($token)) {
            $request->withToken($token);
        }

        // Cek duplikat di DB (Lakukan terlebih dahulu untuk hemat request API)
        $exists = Repository::where('name', $this->name)->where('owner', $this->owner)->exists();
        if ($exists) {
            $this->addError('name', 'Repositori ini sudah ditambahkan.');

            return;
        }

        // Skip validasi API yang membatasi (banyak organisasi dengan SSO strict mem-block akses ini)
        // Kita langsung izinkan user menambahkan repoya asalkan syntax-nya masuk akal.
        // Sync API service nanti yang akan menangani jika token tidak memiliki akses ke sana.
        Repository::create([
            'name' => $this->name,
            'owner' => $this->owner,
            'alias' => $this->alias,
        ]);

        $this->reset(['name', 'owner', 'alias']);
        $this->dispatch('swal', [
            'title' => 'Sukses!',
            'text' => 'Repositori berhasil ditambahkan.',
            'icon' => 'success',
        ]);
    }

    public function toggleActive(Repository $repository)
    {
        $repository->update(['is_active' => ! $repository->is_active]);
    }

    public function deleteRepo(Repository $repository)
    {
        $repository->delete();
    }

    public function render()
    {
        return view('livewire.admin.repository-manager', [
            'repositories' => Repository::latest()->get(),
        ]);
    }
}
