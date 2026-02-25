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

                    <input type="text" placeholder="Global Search..." class="w-full bg-transparent pl-12 pr-4 font-medium focus:outline-none xl:w-125 text-black placeholder-body dark:text-white dark:placeholder-bodydark border border-stroke dark:border-strokedark rounded-lg py-3" />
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
                            <svg class="fill-current" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_323_349)">
                                    <path d="M12 4.5C11.5858 4.5 11.25 4.16421 11.25 3.75V1.5C11.25 1.08579 11.5858 0.75 12 0.75C12.4142 0.75 12.75 1.08579 12.75 1.5V3.75C12.75 4.16421 12.4142 4.5 12 4.5Z" fill=""/>
                                    <path d="M12 23.25C11.5858 23.25 11.25 22.9142 11.25 22.5V20.25C11.25 19.8358 11.5858 19.5 12 19.5C12.4142 19.5 12.75 19.8358 12.75 20.25V22.5C12.75 22.9142 12.4142 23.25 12 23.25Z" fill=""/>
                                    <path d="M4.5 12C4.5 12.4142 4.16421 12.75 3.75 12.75H1.5C1.08579 12.75 0.75 12.4142 0.75 12C0.75 11.5858 1.08579 11.25 1.5 11.25H3.75C4.16421 11.25 4.5 11.5858 4.5 12Z" fill=""/>
                                    <path d="M23.25 12C23.25 12.4142 22.9142 12.75 22.5 12.75H20.25C19.8358 12.75 19.5 12.4142 19.5 12C19.5 11.5858 19.8358 11.25 20.25 11.25H22.5C22.9142 11.25 23.25 11.5858 23.25 12Z" fill=""/>
                                    <path d="M6.6967 5.63604C6.40381 5.92893 5.92893 5.92893 5.63604 5.63604C5.34315 5.34315 5.34315 4.86827 5.63604 4.57538L7.22703 2.98439C7.51992 2.6915 7.9948 2.6915 8.28769 2.98439C8.58058 3.27728 8.58058 3.75216 8.28769 4.04505L6.6967 5.63604Z" fill=""/>
                                    <path d="M17.3033 16.2426C17.0104 15.9497 16.5355 15.9497 16.2426 16.2426C15.9497 16.5355 15.9497 17.0104 16.2426 17.3033L17.8336 18.8943C18.1265 19.1872 18.6014 19.1872 18.8943 18.8943C19.1872 18.6014 19.1872 18.1265 18.8943 17.8336L17.3033 16.2426Z" fill=""/>
                                    <path d="M5.63604 18.364C5.34315 18.0711 5.34315 17.5962 5.63604 17.3033C5.92893 17.0104 6.40381 17.0104 6.6967 17.3033L8.28769 18.8943C8.58058 19.1872 8.58058 19.6621 8.28769 19.955C7.9948 20.2478 7.51992 20.2478 7.22703 19.955L5.63604 18.364Z" fill=""/>
                                    <path d="M16.2426 6.6967C16.5355 6.98959 17.0104 6.98959 17.3033 6.6967C17.5962 6.40381 17.5962 5.92893 17.3033 5.63604L15.7123 4.04505C15.4194 3.75216 14.9445 3.75216 14.6517 4.04505C14.3588 4.33794 14.3588 4.81282 14.6517 5.10571L16.2426 6.6967Z" fill=""/>
                                    <path d="M12 16.5C14.4853 16.5 16.5 14.4853 16.5 12C16.5 9.51472 14.4853 7.5 12 7.5C9.51472 7.5 7.5 9.51472 7.5 12C7.5 14.4853 9.51472 16.5 12 16.5Z" fill=""/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_323_349">
                                        <rect width="24" height="24" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </span>
                        <span class="dark:hidden">
                            <svg class="fill-current" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21.75 15C21.75 18.7279 18.7279 21.75 15 21.75C11.2721 21.75 8.25 18.7279 8.25 15C8.25 11.2721 11.2721 8.25 15 8.25C15.9322 8.25 16.8202 8.4391 17.6365 8.78456C17.9547 8.91924 18.2937 8.65176 18.2325 8.3108C17.8824 6.35759 16.1822 4.875 14.0625 4.875C11.1631 4.875 8.8125 7.22563 8.8125 10.125C8.8125 10.5392 8.47671 10.875 8.0625 10.875C5.16307 10.875 2.8125 13.2256 2.8125 16.125C2.8125 19.0244 5.16307 21.375 8.0625 21.375C10.9619 21.375 13.3125 19.0244 13.3125 16.125C13.3125 15.7108 13.6483 15.375 14.0625 15.375C16.9619 15.375 19.3125 13.0244 19.3125 10.125C19.3125 8.00531 17.8299 6.30508 15.8767 5.955C15.5357 5.89379 15.2682 6.23281 15.4029 6.55104C15.7484 7.36729 15.9375 8.25531 15.9375 9.1875C15.9375 12.9154 12.9154 15.9375 9.1875 15.9375C5.45957 15.9375 2.4375 12.9154 2.4375 9.1875C2.4375 8.25531 2.6266 7.36729 2.97206 6.55104C3.10674 6.23281 2.83926 5.89379 2.4983 5.955C0.545082 6.30508 -0.9375 8.00531 -0.9375 10.125C-0.9375 13.0244 1.41307 15.375 4.3125 15.375C4.72671 15.375 5.0625 15.7108 5.0625 16.125C5.0625 19.0244 7.41307 21.375 10.3125 21.375C13.2119 21.375 15.5625 19.0244 15.5625 16.125C15.5625 15.7108 15.8983 15.375 16.3125 15.375C19.2119 15.375 21.5625 13.0244 21.5625 10.125C21.5625 10.0212 21.5583 9.91807 21.55 9.81591C21.681 11.4589 21.75 13.1979 21.75 15Z" fill=""/>
                            </svg>
                        </span>
                    </label>
                </li>
                <!-- Notification Menu Area -->
                <li>
                    <a href="#" class="relative flex h-10 w-10 items-center justify-center rounded-full border border-stroke bg-gray hover:text-primary dark:border-strokedark dark:bg-meta-4 dark:text-white text-body">
                        <span class="absolute -top-0.5 -right-0.5 z-1 h-2.5 w-2.5 rounded-full bg-meta-1 border-2 border-white dark:border-black"></span>
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.0001 21.875C10.7626 21.875 9.7501 20.8625 9.7501 19.625H14.2501C14.2501 20.8625 13.2376 21.875 12.0001 21.875ZM20.2501 17.375V11.75C20.2501 7.6125 17.6251 4.225 13.8751 3.325V2.625C13.8751 1.5875 13.0376 0.75 12.0001 0.75C10.9626 0.75 10.1251 1.5875 10.1251 2.625V3.325C6.3751 4.225 3.7501 7.6125 3.7501 11.75V17.375L2.2501 18.875V19.625H21.7501V18.875L20.2501 17.375ZM18.0001 17.375H6.0001V11.75C6.0001 8.4375 8.0251 5.625 11.2501 4.8625C11.4876 4.8125 11.7376 4.7875 12.0001 4.7875C12.2626 4.7875 12.5126 4.8125 12.7501 4.8625C15.9751 5.625 18.0001 8.4375 18.0001 11.75V17.375Z" fill=""/>
                        </svg>
                    </a>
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