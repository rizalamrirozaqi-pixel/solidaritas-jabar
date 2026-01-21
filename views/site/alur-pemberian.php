<?php
use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Alur Pemberian Bantuan Sosial';
?>


<div class="container-sm mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ activeTab: 'dtks' }">
    <a href="<?= Url::to(['site/index']) ?>" class="flex items-center text-gray-600 hover:text-gray-900">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali
    </a>
    <h1 class="text-3xl font-bold font-lora mb-6 text-gray-900">Alur Pemberian Bantuan Sosial</h1>

    <div class="relative min-h-screen ">
        <div class="absolute top-[-58px] left-0 rounded-t-lg w-full bg-gray-100 z-10">
            <div class="flex w-full px-4">
                <button 
                    @click="activeTab = 'dtks'"
                    :class="activeTab === 'dtks' ? 'border-green-500 text-green-600 bg-white' : 'border-transparent text-gray-500 hover:text-gray-700 bg-gray-100'"
                    class=" py-3 px-4 text-center font-semibold border-l-2 border-t-2 border-r-2 -mb-px transition-colors duration-200 rounded-t-lg ">
                    Alur DTKS
                </button>
                <button 
                    @click="activeTab = 'non-dtks'"
                    :class="activeTab === 'non-dtks' ? 'border-green-500 text-green-600 bg-white' : 'border-transparent text-gray-500 hover:text-gray-700 bg-gray-100'"
                    class=" py-3 px-4 text-center font-semibold border-l-2 border-t-2 border-r-2 -mb-px transition-colors duration-200 rounded-t-lg">
                    Alur Non-DTKS
                </button>
            </div>
                
        </div>
        
        <div class="border-2 border-green-500 rounded-b-lg mt-24">
            <div class="p-4 md:p-6">
                <div x-show="activeTab === 'dtks'" x-transition.opacity>
                    <?= Html::img('@web/assets/img/alur-dtks.png', ['alt' => 'Diagram Alur DTKS', 'class' => 'w-full h-auto']) ?>
                </div>
                <div x-show="activeTab === 'non-dtks'" x-transition.opacity style="display: none;">
                    <?= Html::img('@web/assets/img/alur-non-dtks.png', ['alt' => 'Diagram Alur Non-DTKS', 'class' => 'w-full h-auto']) ?>
                </div>
            </div>
            <div class="prose max-w-none text-gray-700 mt-8 p-6">
                <h2 class="font-bold text-xl text-gray-800">Penjelasan:</h2>
                <ol class="list-decimal pl-5 space-y-4">
                    <li>
                        <strong>Proses awal data terdiri dari:</strong>
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li>Usulan mandiri oleh masyarakat yang diajukan melalui aplikasi Sapawarga.</li>
                            <li>Desa/Kel/Kec mendata dan mengajukan usulan Penerima Bantuan Pemprov Jabar melalui Dinsos Kab/Kota.</li>
                            <li>Proses Daftar Usulan NON DTKS dari Pemkab/Kota disampaikan kepada Gubernur Melalui Dinas Sosial Provinsi lengkap dengan nama dan alamat (BNBA) dengan format yang sudah ditetapkan.</li>
                        </ul>
                    </li>
                    <li>
                        <strong>Verifikasi dan Validasi via Aplikasi Sapawarga:</strong>
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li>Melakukan pendataan tambahan data calon penerima bantuan jika belum terdaftar dan verval oleh RT/RW Menggunakan Aplikasi Sapawarga.</li>
                            <li>Melakukan pendataan tambahan data calon penerima bantuan jika belum terdaftar dan verval oleh Kelurahan/Desa berkoordinasi dengan RT/RW Menggunakan Aplikasi Sapawarga.</li>
                        </ul>
                    </li>
                    <li>
                        <strong>Verifikasi dan Validasi Manual:</strong>
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li>Proses Provinsi mengembalikan data ke Kab/Kota jika ada kolom alamat yang belum lengkap.</li>
                            <li>Proses Kab/Kota mengembalikan data ke Provinsi untuk dilakukan pemadanan ke Disdukcapil.</li>
                            <li>Proses pemadanan NIK dan Pembersihan data di provinsi oleh Tim Verifikasi dan Validasi Data Bansos COVID-19 Dinas Sosial Provinsi Jawa Barat dibantu Tim Sapawarga, dengan cara:
                                <ul class="list-disc pl-5 mt-2 space-y-1">
                                    <li>Melakukan Proses Pencocokan NIK dan alamat ke Ditjen Kependudukan dan Catatan Sipil Kemendagri RI.</li>
                                    <li>Melakukan Pemadanan data NON DTKS calon penerima Banprov dengan penerima Bansos yang lain (PKH Reguler/Perluasan, Program Sembako Reguler/Perluasan, BST Kemensos, Bansos sembako Kemensos, Banprov DTKS, Bansos Pemkab/Pemkot).</li>
                                </ul>
                            </li>
                            <li>Proses pengembalian data yang sudah lengkap ke kab/kota melalui mekanisme download di aplikasi sapawarga dan alternatif melalui google drive untuk kab/kot dapat mengalokasikan Bantuan Provinsi.</li>
                        </ul>
                    </li>
                    <li>Proses penetapan usulan data Penerima Bantuan Pemerintah Provinsi oleh Bupati/Walikota yang dilengkapi dengan SPTJM yang kemudian disahkan oleh Gubernur dalam Kepgub Jabar tentang Penerima Bantuan Pemerintah Provinsi Jawa Barat Bagi Masyarakat yang Terdampak Ekonomi Akibat Pandemi Covid 19.</li>
                    <li>Proses Pemkab/Pemkot mengembalikan data alokasi banprov melalui mekanisme upload di aplikasi sapawarga dan alternatif melalui google form sesuai kuota yang disahkan dalam SPTJM Bupati/Walikota.</li>
                    <li>Proses pengiriman data penerima banprov ke Disperindag, PT POS Indonesia Regional Jabar Banten, dan Perum BULOG.</li>
                    <li>PT POS mapping data KRTS tersebut sesuai cabang dengan mapping level kecamatan, kelurahan, RT/RW.</li>
                    <li>Data yang tidak lengkap akan di kembalikan kembali untuk di lengkapi, dan data yang lengkap diberikan ke Dinsos dan Disperindag , bekerja sama dengan Perum BULOG untuk pengadaan bantuan tunai/non tunai.</li>
                    <li>Setelah pengadaan siap maka PT POS akan melakukan pengiriman dan distribusi sesuai bansos yang di terima oleh Keluarga Rumah Tangga Sasaran (KRTS).</li>
                    <li>Bantuan diterima oleh Keluarga Rumah Tangga Sasaran (KRTS).</li>
                </ol>
            </div>
        </div>
    </div>
</div>