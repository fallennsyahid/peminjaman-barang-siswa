<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Elegant Pink</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-pink-200 via-pink-400 to-purple-600 flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-white/30 backdrop-blur-md rounded-3xl shadow-xl p-8 border border-pink-300">
        <h1 class="text-3xl font-extrabold text-pink-700 text-center mb-6 animate-pulse">
            Register
        </h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block mb-1 font-semibold text-pink-700">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                       class="w-full px-4 py-2 rounded-xl bg-white/50 border border-pink-300 text-gray-900 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none" />
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block mb-1 font-semibold text-pink-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2 rounded-xl bg-white/50 border border-pink-300 text-gray-900 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none" />
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block mb-1 font-semibold text-pink-700">Password</label>
                <input type="password" name="password" id="password" required
                       class="w-full px-4 py-2 rounded-xl bg-white/50 border border-pink-300 text-gray-900 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none" />
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block mb-1 font-semibold text-pink-700">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="w-full px-4 py-2 rounded-xl bg-white/50 border border-pink-300 text-gray-900 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none" />
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('login') }}" class="text-pink-700 hover:text-pink-900 text-sm underline">
                    Already registered?
                </a>
                <button type="submit"
                        class="px-6 py-2 rounded-xl bg-pink-600 hover:bg-pink-700 text-white font-semibold shadow-lg transition">
                    Register
                </button>
            </div>
        </form>
    </div>

</body>
</html>
