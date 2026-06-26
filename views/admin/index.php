<?php

use yii\helpers\Html;

$this->title = 'Админ-панель';
?>

<div class="admin-index" style="margin-top: 30px;">
    <h1>Админ-панель FlowerShop</h1>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h3>Товары</h3>
                    <p>Управление каталогом</p>
                    <?= Html::a('Перейти', ['admin/products'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h3>Заказы</h3>
                    <p>Управление заказами</p>
                    <?= Html::a('Перейти', ['admin/orders'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>
</div>
