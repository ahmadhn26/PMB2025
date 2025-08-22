<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="absolute flex top-16 w-full  -z-10">
        <div class=" flex flex-col items-center w-full">
            <!-- Search Button-->
            <div class="mt-10 flex-shrink-0 m-auto font-bold text-3xl text-gray-800">Info Kos</div>
            <div name="atas" class="flex mt-6 items-center space-x-4">
                <!-- Info Kos tanpa kelas tambahan -->

                <!-- Input Field dengan sedikit penyesuaian lebar -->
                    <form action="/info-kos" class="text-sm">
                <label x-data="{ isFocus: false }" class="h-13 flex-grow relative ">
                        <input @click="isFocus = !isFocus" type="text" placeholder="Cari Kosan.." name="search"
                            class="border-gray-200 xl:h-10 opacity-90 pl-10 pr-4 py-1 rounded-xl focus:outline-none hover:outline-none border focus:ring-2 hover:ring-1 focus:ring-blue-300 hover:ring-blue-200 w-[400px]">
                        <div x-show="isFocus" x-transition
                            class="absolute top-full left-0 mt-2 bg-slate-50/80 shadow-xl p-5 block w-[400px] z-10 border rounded-lg space-y-2 backdrop-blur-xl">
                            <div class="flex text-sm mb-2 justify-end">

                                <button type="reset" class="py-1 px-2 mr-1 bg-blue-500 hover:bg-blue-600 rounded-xl text-white font-medium">Reset
                                    Filter</button>
                                <button
                                    class="py-1 px-2 ml-1 bg-red-500 hover:bg-red-600 rounded-xl text-white font-medium" @click="isFocus=!isFocus">Tutup</button>

                            </div>
                            <label class="mt-4">
                                <span class="text-gray-700 text-sm font-md">Harga:</span>
                                <div class="md:inline-flex">
                                    <input name="harga_min" type="number"
                                        class="text-sm w-full mt-1 p-2 border border-gray-200  rounded-xl"
                                        placeholder="Minimal">
                                    <div class="mx-2 hidden md:block">
                                    </div>
                                    <input name="harga_max" type="text"
                                        class="text-sm w-full mt-1 p-2 border border-gray-200 rounded-xl"
                                        placeholder="Maksimal">
                                </div>
                            </label>

                            <p class="font-medium">Batasan</p>
                            <p class="text-sm text-gray-500">Batasan agama</p>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div class="flex items-center">
                                    <input type="radio" id="muslim_saja" name="batasan_agama" value="Muslim saja"
                                        class="mr-2 text-sm border-gray-200">
                                    <label for="muslim_saja">Muslim saja</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" id="semua_agama" name="batasan_agama" value="Untuk semua agama"
                                        class="mr-2 text-sm border-gray-200">
                                    <label for="semua_agama">Semua agama</label>
                                </div>
                            </div>
                            <p class="text-sm text-gray-500">Tipe Kos</p>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div class="flex items-center">
                                    <input type="radio" id="muslim_saja" name="tipe_kos" value="Laki-Laki"
                                        class="mr-2 text-sm border-gray-200">
                                    <label for="muslim_saja">Laki-Laki</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" id="semua_agama" name="tipe_kos" value="Perempuan"
                                        class="mr-2 text-sm border-gray-200">
                                    <label for="semua_agama">Perempuan</label>
                                </div>
                            </div>
                            <p class="text-sm text-gray-500">Batasan Mahasiswa</p>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div class="flex items-center">
                                    <input type="radio" id="muslim_saja" name="batasan_mahasiswa"
                                        value="Khusus Mahasiswa STIS" class="mr-2 text-sm border-gray-200">
                                    <label for="muslim_saja">Khusus Mahasiswa STIS</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" id="muslim_saja" name="batasan_mahasiswa" value="Umum"
                                        class="mr-2 text-sm border-gray-200">
                                    <label for="muslim_saja">Umum</label>
                                </div>
                            </div>
                            <p>Fasilitas</p>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <input type="checkbox" id="ac" name="s_ac" class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="ac" class="text-sm">AC</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="ac" name="s_kasur" class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="ac" class="text-sm">Kasur</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="ac" name="s_mejabelajar" class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="ac" class="text-sm">Meja belajar</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="ac" name="s_wifi" class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="ac" class="text-sm">Wi-Fi</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="ac" name="s_mesincuci"
                                        class="text-sm rounded mr-2 border-gray-200" value="Tersedia"> 
                                    <label for="ac" class="text-sm">Mesin cuci</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="kipas" name="s_kipasangin"
                                        class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="kipas" class="text-sm">Kipas</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="listrik" name="s_listrik"
                                        class="text-sm rounded mr-2 border-gray-200" value="Sudah termasuk biaya kos">
                                    <label for="listrik" class="text-sm">Listrik</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="dapur" name="s_dapur"
                                        class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="dapur" class="text-sm">Dapur</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="rooftop" name="s_rooftop"
                                        class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="rooftop" class="text-sm">Rooftop</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="parkir" name="s_parkir"
                                        class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="parkir" class="text-sm">Parkir Motor</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="lemari" name="s_lemari"
                                        class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="lemari" class="text-sm">Lemari</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="jemuran" name="s_jemuran"
                                        class="text-sm rounded mr-2 border-gray-200" value="Tersedia">
                                    <label for="jemuran" class="text-sm">Jemuran</label>
                                </div>
                                <div>
                                    <input type="checkbox" id="kamar-dalam" name="s_kamar_mandi"
                                        class="text-sm rounded mr-2 border-gray-200" value="Dalam">
                                    <label for="kamar-dalam" class="text-sm">K.M. Dalam</label>
                                </div>
                            </div>
                        </div>
                        <div :class="{ 'text-blue-700': isFocus, 'text-gray-400': !isFocus }"
                            class="absolute left-3 top-1/2 transform -translate-y-1/2 hover:text-blue-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
                            </svg>
                        </div>
                </label>

                <!-- Popup -->
                        <button type="submit"
                            class="bg-blue-500 px-4 py-2 rounded-xl text-white hover:bg-blue-600 font-medium">Search</button>
                    </form>
            </div>



            <!-- Content -->
            <div class=" md:w-auto p-6 lg:mt-3 xl:mt-4">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 xl:gap-6">

                    <!-- Card -->
                    @foreach ($kosts as $kost)
                        <div
                            class="flex flex-col md:flex-row bg-white drop-shadow-sm rounded-xl overflow-hidden md:h-44 border-gray">

                            <!-- Image slider -->
                            <div class="w-full md:w-1/2">
                                <div class="relative h-44 md:h-auto">
                                    <img src="{{ $kost->foto ? asset('storage/' . $kost->foto) : asset('storage/foto/default-kamar.png') }}" 
                     alt="Kos 1" class="object-cover h-full w-full">
                                </div>
                            </div>

                            <!-- Kos Detail -->
                            <div class="p-2 lg:p-4 flex flex-col justify-between w-full md:w-1/2">
                                <div>
                                    <p class="text-xl font-bold text-gray-700">{{ $kost['nama_kos'] }} <span
                                            class="text-sm font-medium ml-1 px-2 py-1 bg-green-200 text-sm text-green-500 rounded-full">{{ $kost['kamar_kosong'] }}
                                            kamar tersedia</span></p>
                                    <a href="{{ $kost['pinpoint'] }}">{{ $kost['lokasi'] }}</a>

                                    <p class="text-base text-xl font-bold text-blue-600 averia-serif-libre-bold">
                                        Rp{{ intval($kost['harga_min']) == intval($kost['harga_max'])
                                            ? number_format(intval($kost['harga_min']), 0, ',', '.')
                                            : number_format(intval($kost['harga_min']), 0, ',', '.') .
                                                '-' .
                                                number_format(intval($kost['harga_max']), 0, ',', '.') }}
                                        <span class="text-sm font-normal">/bulan</span>
                                    </p>
                                </div>
                                <div class="flex items-center my-2">
                                    <div class="mx-1">
                                        <a href="/detail-kos/<?php echo $kost['slug']; ?>"
                                            class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-xl">Detail</a>
                                    </div>
                                    @auth
                                        <div class="mx-1">
                                            <form action="/detail-kos/{{ $kost->slug }}" method="post">
                                                @method('delete')
                                                @csrf
                                                <button type="submit"
                                                    class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-xl"
                                                    onclick="return confirm('Apakah anda yakin ingin menghapus?')">Hapus</button>
                                            </form>
                                        </div>
                                    @endauth
                                </div>
                            </div>

                        </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>


</x-layout>
