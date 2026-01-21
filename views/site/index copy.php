<?php
use yii\helpers\Html;
/** @var yii\web\View $this */
$this->title = 'Solidaritas - Sistem Online Data Penerima Bantuan Sosial';
?>

<section id="pengumuman">
    <div class="container mx-auto px-6">
        <div class="w-full bg-yellow-300 p-4 mb-8 rounded-xl" role="alert">
            <p>Pemerintah Daerah Provinsi Jawa Barat <span class="font-bold">tidak melakukan</span> distribusi Bansos Provinsi di tahun 2022. Adapun informasi bantuan sosial dari Pemerintah Pusat bisa Anda cek lebih lanjut di situs <a href="http://cekbansos.kemensos.go.id" class="font-bold underline text-blue-600">cekbansos.kemensos.go.id</a>.</p>
        </div>
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-8 md:mb-0">
                <p class="text-lg text-gray-600 mb-2 font-semibold">Selamat datang di portal</p>
                <h1 class="text-4xl font-bold text-gray-900 mb-4">Sistem Online Data Penerima Bantuan Sosial</h1>
                <p class="text-gray-700 mb-6">Program bantuan sosial dirancang pemerintah untuk mendukung kesejahteraan masyarakat yang terdampak ekonominya akibat pandemi COVID-19. <a href="#" class="text-green-600 font-semibold">Lihat Selengkapnya</a></p>
                <p class="text-gray-700 mb-6">Sekarang, Anda dapat melihat daftar penerima bantuan di wilayah Anda.</p>
                <a href="#" class="bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition duration-300 inline-block">Lihat Daftar Penerima Bantuan</a>
            </div>
            <div class="md:w-1/2 flex justify-center">
                <?= Html::img('@web/assets/img/hero-image.png', [
                    'alt' => 'Social Assistance Illustration',
                    'class' => 'w-full max-w-md'
                ]) ?>
            </div>
        </div>
    </div>
</section>

<section id="pencarian" class="py-16 bg-gray-50 rounded-lg">
    <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="font-bold text-xl mb-3">Pencarian Penerima Bantuan</h3>
            <p class="text-gray-600 mb-4 text-sm">Anda dapat melakukan pencarian penerima bantuan dengan cara input nomor NIK di bawah ini:</p>
            <div class="relative">
                <input type="text" placeholder="Masukkan NIK Kepala Keluarga disini" class="w-full p-3 border border-gray-300 rounded-lg pr-20">
                <button class="absolute right-1 top-1 bottom-1 bg-green-500 text-white px-4 rounded-lg font-bold hover:bg-green-600">Cari</button>
            </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="font-bold text-xl mb-3">Informasi Penolakan</h3>
            <p class="text-gray-600 mb-4 text-sm">Untuk mengetahui kenapa anda tidak lolos dalam penetapan bansos provinsi Anda dapat menginput NIK di bawah ini...</p>
            <div class="relative">
                <input type="text" placeholder="Masukkan NIK Kepala Keluarga disini" class="w-full p-3 border border-gray-300 rounded-lg pr-20">
                <button class="absolute right-1 top-1 bottom-1 bg-green-500 text-white px-4 rounded-lg font-bold hover:bg-green-600">Cari</button>
            </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="font-bold text-xl mb-3">Lacak Penyaluran</h3>
            <p class="text-gray-600 mb-4 text-sm">Untuk melakukan pelacakan penyaluran bansos provinsi masukkan nomor NIK di bawah ini:</p>
            <div class="relative">
                <input type="text" placeholder="Masukkan NIK Kepala Keluarga disini" class="w-full p-3 border border-gray-300 rounded-lg pr-20">
                <button class="absolute right-1 top-1 bottom-1 bg-green-500 text-white px-4 rounded-lg font-bold hover:bg-green-600">Cari</button>
            </div>
        </div>
    </div>
</section>

<section id="statistik" class="text-center py-20">
    <h2 class="text-3xl font-bold text-gray-900 mb-4">Statistik Bantuan Sosial</h2>
    <p class="max-w-3xl mx-auto text-gray-600 mb-10">Anda dapat melihat informasi realisasi bantuan sosial beserta jenis dan status alokasi bantuan sosial yang dilengkapi jumlah total penerima manfaat pada masing-masing wilayah.</p>
    <div class="flex flex-col md:flex-row justify-center gap-8">
        <div class="border border-gray-200 rounded-lg p-8 md:w-1/3">
            <h3 class="text-xl font-bold mb-2">Provinsi Jawa Barat</h3>
            <p class="text-gray-600 mb-4">Lihat statistik jumlah penerima manfaat bantuan sosial pemerintah di seluruh wilayah Provinsi Jawa Barat.</p>
            <a href="#" class="text-green-600 font-semibold hover:underline">Lihat Selengkapnya</a>
        </div>
        <div class="border border-gray-200 rounded-lg p-8 md:w-1/3">
            <h3 class="text-xl font-bold mb-2">Kabupaten/Kota</h3>
            <p class="text-gray-600 mb-4">Lihat statistik jumlah penerima manfaat bantuan sosial pemerintah di seluruh Kabupaten/Kota se-Jawa Barat.</p>
            <a href="#" class="text-green-600 font-semibold hover:underline">Lihat Selengkapnya</a>
        </div>
    </div>
</section>

<section id="alur" class="py-16">
    <div class="flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 flex justify-center mb-8 md:mb-0">
            <?= Html::img('@web/assets/img/dtks.png', [
                'alt' => 'Flowchart Illustration',
                'class' => 'w-full max-w-md'
            ]) ?>
        </div>
        <div class="md:w-1/2 md:pl-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Alur Pemberian Bantuan Sosial</h2>
            <p class="text-gray-600 mb-6">Bagaimana alur pemberian bantuan sosial berbasis DTKS dan Non-DTKS cepat sampai ke masyarakat? Anda dapat melihat alur lengkap dari proses tersebut dengan mengklik tautan yang tersedia di bawah ini.</p>
            <a href="#" class="bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition duration-300 inline-flex items-center">
                Lihat Alur Pemberian Bantuan Sosial
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
            </a>
        </div>
    </div>
</section>

<section id="komponen" class="py-16">
    <div class="space-y-16">
        <div class="flex flex-col md:flex-row items-center text-center md:text-left">
            <div class="md:w-1/2 pr-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Komponen Bantuan Sosial Tahap III</h2>
                <p class="text-gray-600 mb-6">Wargi, ada perubahan komponen bantuan di penyaluran Tahap III. Apa saja?</p>
                 <a href="#" class="border border-green-500 text-green-600 font-bold py-3 px-6 rounded-lg hover:bg-green-500 hover:text-white transition duration-300">
                    Cek disini!
                </a>
            </div>
            <div class="md:w-1/2 flex justify-center mt-8 md:mt-0">
                <?= Html::img('@web/assets/img/accomodation.png', [
                    'alt' => 'Social Assistance Components Illustration',
                    'class' => 'max-w-xs'
                ]) ?>
            </div>
        </div>
        
        <div class="flex flex-col-reverse md:flex-row items-center text-center md:text-left">
            <div class="md:w-1/2 flex justify-center mt-8 md:mt-0">
                <?= Html::img('@web/assets/img/rejected.png', [
                    'alt' => 'Rejection Reasons Illustration',
                    'class' => 'max-w-xs'
                ]) ?>
            </div>
            <div class="md:w-1/2 md:pl-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Alasan Ditolaknya Pendaftar</h2>
                <p class="text-gray-600 mb-6">Sebagai Penerima Bantuan Sosial Provinsi Pada aplikasi Sapawarga dan website Solidaritas, tercantum sekitar 27 alasan detil yang menjelaskan ditolaknya pendaftar sebagai penerima atau Keluarga Rumah Tangga Sasaran (KRTS) Bansos Provinsi.</p>
                 <a href="#" class="border border-green-500 text-green-600 font-bold py-3 px-6 rounded-lg hover:bg-green-500 hover:text-white transition duration-300 inline-flex items-center">
                    Lihat Penjelasan Detail Alasan Ditolaknya Pendaftar
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<section id="kontak" class="py-16">
     <div class="flex flex-col md:flex-row items-center bg-gray-50 rounded-lg p-12">
        <div class="md:w-1/2">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Kontak Hotline Bantuan Sosial</h2>
            <p class="text-gray-600 mb-6">Anda dapat menghubungi Hotline Bantuan Sosial untuk bertanya atau sekedar mencari informasi seputar Bantuan Sosial di Jawa Barat.</p>
            <a href="#" class="bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition duration-300 inline-block">Hubungi Hotline Kami</a>
        </div>
        <div class="md:w-1/2 flex justify-center mt-8 md:mt-0">
            <?= Html::img('@web/assets/img/hotline.png', [
                'alt' => 'Hotline Illustration',
                'class' => 'w-full max-w-md'
            ]) ?>
        </div>
    </div>
</section>

<section id="mitra" class="text-center py-16">
    <h2 class="text-3xl font-bold text-gray-900 mb-10">Bekerja sama dengan</h2>

    <div class="flex flex-wrap justify-center items-center gap-x-12 gap-y-12">
        <div class="flex flex-col items-center max-w-xs">
            <?= Html::img('@web/assets/img/pemprov.png', [
                'alt' => 'Pemerintah Provinsi',
                'class' => 'h-20 object-contain'
            ]) ?>
            <p class="mt-4 text-gray-700 text-lg font-medium">Pemerintah Provinsi Jawa Barat</p>
        </div>

        <div class="flex flex-col items-center max-w-xs">
            <?= Html::img('@web/assets/img/gugus_tugas.png', [
                'alt' => 'Gugus Tugas',
                'class' => 'h-20 object-contain'
            ]) ?>
            <p class="mt-4 text-gray-700 text-lg font-medium">Gugus Tugas Percepatan Penanggulangan COVID-19 JABAR</p>
        </div>

        <div class="flex flex-col items-center max-w-xs">
            <?= Html::img('@web/assets/img/dinsos.png', [
                'alt' => 'Dinas Sosial',
                'class' => 'h-20 object-contain'
            ]) ?>
            <p class="mt-4 text-gray-700 text-lg font-medium">Dinas Sosial Provinsi Jawa Barat</p>
        </div>

        <div class="flex flex-col items-center max-w-xs">
            <?= Html::img('@web/assets/img/logo_pikobar.png', [
                'alt' => 'Logo Pikobar',
                'class' => 'h-20 object-contain'
            ]) ?>
            <p class="mt-4 text-gray-700 text-lg font-medium">Pusat Informasi & Koordinasi Provinsi Jawa Barat</p>
        </div>
    </div>
</section>

