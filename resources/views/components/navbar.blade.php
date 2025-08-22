<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
<nav class=" bg-blue-600 shadow-xl" x-data="{ open: false, isOpen: false }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <img class="h-8 w-8" src="{{ asset('storage/foto/pmb_logo.png') }}" alt="Your Company">
                </div>
                <div class="md:block hidden">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
                        <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                        <x-nav-link href="/info-kos" :active="request()->is('info-kos')">Info Kos</x-nav-link>
                    </div>
                </div>
            </div>

            @auth
                <button id="dropdownHoverButton" data-dropdown-toggle="dropdownHover" data-dropdown-trigger="hover"
                    class="text-white focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center "
                    type="button">Selamat datang {{ auth()->user()->name }}<svg class="w-2.5 h-2.5 ms-3" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 4 4 4-4" />
                    </svg>
                </button>

                <!-- Dropdown menu -->
                <div id="dropdownHover"
                    class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 bg-gray-700">
                    <ul class="py-2 text-sm text-gray-700 text-gray-200" aria-labelledby="dropdownHoverButton">
                        <li>
                            <a href="/create"
                                class="block px-4 py-2 hover:bg-blue-500 hover:bg-blue-600 hover:text-white">Tambah
                                Data Kos</a>
                        </li>
                        <li>
                            <a href="/info-kos"
                                class="block px-4 py-2 hover:bg-blue-500 hover:bg-blue-600 hover:text-white">Edit
                                Data Kos</a>
                        </li>
                        <li class="hover:bg-blue-500 hover:text-white">
                            <form action="/logout" method="post">
                                @csrf
                                <button type="submit" href="/login"
                                    class="block px-4 py-2 ">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <div class="md:block">
                    <div class="ml-4 flex items-center md:ml-6">
                        <div class="relative ml-3">
                            <div>
                                <a href="/login" type="button"
                                    class="p-2 relative flex max-w-xs items-center rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800"
                                    id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                    <p class="font-medium text-white">Login</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            @endauth


            <div class="-mr-2 flex md:hidden">
                <!-- Mobile menu button -->
                <button type="button" @click="isOpen = !isOpen"
                    class="relative inline-flex items-center justify-center rounded-md bg-gray-800 p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800"
                    aria-controls="mobile-menu" aria -expanded="false">
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Open main menu</span>
                    <!-- Menu open: "hidden", Menu closed: "block" -->
                    <svg :class="{ 'hidden': isOpen, 'block': !isOpen }" class="block h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <!-- Menu open: "block", Menu closed: "hidden" -->
                    <svg :class="{ 'block': isOpen, 'hidden': !isOpen }" class="hidden h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu, show/hide based on menu state. -->
    <div x-show="isOpen" class="md:hidden" id="mobile-menu">
        <div class="space-y-1 px-2 pb-3 pt-2 sm:px-3 z-50">
            <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
            <a href="/" class="block rounded-md bg-gray-900 px-3 py-2 text-base font-medium text-white"
                aria-current="page">Home</a>
            <a href="/info-kos"
                class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Info
                Kos</a>
        </div>
        <!--<div class="border-t border-gray-700 pb-3 pt-4">-->
        <!--    <div class="flex items-center px-5">-->
        <!--        <div class="flex-shrink-0">-->
        <!--            <img class="h-10 w-10 rounded-full"-->
        <!--                src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"-->
        <!--                alt="">-->
        <!--        </div>-->
        <!--        <div class="ml-3">-->
        <!--            <div class="text-base font-medium leading-none text-white">Tom Cook</div>-->
        <!--            <div class="text-sm font-medium leading-none text-gray-400">tom@example.com</div>-->
        <!--        </div>-->
        <!--    </div>-->

        <!--</div>-->
    </div>
</nav>
