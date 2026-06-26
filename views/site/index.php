<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'FlowerShop - Цветочные композиции';
?>

<div class="site-index">
    <div class="jumbotron text-center p-4 mb-4" style="margin-top: 20px;">
        <h1>FlowerShop</h1>
        <p class="lead">Свежие цветочные композиции для любого случая</p>
    </div>

    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="/uploads/carousel/360_F_561279675_U1NUWeM1m5Pv15LbZwrxdZlYBoKWeN3D.jpg" class="d-block w-100 h-50" alt="...">
            </div>
        </div>
    </div>

    <h2 id="catalog" class="text-center mb-4" style="margin-top: 60px;">Каталог</h2>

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

    <div class="row" style="margin-top: 60px;">
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= Html::encode($product->name) ?></h5>
                        <p class="card-text text-muted"><?= Html::encode($product->category) ?></p>
                        <p class="card-text"><?= Html::encode(substr($product->description, 0, 80)) ?>...</p>
                        <h4 class="text-primary"><?= number_format($product->price, 2) ?> ₽</h4>
                        <p><small>В наличии: <?= $product->stock ?></small></p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <?= Html::a('Подробнее', ['site/product', 'id' => $product->id], ['class' => 'btn btn-outline-primary']) ?>
                        <?= Html::a('В корзину', ['site/add-to-cart', 'id' => $product->id], ['class' => 'btn btn-outline-success']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?= LinkPager::widget([
        'pagination' => $pagination,
        'options' => ['class' => 'pagination justify-content-center'],
    ]) ?>
</div>
