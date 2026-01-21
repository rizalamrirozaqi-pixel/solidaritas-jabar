<?php
use yii\helpers\Url;

$this->title = 'Informasi Penolakan Bansos Provinsi';
?>

<div class="container-sm mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="<?= Url::to(['site/index']) ?>" class="flex items-center text-gray-900 text-md hover:text-gray-900 mb-3">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali
    </a>
    <h1 class="text-3xl font-bold font-lora mb-4 text-gray-900 font-[Lora,serif]">Penjelasan Ditolaknya Pendaftar Sebagai Penerima Bansos Provinsi</h1>

    <div class="prose max-w-none text-gray-700 bg-gray-100 p-6 rounded-lg ">
        <h2 class="font-bold text-xl text-gray-800">I. Penjelasan Umum</h2>
        <p>
            Bantuan Sosial Provinsi (Bansos Provinsi) adalah program bantuan sosial yang diselenggarakan oleh Pemerintah Daerah Provinsi Jawa Barat. Bantuan ini diberikan kepada keluarga (bukan individu) yang mengalami kesulitan ekonomi akibat Pandemi Covid-19. Agar memastikan bantuan sosial tepat sasaran, Pemdaprov Jabar memberlakukan mekanisme penyaringan data pendaftar yang menyebabkan tidak semua pendaftar berhak mendapatkan bantuan sosial.
        </p>
        <p>
            Pada aplikasi Sapawarga dan website Solidaritas, tercantum sekitar 27 alasan detail yang menjelaskan ditolaknya pendaftar sebagai penerima atau Keluarga Rumah Tangga Sasaran (KRTS) Bansos Provinsi. Untuk lebih singkatnya, berikut kami kategorikan penyebab ditolaknya usulan calon penerima bantuan ke dalam 5 kelompok alasan umum, yaitu:
        </p>
        <ul class="list-disc pl-5 space-y-1">
            <li>Tidak Memenuhi Kriteria Administrasi</li>
            <li>Dianggap Tidak Layak Menerima Bantuan Sosial Provinsi Oleh Penilaian Pemerintah</li>
            <li>Sudah Terdaftar Sebagai Penerima Manfaat Pada Pintu Bantuan lain</li>
            <li>Terjadi Kesalahan Pada Proses Input Data</li>
            <li>Berpotensi Atau Telah Mengalami Gagal Salur</li>
        </ul>

        <h2 class="font-bold text-xl text-gray-800 mt-8">II. Daftar Istilah</h2>
        <p>
            Beberapa istilah yang perlu dipahami masyarakat untuk memahami proses penyelenggaraan bansos, antara lain:
        </p>
        <ol class="list-decimal pl-5 space-y-1">
            <li><strong>KRTS:</strong> Keluarga Rumah Tangga Sasaran</li>
            <li><strong>DTKS:</strong> Data Kesejahteraan Sosial Terpadu</li>
            <li><strong>Non-DTKS:</strong> Data yang tidak tercantum dalam sistem DTKS (Penerima Bansos Provinsi, Bansos Kab/Kota, dan BLT Dana Desa)</li>
            <li><strong>Nomor KK:</strong> Nomor Kartu Keluarga</li>
            <li><strong>NIK:</strong> Nomor Induk Kependudukan yang tercantum pada KTP</li>
            <li><strong>Kab/Kota:</strong> Pemerintah Daerah Kabupaten/Kota</li>
            <li><strong>BPKP:</strong> Badan Pengawas Keuangan dan Pembangunan</li>
        </ol>

        <h2 class="font-bold text-xl text-gray-800 mt-8">III. Penjelasan Detail</h2>
        <p>
            Berikut adalah penjelasan detail mengenai tidak terdaftar/ditolak sebagai penerima manfaat (KRTS):
        </p>

        <h3 class="font-bold text-lg text-gray-800 mt-6">A. Tidak Memenuhi Kriteria Administrasi</h3>
        <ul class="list-disc pl-5 space-y-2">
            <li><strong>Tidak Cukup Umur:</strong> Nama penerima pada bansos Non-DTKS, wajib merupakan representasi dari Keluarga atau seorang Kepala Keluarga. Calon penerima dengan usia di bawah 17 tahun akan dihapus dari daftar.</li>
            <li><strong>KK Duplikat:</strong> 1 Nomor KK untuk satu bantuan. Apabila terdapat keluarga dengan NIK berbeda namun memiliki nomor KK serupa, maka salah satu nama penerima akan dihapus.</li>
            <li><strong>Pekerjaan Tidak Sesuai:</strong> Kepala keluarga berasal dari profesi yang disebutkan dianggap tidak layak untuk menerima bantuan sosial provinsi. Profesi tersebut antara lain adalah anggota BPK, anggota DPR RI, anggota DPRD Kabupaten, anggota DPRD Provinsi, anggota Mahkamah Konstitusi, anggota kepolisian RI (POLRI), anggota Pegawai Negeri Sipil (PNS), dan anggota Tentara Nasional Indonesia (TNI).</li>
            <li><strong>NIK DTKS:</strong> NIK pendaftar telah tercantum pada daftar DTKS.</li>
            <li><strong>No KK DTKS:</strong> Nomor KK pendaftar telah tercantum pada daftar DTKS.</li>
            <li><strong>Nama berbeda dengan Dukcapil:</strong> NIK yang diusulkan pendaftar berbeda dengan database kependudukan Kemendagri.</li>
            <li><strong>Kombinasi Nama Alamat:</strong> Nama dan alamat yang diusulkan pendaftar berbeda dengan database kependudukan Kemendagri.</li>
        </ul>

        <h3 class="font-bold text-lg text-gray-800 mt-6">B. Dianggap Tidak Layak Menerima Bantuan Sosial Provinsi Oleh Penilaian Pemerintah</h3>
        <ul class="list-disc pl-5 space-y-2">
            <li><strong>Dikeluarkan Kab/Kota:</strong> Pemerintah Kabupaten/Kota menilai pendaftar yang bersangkutan tidak layak menerima Bansos Provinsi.</li>
            <li><strong>Ditolak Sapawarga:</strong> Pemerintah Desa atau RW menilai pendaftar yang bersangkutan tidak layak menerima Bansos Provinsi.</li>
            <li><strong>Cleansing BPKP:</strong> BPKP menganggap penerima yang bersangkutan tidak layak menerima Bansos Provinsi.</li>
        </ul>

        <h3 class="font-bold text-lg text-gray-800 mt-6">C. Sudah Terdaftar Sebagai Penerima Manfaat Pada Pintu Bantuan Lain</h3>
        <p>Penyebab pendaftar ditolak sebagai calon penerima manfaat Bansos Provinsi adalah karena telah terdaftar sebagai:</p>
        <ul class="list-disc pl-5 space-y-1">
            <li>Penerima Program Keluarga Harapan</li>
            <li>Penerima Bantuan Pangan Non Tunai</li>
            <li>Penerima Bantuan Pangan Non Tunai Perluasan</li>
            <li>Penerima Bantuan Langsung Tunai Kemensos</li>
            <li>Penerima Bantuan Presiden</li>
            <li>Penerima Bantuan Provinsi DTKS</li>
            <li>Penerima Bantuan Kab/Kota</li>
            <li>Penerima Dana Desa</li>
        </ul>
        
        <h3 class="font-bold text-lg text-gray-800 mt-6">D. Terjadi Kesalahan Pada Proses Input Data</h3>
        <ul class="list-disc pl-5 space-y-2">
            <li><strong>Kode Wilayah Tidak Ditemukan:</strong> Terjadi kesalahan pada saat pendaftar melakukan input data, salah satunya saat menggunakan fitur import data atau karena faktor lain, sehingga kode wilayah terhapus atau salah, dan menyebabkan data sulit diidentifikasi validitasnya.</li>
            <li><strong>Format Nama Salah:</strong> Nama yang didaftarkan ke dalam sistem tidak tampak seperti nama yang benar (contoh: hanya satu huruf atau berisi kombinasi huruf yang tidak terbaca sebagai nama).</li>
        </ul>

        <h3 class="font-bold text-lg text-gray-800 mt-6">E. Berpotensi Atau Telah Mengalami Gagal Salur</h3>
        <ul class="list-disc pl-5 space-y-2">
            <li><strong>Alamat Tidak Lengkap:</strong> Penulisan alamat dianggap tidak memenuhi standar kelengkapan, sehingga tidak layak kirim menurut standar PT Pos Indonesia.</li>
            <li><strong>Aduan Pindah dan Meninggal:</strong> Terdapat masyarakat yang melaporkan bahwa pendaftar yang bersangkutan telah pindah atau meninggal sehingga tidak dapat menerima bantuan sosial.</li>
            <li><strong>Gagal Salur PT POS:</strong> Paket yang dikirimkan kepada penerima bantuan sosial mengalami gagal salur pada distribusi bantuan sosial tahap sebelumnya, sehingga dihapus dari daftar penerima bantuan sosial pada tahap selanjutnya.</li>
        </ul>
    </div>
</div>