<x-guest-layout>

    <div class="fixed inset-0 w-full h-full">
        
        {{-- Background --}}
        <div 
            class="absolute inset-0 bg-cover bg-center" 
            style="background-image: url('{{ asset('images/bg_telkom.png') }}');"
        >
            <div class="absolute inset-0 bg-black/40"></div>
        </div>

        {{-- Content --}}
        <div class="relative z-10 flex flex-col items-center justify-center min-h-screen px-4">
            
            {{-- Title --}}
            <h1 class="text-white text-2xl md:text-4xl font-bold mb-8 drop-shadow-lg text-center">
                Selamat Datang di SmartKontrak
            </h1>

            {{-- Card --}}
            <div class="w-full max-w-[500px] bg-white rounded-3xl shadow-2xl p-8 md:p-10">
                
                <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">
                    Login
                </h2>

                <p class="text-xs text-center text-gray-500 mb-8 uppercase tracking-tight">
                    Masukkan kredensial Anda untuk mengakses akun anda
                </p>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Email
                        </label>

                        <input 
                            type="email" 
                            name="email" 
                            required 
                            autofocus
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                                   focus:ring-2 focus:ring-red-500 focus:border-red-500 
                                   outline-none transition"
                            placeholder="Masukkan email anda"
                        >

                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="block text-sm font-medium text-gray-700">
                                Password
                            </label>

                            <!-- <a href="{{ route('password.request') }}" 
                               class="text-[10px] text-blue-600 hover:underline">
                                lupa password?
                            </a> -->
                        </div>

                        <div class="relative">
                            <input 
                                id="password"
                                type="password" 
                                name="password" 
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                                       focus:ring-2 focus:ring-red-500 focus:border-red-500 
                                       outline-none transition pr-10"
                                placeholder="Masukkan password"
                            >

                            {{-- Eye Button --}}
                            <button 
    type="button"
    onclick="togglePassword()"
    class="absolute inset-y-0 right-0 flex items-center px-3 
           text-gray-700 hover:text-black focus:outline-none"
>
    👁
</button>

                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    {{-- Terms --}}
                    <div class="flex items-center gap-2">
                        <!-- <input 
                            type="checkbox" 
                            id="terms"
                            class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                        > -->

                        <!-- <label for="terms" class="text-[11px] text-gray-600">
                            Saya setuju dengan syarat dan ketentuan
                        </label> -->
                    </div>

                    {{-- Login Button --}}
                    <button 
                        type="submit" 
                        class="w-full bg-[#b91c1c] hover:bg-red-800 text-white 
                               font-bold py-2.5 rounded-full transition duration-300 shadow-md"
                    >
                        Login
                    </button>

                </form>
            </div>
        </div>
    </div>

    {{-- Toggle Password Script --}}
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        }
    </script>

</x-guest-layout>
