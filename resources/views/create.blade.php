<x-layout>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="lg:mx-10">
        <div class="bg-white lg:mx-20 lg:rounded-xl lg:shadow-md lg:mt-20 p-10">
            <form method="POST" action="/create" class="lg:mx-10" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <div class="pb-12">
                        <div class="mt-3 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                            <div class="sm:col-span-6 border-b border-gray-200 pb-6">
                                <p class="text-2xl font-bold">Form Menambahkan Info Kos</p>

                                <div class="sm:col-span-4 my-4">
                                    <label for="nama_kos" id="nama_kosan"
                                        class="block text-sm font-medium leading-6 text-gray-900">Nama
                                        Kos</label>
                                    <p class="text-sm text-gray-400">Anda dapat menggenerate nama kos dari nama pemilik
                                        kos.</p>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md flex space-x-2">
                                            <input type="text" name="nama_kos" id="nama_kos"
                                                value="<?php echo old('nama_kos'); ?>"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset  sm:text-sm sm:leading-6 " placeholder="">
                                            <button type="button" id="generateButton"
                                                class="font-medium text-white px-5 py-2 bg-blue-500 hover:bg-blue-600 rounded-xl">Generate</button>
                                            @error('nama_kos')
                                                <x-error>
                                                    {{ $message }}
                                                </x-error>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="hidden sm:col-span-4 my-4">
                                    <label for="nama_kos"
                                        class="block text-sm font-medium leading-6 text-gray-900">Slug</label>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md">
                                            <input type="text" name="slug" id="slug"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                placeholder="">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="sm:col-span-4 my-4">
                                    <label for="pemilik" class="block text-sm font-medium leading-6 text-gray-900">Nama
                                        Pemilik</label>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md">
                                            <input type="text" id="pemilik_kos" name="pemilik"
                                                value="<?php echo old('pemilik'); ?>"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                placeholder="">
                                            @error('pemilik')
                                                <x-error>
                                                    {{ $message }}
                                                </x-error>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <script>
                                    const pemilik = document.getElementById('pemilik_kos');
                                    const namaKos = document.getElementById('nama_kos');
                                    const generateButton = document.getElementById('generateButton');
                                
                                    function generateNamaKos() {
                                        namaKos.value = "Kos " + pemilik.value;
                                    }
                                
                                    generateButton.addEventListener('click', generateNamaKos);
                                </script>
                                

                                <div class="sm:col-span-4 my-4">
                                    <label for="telp_pemilik"
                                        class="block text-sm font-medium leading-6 text-gray-900">Nomor WA
                                        Pemilik</label>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md">
                                            <input type="text" name="telp_pemilik" id="telp_pemilik"
                                                value="<?php echo old('telp_pemilik'); ?>"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                placeholder="">

                                            @error('telp_pemilik')
                                                <x-error>
                                                    {{ $message }}
                                                </x-error>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-4 my-4">
                                    <label for="kamar_kosong"
                                        class="block text-sm font-medium leading-6 text-gray-900">Kamar
                                        kosong tersedia</label>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md">
                                            <input type="text" name="kamar_kosong" id="kamar_kosong"
                                                value="<?php echo old('kamar_kosong'); ?>"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                placeholder="">
                                            @error('kamar_kosong')
                                                <x-error>
                                                    {{ $message }}
                                                </x-error>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-6 flex">
                                    <div class="flex-1">
                                        <label for="lokasi"
                                            class="block text-sm font-medium leading-6 text-gray-900">Alamat
                                            Kos</label>
                                        <div class="mt-2">
                                            <div class="sm:max-w-md">
                                                <input type="text" name="lokasi" value="<?php echo old('lokasi'); ?>"
                                                    class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    placeholder="">

                                                @error('lokasi')
                                                    <x-error>
                                                        {{ $message }}
                                                    </x-error>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-1 ml-20">
                                        <label for="pinpoint"
                                            class="block text-sm font-medium leading-6 text-gray-900">Pinpoint</label>
                                        <div class="">
                                            <div class="sm:max-w-md mt-2">
                                                <div class="flex space-x-2">
                                                    <input type="text" name="pinpoint" id="pinpoint"
                                                        class="pl-3 block w-full sm:w-[300px] rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <a href="" id="maps"
                                                        class="py-2 px-5 rounded-xl bg-green-500 hover:bg-green-600 text-white font-medium"
                                                        style="display:none">Maps</a>
                                                </div>

                                                @error('pinpoint')
                                                    <x-error>
                                                        {{ $message }}
                                                    </x-error>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-6 flex mt-4">
                                    <div class="flex-1">
                                        <label for="harga"
                                            class="block text-sm font-medium leading-6 text-gray-900">Harga
                                            Kamar (PerBulan)</label>
                                        <p class="text-sm italic text-gray-500">Apabila tidak ada perbedaan harga,
                                            berikan harga
                                            sama pada field.</p>
                                        <div class="mt-2">
                                            <div class="flex rounded-xl sm:max-w-md">
                                                <input type="text" name="harga_min" placeholder="Harga minimal"
                                                    value=""{{ old('harga_min') }}
                                                    class="pl-2 mr-2 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                <input type="text" name="harga_max" placeholder="Harga maksimal"
                                                    value=""{{ old('harga_max') }}
                                                    class="pl-2 ml-2 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            </div>
                                        </div>
                                        @error('harga_min')
                                            <x-error>
                                                {{ $message }}
                                            </x-error>
                                        @enderror
                                        @error('harga_max')
                                            <x-error>
                                                {{ $message }}
                                            </x-error>
                                        @enderror
                                    </div>

                                    <div class="flex-1">
                                        <label for="tipe_bayar"
                                            class="block text-sm font-medium leading-6 text-gray-900">Tipe
                                            Pembayaran</label>
                                        <div class="mt-2">
                                            <select name="tipe_bayar"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                                <option class="rounded-xl">Bulanan</option>
                                                <option class="rounded-xl">Tahunan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sm:col-span-6 border-b border-gray-200 pb-6">
                                <p class="text-2xl font-bold">Batasan</p>
                                <div class="sm:col-span-6 my-4">
                                    <legend class="text-sm font-semibold leading-6 text-gray-900">Batasan Agama
                                    </legend>
                                    <div class="mt-4 flex space-x-8">
                                        <!-- Pilihan 1 -->
                                        <div class="flex items-center">
                                            <input id="muslim-saja" name="batasan_agama" type="radio"
                                                value="Muslim saja"
                                                {{ old('batasan_agama') == 'Muslim saja' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label for="muslim-saja"
                                                class="ml-2 text-sm leading-6 text-gray-900">Muslim
                                                saja</label>
                                        </div>
                                        <!-- Pilihan 2 -->
                                        <div class="flex items-center">
                                            <input id="semua-agama" name="batasan_agama" type="radio"
                                                value="Untuk semua agama" value="Untuk semua agama"
                                                {{ old('batasan_agama') == 'Untuk semua agama' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label for="semua-agama"
                                                class="ml-2 text-sm leading-6 text-gray-900">Diperbolehkan
                                                untuk
                                                semua
                                                agama</label>
                                        </div>
                                    </div>
                                </div>

                                @error('batasan_agama')
                                    <x-error>
                                        {{ $message }}
                                    </x-error>
                                @enderror

                                <fieldset>
                                    <legend class="text-sm font-semibold leading-6 text-gray-900">Tipe Kos</legend>
                                    <div class="mt-4 space-y-2">
                                        <div class="relative flex gap-x-3">
                                            <div class="flex h-6 items-center">
                                                <input id="comments" name="tipe_kos" type="radio"
                                                    value="Laki-Laki"{{ old('tipe_kos' == 'Laki-Laki' ? 'checked' : '') }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            </div>
                                            <div class="text-sm leading-6">
                                                <label class=" text-gray-900">Laki-Laki</label>
                                            </div>
                                        </div>
                                        <div class="relative flex gap-x-3">
                                            <div class="flex h-6 items-center">
                                                <input id="candidates" name="tipe_kos" type="radio"
                                                    value="Perempuan"{{ old('tipe_kos' == 'Perempuan' ? 'checked' : '') }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            </div>
                                            <div class="text-sm leading-6">
                                                <label class=" text-gray-900">Perempuan</label>
                                            </div>
                                        </div>
                                        <div class="relative flex gap-x-3">
                                            <div class="flex h-6 items-center">
                                                <input id="candidates" name="tipe_kos" type="radio"
                                                    value="Campur"{{ old('tipe_kos' == 'Campur' ? 'checked' : '') }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            </div>
                                            <div class="text-sm leading-6">
                                                <label for="candidates" class=" text-gray-900">Campur</label>
                                            </div>
                                        </div>
                                    </div>
                                    @error('tipe_kos')
                                        <x-error>
                                            {{ $message }}
                                        </x-error>
                                    @enderror
                                </fieldset>

                                <div class="sm:col-span-6">
                                    <legend class="text-sm font-semibold leading-6 mt-4 text-gray-900">Siapa saja yang
                                        boleh
                                        kos disitu?</legend>
                                    <div class="mt-4 flex space-x-8">
                                        <!-- Pilihan 1 -->
                                        <div class="flex items-center">
                                            <input id="umum" name="batasan_mahasiswa" type="radio"
                                                value="umum"{{ old('batasan_mahasiswa') == 'umum' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label for="umum"
                                                class="ml-2 text-sm leading-6 text-gray-900">Umum</label>
                                        </div>
                                        <!-- Pilihan 2 -->
                                        <div class="flex items-center">
                                            <input id="" name="batasan_mahasiswa" type="radio"
                                                value="Khusus Mahasiswa STIS"{{ old('batasan_mahasiswa') == 'Khusus Mahasiswa STIS' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label for="khusus-stis"
                                                class="ml-2 text-sm leading-6 text-gray-900">Khusus
                                                mahasiswa Polstat STIS</label>
                                        </div>

                                    </div>
                                    @error('batasan_mahasiswa')
                                        <x-error>
                                            {{ $message }}
                                        </x-error>
                                    @enderror
                                </div>
                            </div>

                            <div class="sm:col-span-6 border-b border-gray-200 pb-6">
                                <p class="text-2xl font-bold">Detail Kamar</p>
                                <div class="sm:col-span-4 mt-4">
                                    <label for="luas"
                                        class="block text-sm font-medium leading-6 text-gray-900">Luas
                                        Kamar</label>
                                    <div class="mt-2">
                                        <div class="flex rounded-xl sm:max-w-md">
                                            <input type="number" name="panjang" placeholder="Panjang"
                                                value="{{ old('panjang') }}" step="0.01"
                                                class="pl-3 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-200 sm:text-sm sm:leading-6">
                                            <input type="number" name="lebar" placeholder="Lebar"
                                                value="{{ old('lebar') }}" step="0.01"
                                                class="ml-2 pl-3 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-200 sm:text-sm sm:leading-6">
                                        </div>
                                    </div>
                                    @error('panjang')
                                        <x-error>
                                            {{ $message }}
                                        </x-error>
                                    @enderror
                                    @error('lebar')
                                        <x-error>
                                            {{ $message }}
                                        </x-error>
                                    @enderror
                                </div>



                                <div class="sm:col-span-6 flex mt-4">
                                    <div class="flex-1">
                                        <label for="listrik"
                                            class="block text-sm font-medium leading-6 text-gray-900">Besar
                                            daya listrik (VA / Watt)</label>

                                        <div class="mt-2">
                                            <div class="sm:max-w-md">
                                                <input type="text" name="watt_listrik"
                                                    value=""{{ old('watt_listrik') }}
                                                    class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    placeholder="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex-1 ml-4">
                                        <label for="country"
                                            class="block text-sm font-medium leading-6 text-gray-900">Tipe
                                            Pembayaran</label>
                                        <div class="mt-2">
                                            <select id="country" name="s_listrik" autocomplete="country-name"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                                <option>Sudah termasuk biaya kos</option>
                                                <option>Di luar biaya kos</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="sm:col-span-6 mt-4">
                                    <legend class="text-sm font-semibold leading-6 text-gray-900">Kamar mandi</legend>
                                    <div class="mt-4 flex space-x-8">
                                        <!-- Pilihan 1 -->
                                        <div class="flex items-center">
                                            <input name="s_kamar_mandi" type="radio"
                                                value="Dalam"{{ old('status_kamar_mandi') == 'Dalam' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label
                                                class="ml-2 text-sm font-medium leading-6 text-gray-900">Dalam</label>
                                        </div>
                                        <!-- Pilihan 2 -->
                                        <div class="flex items-center">
                                            <input name="s_kamar_mandi" type="radio"
                                                value="Luar"{{ old('status_kamar_mandi') == 'Luar' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label
                                                class="ml-2 text-sm font-medium leading-6 text-gray-900">Luar</label>
                                        </div>
                                    </div>
                                    @error('s_kamar_mandi')
                                        <x-error>
                                            {{ $message }}
                                        </x-error>
                                    @enderror
                                </div>

                                <div class="space-y-6 mt-4">
                                    <!-- Grup Pendingin -->


                                    <!-- Grup Fasilitas Tambahan -->
                                    <div>
                                        <legend class="text-sm font-semibold leading-6 text-gray-900">Fasilitas
                                            Tambahan
                                        </legend>
                                        <div class="mt-2 space-y-2">
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="ac" name="s_ac" type="checkbox"
                                                    value="Tersedia"{{ old('s_ac') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="ac" class="text-sm text-gray-900">AC</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="kipas" name="s_kipasangin" type="checkbox"
                                                    value="Tersedia"{{ old('s_kipas') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="kipas" class="text-sm text-gray-900">Kipas
                                                    angin</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="wifi" name="s_kasur" type="checkbox"
                                                    value="Tersedia"{{ old('s_kasur') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="wifi" class="text-sm text-gray-900">Kasur</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="wifi" name="s_mejabelajar" type="checkbox"
                                                    value="Tersedia"{{ old('s_mejabelajar') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="wifi" class="text-sm text-gray-900">Meja
                                                    belajar</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="wifi" name="s_wifi" type="checkbox"
                                                    value="Tersedia"{{ old('s_wifi') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="wifi" class="text-sm text-gray-900">Wi-Fi</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="wifi" name="s_parkir" type="checkbox"
                                                    value="Tersedia"{{ old('s_parkir') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="wifi" class="text-sm text-gray-900">Parkiran
                                                    motor</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="tv" name="s_dapur" type="checkbox"
                                                    value="Tersedia"{{ old('s_dapur') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="tv" class="text-sm text-gray-900">Dapur
                                                    bersama</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="tv" name="s_lemari" type="checkbox"
                                                    value="Tersedia"{{ old('s_lemari') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="tv" class="text-sm text-gray-900">Lemari</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="tv" name="s_kulkas" type="checkbox"
                                                    value="Tersedia"{{ old('s_kulkas') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="tv" class="text-sm text-gray-900">Kulkas</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="tv" name="s_jemuran" type="checkbox"
                                                    value="Tersedia"{{ old('s_jemuran') == 'Tersedia' ? 'checked' : '' }}
                                                    value="Tersedia"
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="tv" class="text-sm text-gray-900">Tempat
                                                    Jemuran</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="tv" name="s_rooftop" type="checkbox"
                                                    value="Tersedia"{{ old('s_rooftop') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="tv" class="text-sm text-gray-900">Rooftop</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="tv" name="s_mesincuci" type="checkbox"
                                                    value="Tersedia"{{ old('s_mesincuci') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="tv" class="text-sm text-gray-900">Mesin
                                                    cuci</label>
                                            </div>
                                            <div class="relative flex gap-x-3 items-center">
                                                <input id="tv" name="s_ventilasi" type="checkbox"
                                                    value="Tersedia"{{ old('s_ventilasi') == 'Tersedia' ? 'checked' : '' }}
                                                    class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                <label for="tv" class="text-sm text-gray-900">Ventilasi</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-span-full mt-4">
                                    <label for="about"
                                        class="block text-sm font-medium leading-6 text-gray-900">Keterangan
                                        Tambahan</label>
                                    <div class="mt-2">
                                        <textarea id="about" name="deskripsi" rows="3" value=""{{ old('deskripsi') }}
                                            class="block w-full rounded-xl border-0 p-2 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"></textarea>
                                    </div>
                                    <p class="mt-3 text-sm leading-6 text-gray-600">Tambahkan keterangan yang belum
                                        tercakup
                                        dalam form.</p>
                                </div>
                            </div>

                            <div class="col-span-full">

                                <label for="cover-photo"
                                    class="block text-sm font-medium leading-6 text-gray-900">Foto Kos-Kosan</label>
                                <div
                                    class="mt-2 justify-center rounded-lg border border-dashed border-gray-900/25 px-6 py-10">
                                    <img class="img-preview img-fluid" alt="">
                                    <div class="text-center">
                                        <svg id="gambar-euy" class="mx-auto h-12 w-12 text-gray-300"
                                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd"
                                                d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <div class="mt-4 text-sm leading-6 text-gray-600">
                                            <label for="file-upload"
                                                class="relative cursor-pointer rounded-xl bg-blue-100 font-semibold text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-blue-200 focus-within:ring-offset-2 p-2">
                                                <span id="ket" class="px-2">Upload file</span>
                                                <input id="file-upload" name="foto" type="file"
                                                    class="sr-only" onchange="previewImg()">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        const pp = document.getElementById("pinpoint");
                        const maps = document.getElementById("maps");

                        function updateMapsLink() {
                            const value = pp.value.trim();
                            if (value !== "") {
                                maps.style.display = "block";
                                // Set the href attribute for Google Maps search
                                maps.href = pp.value;
                            } else {
                                maps.style.display = "none";
                            }
                        }

                        // Add event listener to input field
                        pp.addEventListener("input", updateMapsLink);

                        // Initial check for page load
                        updateMapsLink();

                        document.addEventListener('DOMContentLoaded', function() {
                            const nama_kos = document.querySelector('#nama_kos');
                            const slug = document.querySelector('#slug');

                            if (nama_kos) {
                                nama_kos.addEventListener('input', function() {
                                    console.log('Input value:', nama_kos.value); // Menampilkan nilai input
                                    fetch(`/create/checkSlug?nama_kos=${encodeURIComponent(nama_kos.value)}`)
                                        .then(response => response.json())
                                        .then(data => {
                                            console.log('Received data:', data); // Menampilkan data dari server
                                            if (slug) {
                                                slug.value = data.slug;
                                            } else {
                                                console.error('Slug input not found');
                                            }
                                        })
                                        .catch(error => console.error('Error:', error));
                                });
                            } else {
                                console.error('Nama kos input not found');
                            }
                        });

                        function previewImg() {


                            const image = document.querySelector('#file-upload');
                            const imgPreview = document.querySelector('.img-preview');

                            document.getElementById('ket').innerText = "Ganti Foto";
                            document.getElementById('gambar-euy').style.display = 'none';

                            imgPreview.style.display = 'block';
                            const oFReader = new FileReader();

                            oFReader.readAsDataURL(image.files[0]);
                            oFReader.onload = function(oFREvent) {
                                imgPreview.src = oFREvent.target.result;
                            }


                        }
                    </script>





                    {{-- <div class="col-span-full">
                                <label for="photo" class="block text-sm font-medium leading-6 text-gray-900">Photo</label>
                                <div class="mt-2 flex items-center gap-x-3">
                                    <svg class="h-12 w-12 text-gray-300" viewBox="0 0 24 24" fill="currentColor"
                                        aria-hidden="true">
                                        <path fill-rule="evenodd"
                                            d="M18.685 19.097A9.723 9.723 0 0021.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 003.065 7.097A9.716 9.716 0 0012 21.75a9.716 9.716 0 006.685-2.653zm-12.54-1.285A7.486 7.486 0 0112 15a7.486 7.486 0 015.855 2.812A8.224 8.224 0 0112 20.25a8.224 8.224 0 01-5.855-2.438zM15.75 9a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <button type="button"
                                        class="rounded-xl bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-200 hover:bg-gray-50">Change</button>
                                </div>
                            </div>  --}}



                    <div class="border-b">
                        <div class="mt-10 space-y-10">


                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-x-6 pb-10">
                    <button type="submit"
                        class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Kirim</button>
                </div>
            </form>

        </div>
    </div>

</x-layout>
