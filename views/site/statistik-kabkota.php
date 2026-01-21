<?php
use yii\helpers\Json;
use yii\helpers\Url;

$this->title = 'Statistik Bantuan Kabupaten/Kota';

// Blok ini akan dikirim ke layout utama untuk mengisi bagian kiri header
$this->beginBlock('headerContent');
?>
    <a href="<?= Url::to(['site/index']) ?>" class="flex items-center text-gray-600 hover:text-gray-900">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kabupaten/Kota
    </a>
<?php
$this->endBlock();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" 
    x-data='{ 
        activeTab: 4, 
        search: "", 
        allData: <?= Json::encode($tabsData) ?>,
        loading: true
     }'
     x-init="setTimeout(() => { loading = false }, 800)">

    <div class="mb-6">
        <div class="bg-gray-100 rounded-lg p-1.5 overflow-x-auto [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
            <nav class="flex space-x-2" aria-label="Tabs">
                <?php foreach (array_keys($tabsData) as $tabId): ?>
                    <button 
                        @click="activeTab = <?= $tabId ?>" 
                        :class="activeTab === <?= $tabId ?> ? 'bg-white text-green-600 shadow-sm' : 'text-gray-500 hover:bg-gray-200'" 
                        class="flex-shrink-0 whitespace-nowrap rounded-md py-2 px-4 font-medium text-sm transition-colors duration-200">
                        Bantuan Tahap <?= $tabId ?>
                    </button>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-between md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-lora">Statistik Kabupaten/Kota</h1>
            <p class="text-gray-600">Pilih salah satu Kabupaten/Kota di bawah ini untuk info lebih detail.</p>
        </div>
        <div class="relative w-full md:max-w-xs">
            <input x-model.debounce.300ms="search" type="text" placeholder="Cari Kabupaten/Kota..." class="w-full py-2 pl-4 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <template x-if="loading">
            <template x-for="i in 8">
                <div class="bg-white border border-gray-200 rounded-lg p-4 h-32 animate-pulse">
                    <div class="bg-gray-200 h-6 w-3/4 rounded mb-4"></div>
                    <div class="space-y-2">
                        <div class="bg-gray-200 h-4 w-full rounded"></div>
                        <div class="bg-gray-200 h-4 w-5/6 rounded"></div>
                    </div>
                </div>
            </template>
        </template>

        <template x-if="!loading">
            <template x-for="city in allData[activeTab].cities.filter(c => c.name.toLowerCase().includes(search.toLowerCase()))" :key="city.name">
                <a href="#" class="block bg-white border border-gray-200 rounded-lg p-4 flex flex-col justify-between cursor-pointer
                            hover:border-green-500 hover:shadow-lg transition-all duration-200 group">
                    <h3 class="font-bold text-gray-800 group-hover:text-green-600" x-text="city.name"></h3>
                    <div class="mt-4 text-sm text-gray-500">
                        <div class="flex justify-between">
                            <span>Penerima Manfaat</span>
                            <span class="font-semibold text-gray-700" x-text="city.penerima"></span>
                        </div>
                        <div class="flex justify-between mt-1">
                            <span>Tersalurkan</span>
                            <span class="font-semibold text-gray-700" x-text="city.tersalurkan"></span>
                        </div>
                    </div>
                </a>
            </template>
        </template>
    </div>
</div>