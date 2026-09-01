<x-app-layout title="Dashboard | AXR Company" heading="Dashboard">
    <section class="grid gap-6 xl:grid-cols-[1.4fr_0.9fr]">
        <div class="space-y-6">
            <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Overview</p>
                        <h3 class="mt-3 text-3xl font-semibold text-white">Dark CRM dashboard for AXR Company</h3>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-gray-400">Track operational signals, monitor internal users, and manage back-office tasks from a compact, mobile-ready interface.</p>
                    </div>
                    <a
                        href="{{ route('users.create') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-gray-700 bg-gray-100 px-5 py-3 text-sm font-medium text-gray-950 transition hover:bg-white"
                    >
                        Add User
                    </a>
                </div>
            </div>

            <div id="dashboard-stats" class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-4">
                @foreach ($stats as $stat)
                    <article class="rounded-3xl border border-gray-800 bg-gray-900/65 p-5 shadow-lg shadow-black/10">
                        <p class="text-sm uppercase tracking-[0.25em] text-gray-500">{{ $stat['label'] }}</p>
                        <p class="mt-4 text-3xl font-semibold text-white">{{ $stat['value'] }}</p>
                        <p class="mt-3 text-sm text-gray-400">{{ $stat['detail'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Recent users</p>
                        <h3 class="mt-2 text-xl font-semibold text-white">Latest additions</h3>
                    </div>
                    <a href="{{ route('users.index') }}" class="text-sm font-medium text-gray-300 transition hover:text-white">View all</a>
                </div>

                <div class="mt-6 overflow-hidden rounded-2xl border border-gray-800">
                    <table class="min-w-full divide-y divide-gray-800 text-left text-sm">
                        <thead class="bg-gray-950/80 text-gray-400">
                            <tr>
                                <th class="px-4 py-3 font-medium">Name</th>
                                <th class="px-4 py-3 font-medium">Email</th>
                                <th class="px-4 py-3 font-medium">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800 bg-gray-900/60 text-gray-200">
                            @forelse ($recentUsers as $user)
                                <tr>
                                    <td class="px-4 py-3">{{ $user->name }}</td>
                                    <td class="px-4 py-3 text-gray-400">{{ $user->email }}</td>
                                    <td class="px-4 py-3 text-gray-400">{{ $user->created_at?->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-gray-500">No users available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Smart reminders</p>
                    <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-[10px] uppercase tracking-[0.2em] text-emerald-300">Live</span>
                </div>

                <div id="dashboard-reminders" class="mt-5 space-y-3">
                    @foreach ($reminders as $reminder)
                        <div class="rounded-2xl border {{ $reminder['tone'] }} p-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[10px] uppercase tracking-[0.2em] text-gray-300">{{ $reminder['type'] }}</p>
                                    <h4 class="mt-2 text-sm font-semibold text-white">{{ $reminder['title'] }}</h4>
                                </div>
                                <span class="rounded-full border border-gray-700 bg-gray-900 px-2 py-1 text-[10px] font-medium text-gray-200">{{ $reminder['priority'] }}</span>
                            </div>
                            <div class="mt-3 flex items-center justify-between text-xs text-gray-300">
                                <span>{{ $reminder['due'] }}</span>
                                <span>{{ $reminder['meta'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Quick actions</p>
                <div class="mt-6 space-y-3">
                    <a href="{{ route('users.create') }}" class="flex items-center justify-between rounded-2xl border border-gray-800 bg-gray-950/80 px-4 py-4 text-sm text-gray-300 transition hover:border-gray-600 hover:text-white">
                        <span>Create new user</span>
                        <span>+</span>
                    </a>
                    <a href="{{ route('users.index') }}" class="flex items-center justify-between rounded-2xl border border-gray-800 bg-gray-950/80 px-4 py-4 text-sm text-gray-300 transition hover:border-gray-600 hover:text-white">
                        <span>Open user directory</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
                <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Access</p>
                <h3 class="mt-2 text-xl font-semibold text-white">Authenticated workspace</h3>
                <p class="mt-4 text-sm leading-7 text-gray-400">Guests are redirected to the login screen before they can reach the dashboard or user management pages.</p>
                <div class="mt-6 rounded-2xl border border-gray-800 bg-gray-950/80 p-4 text-sm text-gray-400">
                    Demo credentials: <span class="font-medium text-white">test@example.com / password</span>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            const dashboardStatsContainer = document.getElementById('dashboard-stats');
            const dashboardRemindersContainer = document.getElementById('dashboard-reminders');

            const renderStatCards = (stats = []) => {
                if (!dashboardStatsContainer) {
                    return;
                }

                dashboardStatsContainer.innerHTML = stats.map((stat) => `
                    <article class="rounded-3xl border border-gray-800 bg-gray-900/65 p-5 shadow-lg shadow-black/10">
                        <p class="text-sm uppercase tracking-[0.25em] text-gray-500">${stat.label}</p>
                        <p class="mt-4 text-3xl font-semibold text-white">${stat.value}</p>
                        <p class="mt-3 text-sm text-gray-400">${stat.detail}</p>
                    </article>
                `).join('');
            };

            const renderReminderCards = (reminders = []) => {
                if (!dashboardRemindersContainer) {
                    return;
                }

                dashboardRemindersContainer.innerHTML = reminders.map((reminder) => `
                    <div class="rounded-2xl border ${reminder.tone} p-3">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.2em] text-gray-300">${reminder.type}</p>
                                <h4 class="mt-2 text-sm font-semibold text-white">${reminder.title}</h4>
                            </div>
                            <span class="rounded-full border border-gray-700 bg-gray-900 px-2 py-1 text-[10px] font-medium text-gray-200">${reminder.priority}</span>
                        </div>
                        <div class="mt-3 flex items-center justify-between text-xs text-gray-300">
                            <span>${reminder.due}</span>
                            <span>${reminder.meta}</span>
                        </div>
                    </div>
                `).join('');
            };

            const refreshDashboardData = async () => {
                try {
                    const response = await fetch('{{ route('dashboard.realtime-data') }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        cache: 'no-store',
                    });

                    if (!response.ok) {
                        return;
                    }

                    const payload = await response.json();
                    renderStatCards(payload.stats ?? []);
                    renderReminderCards(payload.reminders ?? []);
                } catch {
                    // Keep the dashboard usable even if the refresh request fails.
                }
            };

            if (dashboardStatsContainer && dashboardRemindersContainer) {
                window.setInterval(refreshDashboardData, 15000);
            }
        </script>
    @endpush
</x-app-layout>