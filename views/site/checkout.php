<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Оформление заказа';
?>

<div class="checkout" style="margin-top: 30px;">
    <h1>Оформление заказа</h1>

    <div class="row">
        <div class="col-md-7">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($order, 'delivery_address')->textarea(['rows' => 3]) ?>
            <?= $form->field($order, 'phone')->textInput(['maxlength' => true]) ?>
            <?= $form->field($order, 'comment')->textarea(['rows' => 3]) ?>

            <div class="form-group">
                <?= Html::submitButton('Подтвердить заказ', ['class' => 'btn btn-success btn-lg']) ?>
                <?= Html::a('Назад к корзине', ['site/cart'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h4>Ваш заказ</h4>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <?php foreach ($cartItems as $item): ?>
                            <li>
                                <?= Html::encode($item->product->name) ?>
                                × <?= $item->quantity ?>
                                = <?= number_format($item->quantity * $item->product->price, 2) ?> ₽
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <hr>
                    <h4>Итого: <?= number_format($totalPrice, 2) ?> ₽</h4>
                </div>
            </div>
        </div>
    </div>
</div>
