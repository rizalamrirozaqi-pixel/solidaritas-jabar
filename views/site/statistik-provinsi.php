<?php
$this->title = 'Statistik Bantuan Provinsi';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ activeTab: 4 }">
    
    <div class="mb-6">
        <h1 class="text-3xl font-bold font-lora mb-2">
            Statistik Bantuan Tahap <span x-text="activeTab"></span> di Provinsi Jawa Barat
        </h1>
        <p class="text-gray-600">Data yang disajikan berikut memuat informasi jenis dan status alokasi bantuan sosial yang dilengkapi jumlah total penerima manfaat di masing-masing wilayah.</p>
    </div>

    <div class="mb-6">
        <div class="bg-gray-100 rounded-lg p-1.5 overflow-x-auto [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
            <nav class="flex space-x-2" aria-label="Tabs">
                <?php foreach ($tabsData as $tab): ?>
                    <button 
                        @click="activeTab = <?= $tab['id'] ?>" 
                        :class="activeTab === <?= $tab['id'] ?> ? 'bg-white text-green-600 shadow-sm' : 'text-gray-500 hover:bg-gray-200'" 
                        class="flex-shrink-0 whitespace-nowrap rounded-md py-2 px-4 font-medium text-sm transition-colors duration-200">
                        Bantuan Tahap <?= $tab['id'] ?>
                    </button>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>

    <div>
        <?php foreach ($tabsData as $tab): ?>
            <div x-show="activeTab === <?= $tab['id'] ?>" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                
                <div class="<?= $tab['bannerColor'] ?> text-white p-4 rounded-lg mb-8">
                    <p><?= $tab['bannerText'] ?></p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <?php foreach ($tab['cards'] as $card): ?>
                        <div class="bg-white border border-gray-200 rounded-lg p-4 h-32 flex flex-col justify-between">
                            <div class="bg-gray-200 h-5 rounded w-3/4 animate-pulse"></div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>DTKS</span>
                                <span>Non-DTKS</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-12 text-sm text-gray-500">
        <h3 class="font-bold mb-2">Keterangan:</h3>
        <p><span class="font-bold">PKH:</span> Program Keluarga Harapan</p>
        <p><span class="font-bold">KPM:</span> Keluarga Penerima Manfaat</p>
        <p><span class="font-bold">DTKS:</span> Data Terpadu Kesejahteraan Sosial</p>
    </div>
</main>