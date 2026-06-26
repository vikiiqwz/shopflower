<?php

use yii\helpers\Html;

$this->title = 'Заказ #' . $order->id;
?>

<div class="order-view" style="margin-top: 30px;">
    <h1>Заказ #<?= $order->id ?></h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Информация о заказе</h4>
                </div>
                <div class="card-body">
                    <p><strong>Дата:</strong> <?= date('d.m.Y H:i', strtotime($order->created_at)) ?></p>
                    <p><strong>Статус:</strong>
                        <?php
                        $statusClass = 'secondary';
                        if ($order->status == 'new') $statusClass = 'warning';
                        elseif ($order->status == 'processing') $statusClass = 'info';
                        elseif ($order->status == 'completed') $statusClass = 'success';
                        elseif ($order->status == 'cancelled') $statusClass = 'danger';

                        $statuses = [
                            'new' => 'Новый',
                            'processing' => 'В обработке',
                            'completed' => 'Выполнен',
                            'cancelled' => 'Отменен'
                        ];
                        ?>
                        <span class="badge badge-<?= $statusClass ?>" style="font-size: 16px; color: #0a53be">
                            <?= isset($statuses[$order->status]) ? $statuses[$order->status] : $order->status ?>
                        </span>
                    </p>
                    <p><strong>Сумма:</strong> <h4><?= number_format($order->total_price, 2) ?> ₽</h4></p>
                    <?php if ($order->delivery_address): ?>
                        <p><strong>Адрес доставки:</strong> <?= Html::encode($order->delivery_address) ?></p>
                    <?php endif; ?>
                    <?php if ($order->phone): ?>
                        <p><strong>Телефон:</strong> <?= Html::encode($order->phone) ?></p>
                    <?php endif; ?>
                    <?php if ($order->comment): ?>
                        <p><strong>Комментарий:</strong> <?= Html::encode($order->comment) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Товары в заказе</h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Кол-во</th>
                            <th>Цена</th>
                            <th>Сумма</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= Html::encode($item->product->name) ?></td>
                                <td><?= $item->quantity ?></td>
                                <td><?= number_format($item->price, 2) ?> ₽</td>
                                <td><?= number_format($item->quantity * $item->price, 2) ?> ₽</td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Итого:</th>
                            <th><?= number_format($order->total_price, 2) ?> ₽</th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <?= Html::a('← Назад к заказам', ['site/my-orders'], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::a('На главную', ['site/index'], ['class' => 'btn btn-outline-primary']) ?>
    </div>
</div>
