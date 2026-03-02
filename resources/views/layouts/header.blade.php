<header class="sticky top-0 z-999 flex w-full bg-white drop-shadow-1 dark:bg-boxdark dark:drop-shadow-none">
    <div class="flex flex-grow items-center justify-between px-4 py-4 shadow-2 md:px-6 2xl:px-11">
        <div class="flex items-center gap-2 sm:gap-4 lg:hidden">
            <!-- Hamburger Toggle BTN -->
            <button class="z-99999 block rounded-sm border border-stroke bg-white p-1.5 shadow-sm dark:border-strokedark dark:bg-boxdark lg:hidden" @click.stop="sidebarToggle = !sidebarToggle">
                <span class="relative block h-5.5 w-5.5 cursor-pointer">
                    <span class="du-block absolute right-0 h-full w-full">
                        <span class="relative top-0 left-0 my-1 block h-0.5 w-0 rounded-sm bg-black delay-[0] duration-200 ease-in-out dark:bg-white" :class="{ '!w-full delay-300': !sidebarToggle, 'top-2.5 !w-0 delay-[0]': sidebarToggle }"></span>
                        <span class="relative top-0 left-0 my-1 block h-0.5 w-0 rounded-sm bg-black delay-150 duration-200 ease-in-out dark:bg-white" :class="{ '!w-full delay-400': !sidebarToggle, 'top-2.5 !w-0 delay-200': sidebarToggle }"></span>
                        <span class="relative top-0 left-0 my-1 block h-0.5 w-0 rounded-sm bg-black delay-200 duration-200 ease-in-out dark:bg-white" :class="{ '!w-full delay-500': !sidebarToggle, 'top-2.5 !w-0 delay-300': sidebarToggle }"></span>
                    </span>
                    <span class="du-block absolute right-0 h-full w-full rotate-45">
                        <span class="absolute left-2.5 top-0 block h-full w-0.5 rounded-sm bg-black delay-300 duration-200 ease-in-out dark:bg-white" :class="{ '!h-0 delay-[0]': !sidebarToggle, '!h-full delay-400': sidebarToggle }"></span>
                        <span class="absolute left-0 top-2.5 block h-0.5 w-full rounded-sm bg-black delay-400 duration-200 ease-in-out dark:bg-white" :class="{ '!w-0 delay-200': !sidebarToggle, '!w-full delay-500': sidebarToggle }"></span>
                    </span>
                </span>
            </button>
        </div>

        <div class="hidden sm:block">
            <form action="#" method="POST">
                <div class="relative">
                    <button class="absolute left-4 top-1/2 -translate-y-1/2">
                        <svg class="fill-body hover:fill-primary dark:fill-bodydark dark:hover:fill-primary" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.16666 3.33332C5.945 3.33332 3.33332 5.945 3.33332 9.16666C3.33332 12.3883 5.945 15 9.16666 15C12.3883 15 15 12.3883 15 9.16666C15 5.945 12.3883 3.33332 9.16666 3.33332ZM1.66666 9.16666C1.66666 5.02452 5.02452 1.66666 9.16666 1.66666C13.3088 1.66666 16.6667 5.02452 16.6667 9.16666C16.6667 13.3088 13.3088 16.6667 9.16666 16.6667C5.02452 16.6667 1.66666 13.3088 1.66666 9.16666Z" fill=""/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2857 13.2857C13.6112 12.9603 14.1388 12.9603 14.4642 13.2857L18.0892 16.9107C18.4147 17.2362 18.4147 17.7638 18.0892 18.0892C17.7638 18.4147 17.2362 18.4147 16.9107 18.0892L13.2857 14.4642C12.9603 14.1388 12.9603 13.6112 13.2857 13.2857Z" fill=""/>
                        </svg>
                    </button>

                    <input style="padding-left: 3rem;" type="text" placeholder="Global Search..." class="w-full bg-transparent pr-4 font-medium focus:outline-none xl:w-125 text-black placeholder-body dark:text-white dark:placeholder-bodydark border border-stroke dark:border-strokedark rounded-lg py-3" />
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 px-2 py-1 bg-gray dark:bg-meta-4 rounded text-xs text-body dark:text-bodydark font-medium border border-stroke dark:border-strokedark">
                        ⌘K
                    </span>
                </div>
            </form>
        </div>

        <div class="flex items-center gap-3 2xsm:gap-7">
            <ul class="flex items-center gap-2 2xsm:gap-4">
                <!-- Dark Mode Toggler -->
                <li>
                    <label class="relative m-0 block h-10 w-10 rounded-full border border-stroke bg-gray hover:text-primary dark:border-strokedark dark:bg-meta-4 dark:text-white cursor-pointer flex items-center justify-center text-body dark:text-white">
                        <input type="checkbox" class="absolute top-0 z-50 m-0 h-full w-full cursor-pointer opacity-0" @change="darkMode = !darkMode" :checked="darkMode">
                        
                        <span class="hidden dark:inline-block">
                            <!-- Sun Icon for Dark Mode -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                <path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18.75a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-1.5a.75.75 0 01.75-.75zM6.166 18.894a.75.75 0 001.06 1.06l1.59-1.591a.75.75 0 10-1.06-1.061l-1.59 1.59zM4.5 12a.75.75 0 01-.75.75H1.5a.75.75 0 010-1.5h2.25a.75.75 0 01.75.75zM6.166 5.106a.75.75 0 00-1.06 1.06l1.59 1.591a.75.75 0 101.06-1.061l-1.59-1.59z" />
                            </svg>
                        </span>
                        <span class="dark:hidden">
                            <!-- Moon Icon for Light Mode -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </label>
                </li>
                <!-- Notification Menu Area -->
                <!-- Notification Menu Area -->
                <li class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false">
                    <button @click.prevent="notifOpen = !notifOpen" class="relative flex h-10 w-10 items-center justify-center rounded-full border border-stroke bg-gray hover:text-primary dark:border-strokedark dark:bg-meta-4 dark:text-white text-body">
                        <span class="absolute -top-0.5 -right-0.5 z-1 h-2.5 w-2.5 rounded-full bg-meta-1 border-2 border-white dark:border-black"></span>
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.0001 21.875C10.7626 21.875 9.7501 20.8625 9.7501 19.625H14.2501C14.2501 20.8625 13.2376 21.875 12.0001 21.875ZM20.2501 17.375V11.75C20.2501 7.6125 17.6251 4.225 13.8751 3.325V2.625C13.8751 1.5875 13.0376 0.75 12.0001 0.75C10.9626 0.75 10.1251 1.5875 10.1251 2.625V3.325C6.3751 4.225 3.7501 7.6125 3.7501 11.75V17.375L2.2501 18.875V19.625H21.7501V18.875L20.2501 17.375ZM18.0001 17.375H6.0001V11.75C6.0001 8.4375 8.0251 5.625 11.2501 4.8625C11.4876 4.8125 11.7376 4.7875 12.0001 4.7875C12.2626 4.7875 12.5126 4.8125 12.7501 4.8625C15.9751 5.625 18.0001 8.4375 18.0001 11.75V17.375Z" fill=""/>
                        </svg>
                    </button>
                    <!-- Notification Dropdown -->
                    <div x-show="notifOpen" 
                        class="absolute right-0 sm:-right-16 mt-4 flex h-auto flex-col rounded-xl border border-stroke bg-white shadow-2xl dark:border-strokedark dark:bg-boxdark overflow-hidden" 
                        style="width: 400px; max-width: calc(100vw - 2rem); display: none;">
                        
                        <!-- Arrow -->
                        <div class="absolute -top-2 right-4 sm:right-20 h-4 w-4 rotate-45 border-l border-t border-stroke bg-white dark:border-strokedark dark:bg-boxdark"></div>

                        <!-- Header -->
                        <div class="relative z-10 flex items-center justify-between px-5 py-4 border-b border-stroke dark:border-strokedark bg-gray-50/50 dark:bg-meta-4/20">
                            <h5 class="text-base font-bold text-black dark:text-white">Notifikasi</h5>
                            <button class="text-xs font-semibold text-primary hover:underline">Tandai semua dibaca</button>
                        </div>

                        <!-- List -->
                        <ul class="relative z-10 flex max-h-96 flex-col overflow-y-auto custom-scrollbar">
                            <li>
                                <a class="flex items-start gap-4 border-b border-stroke px-5 py-4 hover:bg-gray-50 dark:border-strokedark dark:hover:bg-meta-4/30 transition-all group" href="#">
                                    <div class="mt-1 h-10 w-10 flex-shrink-0 rounded-full bg-primary/10 flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm leading-snug">
                                            <span class="text-black dark:text-white font-bold block mb-0.5">✨ Aplikasi berhasil diupdate</span>
                                            <span class="text-gray-500 dark:text-bodydark block text-xs">Sistem sekarang menggunakan versi terbaru dengan fitur yang disempurnakan.</span>
                                        </p>
                                        <p class="text-[10px] font-medium text-gray-400 mt-2 flex items-center gap-1.5 uppercase tracking-wider">
                                            <span class="w-1.5 h-1.5 rounded-full bg-success"></span> Baru saja
                                        </p>
                                    </div>
                                </a>
                            </li>
                            {{-- Placeholder Notif 2 --}}
                            <li>
                                <a class="flex items-start gap-4 border-b border-stroke px-5 py-4 hover:bg-gray-50 dark:border-strokedark dark:hover:bg-meta-4/30 transition-all group" href="#">
                                    <div class="mt-1 h-10 w-10 flex-shrink-0 rounded-full bg-warning/10 flex items-center justify-center text-warning group-hover:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm leading-snug">
                                            <span class="text-black dark:text-white font-bold block mb-0.5">⚠️ Persediaan Menipis</span>
                                            <span class="text-gray-500 dark:text-bodydark block text-xs">Stok peralatan mandi di gudang hampir habis. Mohon segera restock.</span>
                                        </p>
                                        <p class="text-[10px] font-medium text-gray-400 mt-2 flex items-center gap-1.5 uppercase tracking-wider">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span> 2 Jam yang lalu
                                        </p>
                                    </div>
                                </a>
                            </li>
                        </ul>

                        <!-- Footer -->
                        <div class="relative z-10 border-t border-stroke dark:border-strokedark bg-gray-50/50 dark:bg-meta-4/10">
                            <a href="#" class="block py-3.5 text-center text-sm font-bold text-black dark:text-white hover:text-primary transition-colors">
                                Lihat Semua Notifikasi
                            </a>
                        </div>
                    </div>
                </li>
            </ul>

            <!-- User Area -->
            <div class="relative" x-data="{ dropdownOpen: false }" @click.outside="dropdownOpen = false">
                @auth
                    <a class="flex items-center gap-4" href="#" @click.prevent="dropdownOpen = !dropdownOpen">
                        <span class="hidden text-right lg:block">
                            <span class="block text-sm font-medium text-black dark:text-white">{{ Auth::user()->nama_lengkap }}</span>
                            <span class="block text-xs">{{ Auth::user()->role ? Auth::user()->role->nama_level : 'User' }}</span>
                        </span>

                        @if(Auth::user()->foto_profil)
                            <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Avatar" class="h-12 w-12 rounded-full object-cover">
                        @else
                            <span class="h-12 w-12 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold text-xl">
                                {{ substr(Auth::user()->nama_lengkap, 0, 1) }}
                            </span>
                        @endif

                        <svg :class="dropdownOpen && 'rotate-180'" class="hidden fill-current sm:block" width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M0.410765 0.910734C0.736202 0.585297 1.26384 0.585297 1.58928 0.910734L6.00002 5.32148L10.4108 0.910734C10.7362 0.585297 11.2638 0.585297 11.5893 0.910734C11.9147 1.23617 11.9147 1.76381 11.5893 2.08924L6.58928 7.08924C6.26384 7.41468 5.7362 7.41468 5.41077 7.08924L0.410765 2.08924C0.0853277 1.76381 0.0853277 1.23617 0.410765 0.910734Z" fill=""/>
                        </svg>
                    </a>

                    <!-- Dropdown Start -->
                    <div x-show="dropdownOpen" class="absolute right-0 mt-4 flex w-62.5 flex-col rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                        <ul class="flex flex-col gap-5 border-b border-stroke px-6 py-7.5 dark:border-strokedark">
                            <li>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3.5 text-sm font-medium duration-300 ease-in-out hover:text-primary lg:text-base">
                                    <svg class="fill-current" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.75 11C15.7726 11 17.4167 9.35584 17.4167 7.33333C17.4167 5.31083 15.7726 3.66667 13.75 3.66667C11.7274 3.66667 10.0833 5.31083 10.0833 7.33333C10.0833 9.35584 11.7274 11 13.75 11Z" fill=""/>
                                        <path d="M20.1667 19.25C20.1667 18.2775 19.7804 17.3448 19.0929 16.6573C18.4054 15.9698 17.4727 15.5833 16.5 15.5833H11C10.0273 15.5833 9.09458 15.9698 8.40708 16.6573C7.71958 17.3448 7.33333 18.2775 7.33333 19.25V21.0833H20.1667V19.25Z" fill=""/>
                                    </svg>
                                    Profil Saya
                                </a>
                            </li>
                        </ul>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="flex items-center gap-3.5 py-4 px-6 text-sm font-medium duration-300 ease-in-out hover:text-primary lg:text-base">
                                <svg class="fill-current" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.5833 1.83333H6.41667C5.40414 1.83333 4.58333 2.65414 4.58333 3.66667V18.3333C4.58333 19.3459 5.40414 20.1667 6.41667 20.1667H15.5833C16.5959 20.1667 17.4167 19.3459 17.4167 18.3333V3.66667C17.4167 2.65414 16.5959 1.83333 15.5833 1.83333ZM15.5833 18.3333H6.41667V3.66667H15.5833V18.3333Z" fill=""/>
                                    <path d="M21.0833 11L18.3333 8.25V10.0833H11.9167V11.9167H18.3333V13.75L21.0833 11Z" fill=""/>
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                    <!-- Dropdown End -->
                @else
                    <div class="flex items-center gap-4">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-primary dark:text-gray-400 dark:hover:text-white">Log in</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded bg-primary py-2 px-6 text-center font-medium text-white hover:bg-opacity-90 lg:px-8 xl:px-10">Register</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>