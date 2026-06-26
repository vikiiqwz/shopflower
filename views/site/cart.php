<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Корзина';
?>

<div class="cart" style="margin-top: 30px;">
    <h1>Корзина</h1>

    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success">
            <?= Yii::$app->session->getFlash('success') ?>
        </div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="alert alert-info">
            <p>Корзина пуста</p>
            <?= Html::a('Перейти к покупкам', ['site/index'], ['class' => 'btn btn-primary']) ?>
        </div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
            <tr>
                <th>Товар</th>
                <th>Цена</th>
                <th>Количество</th>
                <th>Сумма</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= Html::encode($item->product->name) ?></td>
                    <td><?= number_format($item->product->price, 2) ?> ₽</td>
                    <td><?= $item->quantity ?></td>
                    <td><?= number_format($item->quantity * $item->product->price, 2) ?> ₽</td>
                    <td>
                        <?= Html::a('Удалить', ['site/remove-from-cart', 'id' => $item->id], [
                            'class' => 'btn btn-danger btn-sm',
                            'data-confirm' => 'Удалить товар из корзины?',
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr>
                <th colspan="3" class="text-right">Итого:</th>
                <th><?= number_format($totalPrice, 2) ?> ₽</th>
                <th></th>
            </tr>
            </tfoot>
        </table>

        <div class="cart-actions">
            <?= Html::a('Продолжить покупки', ['site/index'], ['class' => 'btn btn-outline-primary']) ?>
            <?= Html::a('Оформить заказ', ['site/checkout'], ['class' => 'btn btn-success btn-lg']) ?>
        </div>
    <?php endif; ?>
</div>
