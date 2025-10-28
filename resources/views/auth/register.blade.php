<x-guest-layout>
    <div class="flex items-center justify-center bg-gradient-to-br from-purple-50 to-blue-50 py-4 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl w-full space-y-4"> <!-- Changed to max-w-2xl for wider form -->
            <!-- Header -->
            <div class="text-center space-y-4">
                <div class="flex items-center justify-center space-x-3">
                    <img src="/storage/img/logo.png" class="w-28" alt="LYBROSYS">
                </div>
                <div class="space-y-2">
                    <h2 class="text-2xl font-bold text-gray-900">Create account</h2>
                    <p class="text-gray-600">with LybroSys we can manage library</p>
                </div>
            </div>

            <!-- Register Form -->
            <div class=" bg-white rounded-2xl border border-gray-200 shadow-sm p-8 space-y-6">
                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <!-- Row 1: Name and Email -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <!-- Name -->
                        <div class="space-y-2">
                            <x-input-label for="name" :value="__('Full Name')" class="text-sm font-medium text-gray-900" />
                            <x-text-input 
                                id="name" 
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" 
                                type="text" 
                                name="name" 
                                :value="old('name')" 
                                required 
                                autofocus 
                                autocomplete="name"
                                placeholder="Enter your full name"
                            />
                            <x-input-error :messages="$errors->get('name')" class="text-red-600 text-sm mt-1" />
                        </div>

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
                                autocomplete="username"
                                placeholder="Enter your email"
                            />
                            <x-input-error :messages="$errors->get('email')" class="text-red-600 text-sm mt-1" />
                        </div>
                    </div>

                    <!-- Row 2: Password and Confirm Password -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <!-- Password -->
                        <div class="space-y-2">
                            <x-input-label for="password" :value="__('Password')" class="text-sm font-medium text-gray-900" />
                            <x-text-input 
                                id="password" 
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                                type="password"
                                name="password"
                                required 
                                autocomplete="new-password"
                                placeholder="Create a password"
                            />
                            <x-input-error :messages="$errors->get('password')" class="text-red-600 text-sm mt-1" />
                        </div>

                        <!-- Confirm Password -->
                        <div class="space-y-2">
                            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-medium text-gray-900" />
                            <x-text-input 
                                id="password_confirmation" 
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                                type="password"
                                name="password_confirmation" 
                                required 
                                autocomplete="new-password"
                                placeholder="Confirm your password"
                            />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="text-red-600 text-sm mt-1" />
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="space-y-3">
                        <label class="text-sm font-medium text-gray-900">{{ __('Role') }}</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <!-- Student Option -->
                            <label class="cursor-pointer">
                                <input type="radio" name="role" value="siswa" class="peer hidden"
                                    {{ old('role', 'siswa') == 'siswa' ? 'checked' : '' }}>
                                <div class="border border-gray-300 rounded-xl p-4 peer-checked:border-purple-500 peer-checked:bg-purple-50 hover:border-gray-400 transition-all duration-200">
                                    <div class="flex items-center gap-3">
                                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-purple-500 peer-checked:bg-purple-500 flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white hidden peer-checked:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-900 block">Student</span>
                                            <span class="text-gray-500 text-xs">Borrow books</span>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <!-- Admin Option -->
                            <label class="cursor-pointer">
                                <input type="radio" name="role" value="admin" class="peer hidden"
                                    {{ old('role') == 'admin' ? 'checked' : '' }}>
                                <div class="border border-gray-300 rounded-xl p-4 peer-checked:border-purple-500 peer-checked:bg-purple-50 hover:border-gray-400 transition-all duration-200">
                                    <div class="flex items-center gap-3">
                                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-purple-500 peer-checked:bg-purple-500 flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white hidden peer-checked:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-900 block">Admin</span>
                                            <span class="text-gray-500 text-xs">Manage library</span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('role')" class="text-red-600 text-sm mt-1" />
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-medium rounded-xl hover:shadow-lg hover:shadow-purple-500/25 transition-all duration-300 transform hover:-translate-y-0.5">
                        {{ __('Create Account') }}
                    </button>
                </form>

                <!-- Login Link -->
                <div class="text-center pt-4 border-t border-gray-100">
                    <p class="text-gray-600 text-sm">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-700 font-medium transition-colors">
                            {{ __('Sign in') }}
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