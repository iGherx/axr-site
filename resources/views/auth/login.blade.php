<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Login | AXR Company</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="min-h-screen bg-gray-950 text-gray-100 antialiased">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[radial-gradient(circle_at_top_right,_rgba(75,85,99,0.28),_transparent_30%),radial-gradient(circle_at_bottom_left,_rgba(31,41,55,0.85),_transparent_35%),linear-gradient(180deg,_#111827_0%,_#030712_100%)] px-4 py-10">
            <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:42px_42px] opacity-20"></div>

            <div class="relative grid w-full max-w-5xl overflow-hidden rounded-[32px] border border-gray-800 bg-gray-900/80 shadow-2xl shadow-black/40 backdrop-blur lg:grid-cols-[1.1fr_0.9fr]">
                <section class="hidden border-r border-gray-800/80 p-10 lg:flex lg:flex-col lg:justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-gray-500">CRM Template</p>
                        <h1 class="mt-4 max-w-sm text-4xl font-semibold leading-tight text-white">AXR Company control center for users, records, and daily operations.</h1>
                        <p class="mt-6 max-w-md text-base leading-7 text-gray-400">Secure access to the dashboard, monitor team activity, and manage users from a dark, responsive workspace designed for internal operations.</p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-gray-800 bg-gray-950/70 p-5">
                            <p class="text-sm text-gray-400">Protected areas</p>
                            <p class="mt-2 text-3xl font-semibold text-white">2</p>
                            <p class="mt-3 text-sm text-gray-500">Dashboard and user management pages</p>
                        </div>
                        <div class="rounded-2xl border border-gray-800 bg-gray-950/70 p-5">
                            <p class="text-sm text-gray-400">Demo login</p>
                            <p class="mt-2 text-lg font-semibold text-white">test@example.com</p>
                            <p class="mt-3 text-sm text-gray-500">Password: password</p>
                        </div>
                    </div>
                </section>

                <section class="p-6 sm:p-10">
                    <div class="mx-auto w-full max-w-md">
                        <div class="mb-8 lg:hidden">
                            <p class="text-xs uppercase tracking-[0.35em] text-gray-500">CRM Template</p>
                            <h1 class="mt-3 text-3xl font-semibold text-white">AXR Company</h1>
                        </div>

                        <div class="rounded-3xl border border-gray-800 bg-gray-950/80 p-6 shadow-xl shadow-black/20 sm:p-8">
                            <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Welcome back</p>
                            <h2 class="mt-3 text-2xl font-semibold text-white">Sign in to access the dashboard</h2>

                            <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
                                @csrf

                                <div>
                                    <label for="email" class="mb-2 block text-sm font-medium text-gray-300">Email address</label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email', 'test@example.com') }}"
                                        required
                                        autofocus
                                        class="w-full rounded-2xl border border-gray-700 bg-gray-900 px-4 py-3 text-gray-100 outline-none transition placeholder:text-gray-500 focus:border-gray-500 focus:ring-2 focus:ring-gray-600"
                                        placeholder="name@company.com"
                                    >
                                    @error('email')
                                        <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <div class="mb-2 flex items-center justify-between">
                                        <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                                        <span class="text-xs text-gray-500">Use the seeded demo account</span>
                                    </div>
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        value="password"
                                        required
                                        class="w-full rounded-2xl border border-gray-700 bg-gray-900 px-4 py-3 text-gray-100 outline-none transition placeholder:text-gray-500 focus:border-gray-500 focus:ring-2 focus:ring-gray-600"
                                        placeholder="Enter your password"
                                    >
                                    @error('password')
                                        <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <label class="flex items-center gap-3 text-sm text-gray-400">
                                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-gray-100 focus:ring-gray-500">
                                    <span>Keep me signed in</span>
                                </label>

                                <button
                                    type="submit"
                                    class="inline-flex w-full items-center justify-center rounded-2xl bg-gray-100 px-4 py-3 font-medium text-gray-950 transition hover:bg-white"
                                >
                                    Login
                                </button>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </body>
</html>