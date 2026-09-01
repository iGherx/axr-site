<x-app-layout title="Search | AXR Company" heading="Global Search">
    <section class="space-y-6">
        <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
            <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Search</p>
            <h3 class="mt-2 text-2xl font-semibold text-white">Find people and calendar activity across the CRM</h3>

            <form action="{{ route('search') }}" method="GET" class="mt-6 flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-gray-500">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="8.5" cy="8.5" r="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13 13l4 4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input
                        type="search"
                        name="q"
                        value="{{ old('q', $query) }}"
                        placeholder="Search users, emails, meetings, notes, and events..."
                        class="w-full rounded-2xl border border-gray-700 bg-gray-950/70 py-3 pl-12 pr-4 text-sm text-white placeholder:text-gray-500 focus:border-gray-500 focus:outline-none"
                    />
                </div>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-gray-100 px-5 py-3 text-sm font-medium text-gray-950 transition hover:bg-white">
                    Search
                </button>
            </form>
        </div>

        @if ($query === '')
            <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Quick access</p>
                <p class="mt-2 text-sm text-gray-400">Type a keyword to search across users and events. Recent entries are shown below as a shortcut.</p>
            </div>
        @endif

        <div class="grid gap-6 xl:grid-cols-2">
            <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <div class="flex items-center justify-between">
                    <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Users</p>
                    <span class="text-xs text-gray-400">{{ $users->count() }} result(s)</span>
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($users as $user)
                        <a href="{{ route('users.edit', $user) }}" class="block rounded-2xl border border-gray-800 bg-gray-950/60 p-4 transition hover:border-gray-600 hover:bg-gray-950">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-medium text-white">{{ $user->name }}</p>
                                    <p class="mt-1 text-sm text-gray-400">{{ $user->email }}</p>
                                </div>
                                <span class="rounded-full border border-gray-700 bg-gray-900 px-2 py-1 text-[10px] uppercase tracking-[0.2em] text-gray-300">
                                    {{ ucfirst($user->role ?? 'staff') }}
                                </span>
                            </div>
                        </a>
                    @empty
                        <div class="rounded-2xl border border-dashed border-gray-700 bg-gray-950/60 p-6 text-center text-sm text-gray-500">
                            No user matches found for “{{ $query }}”.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <div class="flex items-center justify-between">
                    <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Events</p>
                    <span class="text-xs text-gray-400">{{ $events->count() }} result(s)</span>
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($events as $event)
                        <a href="{{ route('calendar.index', ['month' => date('n', strtotime($event['date'] ?? now()->toDateString())), 'year' => date('Y', strtotime($event['date'] ?? now()->toDateString()))]) }}" class="block rounded-2xl border border-gray-800 bg-gray-950/60 p-4 transition hover:border-gray-600 hover:bg-gray-950">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-medium text-white">{{ $event['title'] ?? 'Untitled event' }}</p>
                                    <p class="mt-1 text-sm text-gray-400">{{ $event['date'] ?? 'No date' }} • {{ $event['type'] ?? 'Event' }}</p>
                                </div>
                                <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2 py-1 text-[10px] uppercase tracking-[0.2em] text-emerald-300">
                                    {{ $event['status'] ?? 'Scheduled' }}
                                </span>
                            </div>
                        </a>
                    @empty
                        <div class="rounded-2xl border border-dashed border-gray-700 bg-gray-950/60 p-6 text-center text-sm text-gray-500">
                            No event matches found for “{{ $query }}”.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
