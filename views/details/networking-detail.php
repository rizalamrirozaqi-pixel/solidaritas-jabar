<?php
$this->title = "Networking";
use yii\helpers\Url;
?>

<div class="min-h-screen flex flex-col">
    <section class="relative h-[60vh] bg-cover bg-center" style="background-image: url('/assets/img/services/bg-networking.webp');">
        <div class="absolute inset-0 bg-black/40"></div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            
            <div class="mb-16">
                <h1 class="text-4xl  text-gray-900 mb-6 ">Networking</h1>
                <p class="text-lg text-gray-600">
                    Di dunia digital, kecepatan dan ketersediaan adalah segalanya. Kami menyediakan fondasi infrastruktur web yang andal—mulai dari registrasi domain, layanan hosting super cepat, hingga VPS yang skalabel—agar website dan aplikasi Anda selalu dapat diakses dengan performa terbaik.
                </p>
            </div>

            <div>
                <h2 class="text-3xl text-center text-gray-800 mb-12 ">Solusi Infrastruktur Web Kami</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    <div class="bg-white p-6 rounded-lg shadow-md border text-center transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="text-4xl text-blue-500 mb-4"><i class="fa-solid fa-globe"></i></div>
                        <h3 class=" text-xl text-gray-800 mb-2">Layanan Domain</h3>
                        <p class="text-gray-600 text-sm">Amankan identitas brand Anda di dunia digital dengan layanan registrasi dan manajemen domain yang mudah, aman, dan didukung oleh DNS yang andal.</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border text-center transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="text-4xl text-blue-500 mb-4"><i class="fa-solid fa-server"></i></div>
                        <h3 class=" text-xl text-gray-800 mb-2">Managed Web Hosting</h3>
                        <p class="text-gray-600 text-sm">Dibangun dengan teknologi terkini (NVMe SSD & LiteSpeed), hosting kami menjamin website Anda dimuat secepat kilat. Sudah termasuk SSL gratis & backup harian.</p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-md border text-center transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="text-4xl text-blue-500 mb-4"><i class="fa-solid fa-cloud"></i></div>
                        <h3 class=" text-xl text-gray-800 mb-2">Virtual Private Server (VPS)</h3>
                        <p class="text-gray-600 text-sm">Dapatkan kontrol penuh dan sumber daya khusus dengan VPS kami. Solusi ideal untuk aplikasi, database, atau website dengan traffic tinggi yang butuh skalabilitas.</p>
                    </div>
                </div>
            </div>
            
            <div class="mt-20">
                <h2 class="text-3xl text-center text-gray-800 mb-12 ">Dibangun untuk Kecepatan, Keamanan, dan Keandalan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 text-2xl text-blue-600 mt-1"><i class="fa-solid fa-bolt-lightning"></i></div>
                        <div>
                            <h3 class="text-lg  text-gray-800">Performa Optimal</h3>
                            <p class="mt-1 text-gray-600">Infrastruktur kami dirancang untuk kecepatan, menggunakan penyimpanan NVMe dan web server LiteSpeed untuk waktu muat yang lebih singkat.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 text-2xl text-blue-600 mt-1"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <h3 class="text-lg  text-gray-800">Keamanan Proaktif</h3>
                            <p class="mt-1 text-gray-600">Proteksi berlapis dengan firewall (WAF), proteksi DDoS, dan monitoring keamanan untuk menjaga website Anda dari berbagai ancaman.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 text-2xl text-blue-600 mt-1"><i class="fa-solid fa-headset"></i></div>
                        <div>
                            <h3 class="text-lg  text-gray-800">Dukungan Ahli 24/7</h3>
                            <p class="mt-1 text-gray-600">Tim support kami siap membantu Anda kapan saja untuk mengatasi kendala teknis dan memastikan layanan Anda berjalan lancar.</p>
                        </div>
                    </div>
                </div>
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