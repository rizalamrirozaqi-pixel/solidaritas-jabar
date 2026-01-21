<section class="relative py-24 mt-10 bg-gradient-to-b from-white to-slate-50"
    x-data="{ 
        selectedBidang: 'Web Desain', 
        bidangList: [
            { name: 'Web Desain', desc: 'Terlibat dalam proyek pengembangan website profesional dari hulu ke hilir.', icon: 'fa-solid fa-globe' },
            { name: 'Networking', desc: 'Kelola & optimalkan infrastruktur cloud, domain, dan hosting untuk klien nyata.', icon: 'fa-solid fa-network-wired' },
            { name: 'Mobile Apps', desc: 'Ikut serta dalam siklus hidup pengembangan aplikasi mobile yang inovatif.', icon: 'fa-solid fa-mobile-screen' },
            { name: 'System Integration', desc: 'Pecahkan tantangan integrasi sistem yang kompleks bersama tim ahli.', icon: 'fa-solid fa-diagram-project' }
        ] 
    }">

    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-start">
        <div class="space-y-8">
            <h3 class="text-2xl text-slate-800">Pilih Bidang Magang</h3>
            <ul class="grid sm:grid-cols-2 gap-6">
                <template x-for="bidang in bidangList" :key="bidang.name">
                    <li @click="selectedBidang = bidang.name"
                        class="relative overflow-hidden rounded-2xl border cursor-pointer transition transform duration-500 ease-out"
                        :class="selectedBidang === bidang.name 
                            ? 'border-transparent shadow-xl scale-105' 
                            : 'border-slate-200 bg-slate-50 hover:bg-white hover:border-blue-300 hover:shadow-md'">
                        <div class="absolute inset-0 bg-gray-800 transform origin-bottom transition-transform duration-500 ease-out"
                            :class="selectedBidang === bidang.name ? 'scale-y-100' : 'scale-y-0'"></div>
                        <div class="relative z-10 p-6 flex flex-col items-center text-center space-y-3">
                            <i :class="[bidang.icon, 'text-2xl transition-colors duration-300', selectedBidang === bidang.name ? 'text-blue-400' : 'text-slate-800/40']"></i>
                            <h4 class="font-semibold transition-colors duration-300"
                                :class="selectedBidang === bidang.name ? 'text-white' : 'text-slate-700'">
                                <span x-text="bidang.name"></span>
                            </h4>
                            <p class="text-xs transition-colors duration-300"
                                :class="selectedBidang === bidang.name ? 'text-slate-200' : 'text-slate-500'">
                                <span x-text="bidang.desc"></span>
                            </p>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 relative z-10 w-full max-w-lg mx-auto">
            
            <template x-if="selectedBidang === 'Web Desain'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Daftar Magang: <span class="text-blue-500" x-text="selectedBidang"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Bergabunglah dengan tim web development kami dan dapatkan pengalaman langsung dalam merancang dan membangun website profesional untuk berbagai klien.</p>
                    <form action="/submit-magang" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="bidang" :value="selectedBidang">
                        <div><label class="block text-slate-700 mb-2">Nama Lengkap</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Universitas / Kampus</label><input type="text" name="kampus" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div class="grid sm:grid-cols-2 gap-4"><label class="block text-slate-700 sm:col-span-2">Periode Magang</label><div><input placeholder="Tanggal Mulai" type="date" name="tanggal_mulai" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div><div><input placeholder="Tanggal Selesai" type="date" name="tanggal_selesai" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div></div>
                        <div><label class="block text-slate-700 mb-2">Spesialisasi</label><select name="spesialisasi" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none"><option>Frontend</option><option>Backend</option><option>Fullstack</option></select></div>
                        <div><label class="block text-slate-700 mb-2">Portofolio (Link GitHub/Behance)</label><input type="url" name="portofolio" placeholder="https://github.com/..." class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Kirim Pendaftaran</button>
                    </form>
                </div>
            </template>

            <template x-if="selectedBidang === 'Networking'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Daftar Magang: <span class="text-blue-500" x-text="selectedBidang"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Dapatkan pengalaman praktis dalam mengelola infrastruktur web berperforma tinggi, mulai dari server, hosting, hingga keamanan cloud.</p>
                    <form action="/submit-magang" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="bidang" :value="selectedBidang">
                        <div><label class="block text-slate-700 mb-2">Nama Lengkap</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Universitas / Kampus</label><input type="text" name="kampus" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div class="grid sm:grid-cols-2 gap-4"><label class="block text-slate-700 sm:col-span-2">Periode Magang</label><div><input placeholder="Tanggal Mulai" type="date" name="tanggal_mulai" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div><div><input placeholder="Tanggal Selesai" type="date" name="tanggal_selesai" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div></div>
                        <div><label class="block text-slate-700 mb-2">Minat Topik Infrastruktur Web</label><select name="minat_topik" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none"><option>Cloud Server Management (VPS)</option><option>Web Security</option><option>Domain & Hosting Environment</option></select></div>
                        <div><label class="block text-slate-700 mb-2">Sertifikasi yang Dimiliki (Opsional)</label><input type="text" name="sertifikasi" placeholder="Contoh: AWS, Google Cloud, MTCNA" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Kirim Pendaftaran</button>
                    </form>
                </div>
            </template>
            
            <template x-if="selectedBidang === 'Mobile Apps'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Daftar Magang: <span class="text-blue-500" x-text="selectedBidang"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Jadilah bagian dari tim mobile-first kami, dan ikut serta dalam menciptakan aplikasi Android & iOS yang fungsional dan berdampak.</p>
                     <form action="/submit-magang" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="bidang" :value="selectedBidang">
                        <div><label class="block text-slate-700 mb-2">Nama Lengkap</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Universitas / Kampus</label><input type="text" name="kampus" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div class="grid sm:grid-cols-2 gap-4"><label class="block text-slate-700 sm:col-span-2">Periode Magang</label><div><input placeholder="Tanggal Mulai" type="date" name="tanggal_mulai" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div><div><input placeholder="Tanggal Selesai" type="date" name="tanggal_selesai" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div></div>
                        <div><label class="block text-slate-700 mb-2">Platform Fokus</label><select name="platform" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none"><option>Android (Kotlin/Java)</option><option>iOS (Swift)</option><option>Cross-platform (Flutter/React Native)</option></select></div>
                        <div><label class="block text-slate-700 mb-2">Portofolio (Link GitHub/Play Store)</label><input type="url" name="portofolio" placeholder="https://github.com/..." class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Kirim Pendaftaran</button>
                    </form>
                </div>
            </template>
            
            <template x-if="selectedBidang === 'System Integration'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Daftar Magang: <span class="text-blue-500" x-text="selectedBidang"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Asah kemampuan problem-solving Anda dengan terlibat langsung dalam proyek integrasi sistem yang menantang dan berskala besar.</p>
                     <form action="/submit-magang" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="bidang" :value="selectedBidang">
                        <div><label class="block text-slate-700 mb-2">Nama Lengkap</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Universitas / Kampus</label><input type="text" name="kampus" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div class="grid sm:grid-cols-2 gap-4"><label class="block text-slate-700 sm:col-span-2">Periode Magang</label><div><input placeholder="Tanggal Mulai" type="date" name="tanggal_mulai" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div><div><input placeholder="Tanggal Selesai" type="date" name="tanggal_selesai" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div></div>
                        <div><label class="block text-slate-700 mb-2">Bahasa Pemrograman yang Dikuasai</label><input type="text" name="bahasa_pemrograman" placeholder="Contoh: Python, Java, Go, PHP" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Pengalaman dengan API (Opsional)</label><textarea name="pengalaman_api" rows="2" placeholder="Jelaskan pengalaman Anda menggunakan REST API, SOAP, atau sejenisnya." class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none"></textarea></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Kirim Pendaftaran</button>
                    </form>
                </div>
            </template>
        </div>
    </div>
</section>