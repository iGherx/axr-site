<x-app-layout :title="$mode === 'create' ? 'Add User | AXR Company' : 'Edit User | AXR Company'" :heading="$mode === 'create' ? 'Add User' : 'Edit User'">
    <section class="mx-auto max-w-3xl rounded-[28px] border border-gray-800 bg-gray-900/70 p-6 shadow-2xl shadow-black/20 sm:p-8">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-gray-500">{{ $mode === 'create' ? 'Create account' : 'Update account' }}</p>
            <h3 class="mt-2 text-2xl font-semibold text-white">{{ $mode === 'create' ? 'Add a new CRM user' : 'Edit CRM user' }}</h3>
            <p class="mt-3 text-sm leading-7 text-gray-400">{{ $mode === 'create' ? 'Create a user record and grant dashboard access.' : 'Update the selected user details. Leave the password fields blank to keep the current password.' }}</p>
        </div>

        <form
            action="{{ $mode === 'create' ? route('users.store') : route('users.update', $user) }}"
            method="POST"
            class="mt-8 space-y-6"
        >
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif

            <div class="grid gap-6 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-medium text-gray-300">Name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="w-full rounded-2xl border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-600"
                    >
                    @error('name')
                        <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="mb-2 block text-sm font-medium text-gray-300">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="w-full rounded-2xl border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-600"
                    >
                    @error('email')
                        <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="mb-2 block text-sm font-medium text-gray-300">Role</label>
                    <select
                        id="role"
                        name="role"
                        required
                        class="w-full rounded-2xl border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-600"
                    >
                        @foreach (\App\Models\User::roles() as $value => $label)
                            <option value="{{ $value }}" {{ old('role', $user->role ?? 'staff') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-gray-300">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        {{ $mode === 'create' ? 'required' : '' }}
                        class="w-full rounded-2xl border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-600"
                    >
                    @error('password')
                        <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-gray-300">Confirm password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        {{ $mode === 'create' ? 'required' : '' }}
                        class="w-full rounded-2xl border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-600"
                    >
                </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('users.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-gray-700 px-5 py-3 text-sm font-medium text-gray-200 transition hover:border-gray-500 hover:text-white"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-2xl bg-gray-100 px-5 py-3 text-sm font-medium text-gray-950 transition hover:bg-white"
                >
                    {{ $mode === 'create' ? 'Create User' : 'Save Changes' }}
                </button>
            </div>
        </form>
    </section>
</x-app-layout>