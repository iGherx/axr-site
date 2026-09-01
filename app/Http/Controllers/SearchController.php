<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        if ($query === '') {
            $users = User::query()->latest()->take(5)->get();
            $events = $this->getEvents()->take(5);

            return view('search.index', [
                'query' => '',
                'users' => $users,
                'events' => $events,
                'showDefaultResults' => true,
            ]);
        }

        $normalizedQuery = strtolower($query);

        $users = User::query()
            ->where(function ($queryBuilder) use ($query): void {
                $queryBuilder
                    ->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
            ->orderBy('name')
            ->get();

        $events = $this->getEvents()->filter(function (array $event) use ($normalizedQuery): bool {
            $haystack = strtolower(implode(' ', [
                $event['title'] ?? '',
                $event['type'] ?? '',
                $event['location'] ?? '',
                $event['details'] ?? '',
            ]));

            return str_contains($haystack, $normalizedQuery);
        })->values();

        return view('search.index', [
            'query' => $query,
            'users' => $users,
            'events' => $events,
            'showDefaultResults' => false,
        ]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    private function getEvents()
    {
        $payload = Storage::disk('local')->get('calendar-events.json');

        if (! is_string($payload) || trim($payload) === '') {
            return collect();
        }

        $decoded = json_decode($payload, true);

        return collect(is_array($decoded) ? $decoded : []);
    }
}
