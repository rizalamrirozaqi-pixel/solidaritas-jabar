<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
$this->title = 'Cari Informasi Penerima Bantuan';
?>

<div class="py-12 md:py-20">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-8 font-[Lora,serif]">
            <?= Html::encode($this->title) ?>
        </h1>

        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['site/search'],
            'options' => ['class' => 'mb-6']
        ]); ?>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            
            <div class="relative w-full sm:w-auto flex-grow">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-gray-400/80"></i>
                </div>
                <?= Html::textInput('nik', Yii::$app->request->get('nik'), [
                    'class' => 'border border-gray-300 rounded-lg py-2 pl-10 w-full focus:outline-none focus:ring-2 focus:ring-green-500',
                    'placeholder' => 'Masukkan NIK Kepala Keluarga'
                ]) ?>
            </div>
            
            <button type="submit" class="w-full sm:w-auto bg-green-500 text-white font-bold px-8 py-2 rounded-lg hover:bg-green-600 transition duration-300">
                Cari
            </button>
            
            <button type="button" class="w-full sm:w-auto border border-green-500 text-green-600 font-bold px-6 py-2 rounded-lg hover:bg-green-500 hover:text-white transition duration-300">
                Filter Lengkap
            </button>
            
        </div>
        <?php ActiveForm::end(); ?>

        <div class="mt-16 text-center flex items-center justify-center flex-col">
            <?php if (empty(Yii::$app->request->get('nik'))): ?>
                <?= Html::img('@web/assets/img/search.png', ['class' => 'max-w-sm']) ?>
                <h2 class="text-2xl font-semibold text-gray-800 mb-2 mt-4">Cari Penerima Bantuan</h2>
                <p class="text-gray-500 max-w-md mx-auto">
                    Untuk mengecek siapa saja yang telah menerima bantuan, Anda dapat memulai dengan memasukkan NIK dari Kepala Keluarga yang ingin dicari.
                </p>
            <?php else: ?>
                <div class="p-4 bg-gray-100 rounded w-full">
                    <p class="text-left">Hasil pencarian untuk NIK: <strong><?= Html::encode(Yii::$app->request->get('nik')) ?></strong> akan muncul di sini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>