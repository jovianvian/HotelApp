<x-app-layout>
    <div x-data="katalogKamar()" class="min-h-screen">
        <!-- Header -->
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-3xl font-bold text-black dark:text-white flex items-center gap-3">
                    <span class="bg-primary/10 text-primary p-2 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </span>
                    Katalog Kamar
                </h2>
                <p class="mt-1 text-body dark:text-bodydark">Temukan kamar terbaik untuk kenyamanan istirahat Anda.</p>
            </div>
            <nav>
                <ol class="flex items-center gap-2 text-sm">
                    <li><a class="hover:text-primary transition-colors" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="text-body dark:text-bodydark">/</li>
                    <li class="font-medium text-primary">Katalog Kamar</li>
                </ol>
            </nav>
        </div>

        <!-- Filter & Search Section -->
        <div class="sticky top-20 z-30 mb-8 rounded-lg border border-stroke bg-white/95 backdrop-blur shadow-card dark:border-strokedark dark:bg-boxdark/95 transition-all duration-300" 
             :class="{'shadow-lg': isSticky}">
            <div class="p-4 md:p-6">
                <div class="flex flex-col md:flex-row gap-4 md:items-center justify-between">
                    <!-- Search Input -->
                    <div class="relative w-full md:w-1/3">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-body dark:text-bodydark">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" x-model="search" @input.debounce.500ms="fetchKamars()" 
                               class="w-full rounded-lg border border-stroke bg-gray-50 py-3 pl-12 pr-5 text-black focus:border-primary focus:bg-white focus:outline-none dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary transition-all"
                               placeholder="Cari kamar, lantai, tipe, atau fasilitas..." />
                    </div>

                    <!-- Filters -->
                    <div class="flex flex-col md:flex-row gap-4 w-full md:w-2/3 md:justify-end">
                        <div class="w-full md:w-48">
                            <select x-model="tipeFilter" @change="fetchKamars()" class="w-full rounded-lg border border-stroke bg-gray-50 py-3 px-5 text-black focus:border-primary focus:bg-white focus:outline-none dark:border-strokedark dark:bg-meta-4 dark:text-white transition-all appearance-none cursor-pointer">
                                <option value="">Semua Tipe</option>
                                @foreach($tipeKamars as $tipe)
                                    <option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-full md:w-48">
                            <select x-model="priceFilter" @change="fetchKamars()" class="w-full rounded-lg border border-stroke bg-gray-50 py-3 px-5 text-black focus:border-primary focus:bg-white focus:outline-none dark:border-strokedark dark:bg-meta-4 dark:text-white transition-all appearance-none cursor-pointer">
                                <option value="">Semua Harga</option>
                                <option value="cheap">Termurah (< Rp 500rb)</option>
                                <option value="medium">Menengah (500rb - 1jt)</option>
                                <option value="expensive">Mewah (> Rp 1jt)</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Active Filters Tags -->
                <div class="mt-4 flex flex-wrap gap-2" x-show="search || tipeFilter || priceFilter" x-transition>
                    <span class="text-sm text-body dark:text-bodydark self-center mr-2">Filter Aktif:</span>
                    
                    <template x-if="search">
                        <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-3 py-1 text-sm font-medium text-primary">
                            Search: <span x-text="search"></span>
                            <button @click="search = ''; fetchKamars()" class="ml-1 hover:text-danger"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                        </span>
                    </template>

                    <template x-if="tipeFilter">
                        <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-3 py-1 text-sm font-medium text-primary">
                            Tipe: <span x-text="getTipeName(tipeFilter)"></span>
                            <button @click="tipeFilter = ''; fetchKamars()" class="ml-1 hover:text-danger"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                        </span>
                    </template>

                    <template x-if="priceFilter">
                        <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-3 py-1 text-sm font-medium text-primary">
                            Harga: <span x-text="getPriceLabel(priceFilter)"></span>
                            <button @click="priceFilter = ''; fetchKamars()" class="ml-1 hover:text-danger"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                        </span>
                    </template>
                    
                    <button @click="resetFilters()" class="text-sm text-danger hover:underline self-center ml-2">Reset Semua</button>
                </div>
            </div>
            
            <!-- Loading Bar -->
            <div x-show="isLoading" class="h-1 w-full bg-gray-100 overflow-hidden">
                <div class="animate-progress h-full bg-primary origin-left-right"></div>
            </div>
        </div>

        <!-- Content Grid -->
        <div id="kamar-grid-container" class="min-h-[400px] transition-opacity duration-200" :class="{'opacity-50 pointer-events-none': isLoading}">
            @include('kamar.grid')
        </div>

    </div>

    <script>
        function katalogKamar() {
            return {
                search: '{{ request('q') }}',
                tipeFilter: '{{ request('tipe') }}',
                priceFilter: '',
                isLoading: false,
                isSticky: false,
                tipeNames: {
                    @foreach($tipeKamars as $tipe)
                        '{{ $tipe->id }}': '{{ $tipe->nama_tipe }}',
                    @endforeach
                },

                init() {
                    window.addEventListener('scroll', () => {
                        this.isSticky = window.scrollY > 100;
                    });

                    // Handle pagination clicks dynamically
                    document.addEventListener('click', (e) => {
                        const link = e.target.closest('.pagination a');
                        if (link && link.closest('#kamar-grid-container')) {
                            e.preventDefault();
                            this.fetchKamars(link.href);
                        }
                    });
                },

                getTipeName(id) {
                    return this.tipeNames[id] || id;
                },

                getPriceLabel(val) {
                    if(val === 'cheap') return '< Rp 500rb';
                    if(val === 'medium') return '500rb - 1jt';
                    if(val === 'expensive') return '> Rp 1jt';
                    return val;
                },

                resetFilters() {
                    this.search = '';
                    this.tipeFilter = '';
                    this.priceFilter = '';
                    this.fetchKamars();
                },

                fetchKamars(url = null) {
                    this.isLoading = true;
                    
                    // Build Query Params
                    const params = new URLSearchParams();
                    if (this.search) params.append('q', this.search);
                    if (this.tipeFilter) params.append('tipe', this.tipeFilter);
                    
                    // Handle Price Logic mapping to min/max
                    if (this.priceFilter === 'cheap') {
                        params.append('max_harga', 500000);
                    } else if (this.priceFilter === 'medium') {
                        params.append('min_harga', 500000);
                        params.append('max_harga', 1000000);
                    } else if (this.priceFilter === 'expensive') {
                        params.append('min_harga', 1000000);
                    }

                    // Use provided URL or default to current route
                    const fetchUrl = url || `{{ route('kamar.index') }}?${params.toString()}`;

                    // Update Browser URL without reload
                    const stateUrl = `{{ route('kamar.index') }}?${params.toString()}`;
                    window.history.pushState({}, '', stateUrl);

                    fetch(fetchUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('kamar-grid-container').innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    })
                    .finally(() => {
                        this.isLoading = false;
                    });
                }
            }
        }
    </script>

    <style>
        .animate-progress {
            animation: progress 1s infinite linear;
            transform-origin: 0% 50%;
        }
        @keyframes progress {
            0% { transform:  translateX(0) scaleX(0); }
            40% { transform:  translateX(0) scaleX(0.4); }
            100% { transform:  translateX(100%) scaleX(0.5); }
        }
    </style>
</x-app-layout>
