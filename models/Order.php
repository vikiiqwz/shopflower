<?php

namespace app\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Order extends ActiveRecord
{
    const STATUS_NEW = 'new';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * @return string
     */
    public static function tableName(): string
    {
        return 'order';
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            [['user_id', 'total_price'], 'required'],
            [['user_id'], 'integer'],
            [['total_price'], 'number'],
            [['status'], 'string', 'max' => 20],
            [['delivery_address', 'comment'], 'string'],
            [['phone'], 'string', 'max' => 20],
            [['status'], 'default', 'value' => self::STATUS_NEW],
        ];
    }

    /**
     * @return string[]
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'Номер заказа',
            'user_id' => 'Пользователь',
            'total_price' => 'Сумма',
            'status' => 'Статус',
            'delivery_address' => 'Адрес доставки',
            'phone' => 'Телефон',
            'comment' => 'Комментарий',
            'created_at' => 'Дата создания',
        ];
    }

    /**
     * @return ActiveQuery
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getOrderItems(): ActiveQuery
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

    /**
     * @return string[]
     */
    public static function getStatusList(): array
    {
        return [
            self::STATUS_NEW => 'Новый',
            self::STATUS_PROCESSING => 'В обработке',
            self::STATUS_COMPLETED => 'Выполнен',
            self::STATUS_CANCELLED => 'Отменен',
        ];
    }

    public function getStatusLabel()
    {
        $list = self::getStatusList();
        return isset($list[$this->status]) ? $list[$this->status] : $this->status;
    }
}
