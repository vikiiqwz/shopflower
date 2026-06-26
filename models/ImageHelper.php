<?php

namespace app\models;

use Yii;
use yii\imagine\Image;
use Imagine\Image\Box;

class ImageHelper
{
    /**
     * @param $sourcePath
     * @param $destinationPath
     * @param $width
     * @param $height
     * @return bool
     */
    public static function createThumbnail($sourcePath, $destinationPath, $width = 200, $height = 200): bool
    {
        if (!file_exists($sourcePath)) {
            return false;
        }

        try {
            Image::thumbnail($sourcePath, $width, $height)
                ->save($destinationPath, ['quality' => 80]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * @param $filename
     * @return true
     */
    public static function deleteImage($filename): true
    {
        $basePath = Yii::getAlias('@webroot/uploads/products/');

        if (file_exists($basePath . $filename)) {
            unlink($basePath . $filename);
        }

        if (file_exists($basePath . 'thumb_' . $filename)) {
            unlink($basePath . 'thumb_' . $filename);
        }

        return true;
    }
}
