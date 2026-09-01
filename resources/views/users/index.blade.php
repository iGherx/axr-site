@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@9.0.3/dist/style.min.css">
    <style>
        .axr-datatable .datatable-wrapper {
            color: rgb(229 231 235);
        }

        .axr-datatable .datatable-top,
        .axr-datatable .datatable-bottom {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem;
            background: rgba(3, 7, 18, 0.45);
        }

        .axr-datatable .datatable-search input,
        .axr-datatable .datatable-selector {
            border: 1px solid rgb(55 65 81);
            border-radius: 1rem;
            background: rgb(17 24 39);
            color: rgb(243 244 246);
            padding: 0.7rem 0.95rem;
        }

        .axr-datatable .datatable-search input:focus,
        .axr-datatable .datatable-selector:focus {
            outline: none;
            border-color: rgb(107 114 128);
            box-shadow: 0 0 0 2px rgba(107, 114, 128, 0.35);
        }

        .axr-datatable .datatable-info,
        .axr-datatable .datatable-dropdown label {
            color: rgb(156 163 175);
            font-size: 0.875rem;
        }

        .axr-datatable .datatable-pagination ul {
            display: flex;
            gap: 0.5rem;
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .axr-datatable .datatable-pagination a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            min-height: 2.5rem;
            border: 1px solid rgb(55 65 81);
            border-radius: 0.9rem;
            background: rgb(17 24 39);
            color: rgb(229 231 235);
            text-decoration: none;
        }

        .axr-datatable .datatable-pagination .datatable-active a {
            background: rgb(243 244 246);
            border-color: rgb(243 244 246);
            color: rgb(3 7 18);
        }

        .axr-datatable .datatable-table {
            width: 100%;
            min-width: 100%;
            border-collapse: collapse;
        }

        .axr-datatable .datatable-table th {
            background: rgba(3, 7, 18, 0.8);
            color: rgb(156 163 175);
        }

        .axr-datatable .datatable-table th,
        .axr-datatable .datatable-table td {
            border-bottom: 1px solid rgb(31 41 55);
        }

        .axr-datatable .datatable-sorter::before,
        .axr-datatable .datatable-sorter::after {
            border-color: rgb(107 114 128);
        }

        .axr-datatable .datatable-empty {
            text-align: center;
            color: rgb(107 114 128);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@9.0.3"></script>
    <script>
        const usersTable = document.getElementById('users-datatable');
        if (usersTable && window.simpleDatatables) {
            new window.simpleDatatables.DataTable(usersTable, {
                searchable: true,
                fixedHeight: false,
                perPage: 10,
                perPageSelect: [5, 10, 20, 50],
                labels: {
                    placeholder: 'Search users...',
                    perPage: '{select} per page',
                    noRows: 'No users found',
                    info: 'Showing {start} to {end} of {rows} users',
                },
                columns: [
                    {
                        select: 3,
                        sortable: false,
                    },
                ],
            });
        }

        if (usersTable) {
            const realtimeUrl = usersTable.dataset.realtimeUrl;
            let lastChecksum = usersTable.dataset.initialChecksum ?? '';
            let isReloading = false;

            window.setInterval(async () => {
                if (!realtimeUrl || isReloading) {
                    return;
                }

                try {
                    const response = await fetch(realtimeUrl, {
                        cache: 'no-store',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();

                    if (!data || data.checksum === lastChecksum) {
                        return;
                    }

                    lastChecksum = data.checksum;
                    isReloading = true;
                    window.location.reload();
                } catch {
                    // Silent fail to avoid interrupting user interactions.
                }
            }, 3000);
        }
    </script>
@endpush

@php
    $initialRealtimePayload = $users->map(static function ($user): array {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'created_label' => $user->created_at?->format('M d, Y') ?? '-',
            'updated_at' => $user->updated_at?->toISOString() ?? '',
        ];
    })->values();

    $initialRealtimeChecksum = hash('sha256', $initialRealtimePayload
        ->map(static fn (array $entry): string => implode('|', [
            $entry['id'],
            $entry['name'],
            $entry['email'],
            $entry['created_label'],
            $entry['updated_at'],
        ]))
        ->implode(';'));
@endphp

<x-app-layout title="Users | AXR Company" heading="User Directory">
    <section class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Management</p>
                <h3 class="mt-2 text-2xl font-semibold text-white">Users</h3>
                <p class="mt-3 text-sm leading-7 text-gray-400">Review all CRM users, then create, edit, or delete accounts from one responsive list.</p>
            </div>
            <a
                href="{{ route('users.create') }}"
                class="inline-flex items-center justify-center rounded-2xl bg-gray-100 px-5 py-3 text-sm font-medium text-gray-950 transition hover:bg-white"
            >
                Add User
            </a>
        </div>

        <div class="axr-datatable overflow-hidden rounded-[28px] border border-gray-800 bg-gray-900/70 shadow-2xl shadow-black/20">
            <div class="overflow-x-auto">
                <table
                    id="users-datatable"
                    class="min-w-full divide-y divide-gray-800 text-left text-sm"
                    data-realtime-url="{{ route('users.realtime-data') }}"
                    data-initial-checksum="{{ $initialRealtimeChecksum }}"
                >
                    <thead class="bg-gray-950/80 text-gray-400">
                        <tr>
                            <th class="px-5 py-4 font-medium">Name</th>
                            <th class="px-5 py-4 font-medium">Email</th>
                            <th class="px-5 py-4 font-medium">Role</th>
                            <th class="px-5 py-4 font-medium">Created</th>
                            <th class="px-5 py-4 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 bg-gray-900/60 text-gray-200">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-5 py-4 font-medium text-white">{{ $user->name }}</td>
                                <td class="px-5 py-4 text-gray-400">{{ $user->email }}</td>
                                <td class="px-5 py-4">
                                    @php
                                        $roleColors = [
                                            'admin' => 'bg-red-500/10 text-red-200 border-red-500/30',
                                            'manager' => 'bg-amber-500/10 text-amber-200 border-amber-500/30',
                                            'staff' => 'bg-emerald-500/10 text-emerald-200 border-emerald-500/30',
                                        ];
                                    @endphp
                                    <span class="inline-flex rounded-full border px-2.5 py-1 text-[10px] font-medium uppercase tracking-[0.2em] {{ $roleColors[$user->role] ?? 'bg-gray-500/10 text-gray-200 border-gray-500/30' }}">
                                        {{ ucfirst($user->role ?? 'staff') }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-gray-400">{{ $user->created_at?->format('M d, Y') }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a
                                            href="{{ route('users.edit', $user) }}"
                                            class="inline-flex items-center rounded-xl border border-gray-700 px-3 py-2 text-xs font-medium text-gray-200 transition hover:border-gray-500 hover:text-white"
                                        >
                                            Edit
                                        </a>

                                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center rounded-xl border border-rose-500/40 px-3 py-2 text-xs font-medium text-rose-300 transition hover:border-rose-400 hover:text-rose-200"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-gray-500">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-app-layout>