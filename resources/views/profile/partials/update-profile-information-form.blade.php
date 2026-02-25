<section>
    {{-- 
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>
    --}}

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="foto_profil" :value="__('Foto Profil')" class="dark:text-gray-300" />
            
            <div class="mt-2 flex flex-col gap-4">
                <input type="file" name="foto_profil" class="block w-full text-sm text-gray-500 dark:text-gray-400
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-primary/10 file:text-primary
                    hover:file:bg-primary/20
                    dark:file:bg-gray-700 dark:file:text-gray-300
                ">
                <p class="text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG. Maksimal 2MB.</p>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('foto_profil')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="dark:text-gray-300" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white" :value="old('name', $user->nama_lengkap)" required autofocus autocomplete="name" placeholder="Nama lengkap Anda" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="username" :value="__('Username')" class="dark:text-gray-300" />
            <x-text-input id="username" name="username" type="text" class="mt-1 block w-full form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white" :value="old('username', $user->username)" required autocomplete="username" placeholder="Username unik" />
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="dark:text-gray-300" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white" :value="old('email', $user->email)" required autocomplete="email" placeholder="Alamat email aktif" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                {{--
                <div class="mt-2">
                    <p class="text-sm text-gray-800 dark:text-gray-300">
                        {{ __('Alamat email Anda belum diverifikasi.') }}

                        <button form="send-verification" class="underline text-sm text-primary hover:text-primary-dark rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('Link verifikasi baru telah dikirim ke alamat email Anda.') }}
                        </p>
                    @endif
                </div>
                --}}
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 dark:text-green-400 font-medium"
                >{{ __('Profil berhasil diperbarui.') }}</p>
            @endif
        </div>
    </form>
</section>
