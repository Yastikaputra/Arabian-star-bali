<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Arabian Star Bali</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-[#EFE9DA] min-h-screen flex items-center justify-center px-4 py-12">
    <main class="w-full max-w-md bg-[#0B0A08] border border-[#E0B34E]/35 rounded-xl p-7 sm:p-9">
        <div class="mb-7 text-center">
            <x-brand-logo size="full" />
            <h1 class="font-heading text-2xl text-[#EFE9DA] mt-4">Admin Dashboard</h1>
            <p class="text-xs text-[#A79F8B] mt-1">Sign in to manage packages, vehicles, gallery, and settings.</p>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-lg border border-red-500/40 bg-red-950/40 px-4 py-3 text-sm text-red-300" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs text-[#A79F8B] mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="admin@arabianstarbali.example"
                       class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA] focus:border-[#F3D88A]">
            </div>

            <div>
                <label for="password" class="block text-xs text-[#A79F8B] mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA] focus:border-[#F3D88A]">
            </div>

            <div class="flex items-center justify-between text-xs text-[#A79F8B]">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-[#E0B34E]/40 bg-black text-[#E0B34E]">
                    <span>Remember me</span>
                </label>
                <a href="{{ url('/en') }}" class="hover:text-[#F3D88A]">Back to Website</a>
            </div>

            <button type="submit" class="w-full min-h-[44px] px-5 py-3 rounded-lg bg-[#E0B34E] text-black font-semibold text-sm hover:bg-[#F3D88A] transition-colors">
                Sign In
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-[#E0B34E]/15 text-xs text-[#A79F8B] space-y-1">
            <p>Demo admin credentials (change password in production):</p>
            <p class="text-[#EFE9DA]">Email: <code class="text-[#F3D88A]">admin@arabianstarbali.example</code></p>
            <p class="text-[#EFE9DA]">Password: <code class="text-[#F3D88A]">ArabianStar2026!</code></p>
        </div>
    </main>
</body>
</html>
