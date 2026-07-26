<div class="px-4 sm:px-0">
    <div class="mb-8 md:flex md:items-center md:justify-between">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Dashboard Admin
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola semua aktivitas, edit manual, atau override pesan commit GitHub.
            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0 gap-3">
             <a href="{{ route('admin.repositories') }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Manajemen Repo
            </a>
            <a href="{{ route('admin.settings') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                Pengaturan API
            </a>
        </div>
    </div>

    <!-- Activity List -->
    <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Tanggal</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Repositori</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Aktivitas / Pesan</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Aksi</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($activities as $activity)
                <tr>
                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">
                        {{ $activity->activity_date->format('d M Y') }}
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900 font-medium">
                        {{ $activity->repository->display_name }}
                    </td>
                    <td class="px-3 py-4 text-sm text-gray-500 max-w-xs truncate">
                        @if($activity->source === 'github')
                            @if($activity->githubCommit->overridden_message)
                                <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20 mr-1" title="Overridden">OVR</span>
                            @endif
                            {{ $activity->githubCommit->display_message }}
                        @else
                            <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/20 mr-1">MANUAL</span>
                            {{ $activity->title }}
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        @php
                            $statusColors = [
                                'Selesai' => 'bg-green-50 text-green-700 ring-green-600/20',
                                'Dalam Proses' => 'bg-yellow-50 text-yellow-800 ring-yellow-600/20',
                                'Pending' => 'bg-gray-50 text-gray-600 ring-gray-500/10'
                            ];
                            $colorClass = $statusColors[$activity->status] ?? $statusColors['Pending'];
                        @endphp
                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $colorClass }}">
                            {{ $activity->status }}
                        </span>
                    </td>
                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                        <button wire:click="editActivity({{ $activity->id }})" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-10 text-center text-sm text-gray-500">
                        Belum ada aktivitas yang tercatat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($activities->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $activities->links() }}
            </div>
        @endif
    </div>

    <!-- Edit Modal -->
    @if($editModalOpen)
    <div class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                    <form wire:submit="updateActivity">
                        <div>
                            <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Edit Aktivitas</h3>
                            <div class="mt-4 space-y-4">
                                
                                @if($editingSource === 'github')
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Override Commit Message</label>
                                        <p class="text-xs text-gray-500 mb-2">Kosongkan jika ingin menggunakan pesan asli dari GitHub.</p>
                                        <textarea wire:model="overriddenMessage" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"></textarea>
                                    </div>
                                @else
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Judul Aktivitas</label>
                                        <input type="text" wire:model="title" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Deskripsi</label>
                                        <textarea wire:model="description" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"></textarea>
                                    </div>
                                @endif

                                <div>
                                    <label class="block text-sm font-medium leading-6 text-gray-900">Status</label>
                                    <select wire:model="status" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        <option value="Selesai">Selesai</option>
                                        <option value="Dalam Proses">Dalam Proses</option>
                                        <option value="Pending">Pending</option>
                                    </select>
                                </div>
                                
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-6 sm:grid sm:grid-flow-row-dense sm:grid-cols-2 sm:gap-3">
                            <button type="submit" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:col-start-2">Simpan Perubahan</button>
                            <button type="button" wire:click="$set('editModalOpen', false)" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:col-start-1 sm:mt-0">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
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