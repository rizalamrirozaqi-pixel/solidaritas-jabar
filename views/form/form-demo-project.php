<section class="relative py-24 mt-10 bg-gradient-to-b from-white to-slate-50"
    x-data="{ selectedLayanan: 'Web Desain', layananList: [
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
                <template x-for="layanan in layananList" :key="layanan.name">
                    <li @click="selectedLayanan = layanan.name"
                        class="relative overflow-hidden rounded-2xl border cursor-pointer transition transform duration-500 ease-out"
                        :class="selectedLayanan === layanan.name
                            ? 'border-transparent shadow-xl scale-105'
                            : 'border-slate-200 bg-slate-50 hover:bg-white hover:border-blue-300 hover:shadow-md'">
                        <div class="absolute inset-0 bg-gray-800 transform origin-bottom transition-transform duration-500 ease-out"
                            :class="selectedLayanan === layanan.name ? 'scale-y-100' : 'scale-y-0'"></div>
                        <div class="relative z-10 p-6 flex flex-col items-center text-center space-y-3">
                            <i :class="[
                                layanan.icon,
                                'text-2xl transition-colors duration-300',
                                selectedLayanan === layanan.name ? 'text-blue-400' : 'text-slate-800/40'
                            ]"></i>
                            <h4 class="font-semibold transition-colors duration-300"
                                :class="selectedLayanan === layanan.name ? 'text-white' : 'text-slate-700'">
                                <span x-text="layanan.name"></span>
                            </h4>
                            <p class="text-xs transition-colors duration-300"
                                :class="selectedLayanan === layanan.name ? 'text-slate-200' : 'text-slate-500'">
                                <span x-text="layanan.desc"></span>
                            </p>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 relative z-10 w-full max-w-lg mx-auto">
            
            <template x-if="selectedLayanan === 'Web Desain'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedLayanan"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Diskusikan bagaimana kami dapat merancang wajah digital yang profesional untuk instansi atau perusahaan Anda.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="topik_konsultasi" :value="selectedLayanan">
                        <div><label class="block text-slate-700 mb-2">Nama Anda</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Instansi/Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Jadwalkan Konsultasi</button>
                    </form>
                </div>
            </template>

            <template x-if="selectedLayanan === 'Networking'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedLayanan"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Konsultasikan kebutuhan infrastruktur web Anda untuk mendapatkan proposal solusi yang paling optimal dan efisien.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                         <input type="hidden" name="topik_konsultasi" :value="selectedLayanan">
                        <div><label class="block text-slate-700 mb-2">Nama Anda</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Instansi/Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Minta Proposal Solusi</button>
                    </form>
                </div>
            </template>
            
            <template x-if="selectedLayanan === 'Corporate'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedLayanan"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Mari analisis proses bisnis Anda dan rancang solusi korporat terintegrasi untuk meningkatkan efisiensi.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="topik_konsultasi" :value="selectedLayanan">
                        <div><label class="block text-slate-700 mb-2">Nama Anda</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Nama Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email Bisnis</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Jadwalkan Konsultasi</button>
                    </form>
                </div>
            </template>

            <template x-if="selectedLayanan === 'E-Government'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                     <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedLayanan"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Diskusikan tantangan tata kelola pemerintahan untuk menemukan solusi e-government yang tepat guna.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="topik_konsultasi" :value="selectedLayanan">
                        <div><label class="block text-slate-700 mb-2">Nama Anda</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Nama Instansi</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email Resmi</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Jadwalkan Konsultasi</button>
                    </form>
                </div>
            </template>
            
            <template x-if="selectedLayanan === 'System Integration'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedLayanan"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Konsultasikan skenario integrasi yang Anda butuhkan untuk menciptakan ekosistem digital yang efisien.</p>
                    <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="topik_konsultasi" :value="selectedLayanan">
                        <div><label class="block text-slate-700 mb-2">Nama Anda</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Instansi/Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Minta Proposal Integrasi</button>
                    </form>
                </div>
            </template>
            
            <template x-if="selectedLayanan === 'Mobile Application'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Konsultasi Solusi: <span class="text-blue-500" x-text="selectedLayanan"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Wujudkan ide Anda menjadi aplikasi mobile yang fungsional dan berdampak. Mari diskusikan konsepnya.</p>
                     <form action="/submit-konsultasi" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="topik_konsultasi" :value="selectedLayanan">
                        <div><label class="block text-slate-700 mb-2">Nama Anda</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Instansi/Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="tel" name="no_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Jadwalkan Konsultasi</button>
                    </form>
                </div>
            </template>
        </div>
    </div>
</section>