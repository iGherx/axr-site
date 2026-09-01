<x-app-layout title="Calendar | AXR Company" heading="Calendar">
    @php
        $calendarEvents = $events ?? [];
        $selectedMonth = $selectedMonth ?? now()->month;
        $selectedYear = $selectedYear ?? now()->year;
        $selectedDay = $selectedDay ?? now()->day;
        $holidays = $holidays ?? [];
        $calendarMonthLabel = $calendarMonthLabel ?? \Carbon\Carbon::create($selectedYear, $selectedMonth, 1)->translatedFormat('F Y');
        $calendarStart = $calendarStart ?? \Carbon\Carbon::create($selectedYear, $selectedMonth, 1)->startOfMonth()->startOfWeek(\Carbon\Carbon::MONDAY);
        $calendarEnd = $calendarEnd ?? \Carbon\Carbon::create($selectedYear, $selectedMonth, 1)->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);
        $today = \Carbon\Carbon::today();
    @endphp

    <section class="space-y-6">
        <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Planning</p>
                    <h3 class="mt-2 text-2xl font-semibold text-white">Calendar overview</h3>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-gray-400">Track meetings, appointments, and follow-ups with flexible event options for one-time, recurring monthly, or all-day entries.</p>
                </div>

                <button type="button" data-open-modal="event-form" class="inline-flex items-center justify-center rounded-2xl bg-gray-100 px-5 py-3 text-sm font-medium text-gray-950 transition hover:bg-white">
                    + Add event
                </button>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.3fr_0.7fr]">
            <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-5 shadow-2xl shadow-black/20">
                <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.25em] text-gray-500">{{ $calendarMonthLabel }}</p>
                        <h3 class="mt-2 text-xl font-semibold text-white">Monthly schedule</h3>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="flex items-center gap-2 text-sm text-gray-400">
                            <a href="{{ route('calendar.index', ['month' => $selectedMonth - 1 <= 0 ? 12 : $selectedMonth - 1, 'year' => $selectedMonth - 1 <= 0 ? $selectedYear - 1 : $selectedYear, 'day' => $selectedDay]) }}" class="rounded-xl border border-gray-700 px-3 py-2 transition hover:border-gray-500 hover:text-white">Prev</a>
                            <a href="{{ route('calendar.index', ['month' => $selectedMonth + 1 > 12 ? 1 : $selectedMonth + 1, 'year' => $selectedMonth + 1 > 12 ? $selectedYear + 1 : $selectedYear, 'day' => $selectedDay]) }}" class="rounded-xl border border-gray-700 px-3 py-2 transition hover:border-gray-500 hover:text-white">Next</a>
                        </div>

                        <div class="flex items-center gap-2">
                            <select id="month-picker" class="rounded-xl border border-gray-700 bg-gray-950/80 px-3 py-2 text-sm text-gray-200 focus:border-gray-500 focus:outline-none">
                                @foreach (range(1, 12) as $monthNumber)
                                    <option value="{{ $monthNumber }}" {{ $monthNumber === $selectedMonth ? 'selected' : '' }}>{{ \Carbon\Carbon::create(2024, $monthNumber, 1)->translatedFormat('F') }}</option>
                                @endforeach
                            </select>
                            <input id="year-picker" type="number" min="2024" max="2100" value="{{ $selectedYear }}" class="w-24 rounded-xl border border-gray-700 bg-gray-950/80 px-3 py-2 text-sm text-gray-200 focus:border-gray-500 focus:outline-none">
                            <button type="button" id="jump-to-date" class="rounded-xl border border-gray-700 bg-gray-100 px-3 py-2 text-sm font-medium text-gray-950 transition hover:bg-white">Go</button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-2 text-center text-xs uppercase tracking-[0.2em] text-gray-500">
                    <span>Mon</span>
                    <span>Tue</span>
                    <span>Wed</span>
                    <span>Thu</span>
                    <span>Fri</span>
                    <span>Sat</span>
                    <span>Sun</span>
                </div>

                <div class="mt-3 grid grid-cols-7 gap-2 text-sm">
                    @foreach (\Illuminate\Support\Facades\Date::instance($calendarStart)->daysUntil($calendarEnd) as $date)
                        @php
                            $dayKey = $date->format('Y-m-d');
                            $isCurrentMonth = $date->month === $selectedMonth;
                            $isToday = $date->isSameDay($today);
                            $selectedDate = \Illuminate\Support\Facades\Date::create($selectedYear, $selectedMonth, $selectedDay, 0, 0, 0);
                            $isSelected = $date->isSameDay($selectedDate);
                            $dayEvents = collect($calendarEvents)->filter(static fn (array $event) => $event['date'] === $dayKey)->values();
                            $dayHoliday = $holidays[$dayKey] ?? null;
                        @endphp

                        <div class="calendar-day flex min-h-[98px] flex-col rounded-2xl border p-2 {{ $isCurrentMonth ? 'border-gray-800 bg-gray-950/60' : 'border-gray-800/50 bg-gray-900/40 text-gray-600' }} {{ $isToday ? 'ring-2 ring-amber-400/80 bg-amber-500/10' : '' }} {{ $isSelected ? 'border-sky-500/60' : '' }}">
                            <div class="flex items-center justify-between">
                                <button type="button" data-date="{{ $dayKey }}" class="flex h-7 w-7 items-center justify-center rounded-full text-sm font-medium {{ $isToday ? 'bg-amber-400 text-gray-950' : ($isCurrentMonth ? 'text-gray-200 hover:bg-gray-800' : 'text-gray-500 hover:bg-gray-800/50') }}">
                                    {{ $date->day }}
                                </button>
                                @if ($dayHoliday)
                                    <span class="rounded-full border border-red-500/30 bg-red-500/10 px-1.5 py-0.5 text-[9px] uppercase tracking-[0.15em] text-red-200">HOL</span>
                                @endif
                            </div>

                            @if ($dayHoliday)
                                <div class="mt-1 rounded-md bg-red-500/10 px-1.5 py-1 text-[9px] font-medium text-red-200">{{ $dayHoliday }}</div>
                            @endif

                            @if ($dayEvents->isNotEmpty())
                                <div class="mt-2 flex flex-col gap-1">
                                    @foreach ($dayEvents->take(2) as $event)
                                        @php
                                            $tagClass = match ($event['type']) {
                                                'Meeting' => 'bg-sky-500/15 text-sky-200',
                                                'Appointment' => 'bg-violet-500/15 text-violet-200',
                                                default => 'bg-emerald-500/15 text-emerald-200',
                                            };
                                        @endphp

                                        <button type="button" data-event-id="{{ $event['id'] ?? '' }}" data-detail-event="true" class="rounded-xl border border-gray-700 {{ $tagClass }} px-2 py-1 text-left text-[10px] font-medium text-white transition hover:border-gray-500">
                                            {{ $event['title'] }}
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="space-y-6">
                <div class="rounded-[28px] border border-gray-800 bg-gray-900/70 p-5 shadow-2xl shadow-black/20">
                    <div class="flex items-center justify-between">
                        <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Agenda</p>
                        <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-[10px] uppercase tracking-[0.2em] text-emerald-300">Live</span>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse ($calendarEvents as $event)
                            <article class="rounded-2xl border border-gray-800 bg-gray-950/60 p-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="text-base font-semibold text-white">{{ $event['title'] }}</h4>
                                        <p class="mt-1 text-xs uppercase tracking-[0.2em] text-gray-400">{{ $event['type'] }}</p>
                                    </div>
                                    <span class="rounded-full border border-gray-700 bg-gray-900 px-2 py-1 text-[10px] font-medium text-gray-200">{{ $event['repeat'] }}</span>
                                </div>

                                <div class="mt-3 space-y-2 text-sm text-gray-300">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-400">Date</span>
                                        <span>{{ \Carbon\Carbon::parse($event['date'])->format('M d, Y') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-400">Time</span>
                                        <span>{{ $event['time'] ?: 'All day' }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-400">Location</span>
                                        <span>{{ $event['location'] ?: 'Not set' }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-400">Status</span>
                                        <span>{{ $event['status'] }}</span>
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center gap-2">
                                    <button type="button" data-event-id="{{ $event['id'] ?? '' }}" data-detail-event="true" class="flex-1 rounded-xl border border-gray-700 bg-gray-800 px-2.5 py-2 text-xs font-medium text-gray-200 transition hover:border-gray-500 hover:text-white">Details</button>
                                    <button type="button" data-event-id="{{ $event['id'] ?? '' }}" data-edit-event="true" class="flex-1 rounded-xl border border-gray-700 bg-gray-100 px-2.5 py-2 text-xs font-medium text-gray-950 transition hover:bg-white">Edit</button>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-gray-700 bg-gray-950/40 px-4 py-6 text-sm text-gray-500">
                                No events yet. Add a new event to start building the schedule.
                            </div>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <div id="event-form-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-950/70 p-4">
        <div class="w-full max-w-2xl rounded-[28px] border border-gray-800 bg-gray-900 p-6 shadow-2xl shadow-black/30">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Event</p>
                    <h3 id="event-form-title" class="mt-2 text-xl font-semibold text-white">Add event</h3>
                </div>
                <button type="button" data-close-modal="event-form" class="rounded-xl border border-gray-700 px-3 py-2 text-sm text-gray-300 transition hover:border-gray-500 hover:text-white">Close</button>
            </div>

            <form id="event-form" action="{{ route('calendar.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" id="event-form-method" name="_method" value="POST">
                <input type="hidden" id="event-id" name="event_id" value="">

                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block md:col-span-2">
                        <span class="mb-2 block text-sm text-gray-400">Title</span>
                        <input id="field-title" name="title" type="text" required class="w-full rounded-2xl border border-gray-700 bg-gray-950/80 px-3 py-2.5 text-white placeholder:text-gray-500 focus:border-gray-500 focus:outline-none">
                    </label>

                    <label class="block">
                        <span class="mb-2 block text-sm text-gray-400">Type</span>
                        <select id="field-type" name="type" class="w-full rounded-2xl border border-gray-700 bg-gray-950/80 px-3 py-2.5 text-white focus:border-gray-500 focus:outline-none">
                            <option>Meeting</option>
                            <option>Appointment</option>
                            <option>Follow-up</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-2 block text-sm text-gray-400">Status</span>
                        <select id="field-status" name="status" class="w-full rounded-2xl border border-gray-700 bg-gray-950/80 px-3 py-2.5 text-white focus:border-gray-500 focus:outline-none">
                            <option>Scheduled</option>
                            <option>Confirmed</option>
                            <option>Pending</option>
                            <option>Needs review</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-2 block text-sm text-gray-400">Date</span>
                        <input id="field-date" name="date" type="date" required class="w-full rounded-2xl border border-gray-700 bg-gray-950/80 px-3 py-2.5 text-white focus:border-gray-500 focus:outline-none">
                    </label>

                    <label class="block">
                        <span class="mb-2 block text-sm text-gray-400">Time</span>
                        <input id="field-time" name="time" type="time" class="w-full rounded-2xl border border-gray-700 bg-gray-950/80 px-3 py-2.5 text-white focus:border-gray-500 focus:outline-none">
                    </label>

                    <label class="block md:col-span-2">
                        <span class="mb-2 block text-sm text-gray-400">Location</span>
                        <input id="field-location" name="location" type="text" class="w-full rounded-2xl border border-gray-700 bg-gray-950/80 px-3 py-2.5 text-white placeholder:text-gray-500 focus:border-gray-500 focus:outline-none">
                    </label>

                    <label class="block">
                        <span class="mb-2 block text-sm text-gray-400">Recurrence</span>
                        <select id="field-repeat" name="repeat" class="w-full rounded-2xl border border-gray-700 bg-gray-950/80 px-3 py-2.5 text-white focus:border-gray-500 focus:outline-none">
                            <option>Single event</option>
                            <option>Every month</option>
                            <option>Whole date</option>
                        </select>
                    </label>

                    <label class="flex items-center justify-between rounded-2xl border border-gray-700 bg-gray-950/80 px-3 py-2.5 text-sm text-gray-300">
                        <span>All day</span>
                        <input id="field-all-day" name="all_day" type="checkbox" value="1" class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-sky-400 focus:ring-sky-500">
                    </label>

                    <label class="block md:col-span-2">
                        <span class="mb-2 block text-sm text-gray-400">Details</span>
                        <textarea id="field-details" name="details" rows="4" class="w-full rounded-2xl border border-gray-700 bg-gray-950/80 px-3 py-2.5 text-white placeholder:text-gray-500 focus:border-gray-500 focus:outline-none"></textarea>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" data-close-modal="event-form" class="rounded-xl border border-gray-700 px-4 py-2.5 text-sm text-gray-200 transition hover:border-gray-500 hover:text-white">Cancel</button>
                    <button id="event-submit-button" type="submit" class="rounded-xl bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-950 transition hover:bg-white">Save event</button>
                </div>
            </form>
        </div>
    </div>

    <div id="event-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-950/70 p-4">
        <div class="w-full max-w-xl rounded-[28px] border border-gray-800 bg-gray-900 p-6 shadow-2xl shadow-black/30">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm uppercase tracking-[0.25em] text-gray-500">Details</p>
                    <h3 id="detail-title" class="mt-2 text-xl font-semibold text-white">Event details</h3>
                </div>
                <button type="button" data-close-modal="event-detail" class="rounded-xl border border-gray-700 px-3 py-2 text-sm text-gray-300 transition hover:border-gray-500 hover:text-white">Close</button>
            </div>

            <div id="detail-content" class="mt-6 space-y-3 text-sm text-gray-300"></div>

            <div class="mt-6 flex items-center justify-between gap-3">
                <button type="button" id="detail-edit-button" class="rounded-xl border border-gray-700 bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-950 transition hover:bg-white">Edit event</button>
                <form id="detail-delete-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-2.5 text-sm font-medium text-red-200 transition hover:border-red-400 hover:bg-red-500/20" onclick="return confirm('Delete this event?');">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const calendarEvents = @json($calendarEvents);
        const selectedYear = {{ $selectedYear }};
        const selectedMonth = {{ $selectedMonth }};

        const eventFormModal = document.getElementById('event-form-modal');
        const eventDetailModal = document.getElementById('event-detail-modal');
        const eventForm = document.getElementById('event-form');
        const eventFormMethod = document.getElementById('event-form-method');
        const eventFormTitle = document.getElementById('event-form-title');
        const eventSubmitButton = document.getElementById('event-submit-button');
        const detailContent = document.getElementById('detail-content');
        const detailTitle = document.getElementById('detail-title');
        const detailEditButton = document.getElementById('detail-edit-button');
        const detailDeleteForm = document.getElementById('detail-delete-form');
        const monthPicker = document.getElementById('month-picker');
        const yearPicker = document.getElementById('year-picker');

        const formatDate = (value) => {
            if (!value) return 'Not set';
            return new Intl.DateTimeFormat('en-US', { month: 'short', day: 'numeric', year: 'numeric' }).format(new Date(value + 'T12:00:00'));
        };

        const formatTime = (value) => value ? value : 'All day';

        const closeModal = (modal) => modal.classList.add('hidden');

        const buildCalendarQuery = () => {
            const targetMonth = Number(monthPicker.value);
            const targetYear = Number(yearPicker.value || selectedYear);
            return new URLSearchParams({
                month: String(targetMonth),
                year: String(targetYear),
                day: String(new Date().getDate())
            }).toString();
        };

        document.getElementById('jump-to-date').addEventListener('click', () => {
            window.location.href = '{{ route('calendar.index') }}' + '?' + buildCalendarQuery();
        });

        const openFormModal = (event = null) => {
            eventForm.reset();
            if (event) {
                eventFormTitle.textContent = 'Edit event';
                eventFormMethod.value = 'PUT';
                eventForm.action = '{{ url('/calendar') }}/' + event.id;
                document.getElementById('event-id').value = event.id;
                document.getElementById('field-title').value = event.title ?? '';
                document.getElementById('field-type').value = event.type ?? 'Meeting';
                document.getElementById('field-status').value = event.status ?? 'Scheduled';
                document.getElementById('field-date').value = event.date ?? '';
                document.getElementById('field-time').value = event.time ?? '';
                document.getElementById('field-location').value = event.location ?? '';
                document.getElementById('field-repeat').value = event.repeat ?? 'Single event';
                document.getElementById('field-all-day').checked = Boolean(event.all_day);
                document.getElementById('field-details').value = event.details ?? '';
                eventSubmitButton.textContent = 'Update event';
            } else {
                eventFormTitle.textContent = 'Add event';
                eventFormMethod.value = 'POST';
                eventForm.action = '{{ route('calendar.store') }}';
                document.getElementById('event-id').value = '';
                document.getElementById('field-type').value = 'Meeting';
                document.getElementById('field-status').value = 'Scheduled';
                document.getElementById('field-repeat').value = 'Single event';
                document.getElementById('field-date').value = '{{ now()->format("Y-m-d") }}';
                eventSubmitButton.textContent = 'Save event';
            }

            eventFormModal.classList.remove('hidden');
            eventFormModal.classList.add('flex');
        };

        const openDetailModal = (eventId) => {
            const event = calendarEvents.find((entry) => entry.id === eventId);

            if (!event) {
                return;
            }

            detailTitle.textContent = event.title;
            detailContent.innerHTML = `
                <div class="rounded-2xl border border-gray-800 bg-gray-950/60 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full border border-gray-700 bg-gray-900 px-2.5 py-1 text-[10px] uppercase tracking-[0.2em] text-gray-300">${event.type}</span>
                        <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-[10px] uppercase tracking-[0.2em] text-emerald-300">${event.status}</span>
                    </div>
                    <dl class="mt-4 space-y-3 text-sm text-gray-300">
                        <div class="flex items-center justify-between gap-4"><dt class="text-gray-400">Date</dt><dd>${formatDate(event.date)}</dd></div>
                        <div class="flex items-center justify-between gap-4"><dt class="text-gray-400">Time</dt><dd>${formatTime(event.time)}</dd></div>
                        <div class="flex items-center justify-between gap-4"><dt class="text-gray-400">Location</dt><dd>${event.location || 'Not set'}</dd></div>
                        <div class="flex items-center justify-between gap-4"><dt class="text-gray-400">Recurrence</dt><dd>${event.repeat}</dd></div>
                        <div class="pt-3 border-t border-gray-800"><dt class="mb-2 text-gray-400">Details</dt><dd class="leading-7 text-gray-200">${(event.details || 'No additional details for this event.').replace(/\n/g, '<br>')}</dd></div>
                    </dl>
                </div>
            `;

            detailEditButton.dataset.eventId = event.id;
            detailDeleteForm.action = '{{ url('/calendar') }}/' + event.id;
            eventDetailModal.classList.remove('hidden');
            eventDetailModal.classList.add('flex');
        };

        document.querySelectorAll('[data-open-modal="event-form"]').forEach((button) => {
            button.addEventListener('click', () => openFormModal());
        });

        document.querySelectorAll('[data-edit-event="true"]').forEach((button) => {
            button.addEventListener('click', () => {
                const event = calendarEvents.find((entry) => entry.id === button.dataset.eventId);
                if (event) {
                    openFormModal(event);
                }
            });
        });

        document.querySelectorAll('[data-detail-event="true"]').forEach((button) => {
            button.addEventListener('click', () => openDetailModal(button.dataset.eventId));
        });

        document.querySelectorAll('[data-date]').forEach((button) => {
            button.addEventListener('click', () => {
                const selectedDate = button.dataset.date;
                if (!selectedDate) return;
                window.location.href = '{{ route('calendar.index') }}' + '?month=' + selectedDate.slice(5, 7) + '&year=' + selectedDate.slice(0, 4) + '&day=' + selectedDate.slice(8, 10);
            });
        });

        document.querySelectorAll('[data-close-modal]').forEach((button) => {
            button.addEventListener('click', () => {
                const modalName = button.dataset.closeModal;
                if (modalName === 'event-form') {
                    closeModal(eventFormModal);
                }
                if (modalName === 'event-detail') {
                    closeModal(eventDetailModal);
                }
            });
        });

        document.getElementById('detail-edit-button').addEventListener('click', () => {
            const event = calendarEvents.find((entry) => entry.id === detailEditButton.dataset.eventId);
            if (event) {
                closeModal(eventDetailModal);
                openFormModal(event);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeModal(eventFormModal);
                closeModal(eventDetailModal);
            }
        });
    </script>
</x-app-layout>
