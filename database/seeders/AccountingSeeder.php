<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Account;
use App\Models\Layanan;

class AccountingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Chart of Accounts (COA)
        $accounts = [
            // ASET
            ['kode_akun' => '1001', 'nama_akun' => 'Kas Tunai', 'tipe' => 'ASET'],
            ['kode_akun' => '1002', 'nama_akun' => 'Bank BCA', 'tipe' => 'ASET'],
            ['kode_akun' => '1003', 'nama_akun' => 'Piutang Tamu', 'tipe' => 'ASET'],
            
            // KEWAJIBAN
            ['kode_akun' => '2001', 'nama_akun' => 'Utang Vendor', 'tipe' => 'KEWAJIBAN'],
            ['kode_akun' => '2002', 'nama_akun' => 'Deposit Tamu', 'tipe' => 'KEWAJIBAN'],

            // EKUITAS
            ['kode_akun' => '3001', 'nama_akun' => 'Modal Awal', 'tipe' => 'EKUITAS'],
            ['kode_akun' => '3002', 'nama_akun' => 'Laba Ditahan', 'tipe' => 'EKUITAS'],

            // PENDAPATAN
            ['kode_akun' => '4001', 'nama_akun' => 'Pendapatan Kamar', 'tipe' => 'PENDAPATAN'],
            ['kode_akun' => '4002', 'nama_akun' => 'Pendapatan Laundry', 'tipe' => 'PENDAPATAN'],
            ['kode_akun' => '4003', 'nama_akun' => 'Pendapatan Room Service', 'tipe' => 'PENDAPATAN'],
            ['kode_akun' => '4004', 'nama_akun' => 'Pendapatan Lain-lain', 'tipe' => 'PENDAPATAN'],

            // BEBAN
            ['kode_akun' => '5001', 'nama_akun' => 'Beban Listrik & Air', 'tipe' => 'BEBAN'],
            ['kode_akun' => '5002', 'nama_akun' => 'Beban Gaji', 'tipe' => 'BEBAN'],
            ['kode_akun' => '5003', 'nama_akun' => 'Beban Perlengkapan', 'tipe' => 'BEBAN'],
            ['kode_akun' => '5004', 'nama_akun' => 'Beban Pemeliharaan', 'tipe' => 'BEBAN'],
        ];

        foreach ($accounts as $acc) {
            Account::firstOrCreate(['kode_akun' => $acc['kode_akun']], $acc);
        }

        // 2. Master Layanan
        $layanan = [
            ['nama_layanan' => 'Laundry (Per Kg)', 'harga' => 15000],
            ['nama_layanan' => 'Extra Bed', 'harga' => 150000],
            ['nama_layanan' => 'Breakfast (Per Pax)', 'harga' => 50000],
            ['nama_layanan' => 'Airport Pickup', 'harga' => 100000],
            ['nama_layanan' => 'Room Service (Base Fee)', 'harga' => 25000],
        ];

        foreach ($layanan as $srv) {
            Layanan::firstOrCreate(['nama_layanan' => $srv['nama_layanan']], $srv);
        }
    }
}
