<?php
$this->title = "Corporate";
use yii\helpers\Url;
?>

<div class="min-h-screen flex flex-col">
    <section class="relative h-[60vh] bg-cover bg-center" style="background-image: url('/assets/img/services/bg-corporate.webp');">
        <div class="absolute inset-0 bg-black/40"></div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            
            <div class="mb-16">
                <h1 class="text-4xl text-gray-900 mb-6">Corporate</h1>
                <p class="text-lg text-gray-600">
                    Di era digital, perusahaan dituntut untuk bergerak cepat, transparan, dan efisien. Kami hadir untuk menjawab tantangan tersebut dengan mengembangkan solusi korporat yang dirancang khusus untuk mengotomatisasi proses bisnis, meningkatkan akuntabilitas, dan mendukung pengambilan keputusan berbasis data.
                </p>
            </div>

            <div>
                <h2 class="text-3xl text-blue-600 mb-4">Studi Kasus Unggulan: e-BC (Electronic Beauty Contest)</h2>
                <p class="text-lg text-gray-600 mb-12">
                    Mengelola proses seleksi manajer investasi secara manual seringkali memakan waktu, rentan terhadap bias, dan sulit diaudit. Sistem e-BC kami mentransformasi proses ini menjadi platform digital yang terstruktur, transparan, dan efisien untuk lembaga keuangan dan perbankan.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-12">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 text-blue-600">
                                <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg text-gray-800">Platform Terpusat</h3>
                            <p class="mt-1 text-gray-600">Manajer investasi mengunggah proposal dan data kinerja melalui satu pintu dengan standar yang seragam dan mudah dikelola.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 text-blue-600">
                                <i class="fa-solid fa-check-to-slot text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg text-gray-800">Penilaian Objektif</h3>
                            <p class="mt-1 text-gray-600">Bank dapat menentukan kriteria dan bobot penilaian, sementara sistem melakukan scoring otomatis untuk hasil yang adil dan transparan.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 text-blue-600">
                                <i class="fa-solid fa-chart-line text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg text-gray-800">Dashboard & Analitik</h3>
                            <p class="mt-1 text-gray-600">Pantau seluruh progres seleksi, lihat peringkat, dan hasilkan laporan analisis secara real-time untuk pengambilan keputusan cepat.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 text-blue-600">
                                <i class="fa-solid fa-shield-halved text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg text-gray-800">Keamanan & Audit Trail</h3>
                            <p class="mt-1 text-gray-600">Data sensitif terenkripsi dengan aman, didukung jejak audit (audit trail) lengkap untuk setiap tahapan proses guna memenuhi standar kepatuhan.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-lg shadow-md border border-gray-200">
                    <img src="/assets/img/service-details/corporate/beauty-contest.png" alt="Tampilan Dashboard e-BC" class="rounded-lg mb-6 w-full object-cover">
                    <p class="text-lg text-gray-600">
                        Hasilnya adalah proses seleksi yang tidak hanya cepat dan akurat, tetapi juga terdokumentasi dengan baik, mendukung tata kelola investasi yang profesional dan berkelanjutan.
                    </p>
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