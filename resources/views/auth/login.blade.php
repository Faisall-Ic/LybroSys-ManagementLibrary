<x-guest-layout>
    <div class="max-w-4xl flex items-center justify-center bg-gradient-to-br from-purple-50 to-blue-50 py-4 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl w-full space-y-4">
            <!-- Header -->
            <div class="text-center space-y-4">
                <div class="flex items-center justify-center space-x-3">
                    <img src="/storage/img/logo.png" class="w-28" alt="">
                    
                </div>
                <div class="space-y-2">
                    <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
                    <p class="text-gray-600">Sign in to your library account</p>
                </div>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm shadow-sm" :status="session('status')" />

            <!-- Login Form -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8 space-y-6">
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-2">
                        <x-input-label for="email" :value="__('Email Address')" class="text-sm font-medium text-gray-900" />
                        <x-text-input 
                            id="email" 
                            class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" 
                            type="email" 
                            name="email" 
                            :value="old('email')" 
                            required 
                            autofocus 
                            autocomplete="username"
                            placeholder="Enter your email"
                        />
                        <x-input-error :messages="$errors->get('email')" class="text-red-600 text-sm mt-1" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-2">
                        <x-input-label for="password" :value="__('Password')" class="text-sm font-medium text-gray-900" />
                        <x-text-input 
                            id="password" 
                            class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                            type="password"
                            name="password"
                            required 
                            autocomplete="current-password"
                            placeholder="Enter your password"
                        />
                        <x-input-error :messages="$errors->get('password')" class="text-red-600 text-sm mt-1" />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input 
                                id="remember_me" 
                                type="checkbox" 
                                class="w-4 h-4 border-gray-300 rounded focus:ring-purple-500 text-purple-600 cursor-pointer" 
                                name="remember"
                            >
                            <label for="remember_me" class="ms-2 text-sm text-gray-600 cursor-pointer">
                                {{ __('Remember me') }}
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <a class="text-sm text-purple-600 hover:text-purple-700 font-medium transition-colors" href="{{ route('password.request') }}">
                                {{ __('Forgot password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-medium rounded-xl hover:shadow-lg hover:shadow-purple-500/25 transition-all duration-300 transform hover:-translate-y-0.5">
                        {{ __('Sign In') }}
                    </button>
                </form>

                <!-- Register Link -->
                <div class="text-center pt-4 border-t border-gray-100">
                    <p class="text-gray-600 text-sm">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-purple-600 hover:text-purple-700 font-medium transition-colors">
                            {{ __('Create account') }}
                        </a>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center">
                <p class="text-gray-500 text-sm">
                    &copy; {{ date('Y') }} LYBROSYS. Library Management System
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>