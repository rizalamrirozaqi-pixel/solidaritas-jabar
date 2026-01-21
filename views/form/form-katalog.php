<section class="relative py-24 mt-10 bg-gradient-to-b from-white to-slate-50"
    x-data="{ selectedKategori: 'Web Desain', kategoriList: [
        { name: 'Web Desain', desc: 'Konsultasi desain & pengembangan website profesional.', icon: 'fa-solid fa-globe' },
        { name: 'Networking', desc: 'Solusi infrastruktur web: Domain, Hosting, & VPS.', icon: 'fa-solid fa-network-wired' },
        { name: 'Corporate', desc: 'Konsultasi & pengembangan sistem untuk korporat.', icon: 'fa-solid fa-building' },
        { name: 'E-Government', desc: 'Transformasi digital untuk tata kelola pemerintahan.', icon: 'fa-solid fa-landmark' },
        { name: 'System Integration', desc: 'Menghubungkan berbagai sistem untuk efisiensi.', icon: 'fa-solid fa-diagram-project' },
        { name: 'Mobile Application', desc: 'Pengembangan aplikasi mobile inovatif Android & iOS.', icon: 'fa-solid fa-mobile-screen' }
    ] }">

    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-start">

        <div class="space-y-8">
            <h3 class="text-2xl text-slate-800">Pilih Topik Konsultasi</h3>
            <ul class="grid sm:grid-cols-2 gap-6">
                <template x-for="kategori in kategoriList" :key="kategori.name">
                    <li @click="selectedKategori = kategori.name"
                        class="relative overflow-hidden rounded-2xl border cursor-pointer transition transform duration-500 ease-out"
                        :class="selectedKategori === kategori.name 
                            ? 'border-transparent shadow-xl scale-105' 
                            : 'border-slate-200 bg-slate-50 hover:bg-white hover:border-blue-300 hover:shadow-md'">
                        <div class="absolute inset-0 bg-gray-800 transform origin-bottom transition-transform duration-500 ease-out"
                            :class="selectedKategori === kategori.name ? 'scale-y-100' : 'scale-y-0'"></div>
                        <div class="relative z-10 p-6 flex flex-col items-center text-center space-y-3">
                            <i :class="[kategori.icon, 'text-2xl transition-colors duration-300', selectedKategori === kategori.name ? 'text-blue-400' : 'text-slate-800/40']"></i>
                            <h4 class="font-semibold transition-colors duration-300"
                                :class="selectedKategori === kategori.name ? 'text-white' : 'text-slate-700'">
                                <span x-text="kategori.name"></span>
                            </h4>
                            <p class="text-xs transition-colors duration-300"
                                :class="selectedKategori === kategori.name ? 'text-slate-200' : 'text-slate-500'">
                                <span x-text="kategori.desc"></span>
                            </p>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 relative z-10 w-full max-w-lg mx-auto">
            
            <template x-if="selectedKategori === 'Web Desain'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedKategori"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Diskusikan bagaimana kami dapat merancang dan membangun wajah digital yang profesional untuk instansi atau perusahaan Anda.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="kategori_konsultasi" :value="selectedKategori">
                        <div><label class="block text-slate-700 mb-2">Nama Instansi/Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Jenis Website yang Dibutuhkan</label><select name="topik_diskusi" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none"><option>Website Pemerintah (Kota/Kab/Prov)</option><option>Website Perusahaan (Company Profile)</option><option>Website Institusi / OPD</option><option>Lainnya</option></select></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Jadwalkan Konsultasi</button>
                    </form>
                </div>
            </template>

            <template x-if="selectedKategori === 'Networking'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedKategori"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Konsultasikan kebutuhan infrastruktur web Anda, mulai dari pemilihan domain hingga konfigurasi VPS berperforma tinggi.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="kategori_konsultasi" :value="selectedKategori">
                        <div><label class="block text-slate-700 mb-2">Nama Instansi/Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Layanan yang Diminati</label><select name="topik_diskusi" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none"><option>Domain & Hosting</option><option>VPS (Virtual Private Server)</option><option>Konsultasi Arsitektur Cloud</option></select></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Minta Proposal Solusi</button>
                    </form>
                </div>
            </template>
            
            <template x-if="selectedKategori === 'Corporate'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedKategori"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Mari analisis proses bisnis Anda dan rancang solusi korporat terintegrasi untuk meningkatkan efisiensi dan akuntabilitas.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="kategori_konsultasi" :value="selectedKategori">
                        <div><label class="block text-slate-700 mb-2">Nama Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email Bisnis</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Fokus Konsultasi Bisnis</label><select name="topik_diskusi" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none"><option>Sistem Keuangan (Contoh: e-BC)</option><option>Sistem Manajemen SDM (HRIS)</option><option>Otomatisasi Proses Bisnis</option><option>Lainnya</option></select></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Jadwalkan Konsultasi</button>
                    </form>
                </div>
            </template>

            <template x-if="selectedKategori === 'E-Government'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                     <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedKategori"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Diskusikan tantangan tata kelola pemerintahan Anda dan temukan solusi e-government yang tepat untuk meningkatkan transparansi dan pelayanan publik.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="kategori_konsultasi" :value="selectedKategori">
                        <div><label class="block text-slate-700 mb-2">Nama Instansi</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email Resmi</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Area Prioritas Digitalisasi</label><select name="topik_diskusi" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none"><option>Manajemen Kinerja (e-Kinerja/SAKIP)</option><option>Kepegawaian (SIMPEG)</option><option>Pelayanan Publik (MPP Digital)</option><option>Lainnya</option></select></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Jadwalkan Konsultasi</button>
                    </form>
                </div>
            </template>
            
            <template x-if="selectedKategori === 'System Integration'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedKategori"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Hubungkan sistem-sistem terpisah Anda menjadi satu ekosistem yang efisien. Konsultasikan skenario integrasi yang Anda butuhkan.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="kategori_konsultasi" :value="selectedKategori">
                        <div><label class="block text-slate-700 mb-2">Nama Instansi/Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Sistem yang Akan Diintegrasikan</label><input type="text" name="topik_diskusi" placeholder="Contoh: SIMPEG dengan SIASN, Presensi dengan e-Kinerja" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none"/></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Minta Proposal Integrasi</button>
                    </form>
                </div>
            </template>
            
            <template x-if="selectedKategori === 'Mobile Application'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedKategori"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Wujudkan ide Anda menjadi aplikasi mobile yang fungsional dan berdampak. Mari diskusikan konsep aplikasi yang Anda butuhkan.</p>
                     <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="kategori_konsultasi" :value="selectedKategori">
                        <div><label class="block text-slate-700 mb-2">Nama Instansi/Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Platform Target Aplikasi</label><select name="topik_diskusi" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none"><option>Android</option><option>iOS</option><option>Keduanya (Android & iOS)</option></select></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Jadwalkan Konsultasi</button>
                    </form>
                </div>
            </template>
        </div>
    </div>
</section>