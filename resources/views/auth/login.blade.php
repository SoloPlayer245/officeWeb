<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login EvolutionIT</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('user/logo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        accent: '#F86BB9',
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#fdf2f8] via-[#fce7f3] to-[#fae8ff] px-4">

    <!-- CARD -->
    <div class="w-full max-w-md backdrop-blur-xl bg-white/70 border border-white/40
                rounded-3xl shadow-[0_20px_60px_rgba(0,0,0,0.12)] p-8">

        <!-- HEADER -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-pink-400 to-pink-600
                        flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-user-lock text-white text-2xl"></i>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-800">Welcome Back</h1>
            <p class="text-gray-500 mt-2 text-sm">
                Login untuk melanjutkan ke dashboard
            </p>
        </div>

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- EMAIL -->
            <div>
                <label class="text-sm font-semibold text-gray-600 mb-1 block">Email</label>
                <div class="relative">
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@example.com"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 pl-11
                               focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent
                               transition bg-white/80">
                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
                @error('email')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div>
                <label class="text-sm font-semibold text-gray-600 mb-1 block">Password</label>
                <div class="relative">
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 pl-11
                               focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent
                               transition bg-white/80">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
                @error('password')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- BUTTON -->
            <button type="submit"
                class="w-full mt-2 py-3 rounded-xl font-bold text-white
                       bg-gradient-to-r from-pink-500 to-pink-600
                       hover:from-pink-600 hover:to-pink-700
                       transition-all duration-300 shadow-lg hover:shadow-pink-300/50
                       active:scale-[0.98] flex items-center justify-center gap-2">
                <span>Sign In</span>
            </button>
        </form>
    </div>

    <!-- LOADING -->
    <script>
        const form = document.querySelector('form');
        const btn = form.querySelector('button');

        form.addEventListener('submit', () => {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Signing In...';
        });
    </script>
</body>
</html>
