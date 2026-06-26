<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Изменение статуса заказа #' . $model->id;
?>

<div class="order-update" style="margin-top: 30px;">
    <h1>Изменение статуса заказа #<?= $model->id ?></h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->field($model, 'status')->dropDownList(
                        $model->getStatusList(),
                        ['prompt' => 'Выберите статус', 'class' => 'form-control']
                    ) ?>

                    <div class="form-group" style="padding: 20px 0px;">
                        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                        <?= Html::a('Отмена', ['admin/orders'], ['class' => 'btn btn-outline-secondary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Текущая информация</h4>
                </div>
                <div class="card-body">
                    <p><strong>Номер заказа:</strong> #<?= $model->id ?></p>
                    <p><strong>Текущий статус:</strong> <?= $model->getStatusLabel() ?></p>
                    <p><strong>Сумма:</strong> <?= number_format($model->total_price, 2) ?> ₽</p>
                    <p><strong>Дата:</strong> <?= date('d.m.Y H:i', strtotime($model->created_at)) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
