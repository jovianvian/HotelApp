<div class="grid grid-cols-12 gap-4 md:gap-6 2xl:gap-8">
    <!-- BARIS 2: ANALITIK HARIAN (1 Chart dengan Tab) -->
    <div class="col-span-12 card" x-data="{ dailyTab: 'sales', dailyType: 'area' }">
        <div class="card-header">
            <h4 class="text-lg font-semibold text-black dark:text-white">Analitik Harian (Hari Ini)</h4>
            
            <div class="flex items-center gap-2">
                <div class="flex gap-1 bg-gray-100 dark:bg-meta-4 p-1 rounded-lg">
                    <button @click="dailyTab = 'sales'; $nextTick(() => renderDaily('sales'))" :class="dailyTab === 'sales' ? 'bg-white dark:bg-boxdark text-primary shadow-sm' : 'text-body dark:text-bodydark hover:text-black dark:hover:text-white'" class="px-3 py-1 rounded-md text-xs font-medium transition">Penjualan</button>
                    <button @click="dailyTab = 'revenue'; $nextTick(() => renderDaily('revenue'))" :class="dailyTab === 'revenue' ? 'bg-white dark:bg-boxdark text-primary shadow-sm' : 'text-body dark:text-bodydark hover:text-black dark:hover:text-white'" class="px-3 py-1 rounded-md text-xs font-medium transition">Pendapatan</button>
                    <button @click="dailyTab = 'yesterday'; $nextTick(() => renderDaily('yesterday'))" :class="dailyTab === 'yesterday' ? 'bg-white dark:bg-boxdark text-primary shadow-sm' : 'text-body dark:text-bodydark hover:text-black dark:hover:text-white'" class="px-3 py-1 rounded-md text-xs font-medium transition">Kemarin</button>
                </div>
            </div>
        </div>
        
        <div class="chart-wrapper h-[300px]">
            <div x-show="dailyTab === 'sales'" class="h-full w-full"><div id="dailySalesChart" class="h-full"></div></div>
            <div x-show="dailyTab === 'revenue'" class="h-full w-full" style="display: none;"><div id="dailyRevenueChart" class="h-full"></div></div>
            <div x-show="dailyTab === 'yesterday'" class="h-full w-full" style="display: none;"><div id="dailyRevenueYesterdayChart" class="h-full"></div></div>
        </div>
    </div>

    <!-- BARIS 3: ANALITIK BULANAN (1 Chart dengan Tab) -->
    <div class="col-span-12 card" x-data="{ monthlyTab: 'sales', monthlyType: 'bar' }">
        <div class="card-header">
            <h4 class="text-lg font-semibold text-black dark:text-white">Analitik Bulanan</h4>
            
            <div class="flex items-center gap-2">
                <div class="flex gap-1 bg-gray-100 dark:bg-meta-4 p-1 rounded-lg">
                    <button @click="monthlyTab = 'sales'; $nextTick(() => renderMonthly('sales'))" :class="monthlyTab === 'sales' ? 'bg-white dark:bg-boxdark text-primary shadow-sm' : 'text-body dark:text-bodydark hover:text-black dark:hover:text-white'" class="px-3 py-1 rounded-md text-xs font-medium transition">Penjualan</button>
                    <button @click="monthlyTab = 'revenue'; $nextTick(() => renderMonthly('revenue'))" :class="monthlyTab === 'revenue' ? 'bg-white dark:bg-boxdark text-primary shadow-sm' : 'text-body dark:text-bodydark hover:text-black dark:hover:text-white'" class="px-3 py-1 rounded-md text-xs font-medium transition">Pendapatan</button>
                    <button @click="monthlyTab = 'last_month'; $nextTick(() => renderMonthly('last_month'))" :class="monthlyTab === 'last_month' ? 'bg-white dark:bg-boxdark text-primary shadow-sm' : 'text-body dark:text-bodydark hover:text-black dark:hover:text-white'" class="px-3 py-1 rounded-md text-xs font-medium transition">Bulan Lalu</button>
                </div>
            </div>
        </div>
        
        <div class="chart-wrapper h-[300px]">
            <div x-show="monthlyTab === 'sales'" class="h-full w-full"><div id="monthlySalesChart" class="h-full"></div></div>
            <div x-show="monthlyTab === 'revenue'" class="h-full w-full" style="display: none;"><div id="monthlyRevenueChart" class="h-full"></div></div>
            <div x-show="monthlyTab === 'last_month'" class="h-full w-full" style="display: none;"><div id="monthlyRevenueLastChart" class="h-full"></div></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- Helper Function to Create Chart Options ---
        function getChartOptions(seriesData, categories, color, type = 'area', height = '100%') {
            // Detect Dark Mode
            const isDark = document.documentElement.classList.contains('dark');
            
            // Colors based on Tailwind Config
            const gridColor = isDark ? '#344054' : '#e4e7ec'; // strokedark : stroke
            const textColor = isDark ? '#98a2b3' : '#475467'; // bodydark : body
            const tooltipTheme = isDark ? 'dark' : 'light';

            return {
                series: [{ data: seriesData }],
                chart: {
                    type: type,
                    height: height,
                    fontFamily: 'Outfit, sans-serif',
                    toolbar: { show: false },
                    sparkline: { enabled: false },
                    zoom: { enabled: false },
                    background: 'transparent'
                },
                colors: [color],
                stroke: { curve: 'smooth', width: 2 },
                fill: { opacity: type === 'area' ? 0.3 : 1 },
                xaxis: { 
                    categories: categories,
                    labels: { show: true, style: { colors: textColor, fontSize: '12px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    show: true,
                    labels: { 
                        show: true, 
                        style: { colors: textColor, fontSize: '12px' },
                        formatter: function (val) {
                            return val >= 1000 ? (val / 1000).toFixed(0) + 'k' : val;
                        }
                    }
                },
                grid: { show: true, borderColor: gridColor, strokeDashArray: 4, xaxis: { lines: { show: false } }, yaxis: { lines: { show: true } } },
                tooltip: { theme: tooltipTheme, x: { show: true }, y: { title: { formatter: () => '' } } },
                dataLabels: { enabled: false },
                theme: {
                    mode: tooltipTheme
                }
            };
        }

        // Listen for dark mode changes
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === "class") {
                    const isDark = document.documentElement.classList.contains('dark');
                    
                    // Colors based on Tailwind Config
                    const themeMode = isDark ? 'dark' : 'light';
                    const gridColor = isDark ? '#344054' : '#e4e7ec'; // strokedark : stroke
                    const textColor = isDark ? '#98a2b3' : '#475467'; // bodydark : body
                    
                    // Update all charts
                    [...Object.values(dailyCharts), ...Object.values(monthlyCharts)].forEach(chart => {
                        chart.updateOptions({
                            theme: { mode: themeMode },
                            grid: { borderColor: gridColor },
                            xaxis: { labels: { style: { colors: textColor } } },
                            yaxis: { labels: { style: { colors: textColor } } },
                            tooltip: { theme: themeMode }
                        });
                    });
                }
            });
        });

        observer.observe(document.documentElement, { attributes: true });

        // --- DATA ---
        const hours = @json($dailyHours);
        const days = @json($monthDays);

        // --- DAILY CHARTS LAZY LOADING ---
        let dailyCharts = {};

        window.renderDaily = function(tab) {
            if (dailyCharts[tab]) return;

            if (tab === 'sales') {
                dailyCharts.sales = new ApexCharts(document.querySelector("#dailySalesChart"), 
                    getChartOptions(@json($dailySalesData), hours, '#3C50E0', 'area'));
                dailyCharts.sales.render();
            }
            else if (tab === 'revenue') {
                dailyCharts.revenue = new ApexCharts(document.querySelector("#dailyRevenueChart"), 
                    getChartOptions(@json($dailyRevenueData), hours, '#10B981', 'area'));
                dailyCharts.revenue.render();
            }
            else if (tab === 'yesterday') {
                dailyCharts.yesterday = new ApexCharts(document.querySelector("#dailyRevenueYesterdayChart"), 
                    getChartOptions(@json($dailyRevenueYesterdayData), hours, '#F0950C', 'area'));
                dailyCharts.yesterday.render();
            }
        }

        // --- MONTHLY CHARTS LAZY LOADING ---
        let monthlyCharts = {};

        window.renderMonthly = function(tab) {
            if (monthlyCharts[tab]) return;

            if (tab === 'sales') {
                monthlyCharts.sales = new ApexCharts(document.querySelector("#monthlySalesChart"), 
                    getChartOptions(@json($monthlySalesData), days, '#3C50E0', 'bar'));
                monthlyCharts.sales.render();
            }
            else if (tab === 'revenue') {
                monthlyCharts.revenue = new ApexCharts(document.querySelector("#monthlyRevenueChart"), 
                    getChartOptions(@json($monthlyRevenueData), days, '#10B981', 'bar'));
                monthlyCharts.revenue.render();
            }
            else if (tab === 'last_month') {
                monthlyCharts.last_month = new ApexCharts(document.querySelector("#monthlyRevenueLastChart"), 
                    getChartOptions(@json($monthlyRevenueLastMonthData), days, '#F0950C', 'bar'));
                monthlyCharts.last_month.render();
            }
        }

        // Initial Render
        renderDaily('sales');
        renderMonthly('sales');
    });
</script>