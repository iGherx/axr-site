@php
    $depth = $depth ?? 0;
@endphp

<li class="select-none" data-tree-item>
    <div class="group flex items-center gap-2 rounded-xl border border-gray-800/60 bg-gray-950/60 px-2 py-1.5 transition hover:border-gray-700 hover:bg-gray-900/80">
        @if ($node['has_children'])
            <button
                type="button"
                class="inline-flex h-6 w-6 items-center justify-center rounded-lg border border-gray-700 text-xs font-semibold text-gray-300 transition hover:border-gray-500 hover:text-white"
                data-tree-toggle
                aria-expanded="{{ $node['expanded'] ? 'true' : 'false' }}"
            >
                <span data-tree-toggle-icon>{{ $node['expanded'] ? '-' : '+' }}</span>
            </button>
        @else
            <span class="inline-flex h-6 w-6 items-center justify-center text-gray-600">•</span>
        @endif

        <a
            href="{{ route('files.index', ['path' => $node['path']]) }}"
            class="flex min-w-0 flex-1 items-center gap-2 rounded-lg px-2 py-1 text-sm transition {{ $node['active'] ? 'bg-gray-100 text-gray-950' : 'text-gray-200 hover:text-white' }}"
            title="{{ $node['name'] }}"
        >
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M3 6.25A1.25 1.25 0 0 1 4.25 5h4.4l1.1 1.35c.24.29.6.45.97.45h5.03A1.25 1.25 0 0 1 17 8.05v6.7A1.25 1.25 0 0 1 15.75 16h-11.5A1.25 1.25 0 0 1 3 14.75v-8.5Z" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span class="truncate">{{ $node['name'] }}</span>
        </a>

        <button
            type="button"
            class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-transparent text-gray-400 transition hover:border-gray-700 hover:text-white"
            data-folder-menu-button
            data-folder-path="{{ $node['path'] }}"
            data-folder-name="{{ $node['name'] }}"
            aria-label="Folder actions"
        >
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path d="M4 10a1.5 1.5 0 1 1 0-.001V10Zm6 0a1.5 1.5 0 1 1 0-.001V10Zm6 0a1.5 1.5 0 1 1 0-.001V10Z" />
            </svg>
        </button>
    </div>

    @if ($node['has_children'])
        <ul data-tree-children class="ml-5 mt-2 space-y-2 {{ $node['expanded'] ? '' : 'hidden' }}">
            @foreach ($node['children'] as $child)
                @include('files.partials.folder-node', ['node' => $child, 'depth' => $depth + 1])
            @endforeach
        </ul>
    @endif
</li>
