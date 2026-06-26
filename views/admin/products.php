<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Управление товарами';
?>

<div class="admin-products" style="margin-top: 30px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Товары</h1>
        <?= Html::a('Добавить товар', ['admin/product-create'], ['class' => 'btn btn-success']) ?>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            [
                'attribute' => 'image',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::img($model->getImageUrl(), [
                        'style' => 'max-height: 60px; max-width: 60px; object-fit: cover; border-radius: 4px;',
                        'alt' => $model->name
                    ]);
                },
            ],
            'name',
            'category',
            'price:currency',
            'stock',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update} {delete}',
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('Редактировать', ['admin/product-update', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm']);
                    },
                    'delete' => function ($url, $model) {
                        return Html::a('Удалить', ['admin/product-delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger btn-sm',
                            'data-confirm' => 'Вы уверены?',
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>
</div>
