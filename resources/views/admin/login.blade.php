<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Login | Portfolio</title>
</head>
<body class="bg-[#0f172a] flex items-center justify-center h-screen">
    <div class="bg-gray-800 p-10 rounded-3xl border border-gray-700 shadow-2xl w-full max-w-md">
        <h2 class="text-3xl font-bold text-white text-center mb-8">Admin Access <span class="text-blue-500">.</span></h2>
        
        @if(session('error'))
            <p class="text-red-400 text-center mb-4 text-sm">{{ session('error') }}</p>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-gray-400 mb-2">Username</label>
                <input type="text" name="username" required class="w-full bg-gray-900 border border-gray-600 p-4 rounded-xl text-white outline-none focus:border-blue-500 transition-all">
            </div>
            <div>
                <label class="block text-gray-400 mb-2">Password</label>
                <input type="password" name="password" required class="w-full bg-gray-900 border border-gray-600 p-4 rounded-xl text-white outline-none focus:border-blue-500 transition-all">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-900/40 transition-all">
                Enter Dashboard 🚀
            </button>
        </form>
    </div>
</body>
</html>