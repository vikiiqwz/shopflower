<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Просмотр заказа #' . $order->id;
?>

<style>
    .badge-lg {
        font-size: 16px;
        padding: 8px 16px;
    }
    .card {
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: none;
    }
    .card-header {
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
    }
    .table th {
        background: #f8f9fa;
    }
</style>

<div class="order-view" style="margin-top: 30px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Заказ #<?= $order->id ?></h1>
        <div>
            <?= Html::a('Назад к заказам', ['admin/orders'], ['class' => 'btn btn-outline-secondary']) ?>
            <?= Html::a('Редактировать статус', ['admin/order-update', 'id' => $order->id], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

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

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Информация о заказе</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%;">Номер заказа</th>
                            <td><strong>#<?= $order->id ?></strong></td>
                        </tr>
                        <tr>
                            <th>Дата создания</th>
                            <td><?= date('d.m.Y H:i:s', strtotime($order->created_at)) ?></td>
                        </tr>
                        <tr>
                            <th>Статус</th>
                            <td>
                                <?php
                                $statusClass = 'secondary';
                                $statusLabel = $order->getStatusLabel();

                                if ($order->status == 'new') {
                                    $statusClass = 'danger';
                                } elseif ($order->status == 'processing') {
                                    $statusClass = 'warning';
                                } elseif ($order->status == 'completed') {
                                    $statusClass = 'success';
                                } elseif ($order->status == 'cancelled') {
                                    $statusClass = 'secondary';
                                }
                                ?>
                                <span class="badge badge-<?= $statusClass ?> badge-lg p-2" style="font-size: 16px; color: #0a53be">
                                    <?= $statusLabel ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Сумма заказа</th>
                            <td><h4 class="text-primary"><?= number_format($order->total_price, 2) ?> ₽</h4></td>
                        </tr>
                        <tr>
                            <th>Покупатель</th>
                            <td>
                                <?php if ($order->user): ?>
                                    <strong><?= Html::encode($order->user->username) ?></strong><br>
                                    <small class="text-muted">Email: <?= Html::encode($order->user->email) ?></small>
                                <?php else: ?>
                                    <span class="text-muted">Пользователь удален</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php if ($order->delivery_address): ?>
                            <tr>
                                <th>Адрес доставки</th>
                                <td><?= nl2br(Html::encode($order->delivery_address)) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if ($order->phone): ?>
                            <tr>
                                <th>Телефон</th>
                                <td><?= Html::encode($order->phone) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if ($order->comment): ?>
                            <tr>
                                <th>Комментарий</th>
                                <td><?= nl2br(Html::encode($order->comment)) ?></td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Товары в заказе</h4>
                </div>
                <div class="card-body">
                    <?php if (empty($items)): ?>
                        <div class="alert alert-warning">
                            В заказе нет товаров
                        </div>
                    <?php else: ?>
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Товар</th>
                                <th class="text-center">Кол-во</th>
                                <th class="text-right">Цена</th>
                                <th class="text-right">Сумма</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <?= Html::encode($item->product->name) ?>
                                        <?php if ($item->product->image): ?>
                                            <br>
                                            <img src="<?= $item->product->getImageUrl() ?>" alt="" style="max-height: 40px; margin-top: 5px;">
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= $item->quantity ?></td>
                                    <td class="text-right"><?= number_format($item->price, 2) ?> ₽</td>
                                    <td class="text-right"><strong><?= number_format($item->quantity * $item->price, 2) ?> ₽</strong></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Итого:</th>
                                <th class="text-right text-primary" style="font-size: 18px;">
                                    <?= number_format($order->total_price, 2) ?> ₽
                                </th>
                            </tr>
                            </tfoot>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
