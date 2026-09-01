<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CalendarController extends Controller
{
    private const STORAGE_PATH = 'calendar-events.json';

    public function index(Request $request): View
    {
        $selectedMonth = max(1, min(12, (int) $request->query('month', now()->month)));
        $selectedYear = max(2024, (int) $request->query('year', now()->year));
        $selectedDay = min((int) $request->query('day', now()->day), Carbon::create($selectedYear, $selectedMonth, 1)->daysInMonth);

        $events = $this->readEvents();
        $holidays = $this->philippineHolidaysForYear($selectedYear);

        return view('calendar.index', [
            'events' => $events,
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,
            'selectedDay' => $selectedDay,
            'holidays' => $holidays,
            'calendarMonthLabel' => Carbon::create($selectedYear, $selectedMonth, 1)->translatedFormat('F Y'),
            'calendarStart' => Carbon::create($selectedYear, $selectedMonth, 1)->startOfMonth()->startOfWeek(Carbon::MONDAY),
            'calendarEnd' => Carbon::create($selectedYear, $selectedMonth, 1)->endOfMonth()->endOfWeek(Carbon::SUNDAY),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:Meeting,Appointment,Follow-up'],
            'date' => ['required', 'date'],
            'time' => ['nullable', 'string', 'max:20'],
            'location' => ['nullable', 'string', 'max:255'],
            'repeat' => ['required', 'string', 'in:Single event,Every month,Whole date'],
            'details' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:50'],
            'all_day' => ['nullable', 'boolean'],
        ]);

        $events = $this->readEvents();
        $events[] = [
            'id' => (string) Str::uuid(),
            'title' => $validated['title'],
            'type' => $validated['type'],
            'date' => $validated['date'],
            'time' => $validated['time'] ?? '',
            'location' => $validated['location'] ?? '',
            'repeat' => $validated['repeat'],
            'details' => $validated['details'] ?? '',
            'status' => $validated['status'] ?? 'Scheduled',
            'all_day' => (bool) ($validated['all_day'] ?? false),
            'created_at' => now()->toISOString(),
            'updated_at' => now()->toISOString(),
        ];

        $this->writeEvents($events);

        return redirect()->route('calendar.index')->with('status', 'Event created successfully.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:Meeting,Appointment,Follow-up'],
            'date' => ['required', 'date'],
            'time' => ['nullable', 'string', 'max:20'],
            'location' => ['nullable', 'string', 'max:255'],
            'repeat' => ['required', 'string', 'in:Single event,Every month,Whole date'],
            'details' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:50'],
            'all_day' => ['nullable', 'boolean'],
        ]);

        $events = $this->readEvents();
        $index = collect($events)->search(fn (array $event): bool => ($event['id'] ?? null) === $id);

        abort_if($index === false, 404);

        $events[$index] = array_merge($events[$index], [
            'title' => $validated['title'],
            'type' => $validated['type'],
            'date' => $validated['date'],
            'time' => $validated['time'] ?? '',
            'location' => $validated['location'] ?? '',
            'repeat' => $validated['repeat'],
            'details' => $validated['details'] ?? '',
            'status' => $validated['status'] ?? $events[$index]['status'] ?? 'Scheduled',
            'all_day' => (bool) ($validated['all_day'] ?? $events[$index]['all_day'] ?? false),
            'updated_at' => now()->toISOString(),
        ]);

        $this->writeEvents($events);

        return redirect()->route('calendar.index')->with('status', 'Event updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $events = $this->readEvents();
        $filtered = array_values(array_filter(
            $events,
            static fn (array $event): bool => ($event['id'] ?? null) !== $id
        ));

        $this->writeEvents($filtered);

        return redirect()->route('calendar.index')->with('status', 'Event deleted successfully.');
    }

    private function readEvents(): array
    {
        if (! Storage::disk('local')->exists(self::STORAGE_PATH)) {
            $seedEvents = [
                [
                    'id' => 'event-1',
                    'title' => 'Board review',
                    'type' => 'Meeting',
                    'date' => '2026-09-05',
                    'time' => '09:30',
                    'location' => 'HQ Conference',
                    'repeat' => 'Single event',
                    'details' => 'Review the monthly board metrics and discuss staffing priorities.',
                    'status' => 'Confirmed',
                    'all_day' => false,
                    'created_at' => now()->toISOString(),
                    'updated_at' => now()->toISOString(),
                ],
                [
                    'id' => 'event-2',
                    'title' => 'Client follow-up',
                    'type' => 'Appointment',
                    'date' => '2026-09-12',
                    'time' => '14:00',
                    'location' => 'Zoom call',
                    'repeat' => 'Every month',
                    'details' => 'Follow up with the client to confirm Q3 delivery milestones.',
                    'status' => 'Pending',
                    'all_day' => false,
                    'created_at' => now()->toISOString(),
                    'updated_at' => now()->toISOString(),
                ],
                [
                    'id' => 'event-3',
                    'title' => 'Q3 planning',
                    'type' => 'Follow-up',
                    'date' => '2026-09-18',
                    'time' => '',
                    'location' => 'Strategy room',
                    'repeat' => 'Whole date',
                    'details' => 'Full-day planning session for the quarter strategy, priorities, and budget outlook.',
                    'status' => 'Needs review',
                    'all_day' => true,
                    'created_at' => now()->toISOString(),
                    'updated_at' => now()->toISOString(),
                ],
            ];

            $this->writeEvents($seedEvents);
        }

        $payload = Storage::disk('local')->get(self::STORAGE_PATH);
        $decoded = json_decode($payload, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function writeEvents(array $events): void
    {
        Storage::disk('local')->put(
            self::STORAGE_PATH,
            json_encode(array_values($events), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    private function philippineHolidaysForYear(int $year): array
    {
        $holidays = [
            sprintf('%s-01-01', $year) => 'New Year',
            sprintf('%s-02-25', $year) => 'People Power Anniversary',
            sprintf('%s-03-31', $year) => 'Cebu City Charter Day',
            sprintf('%s-04-09', $year) => 'Araw ng Kagitingan',
            sprintf('%s-05-01', $year) => 'Labor Day',
            sprintf('%s-06-12', $year) => 'Independence Day',
            sprintf('%s-08-21', $year) => 'Ninoy Aquino Day',
            sprintf('%s-11-30', $year) => 'Bonifacio Day',
            sprintf('%s-12-08', $year) => 'Feast of the Immaculate Conception',
            sprintf('%s-12-25', $year) => 'Christmas Day',
            sprintf('%s-12-30', $year) => 'Rizal Day',
        ];

        $easterSunday = Carbon::createFromFormat('Y-m-d', date('Y-m-d', easter_date($year)));
        $holidays[$easterSunday->copy()->subDays(4)->toDateString()] = 'Maundy Thursday';
        $holidays[$easterSunday->copy()->subDays(2)->toDateString()] = 'Good Friday';
        $holidays[$easterSunday->copy()->addDays(1)->toDateString()] = 'Easter Monday';

        return $holidays;
    }
}
