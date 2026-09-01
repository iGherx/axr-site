<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    public function test_global_search_returns_matching_users_and_calendar_events(): void
    {
        $this->actingAs(User::factory()->create([
            'name' => 'Alice Santos',
            'email' => 'alice@example.com',
            'role' => 'manager',
        ]));

        Storage::disk('local')->put('calendar-events.json', json_encode([
            [
                'id' => 'evt-1',
                'title' => 'Alice follow-up call',
                'type' => 'Meeting',
                'date' => '2026-09-05',
                'time' => '09:00',
                'location' => 'HQ',
                'repeat' => 'Single event',
                'details' => 'Review project priorities.',
                'status' => 'Scheduled',
                'all_day' => false,
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $response = $this->get('/search?q=alice');

        $response->assertOk();
        $response->assertSee('Alice Santos');
        $response->assertSee('Alice follow-up call');
    }
}
