<?php
/** @var array $item */
?>
<section class="relative bg-black text-white min-h-[600px] flex items-center">
    <div class="max-w-7xl mx-auto px-8 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex flex-col justify-center">
            <p class="uppercase text-green-400 font-semibold mb-2"><?= $item['category'] ?? 'Category'; ?></p>
            <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4">
                <?= $item['title'] ?? 'No Title'; ?>
            </h1>
            <p class="text-gray-300 mb-6"><?= $item['description'] ?? 'No description available.'; ?></p>
            <a href="#"
               class="inline-block bg-green-500 text-black font-semibold px-6 py-3 rounded hover:bg-green-400 transition">
                Read More
            </a>
        </div>
        <div class="flex justify-center md:justify-end">
            <img src="<?= $item['image'] ?? '' ?>" alt="<?= $item['title'] ?? '' ?>"
                 class="rounded-lg shadow-lg max-h-[500px] object-cover"/>
        </div>
    </div>
</section>
