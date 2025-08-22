<x-layout>

    <style>
    </style>


    <div class="mx-3 lg:mx-20">
        <div class="flex justify-start mt-10 lg:mt-20">
            <a href="/info-kos" class="text-indigo font-md text-indigo-600">Info Kos <span class="text-gray-500">/
                    {{ $kost->nama_kos }}</span> </a>

        </div>
        <div class="bg-white mt-5 rounded-xl">
            <div class="pt-6">
                <nav aria-label="Breadcrumb" class="mx-10 lg:mx-20">
                </nav>

                <!-- Image gallery -->
                <div class="mx-auto mt-6 max-w-2xl sm:px-6">
                    <img src="{{ asset('storage/' . $kost->foto) }}" alt="Model wearing plain gray basic tee."
                        class="h-full w-full object-cover object-center">
                </div>

                <!-- Product info -->
                <div
                    class="mx-auto max-w-2xl px-4 pb-16 pt-10 sm:px-6 lg:grid lg:max-w-7xl lg:grid-cols-3 lg:grid-rows-[auto,auto,1fr] lg:gap-x-8 lg:px-8 lg:pb-24 lg:pt-16">
                    <div class="lg:col-span-2 lg:border-r lg:border-gray-200 lg:pr-8">
                        <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $kost['nama_kos'] }}
                        </h1>
                        <a href="{{ $kost['pinpoint'] == 'Tidak tahu' ? '' : $kost['pinpoint'] }}"
                            class="mt-1 mb-4">{{ $kost['lokasi'] }}</a>
                    </div>

                    <!-- Options -->
                    <div class="mt-4 lg:row-span-3 lg:mt-0">
                        <div class="border-b border-gray-200 pb-5">
                            <p class="text-3xl font-bold tracking-tight text-gray-900">
                                Rp{{ $kost['harga_min'] == $kost['harga_max'] ? $kost['harga_min'] : $kost['harga_min'] . '-' . $kost['harga_max'] }}
                                <span class="text-sm regular font-medium">/bulan</span>
                            </p>
                            <p class="italic">Pembayaran {{ $kost['tipe_bayar'] }}</p>
                            <p class="{{ $kost->kamar_kosong == 0 ? 'text-red-500' : 'text-green-500' }}">
                                {{ $kost->kamar_kosong == 0 ? 'Kamar habis' : 'Tersedia ' . $kost->kamar_kosong }}
                                kamar.
                            </p>

                        </div>
                        <!-- Reviews -->


                        <form class="mt-4">
                            <!-- Colors -->
                            <div class="mt-4">
                                <div class="justify-between font-medium border-gray-200 border-b pb-4">
                                    <h3 class="text-sm text-gray-900">Batasan</h3>
                                    <div class="flex justify-between borderrounded-md mt-2 overflow-hidden">
                                        <x-mahasiswa-svg class="flex-shrink-0"
                                            style="<?php echo $kost['s_mahasiswa'] == 'Khusus mahasiswa Polstat STIS' ? '' : 'display:none;'; ?>"></x-mahasiswa-svg>
                                        <x-muslim-svg class="flex-shrink-0" style="<?php echo $kost['batasan_agama'] == 'Muslim saja' ? '' : 'display:none;'; ?>"></x-muslim-svg>
                                        <x-pria-svg class="flex-shrink-0" style="<?php echo $kost['tipe_kos'] == 'Laki-Laki' ? '' : 'display:none;'; ?>"></x-pria-svg>
                                        <x-wanita-svg class="flex-shrink-0" style="<?php echo $kost['tipe_kos'] == 'Perempuan' ? '' : 'display:none;'; ?>"></x-wanita-svg>
                                        <x-campuran-svg class="flex-shrink-0"
                                            style="<?php echo $kost['tipe_kos'] == 'Campur' ? '' : 'display:none;'; ?>"></x-campuran-svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Sizes -->
                            <div class="mt-5">
                                <div class="justify-between">
                                    <h3 class="text-sm font-medium text-gray-900">Pemilik</h3>
                                    <a href="https://wa.me/<?php echo $kost['telp_pemilik']; ?>"
                                        class="flex justify-between mt-4 border shadow-sm hover:bg-gray-50 border-gray-200 px-3 py-3 rounded-md">
                                        <div>
                                            <p class="text-2xl font-medium">{{ $kost['pemilik'] }}</p>
                                            <p class="">{{ $kost['telp_pemilik'] }}</p>
                                        </div>
                                        <img src="https://seeklogo.com/images/W/whatsapp-logo-0DBD89C8E2-seeklogo.com.png"
                                            class="h-10" alt="">
                                    </a>
                                </div>
                            </div>



                            <a href="{{ $kost->pinpoint }}"
                                class="mt-10 flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Buka
                                di Maps</a>
                        </form>
                    </div>

                    <div
                        class="py-10 lg:col-span-2 lg:col-start-1 lg:border-r lg:border-gray-200 lg:pb-16 lg:pr-8 lg:pt-6">
                        <!-- Description and details -->
                        <div>
                            <h3 class="sr-only" style="display: none">Deskripsi</h3>

                            <div class="space-y-6 pb-5 border-b border-gray-100">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">Informasi Kamar</h3>
                                    <div class="flex justify-between">
                                        <x-ac-svg style="<?php echo $kost['s_ac'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-ac-svg>
                                        <x-kipas-svg style="<?php echo $kost['s_kipasangin'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-kipas-svg>
                                        <x-kasur-svg style="<?php echo $kost['s_kasur'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-kasur-svg>
                                        <x-mesincuci-svg style="<?php echo $kost['s_mesincuci'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-mesincuci-svg>
                                        <x-listrik-svg style="<?php echo $kost['s_listrik'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-listrik-svg>
                                        <x-ventilasi-svg style="<?php echo $kost['s_ventilasi'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-ventilasi-svg>
                                        <x-mejabelajar-svg style="<?php echo $kost['s_mejabelajar'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-mejabelajar-svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">Fasilitas</h3>
                                    <div class="flex justify-between">
                                        <x-wifi-svg style="<?php echo $kost['s_wifi'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-wifi-svg>
                                        <x-parkir-svg style="<?php echo $kost['s_parkir'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-parkir-svg>
                                        <x-dapur-svg style="<?php echo $kost['s_dapur'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-dapur-svg>
                                        <x-jemuran-svg style="<?php echo $kost['s_jemuran'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-jemuran-svg>

                                        <x-mesincuci-svg style="<?php echo $kost['s_mesincuci'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-mesincuci-svg>
                                        <x-listrik-svg style="<?php echo $kost['s_listrik'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-listrik-svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">Fasilitas Lainnya</h3>
                                    <ul class="text-sm">
                                        <li class="{{ $kost['s_lemari'] == 'Tersedia' ? '' : 'hidden' }}">Lemari</li>
                                        <li class="{{ $kost['s_kulkas'] == 'Tersedia' ? '' : 'hidden' }}">Kulkas</li>
                                        <li class="{{ $kost['s_rooftop'] == 'Tersedia' ? '' : 'hidden' }}">Rooftop</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10">
                            <h3 class="text-sm font-medium text-gray-900">Keterangan tambahan</h3>

                            <div class="mt-4 text-sm">
                                {{ $kost['deskripsi'] }}
                            </div>
                            <p class="mt-2 italic text-gray-400 text-sm">Terakhir diupdate : {{ $kost['updated_at'] }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
</x-layout>
