<x-mail::message>
# Verifikasi Email Anda

Halo, terima kasih telah mendaftar di **HotelApp**.

Silakan klik tombol di bawah ini untuk memverifikasi alamat email Anda dan mengaktifkan akun.

<x-mail::button :url="$link" color="primary">
Verifikasi Email
</x-mail::button>

Tautan ini akan kadaluwarsa dalam waktu 15 menit. Jika Anda tidak mendaftar di HotelApp, abaikan email ini.

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
