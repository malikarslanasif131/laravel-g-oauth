<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-cyan-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 shadow-lg">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-bold text-gray-900 dark:text-white">Create account</h2>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Join us today</p>
            </div>

            <!-- Register Form -->
            <div class="bg-white dark:bg-gray-800 py-8 px-6 shadow-xl rounded-xl border border-gray-200 dark:border-gray-700">
                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div class="group">
                        <x-input-label for="name" :value="__('Name')" class="text-gray-700 dark:text-gray-300 font-medium" />
                        <div class="mt-1 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <x-text-input id="name" 
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-lg
                                               bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400
                                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                               transition duration-200 ease-in-out shadow-sm hover:shadow-md" 
                                        type="text" 
                                        name="name" 
                                        :value="old('name')" 
                                        placeholder="Enter your full name"
                                        required autofocus autocomplete="name" />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email Address -->
                    <div class="group">
                        <x-input-label for="email" :value="__('Email')" class="text-gray-700 dark:text-gray-300 font-medium" />
                        <div class="mt-1 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <x-text-input id="email" 
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-lg
                                               bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400
                                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                               transition duration-200 ease-in-out shadow-sm hover:shadow-md" 
                                        type="email" 
                                        name="email" 
                                        :value="old('email')" 
                                        placeholder="Enter your email"
                                        required autocomplete="username" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="group">
                        <x-input-label for="password" :value="__('Password')" class="text-gray-700 dark:text-gray-300 font-medium" />
                        <div class="mt-1 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <x-text-input id="password" 
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-lg
                                               bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400
                                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                               transition duration-200 ease-in-out shadow-sm hover:shadow-md"
                                        type="password"
                                        name="password"
                                        placeholder="Create a password"
                                        required autocomplete="new-password" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="group">
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-700 dark:text-gray-300 font-medium" />
                        <div class="mt-1 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <x-text-input id="password_confirmation" 
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-lg
                                               bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400
                                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                               transition duration-200 ease-in-out shadow-sm hover:shadow-md"
                                        type="password"
                                        name="password_confirmation"
                                        placeholder="Confirm your password"
                                        required autocomplete="new-password" />
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Register Button -->
                    <div>
                        <x-primary-button class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg
                                                 text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-purple-600
                                                 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 
                                                 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 
                                                 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl">
                            <span>{{ __('Create Account') }}</span>
                            <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </x-primary-button>
                    </div>
                </form>

                <!-- Divider -->
                <div class="mt-8">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400 font-medium">
                                Or sign up with
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Social Login Buttons -->
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <!-- Google -->
                    <a href="{{ route('google.login') }}" 
                       class="group relative w-full inline-flex justify-center items-center px-4 py-3 border border-gray-300 dark:border-gray-600 
                              rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 
                              hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 
                              focus:ring-indigo-500 transition duration-200 transform hover:scale-[1.02] active:scale-[0.98]
                              shadow-sm hover:shadow-md">
                        <svg class="w-5 h-5 text-red-500 group-hover:scale-110 transition-transform duration-200" viewBox="0 0 48 48">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.2 3.6l6.85-6.85C36.95 2.4 30.88 0 24 0 14.62 0 6.4 5.38 2.6 13.15l7.98 6.19C12.44 13.6 17.73 9.5 24 9.5z"/>
                            <path fill="#34A853" d="M46.5 24.5c0-1.6-.14-3.15-.41-4.65H24v9.03h12.65c-.55 3-2.2 5.52-4.68 7.2l7.27 5.66C43.3 37.33 46.5 31.43 46.5 24.5z"/>
                            <path fill="#4A90E2" d="M9.19 28.76a14.49 14.49 0 0 1-.76-4.26c0-1.48.27-2.89.76-4.26l-7.98-6.19C.78 17.34 0 20.55 0 24c0 3.45.78 6.66 2.17 9.95l7.02-5.19z"/>
                            <path fill="#FBBC05" d="M24 48c6.48 0 11.9-2.13 15.87-5.79l-7.27-5.66c-2.02 1.36-4.55 2.15-7.32 2.15-6.27 0-11.56-4.1-13.42-9.84l-7.02 5.19C6.4 42.62 14.62 48 24 48z"/>
                        </svg>
                        <span class="ml-2 text-sm">Google</span>
                    </a>

                    <!-- GitHub -->
                    <a href="{{ route('github.login') }}" 
                       class="group relative w-full inline-flex justify-center items-center px-4 py-3 border border-gray-300 dark:border-gray-600 
                              rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 
                              hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 
                              focus:ring-indigo-500 transition duration-200 transform hover:scale-[1.02] active:scale-[0.98]
                              shadow-sm hover:shadow-md">
                        <svg class="w-5 h-5 text-gray-900 dark:text-white group-hover:scale-110 transition-transform duration-200" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.44 9.8 8.2 11.39.6.1.82-.26.82-.57v-2.02c-3.34.73-4.04-1.42-4.04-1.42-.55-1.4-1.35-1.77-1.35-1.77-1.1-.75.08-.74.08-.74 1.22.08 1.86 1.26 1.86 1.26 1.08 1.85 2.84 1.32 3.54 1.01.11-.78.42-1.32.76-1.62-2.66-.3-5.46-1.33-5.46-5.9 0-1.3.46-2.37 1.24-3.2-.13-.3-.54-1.52.12-3.17 0 0 1.01-.32 3.3 1.22a11.44 11.44 0 0 1 3-.4c1.02.01 2.04.14 3 .4 2.3-1.54 3.3-1.22 3.3-1.22.66 1.65.25 2.87.12 3.17.78.83 1.24 1.9 1.24 3.2 0 4.58-2.8 5.6-5.47 5.9.43.37.81 1.1.81 2.22v3.29c0 .32.21.68.83.57C20.56 21.8 24 17.3 24 12c0-6.63-5.37-12-12-12z"/>
                        </svg>
                        <span class="ml-2 text-sm">GitHub</span>
                    </a>
                </div>

                <!-- Login Link -->
                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Already have an account?
                        <a href="{{ route('login') }}" 
                           class="font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 dark:hover:text-indigo-300 
                                  transition duration-200 hover:underline">
                            Sign in instead
                        </a>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center">
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    By creating an account, you agree to our 
                    <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:underline">Terms of Service</a>
                    and 
                    <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:underline">Privacy Policy</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>