<?php

namespace app\controllers;

use Yii;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use app\models\Product;
use app\models\Order;
use app\models\User;

class AdminController extends Controller
{
    /**
     * @return array[]
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->role === 'admin';
                        }
                    ],
                ],
            ],
        ];
    }

    /**
     * @return string
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    /**
     * @return string
     */
    public function actionProducts(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Product::find(),
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        return $this->render('products', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @return string|Response
     * @throws Exception
     */
    public function actionProductCreate(): Response|string
    {
        $model = new Product();

        if ($model->load(Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if ($model->imageFile && $model->imageFile->error == UPLOAD_ERR_OK) {
                if ($model->save()) {
                    if ($model->upload()) {
                        $model->save(false);
                        Yii::$app->session->setFlash('success', 'Товар создан с изображением');
                    } else {
                        Yii::$app->session->setFlash('warning', 'Товар создан, но изображение не загружено');
                    }
                    return $this->redirect(['admin/products']);
                }
            } else {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Товар создан без изображения');
                    return $this->redirect(['admin/products']);
                }
            }
        }

        return $this->render('product-form', [
            'model' => $model,
            'action' => 'create',
        ]);
    }

    /**
     * @param $id
     * @return Response|string
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function actionProductUpdate($id): Response|string
    {
        $model = Product::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Товар не найден');
        }

        $oldImage = $model->image;

        if ($model->load(Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if ($model->imageFile && $model->imageFile->error == UPLOAD_ERR_OK) {
                if ($model->save()) {
                    if ($model->upload()) {
                        $model->save(false);
                        Yii::$app->session->setFlash('success', 'Товар обновлен с новым изображением');
                    } else {
                        $model->image = $oldImage;
                        $model->save(false);
                        Yii::$app->session->setFlash('warning', 'Товар обновлен, но изображение не загружено');
                    }
                    return $this->redirect(['admin/products']);
                }
            } else {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Товар обновлен');
                    return $this->redirect(['admin/products']);
                }
            }
        }

        return $this->render('product-form', [
            'model' => $model,
            'action' => 'update',
        ]);
    }

    /**
     * @param $id
     * @return Response
     * @throws \Throwable
     * @throws StaleObjectException
     */
    public function actionProductDelete($id): Response
    {
        $model = Product::findOne($id);
        if ($model) {
            if ($model->image && file_exists(Yii::getAlias('@webroot/uploads/products/') . $model->image)) {
                unlink(Yii::getAlias('@webroot/uploads/products/') . $model->image);
            }
            $model->delete();
            Yii::$app->session->setFlash('success', 'Товар удален');
        }

        return $this->redirect(['admin/products']);
    }

    /**
     * @return string
     */
    public function actionOrders(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Order::find()->with('user'),
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
            ],
        ]);

        return $this->render('orders', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @param $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionOrderView($id): string
    {
        $order = Order::findOne($id);
        if (!$order) {
            throw new NotFoundHttpException('Заказ не найден');
        }

        $items = $order->getOrderItems()->with('product')->all();

        return $this->render('order-view', [
            'order' => $order,
            'items' => $items,
        ]);
    }

    /**
     * @param $id
     * @return Response|string
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function actionOrderUpdate($id): Response|string
    {
        $model = Order::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Заказ не найден');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Статус заказа #' . $model->id . ' обновлен');
            return $this->redirect(['admin/orders']);
        }

        return $this->render('order-update', [
            'model' => $model,
        ]);
    }
}
