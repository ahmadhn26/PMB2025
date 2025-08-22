<div class="" x-data="{ isOpen: false }">
    <!-- Button to open the popup -->
    <button id="filterButton" @Click="isOpen= !isOpen" :class=""
        class="hover:opacity-100 flex items-center px-4 py-2 bg-blue-500 text-white rounded-xl">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707l-6.586 6.586A1 1 0 0113 14v5a1 1 0 01-1.447.894l-4-2A1 1 0 017 17v-3.586L.293 6.707A1 1 0 010 6V4a1 1 0 011-1z" />
        </svg>
        <span class="ml-2">Filter</span>
    </button>
    <div id="filterPopup " :class="{ 'hidden': !isOpen, 'block': isOpen }"
        class="fixed w-80 md:w-100 border bg-gray-50 shadow-md rounded-xl p-4 z-50 ">
        <div class="">
            <!-- Close button -->
            <button @click="isOpen=!isOpen" id="closeButton"
                class="absolute top-0 right-0 text-gray-500 hover:text-gray-700 m-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="flex flex-col space-y-2">
                <label class="mt-4">
                    <span class="text-gray-700 text-sm font-md">Harga:</span>
                    <div class="md:inline-flex">
                        <input type="number" class="w-full mt-1 p-2 border border-gray-200 rounded-xl"
                            placeholder="Minimal">
                        <div class="mx-2 hidden md:block">
                        </div>
                        <input type="text" class="w-full mt-1 p-2 border border-gray-200 rounded-xl"
                            placeholder="Maksimal">
                    </div>
                </label>
                <label>
                    <span class="text-gray-700 text-sm">Ukuran Kamar (meter):</span>
                    <div class="md:inline-flex">
                        <input type="text" class="w-1/3 mt-1 p-2 border border-gray-200 rounded-xl"
                            placeholder="Panjang">
                        <div class="hidden md:block mx-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 -2 24 24"
                                stroke-width="1.5" stroke="currentColor" class="text-gray-500 w-6 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <input type="text" class="w-1/3 mt-1 p-2 border border-gray-200 rounded-xl"
                            placeholder="Lebar">
                    </div>
                </label>
                <div>
                    <span class="text-gray-700 text-sm">Fasilitas:</span>
                    <div class="mt-1 space-y-2">
                        <div>
                            <input type="checkbox" id="ac" class="rounded mr-2 border-gray-200">
                            <label for="ac">AC</label>
                        </div>
                        <div>
                            <input type="checkbox" class="rounded mr-2 border-gray-200" id="kipas">
                            <label for="kipas">Kipas</label>
                        </div>
                        <div>
                            <input type="checkbox" id="air" class="rounded mr-2 border-gray-200">
                            <label for="air">Air</label>
                        </div>
                        <div>
                            <input type="checkbox" id="listrik" class="rounded mr-2 border-gray-200">
                            <label for="listrik">Listrik</label>
                        </div>
                        <div>
                            <input type="checkbox" id="lainnya" class="rounded mr-2 border-gray-200">
                            <label for="lainnya">Dapur</label>
                        </div>
                        <div>
                            <input type="checkbox" id="lainnya" class="rounded mr-2 border-gray-200">
                            <label for="lainnya">Rooftop</label>
                        </div>
                    </div>
                </div>
                <label>
                    <button class="mt-1 px-4 py-2 bg-yellow-600 hover:bg-amber-500 text-white rounded-lg">Cari</button>
                </label>
            </div>
        </div>
    </div>
</div>
