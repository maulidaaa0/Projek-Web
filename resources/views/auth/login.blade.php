<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        <div class="space-y-1 text-center">
            <h1 class="text-2xl font-semibold text-gray-900">Login User</h1>
            <p class="text-sm text-gray-600">Masuk dengan akun user. Untuk admin, klik tombol di bawah.</p>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 text-red-700 px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="space-y-4" method="POST" action="/login">
            @csrf
            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-700" for="email">Email</label>
                <input id="email" name="email" type="email" required autofocus
                    class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500" />
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-700" for="password">Password</label>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500" />
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-gray-700">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-amber-600 focus:ring-amber-500">
                    Remember me
                </label>
                <a class="text-amber-700 hover:text-amber-800 font-semibold" href="/admin-login">Login Admin</a>
            </div>
            <button type="submit" class="w-full inline-flex justify-center px-4 py-2 rounded-lg bg-amber-600 text-white font-semibold hover:bg-amber-700">Login</button>
        </form>

        <div class="text-center text-sm text-gray-600">
            Admin? <a class="text-amber-700 font-semibold hover:text-amber-800" href="/admin-login">Buka halaman Admin Login</a>
        </div>
    </div>
</body>
</html>
