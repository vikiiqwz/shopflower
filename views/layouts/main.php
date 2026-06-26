<?php

use yii\helpers\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

$cartCount = !Yii::$app->user->isGuest ? \app\models\Cart::getTotalItems(Yii::$app->user->id) : 0;
?>

<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
        <style>
            body {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
                margin: 0;
            }

            .wrap {
                flex: 1;
            }

            .footer {
                background: #2d3436;
                color: white;
                padding: 15px 0;
                text-align: center;
            }
        </style>
    </head>
    <body>
    <?php $this->beginBody() ?>

    <div class="wrap">
        <?php
        NavBar::begin([
            'brandLabel' => 'FlowerShop',
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-lg navbar-dark bg-dark'],
        ]);

        $menuItems = [
            ['label' => 'Главная', 'url' => ['/site/index']],
        ];

        if (Yii::$app->user->isGuest) {
            $menuItems[] = ['label' => 'Вход', 'url' => ['/site/login']];
            $menuItems[] = ['label' => 'Регистрация', 'url' => ['/site/register']];
        } else {
            $menuItems[] = ['label' => 'Мои заказы', 'url' => ['/site/my-orders']];
            $menuItems[] = [
                'label' => 'Корзина (' . $cartCount . ')',
                'url' => ['/site/cart']
            ];
            if (Yii::$app->user->identity->role === 'admin') {
                $menuItems[] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
            }
            $menuItems[] = ['label' => 'Выход (' . Yii::$app->user->identity->username . ')', 'url' => ['/site/logout']];
        }

        echo Nav::widget([
            'options' => ['class' => 'navbar-nav ml-auto'],
            'items' => $menuItems,
        ]);
        NavBar::end();
        ?>

        <div class="container">
            <?php
            $flashes = Yii::$app->session->getAllFlashes();
            foreach ($flashes as $key => $message):
                $alertClass = 'info';
                if ($key === 'error') $alertClass = 'danger';
                elseif ($key === 'success') $alertClass = 'success';
                elseif ($key === 'warning') $alertClass = 'warning';
                ?>
                <div class="alert alert-<?= $alertClass ?> alert-dismissible fade show" role="alert">
                    <?= $message ?>
                </div>
            <?php endforeach; ?>

            <?= $content ?>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p class="pull-left" style="text-align: center; padding: 20px;">&copy; FlowerShop <?= date('Y') ?></p>
        </div>
    </footer>

    <?php $this->registerJs(<<<JS
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
JS
    ); ?>

    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>