<div class="px-4 sm:px-0">
    <div class="mb-8 md:flex md:items-center md:justify-between">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Daily Activity Feed
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Log pekerjaan harian otomatis dari commit GitHub dan entri manual.
            </p>
        </div>
<div class="mt-4 flex flex-col sm:flex-row md:ml-4 md:mt-0 gap-3">
            <!-- Filter Dropdown Repo -->
            <div class="relative sm:max-w-xs w-full">
                <select wire:model.live="repositoryFilter" class="block w-full rounded-md border-0 py-2.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6 bg-white shadow-sm">
                    <option value="">Semua Proyek</option>
                    @foreach($repositories as $repo)
                        <option value="{{ $repo->id }}">{{ $repo->display_name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Flatpickr Date Input -->
            <div class="relative sm:max-w-xs w-full" wire:ignore>
                <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                    </svg>
                </div>
                <input type="text" id="datepicker" class="bg-white border-0 py-2.5 shadow-sm text-gray-900 text-sm rounded-md ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 block w-full ps-10" placeholder="Pilih Tanggal">
            </div>
            
            <button type="button" wire:click="setToday" class="inline-flex w-full sm:w-auto items-center justify-center rounded-md bg-white px-4 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition">
                Hari Ini
            </button>
            
            <div class="relative ml-2" x-data="{ open: false }">
                <button @click="open = !open" @click.away="open = false" type="button" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Export
                </button>
                <div x-show="open" style="display: none;" class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" tabindex="-1">
                    <a href="{{ route('export.excel') }}?date={{ $dateFilter }}&repo_id={{ $repositoryFilter }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M21.17 3.25q.33 0 .59.25q.24.24.24.58v15.84q0 .32-.24.57q-.26.26-.59.26H2.83q-.33 0-.59-.26q-.24-.25-.24-.57V4.08q0-.34.24-.58q.26-.25.59-.25h18.34M7.87 12l-2.6-4h2.15l1.45 2.58q.12.23.23.51q.12-.3.26-.54l1.52-2.55h2L10.3 12l2.67 4.1h-2.12l-1.63-2.82q-.11-.2-.23-.46q-.1-.23-.22-.44q-.26.47-.46.77L6.63 16.1H4.5l2.74-4.1z"></path></svg> Excel (.xlsx)
                    </a>
                    <a href="{{ route('export.pdf') }}?date={{ $dateFilter }}&repo_id={{ $repositoryFilter }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center" target="_blank">
                        <svg class="w-4 h-4 mr-2 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15h-2v-2h2v2zm0-4h-2V7h2v6z"></path></svg> PDF (.pdf)
                    </a>
                    <button type="button" wire:click="copyWhatsappFormat" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.12l-.3-.18-3.12.82.83-3.04-.2-.31a8.188 8.188 0 0 1-1.26-4.4c0-4.54 3.7-8.24 8.25-8.24m4.52 11.23c-.25-.13-1.47-.73-1.69-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.79.97-.15.17-.3.19-.55.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.15-.25-.02-.38.11-.51.11-.11.25-.29.37-.43s.17-.25.25-.41c.08-.17.04-.31-.02-.43s-.56-1.34-.76-1.84c-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07s.89 2.4 1.01 2.56c.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.15-1.18-.07-.1-.23-.16-.48-.28z"></path></svg> Copy WA Format
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Feed Content -->
    @if($activitiesByRepo->isEmpty())
        <div class="text-center rounded-lg border border-dashed border-gray-300 py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900">Tidak ada aktivitas</h3>
            <p class="mt-1 text-sm text-gray-500">Belum ada catatan pekerjaan pada tanggal ini.</p>
        </div>
    @else
        <div class="space-y-8">
            @foreach($activitiesByRepo as $repoId => $repoActivities)
                @php
                    $repo = $repoActivities->first()->repository;
                @endphp
                <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl overflow-hidden">
                    <div class="border-b border-gray-200 bg-gray-50 px-4 py-3 sm:px-6 flex justify-between items-center">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                            {{ $repo->display_name }}
                        </h3>
                    </div>
                    <ul role="list" class="divide-y divide-gray-100">
                        @foreach($repoActivities as $activity)
                            <li class="relative flex justify-between gap-x-6 px-4 py-5 hover:bg-gray-50 sm:px-6">
                                <div class="flex min-w-0 gap-x-4">
                                    @if($activity->source === 'github')
                                        <div class="h-10 w-10 flex-none rounded-full bg-gray-100 flex items-center justify-center cursor-pointer hover:bg-gray-200 transition" onclick="showCommitDetails('{{ $activity->githubCommit->commit_hash }}', '{{ addslashes($activity->githubCommit->display_message) }}', '{{ $activity->githubCommit->commit_url }}')">
                                            <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path></svg>
                                        </div>
                                    @else
                                        <div class="h-10 w-10 flex-none rounded-full bg-indigo-100 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </div>
                                    @endif

                                    <div class="min-w-0 flex-auto">
                                        <p class="text-sm font-semibold leading-6 text-gray-900">
                                            @if($activity->source === 'github')
                                                {{ $activity->githubCommit->display_message }}
                                            @else
                                                {{ $activity->title }}
                                            @endif
                                        </p>
                                        <p class="mt-1 truncate text-xs leading-5 text-gray-500">
                                            {{ $activity->description }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-x-4">
                                    <div class="hidden sm:flex sm:flex-col sm:items-end">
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
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:initialized', () => {
        // Initialize Flatpickr
        const fp = flatpickr("#datepicker", {
            dateFormat: "Y-m-d",
            defaultDate: @this.dateFilter,
            onChange: function(selectedDates, dateStr, instance) {
                @this.set('dateFilter', dateStr);
            }
        });

        // Listen to Livewire property changes to update flatpickr (if user clicks "Hari Ini")
        Livewire.hook('commit', ({ component, commit, respond, succeed, fail }) => {
            succeed(() => {
                if(component.id === @this.__instance.id) {
                    fp.setDate(@this.dateFilter, false);
                }
            })
        });
    });

    // SweetAlert2 for Commit Details
    function showCommitDetails(hash, message, url) {
        let shortHash = hash.substring(0, 7);
        let footerHtml = url ? `<a href="${url}" target="_blank" class="text-indigo-600 hover:text-indigo-900 font-medium">View on GitHub</a>` : '';
        
        Swal.fire({
            title: `Commit <code>${shortHash}</code>`,
            html: `<div class="text-left mt-2"><div class="bg-gray-50 p-4 rounded-md border text-sm whitespace-pre-wrap">${message}</div></div>`,
            showCloseButton: true,
            showConfirmButton: false,
            footer: footerHtml,
            customClass: {
                popup: 'rounded-xl'
            }
        });
    }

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

        Livewire.on('copyToClipboard', (event) => {
            let textToCopy = event[0].text;
            
            if (navigator.clipboard && window.isSecureContext) {
                // Navigator clipboard API method
                navigator.clipboard.writeText(textToCopy).then(() => {
                    Swal.fire({
                        title: 'Tersalin!',
                        text: 'Format WhatsApp berhasil disalin ke clipboard.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }).catch(err => {
                    console.error('Failed to copy text: ', err);
                });
            } else {
                // Fallback for older browsers or non-HTTPS
                let textArea = document.createElement("textarea");
                textArea.value = textToCopy;
                textArea.style.position = "fixed";
                textArea.style.left = "-999999px";
                textArea.style.top = "-999999px";
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                
                try {
                    document.execCommand('copy');
                    Swal.fire({
                        title: 'Tersalin!',
                        text: 'Format WhatsApp berhasil disalin (Fallback).',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                } catch (err) {
                    console.error('Fallback copy failed', err);
                }
                
                textArea.remove();
            }
        });
    });
</script>
@endpush
