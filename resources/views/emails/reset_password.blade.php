<x-mail::message>
# Permintaan Akses Ulang Sistem!

Halo, Anda menerima email ini karena kami menerima permintaan perubahan kata sandi untuk akun HotelApp Anda.

Supaya tidak terjadi perubahan kata sandi sembarangan oleh pihak yang tidak bertanggung jawab, silakan klik tombol verifikasi di bawah ini untuk melanjutkan tahap penggantian kata sandi:

<x-mail::button :url="$link" color="primary">
Atur Ulang Kata Sandi
</x-mail::button>

Tautan keamanan ini hanya berlaku selama **60 menit**.

Jika Anda merasa tidak pernak klik tombol Lupa Kata Sandi di HotelApp, abaikan saja email ini maka akun Anda tetap aman.

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
