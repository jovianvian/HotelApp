<section x-data="{ 
    showOtpModal: {{ session('otp_sent') || $errors->has('otp') ? 'true' : 'false' }},
    showPasswordModal: {{ session('otp_verified') || $errors->has('password') ? 'true' : 'false' }} 
}">
    <div class="space-y-6">
        <header>
            <h2 class="text-lg font-medium text-gray-900 dark:text-white">
                {{ __('Update Password') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Untuk keamanan, Anda harus memverifikasi identitas Anda melalui OTP yang dikirim ke email sebelum mengubah password.') }}
            </p>
        </header>

        <form method="post" action="{{ route('profile.password.request') }}">
            @csrf
            <x-primary-button>{{ __('Kirim Kode OTP & Ubah Password') }}</x-primary-button>
        </form>

        @if (session('status') === 'password-updated')
            <p class="text-sm text-green-600 dark:text-green-400 font-medium mt-2">
                {{ __('Password berhasil diperbarui.') }}
            </p>
        @endif
    </div>

    <!-- OTP Verification Modal -->
    <div x-show="showOtpModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto" style="display: none;" x-transition.opacity>
        <div @click.outside="showOtpModal = false" class="w-full max-w-lg card p-0 mx-4 bg-white dark:bg-boxdark rounded-lg shadow-xl">
            <div class="card-header border-b border-[#E4E7EC] px-6 py-4 dark:border-strokedark flex items-center justify-between">
                <h3 class="text-lg font-bold text-black dark:text-white">Verifikasi OTP</h3>
                <button @click="showOtpModal = false" class="text-body hover:text-primary dark:text-bodydark">
                    <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 15.3536C15.5488 15.1583 15.5488 14.8417 15.3536 14.6464L10.7071 10Z" fill=""/>
                    </svg>
                </button>
            </div>
            
            <div class="p-6">
                <form method="post" action="{{ route('profile.password.check') }}">
                    @csrf
                    
                    <p class="mb-6 text-sm text-gray-600 dark:text-gray-400">
                        {{ session('status') ?? __('Masukkan kode OTP yang telah dikirim ke email Anda.') }}
                    </p>

                    <div class="form-group mb-6">
                        <label class="form-label block mb-2 text-sm font-medium text-black dark:text-white">{{ __('Kode OTP') }} <span class="text-red-500">*</span></label>
                        <input
                            id="otp"
                            name="otp"
                            type="text"
                            class="form-input w-full rounded-lg border-[1.5px] border-stroke bg-transparent px-5 py-3 font-medium text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                            placeholder="{{ __('Masukkan 6 digit OTP') }}"
                            required
                        />
                        <x-input-error :messages="$errors->get('otp')" class="mt-2" />
                    </div>

                    <button class="btn-primary w-full justify-center rounded-lg bg-primary p-3 font-medium text-gray hover:bg-opacity-90">
                        {{ __('Verifikasi') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div x-show="showPasswordModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto" style="display: none;" x-transition.opacity>
        <div @click.outside="showPasswordModal = false" class="w-full max-w-lg card p-0 mx-4 bg-white dark:bg-boxdark rounded-lg shadow-xl">
            <div class="card-header border-b border-[#E4E7EC] px-6 py-4 dark:border-strokedark flex items-center justify-between">
                <h3 class="text-lg font-bold text-black dark:text-white">Ubah Password</h3>
                <button @click="showPasswordModal = false" class="text-body hover:text-primary dark:text-bodydark">
                    <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 15.3536C15.5488 15.1583 15.5488 14.8417 15.3536 14.6464L10.7071 10Z" fill=""/>
                    </svg>
                </button>
            </div>

            <div class="p-6">
                <form method="post" action="{{ route('profile.password.update_final') }}">
                    @csrf
                    @method('PUT')
                    
                    <p class="mb-6 text-sm text-green-600 dark:text-green-400">
                        {{ __('Verifikasi berhasil. Silakan masukkan password baru Anda.') }}
                    </p>

                    <div class="form-group mb-6">
                        <label class="form-label block mb-2 text-sm font-medium text-black dark:text-white">{{ __('Password Baru') }} <span class="text-red-500">*</span></label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-input w-full rounded-lg border-[1.5px] border-stroke bg-transparent px-5 py-3 font-medium text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                            placeholder="{{ __('Password Baru') }}"
                            required
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="form-group mb-6">
                        <label class="form-label block mb-2 text-sm font-medium text-black dark:text-white">{{ __('Konfirmasi Password') }} <span class="text-red-500">*</span></label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            class="form-input w-full rounded-lg border-[1.5px] border-stroke bg-transparent px-5 py-3 font-medium text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                            placeholder="{{ __('Ulangi Password Baru') }}"
                            required
                        />
                    </div>

                    <button class="btn-primary w-full justify-center rounded-lg bg-primary p-3 font-medium text-gray hover:bg-opacity-90">
                        {{ __('Simpan Password') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
