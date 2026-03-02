    <div class="card bg-white dark:bg-boxdark rounded-lg shadow-sm border border-stroke dark:border-strokedark p-4 mb-6">
        <div class="card-header border-b border-gray-100 dark:border-strokedark pb-4 mb-4">
            <h4 class="text-lg font-semibold text-black dark:text-white">Pemasukan 7 Hari Terakhir</h4>
        </div>
        
        <div class="chart-wrapper h-[300px]">
            <div id="financeIncomeChart" class="h-full w-full relative"></div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Detect Dark Mode
        const isDark = document.documentElement.classList.contains('dark');
        
        // Colors for Finance
        const gridColor = isDark ? '#344054' : '#e4e7ec'; 
        const textColor = isDark ? '#98a2b3' : '#475467'; 
        const tooltipTheme = isDark ? 'dark' : 'light';

        const rawLabels = @json($income7DaysLabels ?? []);
        const rawData = @json($income7DaysData ?? []);

        // Only render if element exists and array has data
        if(document.querySelector("#financeIncomeChart") && rawData.length > 0) {
            const options = {
                series: [{ 
                    name: 'Pendapatan',
                    data: rawData
                }],
                chart: {
                    type: 'area', // Area chart instead of bar
                    height: '100%',
                    fontFamily: 'Outfit, sans-serif',
                    toolbar: { show: false },
                    sparkline: { enabled: false },
                    zoom: { enabled: false },
                    background: 'transparent'
                },
                colors: ['#10B981'], // Success Green
                stroke: { curve: 'smooth', width: 2 },
                fill: { opacity: 0.3 }, 
                xaxis: { 
                    categories: rawLabels,
                    labels: { style: { colors: textColor, fontSize: '12px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: { 
                        style: { colors: textColor, fontSize: '12px' },
                        formatter: function(value) {
                            if (value >= 1000000) {
                                return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                            } else if (value >= 1000) {
                                return 'Rp ' + (value / 1000).toFixed(0) + 'k';
                            }
                            return 'Rp ' + value;
                        }
                    }
                },
                grid: { show: true, borderColor: gridColor, strokeDashArray: 4, xaxis: { lines: { show: false } }, yaxis: { lines: { show: true } } },
                tooltip: { 
                    theme: tooltipTheme,
                    y: {
                        formatter: function (value) {
                            return "Rp " + new Intl.NumberFormat('id-ID').format(value);
                        }
                    } 
                },
                dataLabels: { enabled: false },
                theme: { mode: tooltipTheme }
            };

            const chart = new ApexCharts(document.querySelector("#financeIncomeChart"), options);
            chart.render();

            // Observe dark mode changes
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.attributeName === "class") {
                        const isDarkNow = document.documentElement.classList.contains('dark');
                        const themeMode = isDarkNow ? 'dark' : 'light';
                        const nGridColor = isDarkNow ? '#344054' : '#e4e7ec'; 
                        const nTextColor = isDarkNow ? '#98a2b3' : '#475467'; 
                        
                        chart.updateOptions({
                            theme: { mode: themeMode },
                            grid: { borderColor: nGridColor },
                            xaxis: { labels: { style: { colors: nTextColor } } },
                            yaxis: { labels: { style: { colors: nTextColor } } },
                            tooltip: { theme: themeMode }
                        });
                    }
                });
            });
            observer.observe(document.documentElement, { attributes: true });
        }
    });
</script>
