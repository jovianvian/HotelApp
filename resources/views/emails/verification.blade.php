<x-mail::message>
# Verifikasi Akun Anda

Halo, terima kasih telah mendaftar di **HotelApp**.

Berikut adalah kode OTP untuk memverifikasi akun Anda:

<x-mail::panel>
# {{ $otp }}
</x-mail::panel>

Kode ini akan kadaluwarsa dalam 15 menit. Jangan berikan kode ini kepada siapapun.

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
