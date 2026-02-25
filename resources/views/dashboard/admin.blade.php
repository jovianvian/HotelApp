<x-app-layout>
    <div class="dashboard-stats-grid">
        
        <!-- Card Item: Total Pendapatan -->
        <div class="stat-card">
            <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary dark:fill-white" width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM12.88 15.88L17.12 11.64L15.71 10.23L12 13.94L9.71 11.65L8.29 13.06L12 16.77L12.88 15.88ZM11 7H13V9H11V7Z" fill=""/>
                </svg>
            </div>

            <div class="mt-4 flex items-end justify-between">
                <div>
                    <h4 class="text-title-md font-bold text-black dark:text-white">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h4>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Pendapatan</span>
                </div>

                <span class="flex items-center gap-1 text-sm font-medium text-meta-3">
                    0.43%
                    <svg class="fill-meta-3" width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.35716 2.47737L0.908974 5.82987L5.0443e-07 4.94612L5 0.0848689L10 4.94612L9.09103 5.82987L5.64284 2.47737L5.64284 10.0849L4.35716 10.0849L4.35716 2.47737Z" fill=""/>
                    </svg>
                </span>
            </div>
        </div>

        <!-- Card Item: Total Reservasi -->
        <div class="stat-card">
            <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary dark:fill-white" width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.21875 10.125C5.43125 10.125 3.9875 11.5688 3.9875 13.3563C3.9875 15.1437 5.43125 16.5875 7.21875 16.5875C9.00625 16.5875 10.45 15.1437 10.45 13.3563C10.45 11.5688 9.00625 10.125 7.21875 10.125ZM7.21875 15.2125C6.1875 15.2125 5.3625 14.3875 5.3625 13.3563C5.3625 12.325 6.1875 11.5 7.21875 11.5C8.25 11.5 9.075 12.325 9.075 13.3563C9.075 14.3875 8.25 15.2125 7.21875 15.2125Z" fill=""/>
                    <path d="M14.7812 10.125C12.9937 10.125 11.55 11.5688 11.55 13.3563C11.55 15.1437 12.9937 16.5875 14.7812 16.5875C16.5687 16.5875 18.0125 15.1437 18.0125 13.3563C18.0125 11.5688 16.5687 10.125 14.7812 10.125ZM14.7812 15.2125C13.75 15.2125 12.925 14.3875 12.925 13.3563C12.925 12.325 13.75 11.5 14.7812 11.5C15.8125 11.5 16.6375 12.325 16.6375 13.3563C16.6375 14.3875 15.8125 15.2125 14.7812 15.2125Z" fill=""/>
                </svg>
            </div>

            <div class="mt-4 flex items-end justify-between">
                <div>
                    <h4 class="text-title-md font-bold text-black dark:text-white">
                        {{ $totalReservasi }}
                    </h4>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Reservasi</span>
                </div>

                <span class="flex items-center gap-1 text-sm font-medium text-meta-3">
                    4.35%
                    <svg class="fill-meta-3" width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.35716 2.47737L0.908974 5.82987L5.0443e-07 4.94612L5 0.0848689L10 4.94612L9.09103 5.82987L5.64284 2.47737L5.64284 10.0849L4.35716 10.0849L4.35716 2.47737Z" fill=""/>
                    </svg>
                </span>
            </div>
        </div>

        <!-- Card Item: Occupancy Rate -->
        <div class="stat-card">
            <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary dark:fill-white" width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V5H19V19ZM7 10H9V17H7V10ZM11 7H13V17H11V7ZM15 13H17V17H15V13Z" fill=""/>
                </svg>
            </div>

            <div class="mt-4 flex items-end justify-between">
                <div>
                    <h4 class="text-title-md font-bold text-black dark:text-white">
                        {{ $occupancyRate }}%
                    </h4>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Okupansi Kamar</span>
                </div>

                <span class="flex items-center gap-1 text-sm font-medium text-meta-3">
                    2.59%
                    <svg class="fill-meta-3" width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.35716 2.47737L0.908974 5.82987L5.0443e-07 4.94612L5 0.0848689L10 4.94612L9.09103 5.82987L5.64284 2.47737L5.64284 10.0849L4.35716 10.0849L4.35716 2.47737Z" fill=""/>
                    </svg>
                </span>
            </div>
        </div>

        <!-- Card Item: Total User -->
        <div class="stat-card">
            <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary dark:fill-white" width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 11C17.66 11 18.99 9.66 18.99 8C18.99 6.34 17.66 5 16 5C14.34 5 13 6.34 13 8C13 9.66 14.34 11 16 11ZM8 11C9.66 11 11 9.66 11 8C11 6.34 9.66 5 8 5C6.34 5 5 6.34 5 8C5 9.66 6.34 11 8 11ZM8 13C5.33 13 0 14.34 0 17V19H16V17C16 14.34 10.67 13 8 13ZM16 13C15.71 13 15.38 13.02 15.03 13.05C16.19 13.89 17 15.02 17 16.37V19H22V17C22 14.34 18 13 16 13Z" fill=""/>
                </svg>
            </div>

            <div class="mt-4 flex items-end justify-between">
                <div>
                    <h4 class="text-title-md font-bold text-black dark:text-white">
                        {{ $totalUser }}
                    </h4>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Pengguna</span>
                </div>

                <span class="flex items-center gap-1 text-sm font-medium text-meta-5">
                    0.95%
                    <svg class="fill-meta-5" width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.64284 8.52263L9.09103 5.17013L10 6.05388L5 10.9151L-8.98012e-07 6.05388L0.908973 5.17013L4.35716 8.52263V0.915134L5.64284 0.915134V8.52263Z" fill=""/>
                    </svg>
                </span>
            </div>
        </div>
    </div>

    <div class="mt-4 md:mt-6 2xl:mt-7.5" x-data="{ chartView: 'line' }">
        <div class="col-span-12 rounded-sm border border-stroke bg-white px-5 pt-7.5 pb-5 shadow-default dark:border-strokedark dark:bg-boxdark sm:px-7.5">
            
            <!-- Chart Header & Toggle -->
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                <!-- Header Title / Legend (Dynamic) -->
                <div class="flex flex-wrap gap-3 sm:gap-5" x-show="chartView === 'line' || chartView === 'bar'">
                    <div class="flex min-w-47.5">
                        <span class="mt-1 mr-2 flex h-4 w-full max-w-4 items-center justify-center rounded-full border border-primary">
                            <span class="block h-2.5 w-full max-w-2.5 rounded-full bg-primary"></span>
                        </span>
                        <div class="w-full">
                            <p class="font-semibold text-primary">Total Pendapatan</p>
                            <p class="text-sm font-medium">{{ \Carbon\Carbon::now()->subMonths(11)->format('d.m.Y') }} - {{ \Carbon\Carbon::now()->format('d.m.Y') }}</p>
                        </div>
                    </div>
                    <div class="flex min-w-47.5">
                        <span class="mt-1 mr-2 flex h-4 w-full max-w-4 items-center justify-center rounded-full border border-secondary">
                            <span class="block h-2.5 w-full max-w-2.5 rounded-full bg-secondary"></span>
                        </span>
                        <div class="w-full">
                            <p class="font-semibold text-secondary">Total Penjualan</p>
                            <p class="text-sm font-medium">{{ \Carbon\Carbon::now()->subMonths(11)->format('d.m.Y') }} - {{ \Carbon\Carbon::now()->format('d.m.Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3" x-show="chartView === 'donut'">
                    <h4 class="text-xl font-bold text-black dark:text-white">
                        Tipe Kamar Terpopuler
                    </h4>
                </div>

                <!-- Toggle Buttons -->
                <div class="flex justify-end ml-auto">
                    <div class="inline-flex items-center rounded-md bg-whiter p-1.5 dark:bg-meta-4">
                        <button 
                            @click="chartView = 'line'; setTimeout(() => { window.dispatchEvent(new Event('resize')); }, 50)"
                            :class="chartView === 'line' ? 'bg-white shadow-card dark:bg-boxdark dark:text-white' : 'hover:bg-white hover:shadow-card dark:hover:bg-boxdark'"
                            class="rounded py-1 px-3 text-xs font-medium text-black transition-all dark:text-white">
                            Line
                        </button>
                        <button 
                            @click="chartView = 'bar'; setTimeout(() => { window.dispatchEvent(new Event('resize')); }, 50)"
                            :class="chartView === 'bar' ? 'bg-white shadow-card dark:bg-boxdark dark:text-white' : 'hover:bg-white hover:shadow-card dark:hover:bg-boxdark'"
                            class="rounded py-1 px-3 text-xs font-medium text-black transition-all dark:text-white">
                            Bar
                        </button>
                        <button 
                            @click="chartView = 'donut'; setTimeout(() => { window.dispatchEvent(new Event('resize')); }, 50)"
                            :class="chartView === 'donut' ? 'bg-white shadow-card dark:bg-boxdark dark:text-white' : 'hover:bg-white hover:shadow-card dark:hover:bg-boxdark'"
                            class="rounded py-1 px-3 text-xs font-medium text-black transition-all dark:text-white">
                            Circle
                        </button>
                    </div>
                </div>
            </div>

            <!-- Charts Area -->
            <div>
                <div id="revenueChartLine" class="-ml-5" x-show="chartView === 'line'"></div>
                <div id="revenueChartBar" class="-ml-5" x-show="chartView === 'bar'"></div>
                
                <div x-show="chartView === 'donut'" class="w-full">
                    <div id="popularChartDonut" class="mx-auto flex justify-center"></div>
                    
                    <!-- Custom Legend for Donut -->
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-y-3 gap-x-10">
                        @foreach($chartRoomTypeLabels as $index => $label)
                        <div class="flex items-center">
                            <span class="mr-2 block h-3 w-3 rounded-full" style="background-color: {{ ['#465fff', '#7592ff', '#7cd4fd', '#0ba5ec'][$index % 4] }}"></span>
                            <p class="text-sm font-medium text-black dark:text-white">
                                <span>{{ $label }}</span>
                                <span class="ml-2 font-bold">{{ $chartRoomTypeData[$index] }}</span>
                            </p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reservations Table -->
    <div class="recent-orders-container mt-4 md:mt-6 2xl:mt-7.5">
        <div class="table-card">
            <div class="mb-6 flex items-center justify-between">
                <h4 class="text-xl font-bold text-black dark:text-white">Reservasi Terbaru</h4>
            </div>
            
            <div class="flex flex-col">
                <div class="grid grid-cols-3 rounded-sm bg-gray-2 dark:bg-meta-4 sm:grid-cols-5">
                    <div class="p-2.5 xl:p-5">
                        <h5 class="text-sm font-medium uppercase xsm:text-base text-black dark:text-white">Nama Tamu</h5>
                    </div>
                    <div class="p-2.5 text-center xl:p-5">
                        <h5 class="text-sm font-medium uppercase xsm:text-base text-black dark:text-white">Tipe Kamar</h5>
                    </div>
                    <div class="p-2.5 text-center xl:p-5">
                        <h5 class="text-sm font-medium uppercase xsm:text-base text-black dark:text-white">Total Harga</h5>
                    </div>
                    <div class="hidden p-2.5 text-center sm:block xl:p-5">
                        <h5 class="text-sm font-medium uppercase xsm:text-base text-black dark:text-white">Status</h5>
                    </div>
                    <div class="hidden p-2.5 text-center sm:block xl:p-5">
                        <h5 class="text-sm font-medium uppercase xsm:text-base text-black dark:text-white">Tanggal</h5>
                    </div>
                </div>

                @foreach($recentBookings as $booking)
                <div class="grid grid-cols-3 border-b border-stroke dark:border-strokedark sm:grid-cols-5">
                    <div class="flex items-center gap-3 p-2.5 xl:p-5">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-primary font-bold">
                                {{ substr($booking->user->nama_lengkap ?? 'U', 0, 1) }}
                            </div>
                        </div>
                        <p class="hidden text-black dark:text-white sm:block">{{ $booking->user->nama_lengkap ?? $booking->user->username }}</p>
                    </div>

                    <div class="flex items-center justify-center p-2.5 xl:p-5">
                        <p class="text-black dark:text-white">{{ $booking->reservasiKamars->first()->kamar->tipeKamar->nama_tipe ?? '-' }}</p>
                    </div>

                    <div class="flex items-center justify-center p-2.5 xl:p-5">
                        <p class="text-meta-3">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                    </div>

                    <div class="hidden items-center justify-center p-2.5 sm:flex xl:p-5">
                        <p class="inline-flex rounded-full bg-opacity-10 py-1 px-3 text-sm font-medium {{ $booking->status_reservasi == 'DISETUJUI' ? 'bg-success text-success' : ($booking->status_reservasi == 'PENDING' ? 'bg-warning text-warning' : 'bg-danger text-danger') }}">
                            {{ $booking->status_reservasi }}
                        </p>
                    </div>

                    <div class="hidden items-center justify-center p-2.5 sm:flex xl:p-5">
                        <p class="text-black dark:text-white">{{ $booking->tanggal_checkin }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Chart One (Revenue)
            var options1 = {
                series: [{
                    name: 'Total Pendapatan',
                    data: @json($chartRevenue)
                }, {
                    name: 'Total Penjualan',
                    data: @json($chartSales)
                }],
                legend: {
                    show: false,
                    position: 'top',
                    horizontalAlign: 'left',
                },
                colors: ['#465fff', '#80CAEE'],
                chart: {
                    fontFamily: 'Outfit, sans-serif',
                    height: 335,
                    type: 'area',
                    dropShadow: {
                        enabled: true,
                        color: '#623CEA14',
                        top: 10,
                        blur: 4,
                        left: 0,
                        opacity: 0.1,
                    },
                    toolbar: {
                        show: false,
                    },
                },
                responsive: [{
                    breakpoint: 1024,
                    options: {
                        chart: {
                            height: 300,
                        },
                    },
                }, {
                    breakpoint: 1366,
                    options: {
                        chart: {
                            height: 350,
                        },
                    },
                }],
                stroke: {
                    width: [2, 2],
                    curve: 'straight',
                },
                labels: {
                    show: false,
                    position: "top",
                },
                grid: {
                    xaxis: {
                        lines: {
                            show: true,
                        },
                    },
                    yaxis: {
                        lines: {
                            show: true,
                        },
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                markers: {
                    size: 4,
                    colors: '#fff',
                    strokeColors: ['#3056D3', '#80CAEE'],
                    strokeWidth: 3,
                    strokeOpacity: 0.9,
                    strokeDashArray: 0,
                    fillOpacity: 1,
                    discrete: [],
                    hover: {
                        size: undefined,
                        sizeOffset: 5,
                    },
                },
                xaxis: {
                    type: 'category',
                    categories: @json($chartMonths),
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                },
                yaxis: {
                    title: {
                        style: {
                            fontSize: '0px',
                        },
                    },
                    min: 0,
                },
            };

            var chart1 = new ApexCharts(document.querySelector("#revenueChartLine"), options1);
            chart1.render();

            // Chart Two (Bar Chart)
            var options2 = {
                series: [{
                    name: 'Total Pendapatan',
                    data: @json($chartRevenue)
                }, {
                    name: 'Total Penjualan',
                    data: @json($chartSales)
                }],
                colors: ['#465fff', '#80CAEE'],
                chart: {
                    type: 'bar',
                    height: 335,
                    fontFamily: 'Outfit, sans-serif',
                    toolbar: {
                        show: false,
                    },
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        borderRadius: 4
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: @json($chartMonths),
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                },
                legend: {
                    show: false,
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val
                        }
                    }
                }
            };

            var chart2 = new ApexCharts(document.querySelector("#revenueChartBar"), options2);
            chart2.render();

            // Chart Three (Donut)
            var options3 = {
                series: @json($chartRoomTypeData),
                chart: {
                    type: 'donut',
                    width: 380,
                },
                colors: ['#465fff', '#7592ff', '#7cd4fd', '#0ba5ec'],
                labels: @json($chartRoomTypeLabels),
                legend: {
                    show: false,
                    position: 'bottom',
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '65%',
                            background: 'transparent',
                        },
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                responsive: [{
                    breakpoint: 640,
                    options: {
                        chart: {
                            width: 200,
                        },
                    },
                }],
            };

            var chart3 = new ApexCharts(document.querySelector("#popularChartDonut"), options3);
            chart3.render();
        });
    </script>
</x-app-layout>
