<?php
use yii\helpers\Url;
$this->title = "E-Government";
?>

<div class="min-h-screen flex flex-col">
    <section class="relative h-[60vh] bg-cover bg-center" style="background-image: url('/assets/img/services/bg-e-government.webp');">
        <div class="absolute inset-0 bg-black/40"></div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            
            <div class="mb-16">
                <h1 class="text-4xl text-gray-900 mb-6 ">e-Government</h1>
                <p class="text-lg text-gray-600 ">
                    Kami adalah mitra strategis pemerintah dalam merancang dan membangun ekosistem digital yang andal. Melalui solusi e-government yang terintegrasi, kami membantu mewujudkan pemerintahan yang lebih transparan, akuntabel, efisien, dan responsif terhadap kebutuhan masyarakat.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md border text-center">
                    <div class="text-4xl text-blue-500 mb-4"><i class="fa-solid fa-users-gear"></i></div>
                    <h3 class=" text-xl text-gray-800 mb-2">Manajemen Kinerja & Kepegawaian ASN</h3>
                    <p class="text-gray-600 text-sm">Aplikasi untuk mengelola siklus hidup kepegawaian, mulai dari analisis jabatan, penilaian kinerja (e-Kinerja, e-SKP), hingga presensi digital.</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md border text-center">
                    <div class="text-4xl text-blue-500 mb-4"><i class="fa-solid fa-money-bill-trend-up"></i></div>
                    <h3 class=" text-xl text-gray-800 mb-2">Perencanaan & Keuangan Daerah</h3>
                    <p class="text-gray-600 text-sm">Sistem untuk meningkatkan akuntabilitas, mulai dari monitoring & evaluasi (e-Monev), pelaporan kinerja (e-SAKIP), hingga optimalisasi pendapatan daerah (Pajak, BPHTB).</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md border text-center">
                    <div class="text-4xl text-blue-500 mb-4"><i class="fa-solid fa-bell-concierge"></i></div>
                    <h3 class=" text-xl text-gray-800 mb-2">Pelayanan Publik Digital</h3>
                    <p class="text-gray-600 text-sm">Platform untuk menyederhanakan akses layanan bagi masyarakat, seperti Mal Pelayanan Publik (MPP) Digital, layanan perizinan terpadu (OSS), dan survei kepuasan.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="aplikasi" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <h2 class="text-3xl text-center text-gray-800 mb-12">Galeri Project Kami</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 auto-rows-[220px]">

        <!-- e-Monev -->
        <a href="https://e-monev.bappenas.go.id/portal/" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
          <img src="/assets/img/service-details/e-government/e-monev.png" alt="e-Monev" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">e-Monev</h3>
            <p class="text-sm opacity-80">Monitoring & Evaluasi</p>
          </div>
        </a>

        <!-- e-SAKIP -->
        <a href="https://esr.menpan.go.id/" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/e-sakip.png" alt="e-SAKIP" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">e-SAKIP</h3>
            <p class="text-sm opacity-80">Sistem Akuntabilitas</p>
          </div>
        </a>

        <!-- e-LKPJ-LPPD -->
        <!-- <a href="" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/lppd.png" alt="e-LKPJ-LPPD" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">e-LKPJ-LPPD</h3>
            <p class="text-sm opacity-80">Laporan Kinerja Daerah</p>
          </div>
        </a> -->

        <!-- SIMPEG -->
        <a href="https://simpeg5.kemenag.go.id/auth" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
          <img src="/assets/img/service-details/e-government/simpeg.png" alt="SIMPEG" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">SIMPEG</h3>
            <p class="text-sm opacity-80">Sistem Kepegawaian</p>
          </div>
        </a>

        <!-- e-SKP -->
        <a href="https://skp.sdm.kemdikbud.go.id/skp/site/login.jsp" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/e-skp.png" alt="e-SKP" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">e-SKP</h3>
            <p class="text-sm opacity-80">Sasaran Kinerja</p>
          </div>
        </a>

        <!-- e-Kinerja -->
        <a href="https://kinerja.bkn.go.id/login" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
          <img src="/assets/img/service-details/e-government/e-kinerja.png" alt="e-Kinerja" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">e-Kinerja</h3>
            <p class="text-sm opacity-80">ASN Performance</p>
          </div>
        </a>

        <!-- e-Presensi -->
        <a href="https://presensi.bbwsmesujisekampung.com/" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/e-presensi.png" alt="e-Presensi" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">e-Presensi</h3>
            <p class="text-sm opacity-80">Absensi Digital</p>
          </div>
        </a>

        <!-- ANJAB ABK -->
        <a href="https://anjababk-simona.kemendagri.go.id/auth/login/login" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/e-anjab.png" alt="ANJAB ABK" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">ANJAB ABK</h3>
            <p class="text-sm opacity-80">Analisis Jabatan</p>
          </div>
        </a>

        <!-- EVJAB -->
        <!-- <a href="" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/evjab.png" alt="EVJAB" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">EVJAB</h3>
            <p class="text-sm opacity-80">Evaluasi Jabatan</p>
          </div>
        </a> -->

        <!-- MPP Digital -->
        <a href="https://admin.mppdigital.go.id/" class="relative group overflow-hidden rounded-2xl shadow-lg lg:row-span-2">
          <img src="/assets/img/service-details/e-government/mpp-digital.png" alt="MPP Digital" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">MPP Digital</h3>
            <p class="text-sm opacity-80">Layanan Publik Terpadu</p>
          </div>
        </a>

        <!-- Layanan Perizinan -->
        <a href="https://oss.go.id/" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/layanan-perizinan.png" alt="Layanan Perizinan" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">Layanan Perizinan</h3>
            <p class="text-sm opacity-80">One Stop Service</p>
          </div>
        </a>

        <!-- GIS Investasi -->
        <a href="https://investasi.bantaengkab.go.id/" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/gis.png" alt="GIS Potensi Investasi" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">GIS Investasi</h3>
            <p class="text-sm opacity-80">Potensi Daerah</p>
          </div>
        </a>

        <!-- SIM Reklame -->
        <a href="https://simreklame.bantulkab.go.id/login" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/sim-reklame.png" alt="SIM Reklame" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">SIM Reklame</h3>
            <p class="text-sm opacity-80">Izin Reklame</p>
          </div>
        </a>

        <!-- IKM/SKM -->
        <a href="https://ikm.sidoarjokab.go.id/" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/ikm.png" alt="Sistem IKM/SKM" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">IKM / SKM</h3>
            <p class="text-sm opacity-80">Kepuasan Masyarakat</p>
          </div>
        </a>

        <!-- Pelayanan Pajak -->
        <a href="https://www.pajak.go.id/id/unit-kerja" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/pajak.png" alt="Pelayanan Pajak" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">Pelayanan Pajak</h3>
            <p class="text-sm opacity-80">Digital Tax Service</p>
          </div>
        </a>

        <!-- BPHTB Online -->
        <a href="https://ebphtb.jakarta.go.id/" class="relative group overflow-hidden rounded-2xl shadow-lg">
          <img src="/assets/img/service-details/e-government/bphtb.png" alt="BPHTB Online" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">BPHTB Online</h3>
            <p class="text-sm opacity-80">Bea Perolehan Hak Tanah</p>
          </div>
        </a>

        <!-- Pendapatan Daerah -->
        <!-- <a href="" class="relative group overflow-hidden rounded-2xl shadow-lg ">
          <img src="/assets/img/service-details/e-government/pendapatan.png" alt="Pendapatan Daerah" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>
          <div class="absolute bottom-0 p-4 text-white">
            <h3 class="text-lg">Pendapatan Daerah</h3>
            <p class="text-sm opacity-80">Manajemen Keuangan</p>
          </div>
        </a> -->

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