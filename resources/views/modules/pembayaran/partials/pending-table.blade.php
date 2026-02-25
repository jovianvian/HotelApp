<div class="overflow-x-auto">
    <table class="w-full table-auto">
        <thead>
            <tr class="bg-gray-2 text-left dark:bg-meta-4">
                <th class="min-w-[150px] py-4 px-4 font-medium text-black dark:text-white xl:pl-11">Booking Code</th>
                <th class="min-w-[150px] py-4 px-4 font-medium text-black dark:text-white">Guest</th>
                <th class="min-w-[120px] py-4 px-4 font-medium text-black dark:text-white">Amount</th>
                <th class="py-4 px-4 font-medium text-black dark:text-white">Status</th>
                <th class="py-4 px-4 font-medium text-black dark:text-white">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td class="border-b border-[#eee] py-5 px-4 pl-9 dark:border-strokedark xl:pl-11">
                    <h5 class="font-medium text-black dark:text-white">{{ $payment->kode_booking }}</h5>
                </td>
                <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">
                    <p class="text-black dark:text-white">{{ $payment->user->nama_lengkap }}</p>
                </td>
                <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">
                    <p class="text-black dark:text-white">Rp {{ number_format($payment->total_harga, 0, ',', '.') }}</p>
                </td>
                <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">
                    <span class="inline-flex rounded-full bg-warning bg-opacity-10 py-1 px-3 text-sm font-medium text-warning">
                        {{ $payment->status_bayar }}
                    </span>
                </td>
                <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">
                    <a href="{{ route('reservasi.show', $payment->id) }}" class="text-primary hover:underline">
                        Process
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-5 px-4 text-center text-gray-500">No pending payments.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>