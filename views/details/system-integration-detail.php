<?php
$this->title = "System Integration";
use yii\helpers\Url;
?>

<div class="min-h-screen flex flex-col">
    <section class="relative h-[60vh] bg-cover bg-center" style="background-image: url('/assets/img/services/bg-system-integration.webp');">
        <div class="absolute inset-0 bg-black/40"></div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            
            <div class="mb-16">
                <h1 class="text-4xl text-gray-900 mb-6 ">System Integration</h1>
                <p class="text-lg text-gray-600 ">
                    Di banyak institusi, data penting seringkali tersebar di berbagai aplikasi yang tidak saling terhubung. Hal ini menciptakan inefisiensi, duplikasi data, dan menghambat pengambilan keputusan. Layanan integrasi sistem kami hadir untuk meruntuhkan batasan tersebut.
                </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-200">
                <h2 class="text-3xl text-center text-blue-600 mb-8 ">Dari Sistem Terpisah Menuju Ekosistem Terpadu</h2>
                
                <div class="flex flex-col md:flex-row items-center justify-center text-center gap-8 my-10">
                    <div class="space-y-3">
                        <div class="p-4 bg-red-100 text-red-700 rounded-lg shadow-sm">Sistem A</div>
                        <div class="p-4 bg-yellow-100 text-yellow-700 rounded-lg shadow-sm">Sistem B</div>
                        <div class="p-4 bg-green-100 text-green-700 rounded-lg shadow-sm">Sistem C</div>
                    </div>
                    
                    <div class="text-blue-500">
                        <i class="fa-solid fa-arrow-right-long text-4xl md:mx-8"></i>
                        <i class="fa-solid fa-arrow-down-long text-4xl md:hidden"></i>
                    </div>

                    <div class="p-8 bg-blue-100 text-blue-800 rounded-full flex items-center justify-center w-48 h-48 shadow-md border-4 border-white">
                        <div class="text-center">
                            <i class="fa-solid fa-diagram-project text-4xl mb-2"></i>
                            <span class="">Ekosistem Terintegrasi</span>
                        </div>
                    </div>
                </div>

                <p class="text-lg text-gray-600 text-center max-w-3xl mx-auto">
                    Kami membangun "jembatan" digital yang memungkinkan aplikasi-aplikasi vital Anda—seperti kepegawaian, kinerja, hingga layanan kesehatan—untuk berkomunikasi dan berbagi data secara otomatis. Hasilnya adalah alur kerja yang lancar, data yang akurat, dan efisiensi operasional yang meningkat drastis.
                </p>
            </div>
            
            <div class="mt-20">
                <h2 class="text-3xl text-center text-gray-800 mb-12 ">Contoh Portofolio Integrasi Kami</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div class="bg-white p-6 rounded-lg shadow-md border flex items-start space-x-5">
                        <div class="flex-shrink-0 text-3xl text-blue-500 mt-1"><i class="fa-solid fa-chart-simple"></i></div>
                        <div>
                            <h3 class=" text-xl text-gray-800">Presensi Mobile ke e-Kinerja-TPP</h3>
                            <p class="text-gray-600 mt-2">Menghubungkan data kehadiran dari aplikasi mobile langsung ke sistem penilaian kinerja (e-Kinerja) dan Tunjangan Penghasilan Pegawai (TPP) untuk perhitungan yang otomatis dan akurat.</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border flex items-start space-x-5">
                        <div class="flex-shrink-0 text-3xl text-blue-500 mt-1"><i class="fa-solid fa-users-gear"></i></div>
                        <div>
                            <h3 class=" text-xl text-gray-800">SIMPEG ke SIASN BKN</h3>
                            <p class="text-gray-600 mt-2">Integrasi Sistem Informasi Kepegawaian (SIMPEG) daerah dengan SIASN BKN untuk sinkronisasi data ASN yang mulus, memastikan konsistensi data secara nasional.</p>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-md border flex items-start space-x-5">
                        <div class="flex-shrink-0 text-3xl text-blue-500 mt-1"><i class="fa-solid fa-hospital"></i></div>
                        <div>
                            <h3 class=" text-xl text-gray-800">SIMPUS/SIMRS ke SATUSEHAT</h3>
                            <p class="text-gray-600 mt-2">Menghubungkan Sistem Informasi Puskesmas (SIMPUS) atau Rumah Sakit (SIMRS) ke platform SATUSEHAT Kemenkes untuk pelaporan data rekam medis elektronik yang terstandarisasi.</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border flex items-start space-x-5">
                        <div class="flex-shrink-0 text-3xl text-blue-500 mt-1"><i class="fa-solid fa-code-merge"></i></div>
                        <div>
                            <h3 class=" text-xl text-gray-800">Integrasi API Pihak Ketiga</h3>
                            <p class="text-gray-600 mt-2">Kami memiliki keahlian dalam menghubungkan sistem Anda dengan berbagai layanan eksternal melalui API, seperti payment gateway, layanan notifikasi, dan lainnya.</p>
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