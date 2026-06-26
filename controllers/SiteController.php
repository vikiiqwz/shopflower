<?php

namespace app\controllers;

use Yii;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\Controller;
use app\models\Product;
use app\models\Order;
use app\models\OrderItem;
use app\models\Cart;
use app\models\LoginForm;
use app\models\RegistrationForm;
use yii\data\Pagination;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SiteController extends Controller
{
    /**
     * @return array[]
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * @return string
     */
    public function actionIndex(): string
    {
        $query = Product::find();
        $pagination = new Pagination([
            'defaultPageSize' => 6,
            'totalCount' => $query->count(),
        ]);

        $products = $query->orderBy('id DESC')
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return $this->render('index', [
            'products' => $products,
            'pagination' => $pagination,
        ]);
    }

    /**
     * @param $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionProduct($id): string
    {
        $product = Product::findOne($id);
        if (!$product) {
            throw new NotFoundHttpException('Товар не найден');
        }

        return $this->render('product', [
            'product' => $product,
        ]);
    }

    /**
     * @param $id
     * @return Response
     * @throws Exception
     */
    public function actionAddToCart($id): Response
    {
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Пожалуйста, авторизуйтесь для добавления в корзину');
            return $this->redirect(['site/login']);
        }

        $product = Product::findOne($id);
        if (!$product) {
            Yii::$app->session->setFlash('error', 'Товар не найден');
            return $this->redirect(['site/index']);
        }

        $cart = Cart::find()
            ->where(['user_id' => Yii::$app->user->id, 'product_id' => $id])
            ->one();

        if ($cart) {
            $cart->quantity += 1;
        } else {
            $cart = new Cart();
            $cart->user_id = Yii::$app->user->id;
            $cart->product_id = $id;
            $cart->quantity = 1;
        }

        if ($cart->save()) {
            Yii::$app->session->setFlash('success', 'Товар добавлен в корзину');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка добавления в корзину');
        }

        return $this->redirect(['site/product', 'id' => $id]);
    }

    /**
     * @return Response|string
     */
    public function actionCart(): Response|string
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $items = Cart::find()
            ->with('product')
            ->where(['user_id' => Yii::$app->user->id])
            ->all();

        $totalPrice = Cart::getTotalPrice(Yii::$app->user->id);

        return $this->render('cart', [
            'items' => $items,
            'totalPrice' => $totalPrice,
        ]);
    }

    /**
     * @param $id
     * @return Response
     * @throws \Throwable
     * @throws StaleObjectException
     */
    public function actionRemoveFromCart($id): Response
    {
        $cart = Cart::findOne($id);
        if ($cart && $cart->user_id == Yii::$app->user->id) {
            $cart->delete();
            Yii::$app->session->setFlash('success', 'Товар удален из корзины');
        }

        return $this->redirect(['site/cart']);
    }

    /**
     * @return Response|string
     * @throws Exception
     */
    public function actionCheckout(): Response|string
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $cartItems = Cart::find()
            ->with('product')
            ->where(['user_id' => Yii::$app->user->id])
            ->all();

        if (empty($cartItems)) {
            Yii::$app->session->setFlash('error', 'Корзина пуста');
            return $this->redirect(['site/index']);
        }

        $order = new Order();
        $order->user_id = Yii::$app->user->id;
        $order->total_price = Cart::getTotalPrice(Yii::$app->user->id);
        $order->status = Order::STATUS_NEW;

        if ($order->load(Yii::$app->request->post()) && $order->save()) {
            foreach ($cartItems as $item) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item->product_id;
                $orderItem->quantity = $item->quantity;
                $orderItem->price = $item->product->price;
                $orderItem->save();
            }

            Cart::deleteAll(['user_id' => Yii::$app->user->id]);

            Yii::$app->session->setFlash('success', 'Заказ успешно оформлен! Номер заказа: ' . $order->id);
            return $this->redirect(['site/my-orders']);
        }

        return $this->render('checkout', [
            'order' => $order,
            'cartItems' => $cartItems,
            'totalPrice' => $order->total_price,
        ]);
    }

    /**
     * @return Response|string
     */
    public function actionMyOrders(): Response|string
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $orders = Order::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy('created_at DESC')
            ->all();

        return $this->render('my-orders', [
            'orders' => $orders,
        ]);
    }

    /**
     * @param $id
     * @return string|Response
     */
    public function actionOrderView($id): Response|string
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $order = Order::find()
            ->where(['id' => $id, 'user_id' => Yii::$app->user->id])
            ->one();

        if (!$order) {
            Yii::$app->session->setFlash('error', 'Заказ не найден');
            return $this->redirect(['site/my-orders']);
        }

        $items = $order->getOrderItems()->with('product')->all();

        return $this->render('order-view', [
            'order' => $order,
            'items' => $items,
        ]);
    }

    /**
     * @return Response|string
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * @return string|Response
     */
    public function actionRegister(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new RegistrationForm();

        if ($model->load(Yii::$app->request->post()) && $model->register()) {
            Yii::$app->session->setFlash('success', 'Регистрация успешна! Теперь вы можете войти.');
            return $this->redirect(['site/login']);
        }

        return $this->render('register', [
            'model' => $model,
        ]);
    }

    /**
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
}