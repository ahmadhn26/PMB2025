<x-layout>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="mx-10">
        <div class="bg-white mx-5 lg:mx-10 rounded-xl shadow-md my-5 md:my-10 md:p-10">
            <div class="md:space-x-5 md:flex justify-center">
                <img class="px-20 md:px-0 md:w-[20%] object-scale-down self-center"
                    src="https://xath.site/storage/foto/pmb_logo.png" alt="">
                <div class="m-0 p-4 space-y-5">
                    <p class="text-2xl font-bold">Tentang PMB STIS</p>
                    <p class="">PMB 2024 (Penyambutan Mahasiswa Baru) adalah acara tahunan kerjasama
                        ROHIS,
                        ROHKRIS, dan ROHIN yang bergerak untuk menyambut dan memberi pendampingan kepada
                        mahasiswa baru. PMB 2024 memiliki 3 fokus kegiatan, yaitu Pendampingan, Pembinaan,
                        dan Pelayanan. PMB 2024 membawa semangat persaudaraan di lingkungan baru serta
                        bertekad menjadi pusat berbagai kegiatan yang memudahkan mahasiswa baru untuk
                        beradaptasi di lingkungan kampus.</p>
                    <div class="flex space-x-5">
                        <a class="bg-blue-100 px-5 py-2 text-blue-500 font-medium hover:text-blue-600 hover:bg-blue-200 rounded-xl "
                            href="https://drive.google.com/file/d/1K6P4z07pCONQoaxGPvJdLHTsvte69C01/view?usp=sharing">Guidebook</a>
                        <a class="bg-blue-100 px-5 py-2 text-blue-500 font-medium hover:text-blue-600 hover:bg-blue-200 rounded-xl "
                            href="https://pkkmb.stis.ac.id/">Website PKKMB</a>
                        <a class="bg-blue-100 px-5 py-2 text-blue-500 font-medium hover:text-blue-600 hover:bg-blue-200 rounded-xl "
                            href="https://docs.google.com/spreadsheets/d/12R9RGnoeDxC5CB2-sIUUwps_AoChfp0_v7rbJ7TZ7hU/edit?usp=sharing">Spreadsheet Kos</a>
                    </div>
                </div>
            </div>

        </div>
        <div class="bg-white mx-5 lg:mx-10 rounded-xl shadow-md my-5 md:my-10 md:p-10">
            <div class="p-4">
                <p class="text-2xl font-bold mb-4">Tentang Website Ini</p>
                <p class="mb-4">Ini adalah website pertama dari PMB Polstat STIS. Di website ini kalian dapat mencari
                    informasi kos-kosan.</p>

                <p class="mt-2 text-xl font-medium mb-2">Petunjuk Penggunaan Website</p>
                <ol class="list-decimal list-inside space-y-2 pl-4">
                    <li>Pengguna cukup masuk ke menu Info Kos, tidak perlu login</li>
                    <li>Terdapat beberapa filter yang bisa dicoba:
                        <ol class="list-[lower-alpha] list-inside pl-5 space-y-1">
                            <li>Pencarian</li>
                            <li>Range Harga</li>
                            <li>Fasilitas</li>
                            <li>Tipe kos lainnya</li>
                        </ol>
                    </li>
                    <li>Terdapat fitur tambahan:
                        <ol class="list-[lower-alpha] list-inside pl-5 space-y-1">
                            <li>Beberapa alamat kos bisa diklik yang langsung terhubung ke Google Maps</li>
                            <li>No HP pemilik kos bisa diklik langsung menuju WhatsApp pemilik kos</li>
                        </ol>
                    </li>
                    <li>Untuk ketersediaan kamar kos tidak selalu benar, maka kami berharap untuk menghubungi pemilik
                        kos
                        dan berbincang-bincang via WhatsApp</li>
                    <li>Setelah mendapat kos yang diinginkan dan sudah menetap, harap segera menghubungi contact person
                        yang
                        ada di bawah</li>
                        <div class="flex space-x-5">
                    <a class="bg-blue-100 px-5 py-2 text-blue-500 font-medium hover:text-blue-600 hover:bg-blue-200 rounded-xl"
                            href="https://wa.me/6281275266488/">081275266488 (Akmil)</a>
                            </div>
                </ol>
                <p class="italic text-sm mt-5">Versi 1.0.3 Limited Beta</p>
            </div>
        </div>
    </div>

    <script></script>

</x-layout>
