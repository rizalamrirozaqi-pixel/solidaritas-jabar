<?php
use yii\helpers\Url;
$this->title = "Web Design";
?>

<div class="min-h-screen flex flex-col">
    <section class="relative h-[60vh] bg-cover bg-center" style="background-image: url('/assets/img/services/bg-web-design.webp');">
        <div class="absolute inset-0 bg-black/40"></div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            
            <div class="mb-16">
                <h1 class="text-4xl text-gray-900 mb-6 ">Web Desain</h1>
                <p class="text-lg text-gray-600 ">
                    Di era digital, website adalah gerbang utama interaksi antara institusi Anda dengan dunia. Kami merancang dan mengembangkan website yang tidak hanya indah secara visual, tetapi juga fungsional, cepat, dan mudah diakses, untuk memperkuat citra dan menyederhanakan layanan Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md border text-center">
                    <div class="text-4xl text-blue-500 mb-4"><i class="fa-solid fa-object-group"></i></div>
                    <h3 class=" text-xl text-gray-800 mb-2">Desain UI/UX Strategis</h3>
                    <p class="text-gray-600 text-sm">Kami merancang antarmuka (UI) yang modern dan pengalaman pengguna (UX) yang intuitif, memastikan setiap pengunjung dapat menemukan informasi dengan mudah.</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md border text-center">
                    <div class="text-4xl text-blue-500 mb-4"><i class="fa-solid fa-code"></i></div>
                    <h3 class=" text-xl text-gray-800 mb-2">Pengembangan Responsif</h3>
                    <p class="text-gray-600 text-sm">Setiap baris kode kami tulis dengan presisi untuk menghasilkan website yang tampil sempurna di semua perangkat, mulai dari desktop hingga smartphone.</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md border text-center">
                    <div class="text-4xl text-blue-500 mb-4"><i class="fa-solid fa-rocket"></i></div>
                    <h3 class=" text-xl text-gray-800 mb-2">Optimasi Performa & SEO</h3>
                    <p class="text-gray-600 text-sm">Kami memastikan website Anda dimuat dengan cepat dan teroptimasi untuk mesin pencari (SEO), sehingga lebih mudah ditemukan oleh target audiens Anda.</p>
                </div>
            </div>
            
            <div class="mt-20 text-center">
                <h2 class="text-3xl text-center text-gray-800 mb-4 ">Proses Kerja Kami</h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto mb-12">
                    Kami menerapkan alur kerja yang terstruktur untuk memastikan hasil terbaik.
                </p>
                <div class="flex flex-col md:flex-row justify-center items-center gap-4 md:gap-0">
                    <div class="flex items-center flex-col md:flex-row">
                        <div class="p-4 bg-blue-100 rounded-full text-blue-600"><i class="fa-solid fa-magnifying-glass"></i></div>
                        <span class="mt-2 md:mt-0 md:ml-2  text-gray-700">Riset & Analisis</span>
                    </div>
                    <div class="h-px w-12 bg-gray-300 mx-4 hidden md:block"></div>
                    <div class="transform rotate-90 md:rotate-0 text-gray-400 my-2 md:my-0"><i class="fa-solid fa-chevron-right"></i></div>
                    
                    <div class="flex items-center flex-col md:flex-row">
                        <div class="p-4 bg-blue-100 rounded-full text-blue-600"><i class="fa-solid fa-palette"></i></div>
                        <span class="mt-2 md:mt-0 md:ml-2  text-gray-700">Desain UI/UX</span>
                    </div>
                    <div class="h-px w-12 bg-gray-300 mx-4 hidden md:block"></div>
                    <div class="transform rotate-90 md:rotate-0 text-gray-400 my-2 md:my-0"><i class="fa-solid fa-chevron-right"></i></div>

                    <div class="flex items-center flex-col md:flex-row">
                        <div class="p-4 bg-blue-100 rounded-full text-blue-600"><i class="fa-solid fa-laptop-code"></i></div>
                        <span class="mt-2 md:mt-0 md:ml-2  text-gray-700">Pengembangan</span>
                    </div>
                    <div class="h-px w-12 bg-gray-300 mx-4 hidden md:block"></div>
                    <div class="transform rotate-90 md:rotate-0 text-gray-400 my-2 md:my-0"><i class="fa-solid fa-chevron-right"></i></div>

                    <div class="flex items-center flex-col md:flex-row">
                        <div class="p-4 bg-blue-100 rounded-full text-blue-600"><i class="fa-solid fa-flag-checkered"></i></div>
                        <span class="mt-2 md:mt-0 md:ml-2  text-gray-700">Peluncuran & Maintenance</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="pemda" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <h2 class="text-3xl text-center text-gray-800 mb-12">Galeri Project Kami</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 auto-rows-[220px]">

            <!-- Palangka Raya -->
            <a href="https://palangkaraya.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
                <img src="/assets/img/service-details/web-desain/palangkaraya.png" alt="Kota Palangka Raya" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kota Palangka Raya</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkot</p>
                </div>
            </a>

            <!-- Banjarmasin -->
            <a href="https://banjarmasinkota.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/banjarmasin.png" alt="Kota Banjarmasin" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kota Banjarmasin</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkot</p>
                </div>
            </a>

            <!-- Kabupaten Banjar -->
            <a href="https://banjarkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/banjar-kab.png" alt="Kabupaten Banjar" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Banjar</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Kota Banjar (Jabar) -->
            <a href="https://banjarkota.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/banjar-kota.png" alt="Kota Banjar" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kota Banjar</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkot</p>
                </div>
            </a>

            <!-- Sukoharjo -->
            <a href="https://sukoharjokab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
                <img src="/assets/img/service-details/web-desain/sukoharjo-kab.png" alt="Kabupaten Sukoharjo" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Sukoharjo</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Salatiga -->
            <a href="https://salatiga.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/salatiga.png" alt="Kota Salatiga" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kota Salatiga</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkot</p>
                </div>
            </a>

            <!-- Banjarnegara -->
            <a href="https://banjarnegarakab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/banjarnegara.png" alt="Kabupaten Banjarnegara" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Banjarnegara</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Grobogan -->
            <a href="https://grobogan.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/grobogan.png" alt="Kabupaten Grobogan" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Grobogan</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Kendal -->
            <a href="https://kendalkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
                <img src="/assets/img/service-details/web-desain/kendal.png" alt="Kabupaten Kendal" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Kendal</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Demak -->
            <a href="https://demakkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/demak.png" alt="Kabupaten Demak" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Demak</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Ngawi -->
            <a href="https://ngawikab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/ngawi.png" alt="Kabupaten Ngawi" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Ngawi</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Kota Yogyakarta -->
            <a href="https://jogjakota.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/yogyakarta-kota.png" alt="Kota Yogyakarta" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kota Yogyakarta</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkot</p>
                </div>
            </a>

            <!-- Sleman -->
            <a href="https://sleman.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/sleman.png" alt="Kabupaten Sleman" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Sleman</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Tegal (Kota) -->
            <a href="https://tegal.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
                <img src="/assets/img/service-details/web-desain/tegal-kota.png" alt="Kota Tegal" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kota Tegal</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkot</p>
                </div>
            </a>

            <!-- Berau -->
            <a href="https://beraukab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/berau.png" alt="Kabupaten Berau" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Berau</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Semarang (Kab) -->
            <a href="https://semarangkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/semarang-kab.png" alt="Kabupaten Semarang" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Semarang</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Kupang (Kab) -->
            <a href="https://kupangkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
                <img src="/assets/img/service-details/web-desain/kupang-kab.png" alt="Kabupaten Kupang" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Kupang</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Muara Enim -->
            <a href="https://muaraenimkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/muara-enim.png" alt="Kabupaten Muara Enim" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Muara Enim</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Empat Lawang -->
            <a href="https://empatlawangkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/empat-lawang.png" alt="Kabupaten Empat Lawang" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Empat Lawang</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Melawi -->
            <a href="https://melawikab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/melawi.png" alt="Kabupaten Melawi" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Melawi</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Boyolali -->
            <a href="https://boyolali.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
                <img src="/assets/img/service-details/web-desain/boyolali.png" alt="Kabupaten Boyolali" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Boyolali</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Lubuklinggau (Kota) -->
            <a href="https://lubuklinggaukota.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/lubuklinggau.png" alt="Kota Lubuklinggau" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kota Lubuklinggau</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkot</p>
                </div>
            </a>

            <!-- Kotawaringin Timur -->
            <a href="https://kotimkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/kotawaringin-timur.png" alt="Kabupaten Kotawaringin Timur" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Kotawaringin Timur</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Serang (Kab) -->
            <a href="https://serangkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/serang-kab.png" alt="Kabupaten Serang" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Serang</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Banjarbaru (Kota) -->
            <a href="https://banjarbarukota.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
                <img src="/assets/img/service-details/web-desain/banjarbaru.png" alt="Kota Banjarbaru" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kota Banjarbaru</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkot</p>
                </div>
            </a>

            <!-- Pinrang -->
            <a href="https://pinrangkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/pinrang.png" alt="Kabupaten Pinrang" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Pinrang</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Sawahlunto (Kota) -->
            <a href="https://sawahlunto.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/sawahlunto.png" alt="Kota Sawahlunto" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kota Sawahlunto</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkot</p>
                </div>
            </a>

            <!-- Deli Serdang -->
            <a href="https://deliserdangkab.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                <img src="/assets/img/service-details/web-desain/deli-serdang.png" alt="Kabupaten Deli Serdang" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Kabupaten Deli Serdang</h3>
                <p class="text-sm opacity-80">Website Resmi Pemkab</p>
                </div>
            </a>

            <!-- Jawa Tengah (Provinsi) -->
            <a href="https://jatengprov.go.id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg ">
                <img src="/assets/img/service-details/web-desain/jawa-tengah.png" alt="Provinsi Jawa Tengah" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                <div class="absolute bottom-0 p-4 text-white">
                <h3 class="text-lg ">Provinsi Jawa Tengah</h3>
                <p class="text-sm opacity-80">Portal Resmi Provinsi</p>
                </div>
            </a>


            </div>
        </div>
    </section>

    <section id="penawaran" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-4xl md:text-5xl text-gray-800 mb-4">Program & Penawaran</h2>
                <p class="text-lg text-gray-600">Dari magang hingga penawaran layanan—kami hadir untuk mendukung kebutuhan Anda.</p>
            </div>
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2  ">
                <!-- Program Internship -->
                <div class="relative bg-cover bg-center rounded-2xl shadow-xl overflow-hidden group/card "
                    style="background-image: url('<?= Url::to('@web/assets/img/intern.webp') ?>');">
                    <div class="absolute inset-0 bg-black/70 transition duration-500"></div>
                    <div class="relative z-10 flex flex-col justify-end h-72 p-6">
                        <h3 class="text-2xl mb-3 text-white">Program Internship</h3>
                        <p class="text-sm text-slate-200 mb-5">Belajar langsung dalam dunia IT & software development.</p>
                        <a href="<?= Url::to(['form/form-magang']) ?>" 
                            class="inline-flex group/a items-center justify-center gap-2 px-4 py-2 rounded-full border-white border-1 hover:bg-white text-white hover:text-gray-900 shadow transition-all">
                                <span class="group-hover/a:text-gray-900">Daftar Sekarang</span>
                                <i class="group-hover/a:ml-2 transition-all duration-300 group-hover/a:text-gray-900 fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Jadwalkan Kunjungan  ---->
                <div class="relative bg-cover bg-center rounded-2xl shadow-lg overflow-hidden group/card"
                    style="background-image: url('<?= Url::to('@web/assets/img/kantor.webp') ?>');">
                    <div class="absolute inset-0 bg-black/70 transition duration-500"></div>
                    <div class="relative z-10 flex flex-col justify-end h-72 p-6">
                        <h3 class="text-2xl mb-3 text-white">Jadwalkan Kunjungan</h3>
                        <p class="text-sm text-slate-200 mb-5">Diskusikan kebutuhan Anda langsung di kantor Diginet Media.</p>
                        <a href="<?= Url::to(['form/form-kunjungan-kantor']) ?>" 
                            class="inline-flex group/a items-center justify-center gap-2 px-4 py-2 rounded-full border-white border-1 hover:bg-white text-white hover:text-gray-900 shadow transition-all">
                            <span class="group-hover/a:text-gray-900">Ajukan Kunjungan</span>
                            <i class="group-hover/a:ml-2 transition-all duration-300 group-hover/a:text-gray-900 fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Katalog -->
                <div class="relative bg-cover bg-center rounded-2xl shadow-lg overflow-hidden group/card"
                    style="background-image: url('<?= Url::to('@web/assets/img/katalog.webp') ?>');">
                    <div class="absolute inset-0 bg-black/70 transition duration-500"></div>
                    <div class="relative z-10 flex flex-col justify-end h-72 p-6">
                        <h3 class="text-2xl mb-3 text-white">Jelajahi Katalog</h3>
                        <p class="text-sm text-slate-200 mb-5">Temukan informasi lengkap tentang produk & solusi kami.</p>
                        <a href="<?= Url::to(['form/form-katalog']) ?>" 
                            class="inline-flex group/a items-center justify-center gap-2 px-4 py-2 rounded-full border-white border-1 hover:bg-white text-white hover:text-gray-900 shadow transition-all">
                            <span class="group-hover/a:text-gray-900">Minta Katalog</span>
                            <i class="group-hover/a:ml-2 transition-all duration-300 group-hover/a:text-gray-900 fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Demo Project -->
                <div class="relative bg-cover bg-center rounded-2xl shadow-lg overflow-hidden group/card"
                    style="background-image: url('<?= Url::to('@web/assets/img/demo.webp') ?>');">
                    <div class="absolute inset-0 bg-black/70 transition duration-500"></div>
                    <div class="relative z-10 flex flex-col justify-end h-72 p-6">
                        <h3 class="text-2xl mb-3 text-white">Demo Project</h3>
                        <p class="text-sm text-slate-200 mb-5">Simulasi solusi kami sesuai kebutuhan Anda.</p>
                        <a href="<?= Url::to(['form/form-demo-project']) ?>" 
                            class="inline-flex group/a items-center justify-center gap-2 px-4 py-2 rounded-full border-white border-1 hover:bg-white text-white hover:text-gray-900 shadow transition-all">
                            <span class="group-hover/a:text-gray-900">Minta Demo</span>
                            <i class="group-hover/a:ml-2 transition-all duration-300 group-hover/a:text-gray-900 fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                
                <div class="relative bg-cover bg-center rounded-2xl shadow-lg overflow-hidden group/card"
                    style="background-image: url('<?= Url::to('@web/assets/img/kontak.webp') ?>');">
                    <div class="absolute inset-0 bg-black/70 transition duration-500"></div>
                    <div class="relative z-10 flex flex-col justify-end h-72 p-6">
                        <h3 class="text-2xl mb-3 text-white">Kontak Kami</h3>
                        <p class="text-sm text-slate-200 mb-5">Informasi lebih lanjut? Hubungi kami sekarang.</p>
                        <a href="<?= Url::to(['site/index']) ?>#kontak" 
                            class="inline-flex group/a items-center justify-center gap-2 px-4 py-2 rounded-full border-white border-1 hover:bg-white text-white hover:text-gray-900 shadow transition-all">
                            <span class="group-hover/a:text-gray-900">Kontak</span>
                            <i class="group-hover/a:ml-2 transition-all duration-300 group-hover/a:text-gray-900 fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>