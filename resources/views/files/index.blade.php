<x-app-layout title="File Manager | AXR Company" heading="File Manager">
    @php
        $currentPath = $relativePath;
    @endphp

    <section class="space-y-6">
        <div class="grid gap-6 xl:grid-cols-[1.05fr_1.95fr]">
            <article class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Folders</p>
                        <h3 class="mt-2 text-2xl font-semibold text-white">Hierarchy</h3>
                        <p class="mt-3 text-sm text-gray-400">Expand folders with the plus icon and click any folder to open it.</p>
                    </div>

                    <button
                        type="button"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-gray-700 text-gray-300 transition hover:border-gray-500 hover:text-white"
                        data-folder-menu-button
                        data-folder-path=""
                        data-folder-name="Root"
                        aria-label="Root actions"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M4 10a1.5 1.5 0 1 1 0-.001V10Zm6 0a1.5 1.5 0 1 1 0-.001V10Zm6 0a1.5 1.5 0 1 1 0-.001V10Z" />
                        </svg>
                    </button>
                </div>

                <div class="mt-6 rounded-2xl border border-gray-800 bg-gray-950/70 p-4">
                    <div class="mb-3 flex items-center gap-2 rounded-xl px-2 py-2 {{ $currentPath === '' ? 'bg-gray-100 text-gray-950' : 'text-gray-200' }}">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg border {{ $currentPath === '' ? 'border-gray-300' : 'border-gray-700' }} text-xs font-semibold">R</span>
                        <a href="{{ route('files.index') }}" class="font-medium">Root</a>
                    </div>

                    @if (count($folderTree) > 0)
                        <ul class="space-y-2" data-folder-tree>
                            @foreach ($folderTree as $node)
                                @include('files.partials.folder-node', ['node' => $node, 'depth' => 0])
                            @endforeach
                        </ul>
                    @else
                        <p class="rounded-xl border border-gray-800 bg-gray-900/70 px-3 py-3 text-sm text-gray-500">No folders yet. Use the ... icon to create your first main folder.</p>
                    @endif
                </div>
            </article>

            <article class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Upload</p>
                <h3 class="mt-2 text-2xl font-semibold text-white">Drag & Drop Files</h3>
                <p class="mt-3 text-sm text-gray-400">Accepted types: image, pdf, word/doc, docx, and csv.</p>

                <form id="file-upload-form" action="{{ route('files.upload') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="current_path" value="{{ $currentPath }}">

                    <label
                        for="upload-files"
                        id="upload-dropzone"
                        class="group flex min-h-44 cursor-pointer flex-col items-center justify-center rounded-3xl border border-dashed border-gray-700 bg-gray-950/70 px-5 py-6 text-center transition hover:border-gray-500 hover:bg-gray-900"
                    >
                        <svg class="h-10 w-10 text-gray-400 transition group-hover:text-gray-200" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M10 13V4m0 0-3 3m3-3 3 3M4 13.5v1A1.5 1.5 0 0 0 5.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-1" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <p class="mt-4 text-sm font-medium text-gray-200">Drop files here or click to browse</p>
                        <p class="mt-2 text-xs text-gray-500">jpg, jpeg, png, gif, webp, pdf, doc, docx, csv</p>
                        <p id="upload-file-count" class="mt-4 text-xs text-emerald-300">No files selected</p>
                    </label>

                    <input
                        id="upload-files"
                        name="files[]"
                        type="file"
                        multiple
                        accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.csv"
                        class="hidden"
                    >

                    @error('files')
                        <p class="text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                    @error('files.*')
                        <p class="text-sm text-rose-400">{{ $message }}</p>
                    @enderror

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-2xl border border-gray-700 px-5 py-3 text-sm font-medium text-gray-200 transition hover:border-gray-500 hover:text-white"
                    >
                        Upload Files
                    </button>
                </form>
            </article>
        </div>

        <article class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
            <div class="flex flex-wrap items-center gap-3 text-sm text-gray-300">
                @foreach ($breadcrumbs as $crumb)
                    <a
                        href="{{ route('files.index', $crumb['path'] === '' ? [] : ['path' => $crumb['path']]) }}"
                        class="rounded-xl border border-gray-700 bg-gray-950/70 px-3 py-1.5 transition hover:border-gray-500 hover:text-white"
                    >
                        {{ $crumb['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @forelse ($folders as $folder)
                    <a
                        href="{{ route('files.index', ['path' => $folder['path']]) }}"
                        class="group rounded-2xl border border-gray-800 bg-gray-950/70 p-4 transition hover:border-gray-600 hover:bg-gray-900"
                    >
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gray-800 text-gray-300 transition group-hover:bg-gray-100 group-hover:text-gray-900">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M3 6.25A1.25 1.25 0 0 1 4.25 5h4.4l1.1 1.35c.24.29.6.45.97.45h5.03A1.25 1.25 0 0 1 17 8.05v6.7A1.25 1.25 0 0 1 15.75 16h-11.5A1.25 1.25 0 0 1 3 14.75v-8.5Z" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-medium text-white">{{ $folder['name'] }}</p>
                                <p class="text-xs text-gray-500">Folder</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl border border-gray-800 bg-gray-950/70 p-4 text-sm text-gray-500 md:col-span-2 xl:col-span-4">
                        No folders in this directory yet.
                    </div>
                @endforelse
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <h4 class="text-sm font-medium uppercase tracking-[0.25em] text-gray-400">Uploaded files</h4>
                <div class="inline-flex rounded-xl border border-gray-700 bg-gray-950/70 p-1">
                    <button
                        type="button"
                        data-file-view-toggle="list"
                        class="rounded-lg px-3 py-1.5 text-xs font-medium text-gray-200 transition"
                    >
                        List
                    </button>
                    <button
                        type="button"
                        data-file-view-toggle="thumb"
                        class="rounded-lg px-3 py-1.5 text-xs font-medium text-gray-200 transition"
                    >
                        Thumbnails
                    </button>
                </div>
            </div>

            <div id="files-list-view" class="mt-4 overflow-hidden rounded-2xl border border-gray-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-800 text-left text-sm">
                        <thead class="bg-gray-950/80 text-gray-400">
                            <tr>
                                <th class="px-4 py-3 font-medium">File</th>
                                <th class="px-4 py-3 font-medium">Type</th>
                                <th class="px-4 py-3 font-medium">Size</th>
                                <th class="px-4 py-3 font-medium">Updated</th>
                                <th class="px-4 py-3 font-medium">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800 bg-gray-900/60 text-gray-200">
                            @forelse ($files as $file)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-white">{{ $file['name'] }}</td>
                                    <td class="px-4 py-3 uppercase text-gray-400">{{ $file['extension'] ?: 'file' }}</td>
                                    <td class="px-4 py-3 text-gray-400">{{ $file['size'] }}</td>
                                    <td class="px-4 py-3 text-gray-400">{{ $file['last_modified'] }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <a
                                                href="{{ route('files.download', ['path' => $file['path']]) }}"
                                                class="inline-flex items-center rounded-xl border border-gray-700 px-3 py-2 text-xs font-medium text-gray-200 transition hover:border-gray-500 hover:text-white"
                                            >
                                                Download
                                            </a>

                                            @if ($file['is_image'])
                                                <a
                                                    href="{{ $file['url'] }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-flex items-center rounded-xl border border-emerald-500/40 px-3 py-2 text-xs font-medium text-emerald-300 transition hover:border-emerald-400 hover:text-emerald-200"
                                                >
                                                    Preview
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No files uploaded in this directory.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="files-thumb-view" class="mt-4 hidden">
                @if (count($files) > 0)
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
                        @foreach ($files as $file)
                            <article class="rounded-2xl border border-gray-800 bg-gray-950/70 p-3">
                                @if ($file['is_image'])
                                    <a href="{{ $file['url'] }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden rounded-xl border border-gray-800 bg-gray-900">
                                        <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="h-40 w-full object-cover">
                                    </a>
                                @else
                                    <div class="flex h-40 items-center justify-center rounded-xl border border-gray-800 bg-gray-900 text-center">
                                        <div>
                                            <p class="text-xs uppercase tracking-[0.2em] text-gray-500">{{ $file['extension'] ?: 'file' }}</p>
                                            <p class="mt-2 text-sm font-medium text-gray-200">Document</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-3">
                                    <p class="truncate text-sm font-medium text-white" title="{{ $file['name'] }}">{{ $file['name'] }}</p>
                                    <p class="mt-1 text-xs text-gray-500">{{ $file['size'] }} • {{ $file['last_modified'] }}</p>
                                </div>

                                <div class="mt-3 flex flex-wrap gap-2">
                                    <a
                                        href="{{ route('files.download', ['path' => $file['path']]) }}"
                                        class="inline-flex items-center rounded-xl border border-gray-700 px-3 py-2 text-xs font-medium text-gray-200 transition hover:border-gray-500 hover:text-white"
                                    >
                                        Download
                                    </a>

                                    @if ($file['is_image'])
                                        <a
                                            href="{{ $file['url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center rounded-xl border border-emerald-500/40 px-3 py-2 text-xs font-medium text-emerald-300 transition hover:border-emerald-400 hover:text-emerald-200"
                                        >
                                            Preview
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-gray-800 bg-gray-950/70 px-4 py-6 text-center text-sm text-gray-500">
                        No files uploaded in this directory.
                    </div>
                @endif
            </div>
        </article>

        <div id="folder-menu" class="fixed z-40 hidden min-w-56 rounded-2xl border border-gray-700 bg-gray-900 p-2 shadow-2xl shadow-black/50">
            <button
                type="button"
                id="menu-create-main"
                class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-sm text-gray-200 transition hover:bg-gray-800 hover:text-white"
            >
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-gray-800 text-xs font-semibold">R</span>
                Create main folder
            </button>
            <button
                type="button"
                id="menu-create-sub"
                class="mt-1 flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-sm text-gray-200 transition hover:bg-gray-800 hover:text-white"
            >
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-gray-800 text-xs font-semibold">+</span>
                Create sub folder
            </button>
        </div>

        <div id="folder-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 px-4">
            <div class="w-full max-w-lg rounded-3xl border border-gray-700 bg-gray-900 p-6 shadow-2xl shadow-black/50">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-gray-500">Create Folder</p>
                        <h3 id="folder-modal-title" class="mt-2 text-2xl font-semibold text-white">Create main folder</h3>
                        <p class="mt-2 text-sm text-gray-400">Folders appear in the hierarchy and can contain nested subfolders.</p>
                    </div>
                    <button type="button" id="folder-modal-close" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-gray-700 text-gray-300 transition hover:border-gray-500 hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M6 6l8 8M14 6l-8 8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('files.folders.store') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="current_path" id="folder-current-path" value="{{ old('current_path', $currentPath) }}">

                    <div>
                        <p class="mb-2 text-xs uppercase tracking-[0.25em] text-gray-500">Target location</p>
                        <p id="folder-target-label" class="rounded-xl border border-gray-800 bg-gray-950/80 px-3 py-2 text-sm text-gray-200">Root</p>
                    </div>

                    <div>
                        <label for="folder_name" class="mb-2 block text-sm font-medium text-gray-300">Folder name</label>
                        <input
                            id="folder_name"
                            name="folder_name"
                            type="text"
                            required
                            value="{{ old('folder_name') }}"
                            class="w-full rounded-2xl border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-600"
                            placeholder="Campaign Assets"
                        >
                        @error('folder_name')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                        @error('current_path')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-1">
                        <button
                            type="button"
                            id="folder-modal-cancel"
                            class="inline-flex items-center justify-center rounded-2xl border border-gray-700 px-4 py-2.5 text-sm font-medium text-gray-200 transition hover:border-gray-500 hover:text-white"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-2xl bg-gray-100 px-5 py-2.5 text-sm font-medium text-gray-950 transition hover:bg-white"
                        >
                            Create Folder
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            const uploadInput = document.getElementById('upload-files');
            const uploadDropzone = document.getElementById('upload-dropzone');
            const uploadFileCount = document.getElementById('upload-file-count');

            if (uploadInput && uploadDropzone && uploadFileCount) {
                const renderCount = (count) => {
                    uploadFileCount.textContent = count > 0
                        ? `${count} file${count > 1 ? 's' : ''} selected`
                        : 'No files selected';
                };

                uploadInput.addEventListener('change', () => {
                    renderCount(uploadInput.files.length);
                });

                const highlight = () => uploadDropzone.classList.add('border-gray-400', 'bg-gray-800/70');
                const unhighlight = () => uploadDropzone.classList.remove('border-gray-400', 'bg-gray-800/70');

                ['dragenter', 'dragover'].forEach((eventName) => {
                    uploadDropzone.addEventListener(eventName, (event) => {
                        event.preventDefault();
                        highlight();
                    });
                });

                ['dragleave', 'drop'].forEach((eventName) => {
                    uploadDropzone.addEventListener(eventName, (event) => {
                        event.preventDefault();
                        unhighlight();
                    });
                });

                uploadDropzone.addEventListener('drop', (event) => {
                    if (!event.dataTransfer || !event.dataTransfer.files.length) {
                        return;
                    }

                    uploadInput.files = event.dataTransfer.files;
                    renderCount(uploadInput.files.length);
                });
            }

            const fileListView = document.getElementById('files-list-view');
            const fileThumbView = document.getElementById('files-thumb-view');
            const fileViewButtons = document.querySelectorAll('[data-file-view-toggle]');
            const fileViewStorageKey = 'axr-file-view-mode';

            const updateFileView = (mode) => {
                if (!fileListView || !fileThumbView) {
                    return;
                }

                const isThumb = mode === 'thumb';
                fileListView.classList.toggle('hidden', isThumb);
                fileThumbView.classList.toggle('hidden', !isThumb);

                fileViewButtons.forEach((button) => {
                    const active = button.getAttribute('data-file-view-toggle') === mode;
                    button.classList.toggle('bg-gray-100', active);
                    button.classList.toggle('text-gray-950', active);
                    button.classList.toggle('text-gray-200', !active);
                });
            };

            if (fileViewButtons.length > 0) {
                const initialMode = localStorage.getItem(fileViewStorageKey) === 'thumb' ? 'thumb' : 'list';
                updateFileView(initialMode);

                fileViewButtons.forEach((button) => {
                    button.addEventListener('click', () => {
                        const mode = button.getAttribute('data-file-view-toggle') === 'thumb' ? 'thumb' : 'list';
                        localStorage.setItem(fileViewStorageKey, mode);
                        updateFileView(mode);
                    });
                });
            }

            document.querySelectorAll('[data-tree-toggle]').forEach((toggle) => {
                toggle.addEventListener('click', (event) => {
                    const item = event.currentTarget.closest('[data-tree-item]');

                    if (!item) {
                        return;
                    }

                    const children = item.querySelector(':scope > [data-tree-children]');
                    const icon = event.currentTarget.querySelector('[data-tree-toggle-icon]');

                    if (!children || !icon) {
                        return;
                    }

                    const expanded = event.currentTarget.getAttribute('aria-expanded') === 'true';
                    const nextState = !expanded;

                    event.currentTarget.setAttribute('aria-expanded', nextState ? 'true' : 'false');
                    icon.textContent = nextState ? '-' : '+';
                    children.classList.toggle('hidden', !nextState);
                });
            });

            const folderMenu = document.getElementById('folder-menu');
            const menuCreateMain = document.getElementById('menu-create-main');
            const menuCreateSub = document.getElementById('menu-create-sub');
            const folderModal = document.getElementById('folder-modal');
            const folderModalClose = document.getElementById('folder-modal-close');
            const folderModalCancel = document.getElementById('folder-modal-cancel');
            const folderCurrentPath = document.getElementById('folder-current-path');
            const folderTargetLabel = document.getElementById('folder-target-label');
            const folderModalTitle = document.getElementById('folder-modal-title');
            const folderNameInput = document.getElementById('folder_name');

            let menuContextPath = '';
            let menuContextName = 'Root';

            const closeMenu = () => {
                if (!folderMenu) {
                    return;
                }

                folderMenu.classList.add('hidden');
            };

            const openModal = (mode) => {
                if (!folderModal || !folderCurrentPath || !folderTargetLabel || !folderModalTitle) {
                    return;
                }

                const isMain = mode === 'main';
                const targetPath = isMain ? '' : menuContextPath;
                const targetName = isMain ? 'Root' : menuContextName;

                folderCurrentPath.value = targetPath;
                folderTargetLabel.textContent = targetName;
                folderModalTitle.textContent = isMain ? 'Create main folder' : `Create sub folder in ${targetName}`;

                folderModal.classList.remove('hidden');
                folderModal.classList.add('flex');

                if (folderNameInput) {
                    folderNameInput.focus();
                }
            };

            const closeModal = () => {
                if (!folderModal) {
                    return;
                }

                folderModal.classList.add('hidden');
                folderModal.classList.remove('flex');
            };

            document.querySelectorAll('[data-folder-menu-button]').forEach((button) => {
                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();

                    if (!folderMenu) {
                        return;
                    }

                    menuContextPath = button.getAttribute('data-folder-path') || '';
                    menuContextName = button.getAttribute('data-folder-name') || 'Root';

                    if (menuCreateMain && menuCreateSub) {
                        const isRootContext = menuContextPath === '';
                        menuCreateMain.classList.toggle('hidden', !isRootContext);
                        menuCreateSub.classList.toggle('hidden', isRootContext);
                    }

                    const rect = button.getBoundingClientRect();
                    folderMenu.style.top = `${rect.bottom + window.scrollY + 8}px`;
                    folderMenu.style.left = `${Math.max(16, rect.left + window.scrollX - 120)}px`;
                    folderMenu.classList.remove('hidden');
                });
            });

            if (menuCreateMain) {
                menuCreateMain.addEventListener('click', () => {
                    closeMenu();
                    openModal('main');
                });
            }

            if (menuCreateSub) {
                menuCreateSub.addEventListener('click', () => {
                    closeMenu();
                    openModal('sub');
                });
            }

            if (folderModalClose) {
                folderModalClose.addEventListener('click', closeModal);
            }

            if (folderModalCancel) {
                folderModalCancel.addEventListener('click', closeModal);
            }

            if (folderModal) {
                folderModal.addEventListener('click', (event) => {
                    if (event.target === folderModal) {
                        closeModal();
                    }
                });
            }

            document.addEventListener('click', (event) => {
                if (!folderMenu) {
                    return;
                }

                const target = event.target;
                if (!(target instanceof Element)) {
                    return;
                }

                if (!target.closest('#folder-menu') && !target.closest('[data-folder-menu-button]')) {
                    closeMenu();
                }
            });

            @if ($errors->has('folder_name') || $errors->has('current_path'))
                menuContextPath = @json(old('current_path', $currentPath));
                menuContextName = menuContextPath === '' ? 'Root' : menuContextPath.split('/').pop();
                openModal(menuContextPath === '' ? 'main' : 'sub');
            @endif
        </script>
    @endpush
</x-app-layout>