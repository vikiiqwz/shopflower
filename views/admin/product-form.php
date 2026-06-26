<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $action == 'create' ? 'Добавить товар' : 'Редактировать товар';
?>

<div class="product-form" style="margin-top: 40px;">
    <h1><?= $this->title ?></h1>

    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success">
            <?= Yii::$app->session->getFlash('success') ?>
        </div>
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger">
            <?= Yii::$app->session->getFlash('error') ?>
        </div>
    <?php endif; ?>

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
        'enableClientValidation' => true,
    ]); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'category')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'price')->textInput(['type' => 'number', 'step' => '0.01']) ?>

    <?= $form->field($model, 'stock')->textInput(['type' => 'number']) ?>

    <div class="form-group">
        <?= $form->field($model, 'imageFile')->fileInput([
            'accept' => 'image/*',
            'class' => 'form-control-file'
        ])->hint('Поддерживаемые форматы: PNG, JPG, JPEG, GIF, WEBP. Максимальный размер: 5 МБ') ?>

        <?php if ($model->image && !$model->isNewRecord): ?>
            <div class="mt-2">
                <label>Текущее изображение:</label>
                <div>
                    <img src="<?= $model->getImageUrl() ?>" alt="<?= Html::encode($model->name) ?>" style="max-height: 150px; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
                </div>
                <small class="text-muted">Загрузите новое изображение, чтобы заменить текущее</small>
            </div>
        <?php endif; ?>
    </div>

    <div class="form-group" style="margin-bottom: 30px;">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Отмена', ['admin/products'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$this->registerJs(<<<JS
    $('#product-imagefile').on('change', function() {
        var file = this.files[0];
        if (file) {
            if (file.size > 5 * 1024 * 1024) {
                alert('Файл слишком большой! Максимальный размер: 5 МБ');
                this.value = '';
                $('#image-preview').remove();
                return;
            }
            
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = $('#image-preview');
                if (preview.length === 0) {
                    preview = $('<div id="image-preview" style="margin-top: 10px;"></div>');
                    $(this).closest('.form-group').append(preview);
                }
                preview.html('<img src="' + e.target.result + '" style="max-height: 200px; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">');
            };
            reader.readAsDataURL(file);
        }
    });
JS
); ?>
