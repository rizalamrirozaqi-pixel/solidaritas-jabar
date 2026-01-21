<section class="relative py-24 mt-10 bg-gradient-to-b from-white to-slate-50"
    x-data="{ selectedJenis: 'Company Visit', jenisList: [
        { name: 'Company Visit', desc: 'Kunjungan untuk mengenal perusahaan kami.', icon: 'fa-solid fa-building' },
        { name: 'Workshop', desc: 'Pelatihan bersama tim ahli kami.', icon: 'fa-solid fa-chalkboard-teacher' },
        { name: 'Training', desc: 'Program training intensif di kantor.', icon: 'fa-solid fa-user-graduate' },
        { name: 'Consultation', desc: 'Diskusi kebutuhan bisnis dengan tim.', icon: 'fa-solid fa-handshake' }
    ] }">

    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-start">

        <div class="space-y-8">
            <h3 class="text-2xl text-slate-800">Pilih Jenis Kunjungan</h3>
            <ul class="grid sm:grid-cols-2 gap-6">
                <template x-for="jenis in jenisList" :key="jenis.name">
                    <li @click="selectedJenis = jenis.name"
                        class="relative overflow-hidden rounded-2xl border cursor-pointer transition transform duration-500 ease-out"
                        :class="selectedJenis === jenis.name 
                            ? 'border-transparent shadow-xl scale-105' 
                            : 'border-slate-200 bg-slate-50 hover:bg-white hover:border-blue-300 hover:shadow-md'">
                        <div class="absolute inset-0 bg-gray-800 transform origin-bottom transition-transform duration-500 ease-out"
                            :class="selectedJenis === jenis.name ? 'scale-y-100' : 'scale-y-0'"></div>
                        <div class="relative z-10 p-6 flex flex-col items-center text-center space-y-3">
                            <i :class="[jenis.icon, 'text-2xl transition-colors duration-300', selectedJenis === jenis.name ? 'text-blue-400' : 'text-slate-800/40']"></i>
                            <h4 class="font-semibold transition-colors duration-300"
                                :class="selectedJenis === jenis.name ? 'text-white' : 'text-slate-700'">
                                <span x-text="jenis.name"></span>
                            </h4>
                            <p class="text-xs transition-colors duration-300"
                                :class="selectedJenis === jenis.name ? 'text-slate-200' : 'text-slate-500'">
                                <span x-text="jenis.desc"></span>
                            </p>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 relative z-10 w-full max-w-lg mx-auto">
            
            <template x-if="selectedJenis === 'Company Visit'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Ajukan <span class="text-blue-500" x-text="selectedJenis"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Isi formulir untuk menjadwalkan kunjungan dari sekolah, universitas, atau instansi Anda ke kantor kami.</p>
                    <form action="/submit-kunjungan" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="jenis_kunjungan" :value="selectedJenis">
                        <div><label class="block text-slate-700 mb-2">Asal Instansi/Perusahaan</label><input type="text" name="instansi" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Nama PIC (Narahubung)</label><input type="text" name="nama_pic" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="number" name="phone" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Jumlah Peserta</label><input type="number" name="jumlah_peserta" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Tanggal Kunjungan yang Diusulkan</label><input type="date" name="tanggal" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Ajukan Kunjungan</button>
                    </form>
                </div>
            </template>

            <template x-if="selectedJenis === 'Workshop'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Daftar <span class="text-blue-500" x-text="selectedJenis"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Daftarkan tim Anda untuk mengikuti pelatihan praktis bersama para ahli kami di bidangnya.</p>
                    <form action="/submit-kunjungan" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="jenis_kunjungan" :value="selectedJenis">
                        <div><label class="block text-slate-700 mb-2">Topik Workshop yang Diinginkan</label><input type="text" name="topik" placeholder="Contoh: Digital Marketing, UI/UX Design" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Nama PIC (Narahubung)</label><input type="text" name="nama_pic" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="number" name="phone" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Jumlah Peserta</label><input type="number" name="jumlah_peserta" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Tanggal Workshop yang Diusulkan</label><input type="date" name="tanggal" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Daftar Workshop</button>
                    </form>
                </div>
            </template>
            
            <template x-if="selectedJenis === 'Training'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Request <span class="text-blue-500" x-text="selectedJenis"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Ajukan program training intensif untuk meningkatkan keahlian tim Anda secara terstruktur.</p>
                     <form action="/submit-kunjungan" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="jenis_kunjungan" :value="selectedJenis">
                        <div><label class="block text-slate-700 mb-2">Materi Training yang Dibutuhkan</label><textarea name="materi" rows="2" placeholder="Jelaskan skill atau materi yang ingin dipelajari" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none"></textarea></div>
                        <div><label class="block text-slate-700 mb-2">Nama PIC (Narahubung)</label><input type="text" name="nama_pic" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="number" name="phone" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Jumlah Peserta</label><input type="number" name="jumlah_peserta" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Tanggal Training yang Diusulkan</label><input type="date" name="tanggal" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Request Training</button>
                    </form>
                </div>
            </template>

            <template x-if="selectedJenis === 'Consultation'">
                <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h2 class="text-3xl text-slate-800 mb-4">Jadwalkan <span class="text-blue-500" x-text="selectedJenis"></span></h2>
                    <p class="text-slate-500 mb-8 leading-relaxed text-sm">Diskusikan tantangan dan kebutuhan bisnis Anda langsung dengan tim konsultan kami.</p>
                     <form action="/submit-kunjungan" method="POST" class="space-y-6 text-sm">
                        <input type="hidden" name="jenis_kunjungan" :value="selectedJenis">
                        <div><label class="block text-slate-700 mb-2">Nama Anda</p></label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Nama Perusahaan</label><input type="text" name="perusahaan" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">Email</label><input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <div><label class="block text-slate-700 mb-2">No. Handphone</label><input type="number" name="phone" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition" /></div>
                        <div><label class="block text-slate-700 mb-2">Topik/Kebutuhan Bisnis</label><textarea name="topik_konsultasi" rows="3" placeholder="Contoh: Strategi efisiensi operasional, pengembangan produk baru" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none"></textarea></div>
                        <div><label class="block text-slate-700 mb-2">Tanggal Konsultasi yang Diusulkan</label><input type="date" name="tanggal" required min="2025-08-26" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition"/></div>
                        <button type="submit" class="w-full px-6 py-3 rounded-full bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg transition">Jadwalkan Konsultasi</button>
                    </form>
                </div>
            </template>
        </div>
    </div>
</section>