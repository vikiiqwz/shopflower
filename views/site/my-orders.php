<?php

use yii\helpers\Html;

$this->title = 'Мои заказы';
?>

<div class="my-orders" style="margin-top: 30px;">
    <h1>Мои заказы</h1>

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

    <?php if (empty($orders)): ?>
        <div class="alert alert-info">
            <p>У вас пока нет заказов</p>
            <?= Html::a('Начать покупки', ['site/index'], ['class' => 'btn btn-primary']) ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                <tr>
                    <th>№ заказа</th>
                    <th>Дата</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong>#<?= $order->id ?></strong></td>
                        <td><?= date('d.m.Y H:i', strtotime($order->created_at)) ?></td>
                        <td><strong><?= number_format($order->total_price, 2) ?> ₽</strong></td>
                        <td>
                            <?php
                            $statusClass = 'secondary';
                            if ($order->status == 'new') $statusClass = 'warning';
                            elseif ($order->status == 'processing') $statusClass = 'info';
                            elseif ($order->status == 'completed') $statusClass = 'success';
                            elseif ($order->status == 'cancelled') $statusClass = 'danger';
                            ?>
                            <span class="badge badge-<?= $statusClass ?>">
                                    <?php
                                    $statuses = [
                                        'new' => 'Новый',
                                        'processing' => 'В обработке',
                                        'completed' => 'Выполнен',
                                        'cancelled' => 'Отменен'
                                    ];
                                    echo $statuses[$order->status] ?? $order->status;
                                    ?>
                                </span>
                        </td>
                        <td>
                            <?= Html::a('Подробнее', ['site/order-view', 'id' => $order->id], ['class' => 'btn btn-info btn-sm']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
