<?php

namespace app\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

class Product extends ActiveRecord
{
    public $imageFile;

    /**
     * @return string
     */
    public static function tableName(): string
    {
        return 'product';
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            [['name', 'price'], 'required'],
            [['name'], 'string', 'max' => 100],
            [['description'], 'string'],
            [['price'], 'number', 'min' => 0],
            [['stock'], 'integer', 'min' => 0],
            [['image'], 'string', 'max' => 255],
            [['category'], 'string', 'max' => 50],
            [['imageFile'], 'file',
                'skipOnEmpty' => true,
                'extensions' => ['png', 'jpg', 'jpeg', 'gif', 'webp'],
                'maxSize' => 5 * 1024 * 1024,
                'tooBig' => 'Файл не должен превышать 5 МБ',
                'wrongExtension' => 'Разрешены только: {extensions}',
                'checkExtensionByMimeType' => false,
            ],
        ];
    }

    /**
     * @return string[]
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'description' => 'Описание',
            'price' => 'Цена',
            'image' => 'Изображение',
            'imageFile' => 'Выберите изображение',
            'category' => 'Категория',
            'stock' => 'Количество',
        ];
    }

    /**
     * @return string
     */
    public function getImageUrl(): string
    {
        if ($this->image && file_exists(Yii::getAlias('@webroot/uploads/products/') . $this->image)) {
            return Yii::getAlias('@web/uploads/products/') . $this->image;
        }
        return '/images/no-image.png';
    }

    /**
     * @return bool
     */
    public function upload(): bool
    {
        if ($this->imageFile) {
            try {
                if (!$this->imageFile->tempName || !file_exists($this->imageFile->tempName)) {
                    Yii::error('Временный файл не найден: ' . $this->imageFile->tempName);
                    return false;
                }

                $filename = time() . '_' . Yii::$app->security->generateRandomString(10) . '.' . $this->imageFile->extension;
                $path = Yii::getAlias('@webroot/uploads/products/') . $filename;

                $dir = dirname($path);
                if (!is_dir($dir)) {
                    mkdir($dir, 0777, true);
                }

                if ($this->imageFile->saveAs($path)) {
                    if ($this->image && file_exists(Yii::getAlias('@webroot/uploads/products/') . $this->image)) {
                        unlink(Yii::getAlias('@webroot/uploads/products/') . $this->image);
                    }
                    $this->image = $filename;
                    return true;
                } else {
                    Yii::error('Не удалось сохранить файл: ' . $path);
                    return false;
                }
            } catch (\Exception $e) {
                Yii::error('Ошибка загрузки файла: ' . $e->getMessage());
                return false;
            }
        }
        return false;
    }

    /**
     * @return ActiveQuery
     */
    public function getOrderItems(): ActiveQuery
    {
        return $this->hasMany(OrderItem::class, ['product_id' => 'id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getCartItems(): ActiveQuery
    {
        return $this->hasMany(Cart::class, ['product_id' => 'id']);
    }
}
