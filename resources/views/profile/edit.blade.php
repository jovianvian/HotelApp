<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Profile Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri: Informasi Profil & Avatar -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="card bg-white dark:bg-boxdark shadow rounded-lg p-6 border-l-4 border-primary">
                        <div class="flex flex-col items-center pb-6 border-b border-gray-200 dark:border-gray-700">
                            @if($user->foto_profil)
                                <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Avatar" class="h-32 w-32 rounded-full object-cover border-4 border-white dark:border-boxdark shadow-lg">
                            @else
                                <div class="h-32 w-32 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-4xl border-4 border-white dark:border-boxdark shadow-lg">
                                    {{ substr($user->nama_lengkap, 0, 1) }}
                                </div>
                            @endif
                            <h3 class="mt-4 text-xl font-bold text-black dark:text-white">{{ $user->nama_lengkap }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->role->nama_level ?? 'User' }}</p>
                        </div>
                        <div class="pt-6">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Keamanan & Hapus Akun -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Update Password -->
                    <div class="card bg-white dark:bg-boxdark shadow rounded-lg p-6 border-t-4 border-warning">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-warning/10 rounded-lg text-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-black dark:text-white">{{ __('Update Password') }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Pastikan akun Anda aman dengan password yang kuat.') }}</p>
                            </div>
                        </div>
                        @include('profile.partials.update-password-form')
                    </div>

                    <!-- Delete Account -->
                    <div class="card bg-white dark:bg-boxdark shadow rounded-lg p-6 border-t-4 border-danger">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-danger/10 rounded-lg text-danger">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-black dark:text-white">{{ __('Hapus Akun') }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Tindakan ini tidak dapat dibatalkan.') }}</p>
                            </div>
                        </div>
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
