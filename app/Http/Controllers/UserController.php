<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->latest()
            ->get();

        return view('users.index', [
            'users' => $users,
        ]);
    }

    public function realtimeData(): JsonResponse
    {
        $users = User::query()
            ->latest()
            ->get();

        $payload = $users->map(static function (User $user): array {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_label' => $user->created_at?->format('M d, Y') ?? '-',
                'updated_at' => $user->updated_at?->toISOString() ?? '',
            ];
        })->values();

        $checksum = hash('sha256', $payload
            ->map(static fn (array $entry): string => implode('|', [
                $entry['id'],
                $entry['name'],
                $entry['email'],
                $entry['created_label'],
                $entry['updated_at'],
            ]))
            ->implode(';'));

        return response()->json([
            'checksum' => $checksum,
            'users' => $payload,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function create(): View
    {
        return view('users.form', [
            'user' => new User(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', Rule::in(array_keys(User::roles()))],
        ]);

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('status', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        return view('users.form', [
            'user' => $user,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', Rule::in(array_keys(User::roles()))],
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('status', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ((int) $user->id === (int) Auth::id()) {
            return redirect()
                ->route('users.index')
                ->with('status', 'You cannot delete the currently authenticated user.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('status', 'User deleted successfully.');
    }
}