<div class="px-4 sm:px-0 max-w-2xl mx-auto">
    <div class="mb-8 md:flex md:items-center md:justify-between">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Pengaturan API GitHub
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Konfigurasi Personal Access Token (PAT) untuk menarik data commit.
            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0 gap-3">
             <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Kembali
            </a>
        </div>
    </div>

    <form wire:submit="saveSettings" class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl p-6">
        
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium leading-6 text-gray-900">GitHub Username</label>
                <div class="mt-2">
                    <input type="text" wire:model="github_username" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                </div>
                <p class="mt-2 text-sm text-gray-500">Username GitHub Anda (contoh: <code>taylorotwell</code>). Ini digunakan untuk memfilter commit.</p>
                @error('github_username') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium leading-6 text-gray-900">Personal Access Token (PAT)</label>
                <div class="mt-2">
                    <input type="password" wire:model="github_token" placeholder="Biarkan kosong jika tidak ingin mengubah" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                </div>
                <p class="mt-2 text-sm text-gray-500">Buat token di <a href="https://github.com/settings/tokens" target="_blank" class="text-indigo-600 hover:underline">GitHub Developer Settings</a>. Membutuhkan scope <code>repo</code>.</p>
                @error('github_token') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            
            @if(auth()->user()->github_token)
                <div class="rounded-md bg-green-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">Token tersimpan dan aktif</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        
        <div class="mt-6 flex items-center justify-end gap-x-6 border-t border-gray-900/10 pt-6">
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <span wire:loading.remove wire:target="saveSettings">Simpan Pengaturan</span>
                <span wire:loading wire:target="saveSettings">Memverifikasi...</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('swal', (event) => {
            let data = event[0];
            Swal.fire({
                title: data.title,
                text: data.text,
                icon: data.icon,
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        });
    });
</script>
@endpush