<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <a href="{{ route('home') }}"
                    class="text-3xl font-display font-bold gradient-text inline-block mb-2">Jejak Kata</a>
                <h2 class="text-2xl font-bold text-gray-900">Reset Password</h2>
                <p class="mt-2 text-sm text-gray-600">
                    <a href="{{ route('login') }}"
                        class="font-medium text-purple-600 hover:text-purple-500 transition-colors">
                        Kembali ke halaman login
                    </a>
                </p>
            </div>

            <!-- Info Text -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-700">
                <div class="flex items-start gap-3">
                    <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                    <div>
                        <p class="font-medium">Lupa password?</p>
                        <p class="mt-1">Masukkan email Anda dan kami akan mengirimkan link reset password untuk membuat
                            password baru.</p>
                    </div>
                </div>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}"
                class="mt-6 space-y-6 bg-white p-8 rounded-2xl shadow-sm card-hover">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}"
                            class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                            placeholder="masukkan email anda">
                    </div>
                    @error('email')
                        <p class="text-red-600 text-sm mt-2 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-white bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-300 font-medium">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-paper-plane text-purple-300 group-hover:text-purple-200"></i>
                    </span>
                    Kirim Link Reset Password
                </button>
            </form>

            {{-- <!-- Additional Help -->
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Butuh bantuan?
                    <a href="#" class="font-medium text-purple-600 hover:text-purple-500 transition-colors">
                        Hubungi support
                    </a>
                </p>
            </div> --}}
        </div>
    </div>

    <style>
        .font-display {
            font-family: 'Playfair Display', serif;
        }

        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-hover {
            transition: all .3s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</x-guest-layout>