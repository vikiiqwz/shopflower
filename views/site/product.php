<?php

use yii\helpers\Html;

$this->title = $product->name;
?>

<div class="product-view" style="margin-top: 60px;">
    <div class="row">
        <div class="col-md-6">
            <div class="product-image text-center">
                <img src="<?= $product->getImageUrl() ?>" alt="<?= Html::encode($product->name) ?>" class="img-fluid" style="max-height: 400px;">
            </div>
        </div>
        <div class="col-md-6">
            <h1><?= Html::encode($product->name) ?></h1>
            <p class="text-muted">Категория: <?= Html::encode($product->category) ?></p>
            <h3 class="text-primary"><?= number_format($product->price, 2) ?> ₽</h3>
            <p><strong>В наличии:</strong> <?= $product->stock ?> шт.</p>
            <hr>
            <h4>Описание</h4>
            <p><?= nl2br(Html::encode($product->description)) ?></p>
            <hr>
            <?php if ($product->stock > 0): ?>
                <?= Html::a('Добавить в корзину', ['site/add-to-cart', 'id' => $product->id], ['class' => 'btn btn-success btn-lg']) ?>
            <?php else: ?>
                <button class="btn btn-secondary btn-lg" disabled>Нет в наличии</button>
            <?php endif; ?>
            <?= Html::a('Назад к каталогу', ['site/index'], ['class' => 'btn btn-outline-secondary btn-lg']) ?>
        </div>
    </div>
</div>
