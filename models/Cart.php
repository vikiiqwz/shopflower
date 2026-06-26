<?php

namespace app\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Cart extends ActiveRecord
{
    /**
     * @return string
     */
    public static function tableName(): string
    {
        return 'cart';
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            [['user_id', 'product_id'], 'required'],
            [['user_id', 'product_id', 'quantity'], 'integer'],
            [['quantity'], 'default', 'value' => 1],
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
    public function getProduct(): ActiveQuery
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    /**
     * @param $userId
     * @return bool|int|mixed|string
     */
    public static function getTotalItems($userId)
    {
        return static::find()
            ->where(['user_id' => $userId])
            ->sum('quantity') ?? 0;
    }

    /**
     * @param $userId
     * @return float|int
     */
    public static function getTotalPrice($userId): float|int
    {
        $items = static::find()
            ->with('product')
            ->where(['user_id' => $userId])
            ->all();

        $total = 0;
        foreach ($items as $item) {
            $total += $item->quantity * $item->product->price;
        }
        return $total;
    }
}
