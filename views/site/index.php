<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Solidaritas - Sistem Online Data Penerima Bantuan Sosial';
?>


<div x-data="{ isModalOpen: false, isSearchModalOpen: false }" @keydown.escape.window="isModalOpen = false; isSearchModalOpen = false">

    <section id="pengumuman" class="py-16 rounded-lg w-full mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="container-sm">
            <div class="w-full bg-yellow-300 p-4 mb-8 rounded-xl" role="alert">
                <p>Pemerintah Daerah Provinsi Jawa Barat <span class="font-bold">tidak melakukan</span> distribusi Bansos Provinsi di tahun 2022. Adapun informasi bantuan sosial dari Pemerintah Pusat bisa Anda cek lebih lanjut di situs <a href="http://cekbansos.kemensos.go.id" class="font-bold underline text-blue-600">cekbansos.kemensos.go.id</a>.</p>
            </div>
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 text-left">
                    <p class="text-lg text-gray-600 mb-2 font-semibold">Selamat datang di portal</p>
                    <h1 class="text-4xl font-bold text-gray-900 mb-4 font-[Lora,serif]">Sistem Online Data Penerima Bantuan Sosial</h1>
                    <p class="text-gray-700 mb-6">Program bantuan sosial dirancang pemerintah untuk mendukung kesejahteraan masyarakat yang terdampak ekonominya akibat pandemi COVID-19.
                        <a href="#" @click.prevent="isModalOpen = true" class="text-blue-600 font-semibold underline ">Lihat Selengkapnya</a>
                    </p>
                    <p class="text-gray-700 mb-6">Sekarang, Anda dapat melihat daftar penerima bantuan di wilayah Anda.</p>

                    <a href="#" @click.prevent="isSearchModalOpen = true" class="bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition duration-300 inline-block">Lihat Daftar Penerima Bantuan</a>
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

    <div
        x-show="isModalOpen"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center "
        style="display: none;">
        <div @click="isModalOpen = false" class="fixed inset-0 bg-black/80 backdrop-blur"></div>
        <div x-data="{ currentSlide: 0, slides: [0, 1, 2, 3] }" class="relative bg-green-600 rounded-xl shadow-xl w-full max-w-6xl text-white overflow-hidden ">
            <button @click="isModalOpen = false" class="absolute top-4 right-4 text-white hover:text-gray-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <div class="flex transition-transform duration-500 ease-in-out" :style="`transform: translateX(-${currentSlide * 100}%)`">
                <div class="w-full flex-shrink-0 flex flex-col md:flex-row items-center gap-6">
                    <div class="flex justify-center">
                        <?= Html::img('@web/assets/img/bansos-1.png', ['alt' => 'Bansos', 'class' => 'h-full']) ?>
                    </div>
                </div>
                <div class="w-full flex-shrink-0 flex flex-col md:flex-row items-center gap-6">
                    <div class="flex justify-center">
                        <div class="flex justify-center">
                            <?= Html::img('@web/assets/img/bansos-2.png', ['alt' => 'Bansos', 'class' => 'h-full']) ?>
                        </div>
                    </div>
                </div>
                <div class="w-full flex-shrink-0 flex flex-col md:flex-row items-center gap-6">
                    <div class="flex justify-center">
                        <div class="flex justify-center">
                            <?= Html::img('@web/assets/img/bansos-4.png', ['alt' => 'Bansos', 'class' => 'h-full']) ?>
                        </div>
                    </div>
                </div>
                <div class="w-full flex-shrink-0 flex flex-col md:flex-row items-center gap-6">
                    <div class="flex justify-center">
                        <div class="flex justify-center">
                            <?= Html::img('@web/assets/img/bansos-5.png', ['alt' => 'Bansos', 'class' => 'h-full']) ?>
                        </div>
                    </div>
                </div>
            </div>
            <button @click="currentSlide = (currentSlide - 1 + slides.length) % slides.length" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 p-2 text-xl rounded-full">&lt;</button>
            <button @click="currentSlide = (currentSlide + 1) % slides.length" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 p-2 text-xl rounded-full">&gt;</button>
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
                <template x-for="slide in slides.length">
                    <button @click="currentSlide = slide - 1" :class="{'bg-white': currentSlide === slide - 1, 'bg-white/50': currentSlide !== slide - 1}" class="w-2 h-2 rounded-full"></button>
                </template>
            </div>
        </div>
    </div>

    <div
        x-show="isSearchModalOpen"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;">
        <div @click="isSearchModalOpen = false" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-3xl mx-auto">
            <div class="flex items-center justify-between p-5 border-b">
                <h3 class="text-xl font-semibold text-gray-900">Pencarian Lebih Lengkap</h3>
                <button @click="isSearchModalOpen = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="p-6">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-md" role="alert">
                    <p>Pencarian hanya bisa dilakukan sampai tingkat kelurahan/desa</p>
                </div>

                <form action="#">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <label for="desa" class="block text-sm font-medium text-gray-700 mb-1">Desa/Kelurahan *</label>
                            <select id="desa" name="desa" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                                <option>Pilih Desa/Kelurahan</option>
                            </select>
                        </div>

                        <div>
                            <label for="kecamatan" class="block text-sm font-medium text-gray-700 mb-1">Kecamatan *</label>
                            <select id="kecamatan" name="kecamatan" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                                <option>Pilih Kecamatan</option>
                            </select>
                        </div>

                        <div>
                            <label for="tipe_bantuan" class="block text-sm font-medium text-gray-700 mb-1">Tipe Bantuan</label>
                            <select id="tipe_bantuan" name="tipe_bantuan" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                                <option>Pilih Tipe Bantuan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">RT/RW</label>
                            <div class="grid grid-cols-2 gap-4">
                                <select id="rt" name="rt" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                                    <option>Pilih RT</option>
                                </select>
                                <select id="rw" name="rw" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                                    <option>Pilih RW</option>
                                </select>
                            </div>
                        </div>

                        <div></div>

                        <div>
                            <label for="tahapan" class="block text-sm font-medium text-gray-700 mb-1">Tahapan</label>
                            <select id="tahapan" name="tahapan" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                                <option>Pilih Tahapan</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="flex items-center justify-between p-5 bg-gray-50 border-t rounded-b-lg">
                <button class="text-green-600 hover:text-green-800 text-sm font-medium flex items-center">
                    <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0011.664 0l3.181-3.183m-4.991-2.695v-2.695A8.25 8.25 0 005.166 6.162l-3.182 3.182" />
                    </svg>
                    Atur Ulang
                </button>
                <div>
                    <button @click="isSearchModalOpen = false" class="px-5 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 mr-2 text-sm font-semibold">Batal</button>
                    <button class="px-5 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 text-sm font-semibold">Terapkan</button>
                </div>
            </div>
        </div>
    </div>


    <section id="pencarian" class="py-16 bg-gray-100 rounded-lg w-full mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="container-sm mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="min-h-[200px] flex flex-col justify-between">
                <div class="relative">
                    <h3 class="font-bold text-xl mb-3 ">Pencarian Penerima Bantuan</h3>
                    <p class="text-gray-600 mb-4 text-sm">Anda dapat melakukan pencarian penerima bantuan dengan cara input nomor NIK di bawah ini</p>
                </div>
                <div class="relative">
                    <i class="fa-solid absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-300 fa-magnifying-glass text-gray-400/80"></i>
                    <input type="text" placeholder="Masukkan NIK Kepala Keluarga disini" class="w-full py-2 pl-10 border border-gray-300 rounded-lg pr-20 text-sm">
                    <button class="absolute right-1 top-1 bottom-1 bg-green-500 text-white px-4 rounded-lg font-bold hover:bg-green-600">Cari</button>
                </div>
            </div>
            <div class="min-h-[200px] flex flex-col justify-between">
                <div class="relative">
                    <h3 class="font-bold text-xl mb-3">Informasi Penolakan</h3>
                    <p class="text-gray-600 mb-4 text-sm">Untuk mengetahui kenapa anda tidak lolos dalam penetapan bansos provinsi Anda dapat mengisi NIK di bawah ini. Untuk keterangan lebih lanjut seputar Informasi Penolakan <span><a class="underline text-blue-600 font-semibold" href="<?= Url::to(['site/informasi-penolakan']) ?>">Klik Disini</a></span></p>
                </div>
                <div class="relative">
                    <i class="fa-solid absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-300 fa-magnifying-glass text-gray-400/80"></i>
                    <input type="text" placeholder="Masukkan NIK Kepala Keluarga disini" class="w-full py-2 pl-10 border border-gray-300 rounded-lg pr-20 text-sm">
                    <button class="absolute right-1 top-1 bottom-1 bg-green-500 text-white px-4 rounded-lg font-bold hover:bg-green-600">Cari</button>
                </div>
            </div>
            <div class="min-h-[200px] flex flex-col justify-between">
                <div class="relative">
                    <h3 class="font-bold text-xl mb-3">Lacak Penyaluran</h3>
                    <p class="text-gray-600 mb-4 text-sm">Untuk melakukan pelacakan penyaluran bansos provinsi masukkan nomor NIK di bawah ini</p>
                </div>
                <div class="relative">
                    <i class="fa-solid absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-300 fa-magnifying-glass text-gray-400/80"></i>
                    <input type="text" placeholder="Masukkan NIK Kepala Keluarga disini" class="w-full py-2 pl-10 border border-gray-300 rounded-lg pr-20 text-sm">
                    <button class="absolute right-1 top-1 bottom-1 bg-green-500 text-white px-4 rounded-lg font-bold hover:bg-green-600">Cari</button>
                </div>
            </div>
        </div>
    </section>

    <section id="statistik" class="py-16 rounded-lg w-full mx-auto bg-gray-100 px-4 sm:px-6 lg:px-8 mt-6">
        <div class="container-sm mx-auto text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-4 font-[Lora,serif]">Statistik Bantuan Sosial</h2>
            <p class="max-w-3xl mx-auto text-gray-600 ">Anda dapat melihat informasi realisasi bantuan sosial beserta jenis dan status alokasi bantuan sosial yang dilengkapi jumlah total penerima manfaat pada masing-masing wilayah.</p>
            <div class="flex flex-col md:flex-row justify-center gap-8 py-4">
                <div class="pl-10 md:w-1/2 text-left">
                    <h3 class="text-xl font-bold mb-2">Provinsi Jawa Barat</h3>
                    <p class="text-gray-600 mb-4">Lihat statistik jumlah penerima manfaat bantuan sosial pemerintah di seluruh wilayah Provinsi Jawa Barat.</p>
                    <a href="<?= Url::to(['site/statistik-provinsi']) ?>" class="text-blue-600 font-semibold underline">Lihat Selengkapnya</a>
                </div>
                <div class="pr-10 md:w-1/2 text-left">
                    <h3 class="text-xl font-bold mb-2">Kabupaten/Kota</h3>
                    <p class="text-gray-600 mb-4">Lihat statistik jumlah penerima manfaat bantuan sosial pemerintah di seluruh Kabupaten/Kota se-Jawa Barat.</p>
                    <a href="<?= Url::to(['site/statistik-kabkota']) ?>" class="text-blue-600 font-semibold underline">Lihat Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    <section id="alur" class="py-16 rounded-lg w-full mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="container-sm flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 flex justify-center mb-8 md:mb-0">
                <?= Html::img('@web/assets/img/dtks.png', [
                    'alt' => 'Flowchart Illustration',
                    'class' => 'w-full max-w-sm'
                ]) ?>
            </div>
            <div class="md:w-1/2 md:pl-12 text-left">
                <h2 class="text-3xl font-bold text-gray-900 mb-4 font-[Lora,serif]">Alur Pemberian Bantuan Sosial</h2>
                <p class="text-gray-600 mb-6">Bagaimana alur pemberian bantuan sosial berbasis DTKS dan Non-DTKS cepat sampai ke masyarakat? Anda dapat melihat alur lengkap dari proses tersebut dengan mengklik tautan yang tersedia di bawah ini.</p>
                <a href="<?= Url::to(['site/alur-pemberian']) ?>" class="bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition duration-300 inline-flex items-center">
                    Lihat Alur Pemberian Bantuan Sosial
                    <i class="fa-solid fa-arrow-up-right-from-square pl-2"></i>
                </a>
            </div>
        </div>
    </section>

    <section id="komponen" class="py-16 rounded-lg w-full mx-auto bg-gray-100 px-4 sm:px-6 lg:px-8 mt-6">
        <div class="container-sm space-y-16">
            <div class="flex flex-col md:flex-row items-center text-left">
                <div class="md:w-1/2 pr-0 md:pr-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4 font-[Lora,serif]">Komponen Bantuan Sosial Tahap III</h2>
                    <p class="text-gray-600 mb-6">Wargi, ada perubahan komponen bantuan di penyaluran Tahap III. Apa saja?</p>
                    <a href="https://sapawarga.jabarprov.go.id/#/info-penting?id=240" class="border border-green-500 font-bold py-3 px-6 rounded-lg bg-green-500 text-white hover:bg-green-600 transition duration-300">
                        Cek disini!
                        <i class="fa-solid fa-arrow-up-right-from-square pl-2"></i>
                    </a>
                </div>
                <div class="md:w-1/2 flex justify-center mt-8 md:mt-0">
                    <?= Html::img('@web/assets/img/accomodation.png', [
                        'alt' => 'Social Assistance Components Illustration',
                        'class' => 'max-w-sm'
                    ]) ?>
                </div>
            </div>
        </div>
    </section>

    <section id="rejected" class="py-16 rounded-lg w-full mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="space-y-16 container-sm">
            <div class="flex flex-col-reverse md:flex-row items-center text-left">
                <div class="md:w-1/2 flex justify-center mt-8 md:mt-0">
                    <?= Html::img('@web/assets/img/rejected.png', [
                        'alt' => 'Rejection Reasons Illustration',
                        'class' => 'max-w-sm'
                    ]) ?>
                </div>
                <div class="md:w-1/2 md:pl-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4 font-[Lora,serif]">Alasan Ditolaknya Pendaftar</h2>
                    <p class="text-gray-600 mb-6">Sebagai Penerima Bantuan Sosial Provinsi Pada aplikasi Sapawarga dan website Solidaritas, tercantum sekitar 27 alasan detil yang menjelaskan ditolaknya pendaftar sebagai penerima atau Keluarga Rumah Tangga Sasaran (KRTS) Bansos Provinsi.</p>
                    <a href="<?= Url::to(['site/informasi-penolakan']) ?>" class="border border-green-500 bg-green-500 font-bold py-3 px-6 rounded-lg hover:bg-green-600 text-white transition duration-300 inline-flex items-center">
                        Lihat Penjelasan Detail Alasan Ditolaknya Pendaftar
                        <i class="fa-solid fa-arrow-up-right-from-square pl-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" class="py-16 rounded-lg w-full mx-auto bg-gray-100 px-4 sm:px-6 lg:px-8 mt-6">
        <div class="container-sm flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 text-left">
                <h2 class="text-3xl font-bold text-gray-900 mb-4 font-[Lora,serif]">Kontak Hotline Bantuan Sosial</h2>
                <p class="text-gray-600 mb-6">Anda dapat menghubungi Hotline Bantuan Sosial untuk bertanya atau sekedar mencari informasi seputar Bantuan Sosial di Jawa Barat.</p>
                <a href="https://api.whatsapp.com/send/?phone=6285697391854&text=Halo+Admin%21+Saya+ingin+tanya+seputar+PIKOBAR&type=phone_number&app_absent=0" class="bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition duration-300 inline-block">Hubungi Hotline Kami<i class="fa-solid fa-phone pl-2"></i></a>
            </div>
            <div class="md:w-1/2 flex justify-center mt-8 md:mt-0">
                <?= Html::img('@web/assets/img/hotline.png', [
                    'alt' => 'Hotline Illustration',
                    'class' => 'w-full max-w-sm'
                ]) ?>
            </div>
        </div>
    </section>

    <section id="mitra" class="py-16 rounded-lg w-full mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="container-sm">
            <h2 class="text-3xl font-bold text-gray-900 mb-10 w-full text-center font-[Lora,serif]">Bekerja sama dengan</h2>
            <div class="grid grid-cols-1 text-center md:grid-cols-4 gap-x-8 gap-y-12 items-start">
                <div class="flex flex-col items-center">
                    <?= Html::img('@web/assets/img/pemprov.png', [
                        'alt' => 'Pemerintah Provinsi',
                        'class' => 'h16 object-contain'
                    ]) ?>
                    <p class="mt-4 text-gray-700 text-base font-medium">Pemerintah Provinsi Jawa Barat</p>
                </div>
                <div class="flex flex-col items-center">
                    <?= Html::img('@web/assets/img/gugus_tugas.png', [
                        'alt' => 'Gugus Tugas',
                        'class' => 'h16 object-contain'
                    ]) ?>
                    <p class="mt-4 text-gray-700 text-base font-medium">Gugus Tugas Percepatan Penanggulangan COVID-19 JABAR</p>
                </div>
                <div class="flex flex-col items-center">
                    <?= Html::img('@web/assets/img/dinsos.png', [
                        'alt' => 'Dinas Sosial',
                        'class' => 'h16 object-contain'
                    ]) ?>
                    <p class="mt-4 text-gray-700 text-base font-medium">Dinas Sosial Provinsi Jawa Barat</p>
                </div>
                <div class="flex flex-col items-center">
                    <?= Html::img('@web/assets/img/logo_pikobar.png', [
                        'alt' => 'Logo Pikobar',
                        'class' => 'h16 object-contain'
                    ]) ?>
                    <p class="mt-4 text-gray-700 text-base font-medium">Pusat Informasi & Koordinasi Provinsi Jawa Barat</p>
                </div>
            </div>
        </div>
    </section>