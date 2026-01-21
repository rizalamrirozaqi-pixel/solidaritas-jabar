<?php
$this->title = "Mobile Application";
use yii\helpers\Url;
?>

<div class="min-h-screen flex flex-col">
    <section class="relative h-[60vh] bg-cover bg-center" style="background-image: url('/assets/img/services/bg-mobile-application.webp');">
        <div class="absolute inset-0 bg-black/40"></div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            
            <div class="mb-16">
                <h1 class="text-4xl text-gray-900 mb-6 ">Mobile Application</h1>
                <p class="text-lg text-gray-600 ">
                    Kami mengubah ide dan kebutuhan Anda menjadi aplikasi mobile yang fungsional, intuitif, dan berdampak. Baik untuk platform Android maupun iOS, kami merancang solusi yang mendekatkan layanan Anda kepada pengguna, di mana pun mereka berada.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="md:text-left">
                    <h2 class="text-3xl text-blue-600 mb-4 ">Pengembangan Multi-Platform</h2>
                    <p class="text-gray-600">
                        Tim kami memiliki keahlian dalam mengembangkan aplikasi untuk ekosistem mobile yang paling dominan. Kami memastikan aplikasi Anda tidak hanya bekerja dengan sempurna, tetapi juga memberikan pengalaman pengguna terbaik sesuai dengan karakteristik setiap platform.
                    </p>
                    <div class="flex justify-center md:justify-start space-x-6 mt-6">
                        <div class="flex items-center space-x-2">
                            <i class="fab fa-android text-4xl text-green-500"></i>
                            <span class="font-medium text-gray-700">Android</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fab fa-apple text-4xl text-gray-800"></i>
                            <span class="font-medium text-gray-700">iOS</span>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center">
                    <img src="<?= Url::to('@web/assets/img/service-details/mobile-application/mobile-application.webp')?>" alt="Pengembangan Aplikasi Android dan iOS" class="max-w-xs md:max-w-sm">
                </div>
            </div>

             <div class="mt-20">
                <h2 class="text-3xl text-center text-gray-800 mb-12 ">Dari Konsep Hingga Peluncuran</h2>
                <div class="relative">
                    <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-blue-200"></div>
                    <div class="relative grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                        <div class="flex flex-col items-center">
                            <div class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-500 text-white border-4 border-white shadow-lg z-10"><span class="text-2xl font-bold">1</span></div>
                            <h3 class="mt-4  text-gray-800">Ide & Perancangan</h3>
                            <p class="text-sm text-gray-600 mt-1">Menganalisis kebutuhan dan merancang konsep serta alur pengguna (UX).</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-500 text-white border-4 border-white shadow-lg z-10"><span class="text-2xl font-bold">2</span></div>
                            <h3 class="mt-4  text-gray-800">Desain UI</h3>
                            <p class="text-sm text-gray-600 mt-1">Membuat desain antarmuka (UI) yang modern, bersih, dan mudah digunakan.</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-500 text-white border-4 border-white shadow-lg z-10"><span class="text-2xl font-bold">3</span></div>
                            <h3 class="mt-4  text-gray-800">Pengembangan</h3>
                            <p class="text-sm text-gray-600 mt-1">Proses coding dan implementasi fitur-fitur aplikasi oleh developer ahli.</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-500 text-white border-4 border-white shadow-lg z-10"><span class="text-2xl font-bold">4</span></div>
                            <h3 class="mt-4  text-gray-800">Peluncuran & Dukungan</h3>
                            <p class="text-sm text-gray-600 mt-1">Publikasi ke Google Play Store & Apple App Store, serta dukungan teknis berkelanjutan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="galeri-produk" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <h2 class="text-3xl text-center text-gray-800 mb-12 ">Galeri Aplikasi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- e-presensi -->
                <a href="https://play.google.com/store/apps/details?id=dmi.presensidinkesmuba&hl=id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                    <img src="/assets/img/service-details/mobile-application/e-presensi-dinkes-muba.webp" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-0 p-4 text-white">
                    <h3 class="text-lg ">Presensi Dinkes Muba</h3>
                    <p class="text-sm opacity-80">Aplikasi e-Presensi</p>
                    </div>
                </a>
                <a href="https://play.google.com/store/apps/details?id=dmi.presensibulungan.id&hl=id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                    <img src="/assets/img/service-details/mobile-application/e-presensi-bulungan.webp" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-0 p-4 text-white">
                    <h3 class="text-lg ">Presensi Bulungan</h3>
                    <p class="text-sm opacity-80">Aplikasi e-Presensi</p>
                    </div>
                </a>
                <a href="https://play.google.com/store/apps/details?id=dmi.presensimuaraenim&hl=id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                    <img src="/assets/img/service-details/mobile-application/e-presensi-muara-enim.webp" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-0 p-4 text-white">
                    <h3 class="text-lg ">Presensi Muara Enim</h3>
                    <p class="text-sm opacity-80">Aplikasi e-Presensi</p>
                    </div>
                </a>
                <a href="https://play.google.com/store/apps/details?id=dmi.presensi.pdam.sleman&hl=id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                    <img src="/assets/img/service-details/mobile-application/e-presensi-pdam-sleman.webp" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-0 p-4 text-white">
                    <h3 class="text-lg ">Presensi PDAM Sleman</h3>
                    <p class="text-sm opacity-80">Aplikasi e-Presensi</p>
                    </div>
                </a>
                
                <!-- e-kinerja -->
                <a href="https://play.google.com/store/apps/details?id=dmi.ekinerjaKabSBB&hl=id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                    <img src="/assets/img/service-details/mobile-application/e-kinerja-sbb.webp" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-0 p-4 text-white">
                    <h3 class="text-lg ">SAKA SBB</h3>
                    <p class="text-sm opacity-80">Aplikasi e-Kinerja</p>
                    </div>
                </a>

                <!-- siporakotim -->
                <a href="https://play.google.com/store/apps/details?id=dmi.dispora.kotim&hl=id" target="_blank" class="relative group overflow-hidden rounded-2xl shadow-lg">
                    <img src="/assets/img/service-details/mobile-application/siporakotim.webp" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-0 p-4 text-white">
                    <h3 class="text-lg ">SIPORAKOTIM</h3>
                    <p class="text-sm opacity-80">Aplikasi Olahraga Kotawaringin Timur</p>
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