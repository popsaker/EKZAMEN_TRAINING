<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Html;
use yii\bootstrap4\Breadcrumbs;

AppAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <?php $this->registerCsrfMetaTags() ?>

    <title><?= Html::encode($this->title) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">

    <?php $this->head() ?>
</head>

<body>

<?php $this->beginBody() ?>

<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">

            <a class="navbar-brand eco-logo" href="<?= Yii::$app->homeUrl ?>">
                Eco<span>Ride</span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-toggle="collapse"
                    data-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Открыть меню">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav mx-auto">
                 <li class="nav-item">
             <?= Html::a('Главная', ['/site/index'], ['class' => 'nav-link']) ?>
            </li>
                 <li class="nav-item">
                 <?= Html::a('Велосипеды', ['/bike/index'], ['class' => 'nav-link']) ?>
            </li>
            <li class="nav-item">
                 <?= Html::a('Аренды', ['/rental/index'], ['class' => 'nav-link']) ?>
            </li>
            <li class="nav-item">
                 <?= Html::a('Пользователи', ['/user/index'], ['class' => 'nav-link']) ?>
            </li>
            <li class="nav-item">
                 <?= Html::a('Контакты', ['/site/contact'], ['class' => 'nav-link']) ?>
            </li>
            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()): ?>
                        <li class="nav-item">
                            <?= Html::a('Админ-панель', ['/admin/index'], ['class' => 'nav-link text-warning font-weight-bold']) ?>
                        </li>
                    <?php endif; ?>
            </ul>

                <div class="navbar-actions">

                    <?php if (Yii::$app->user->isGuest): ?>

                        <?= Html::a('Войти', ['/site/login'], [
                            'class' => 'login-link'
                        ]) ?>

                    <?php else: ?>

                        <?= Html::beginForm(['/site/logout'], 'post', [
                            'class' => 'd-inline'
                        ]) ?>

                        <?= Html::submitButton(
                            'Выйти',
                            ['class' => 'login-link border-0 bg-transparent']
                        ) ?>

                        <?= Html::endForm() ?>

                    <?php endif; ?>

                    <?= Html::a('Забронировать', ['/site/contact'], [
                        'class' => 'btn btn-eco'
                    ]) ?>

                </div>

            </div>
        </div>
    </nav>
</header>


<main>

    <?php if (!empty($this->params['breadcrumbs'])): ?>
        <div class="container mt-3">
            <?= Breadcrumbs::widget([
                'links' => $this->params['breadcrumbs'],
            ]) ?>
        </div>
    <?php endif; ?>

    <div class="container">
        <?= Alert::widget() ?>
    </div>

    <?= $content ?>

    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $messages): ?>
    <?php foreach ($messages as $message): ?>
        <div class="alert alert-<?= $type === 'error' ? 'danger' : 'success' ?>">
            <?= Html::encode($message) ?>
        </div>
    <?php endforeach; ?>
<?php endforeach; ?>

</main>


<footer class="site-footer">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-4 mb-3 mb-md-0">
                <a class="eco-logo footer-logo" href="<?= Yii::$app->homeUrl ?>">
                    Eco<span>Ride</span>
                </a>
                <p class="footer-description">
                    Открой природу. Почувствуй свободу.
                </p>
            </div>

            <div class="col-md-4 text-md-center mb-3 mb-md-0">
                <?= Html::a('Главная', ['/site/index']) ?>
                <?= Html::a('О нас', ['/site/about']) ?>
                <?= Html::a('Контакты', ['/site/contact']) ?>
            </div>

            <div class="col-md-4 text-md-right">
                <p class="mb-1">© EcoRide <?= date('Y') ?></p>
                <small>Путешествуй экологично!</small>
            </div>

        </div>

    </div>
</footer>


<?php $this->endBody() ?>

</body>
</html>
<?php $this->endPage() ?>