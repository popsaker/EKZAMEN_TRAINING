<?php

use yii\helpers\Html;

$this->title = 'EcoRide — аренда электровелосипедов';
?>

<!-- ГЛАВНЫЙ ЭКРАН -->
<section class="hero-section">

    <div class="container">
        <div class="row align-items-center">

            <!-- Текст -->
            <div class="col-lg-6 hero-content">

                <div class="hero-label">
                    <span></span>
                    ЭКОПРИКЛЮЧЕНИЯ НА ДВУХ КОЛЁСАХ
                </div>

                <h1>
                    Открой природу.
                    <span>Почувствуй свободу.</span>
                </h1>

                <p class="hero-description">
                    Арендуй электровелосипед и отправляйся
                    исследовать живописные лесные тропы,
                    парки и природные маршруты.
                </p>

                <div class="hero-buttons">

                    <?= Html::a('Выбрать велосипед', '#bikes', [
                        'class' => 'btn btn-eco btn-lg'
                    ]) ?>

                    <?= Html::a('Наши маршруты', '#routes', [
                        'class' => 'btn btn-outline-eco btn-lg'
                    ]) ?>

                </div>

                <div class="hero-info">

                    <div class="hero-info-item">
                        <strong>100%</strong>
                        <span>Экоотдых</span>
                    </div>

                    <div class="hero-info-item">
                        <strong>20+</strong>
                        <span>Маршрутов</span>
                    </div>

                    <div class="hero-info-item">
                        <strong>24/7</strong>
                        <span>Бронирование</span>
                    </div>

                </div>

            </div>

            <!-- Изображение -->
            <div class="col-lg-6 hero-image-wrapper">

                <div class="hero-image">
                    <img
                        src="<?= Yii::getAlias('@web') ?>/images/hero-bike.jpg"
                        alt="Электровелосипед на лесной тропе"
                        class="img-fluid"
                    >
                </div>

                <div class="hero-image-badge">
                    <div>
                        <strong>Ближе к природе</strong>
                        <small>Дальше от городской суеты</small>
                    </div>
                </div>

            </div>

        </div>
    </div>

</section>


<section class="advantages-section" id="advantages">

    <div class="container">

        <div class="section-heading text-center">

            <span class="section-label">ПОЧЕМУ ECORIDE</span>

            <h2>Путешествия с заботой о природе</h2>

            <p>
                Всё необходимое для комфортных прогулок
                и новых впечатлений.
            </p>

        </div>

        <div class="row">

            <div class="col-md-4 mb-4">

                <div class="advantage-card">


                    <h3>Экологично</h3>

                    <p>
                        Наслаждайся природой и путешествуй
                        с минимальным воздействием на окружающую среду.
                    </p>

                </div>

            </div>

            <div class="col-md-4 mb-4">

                <div class="advantage-card">

                    <h3>Комфортно</h3>

                    <p>
                        Электропривод помогает преодолевать
                        подъёмы и наслаждаться длинными маршрутами.
                    </p>

                </div>

            </div>

            <div class="col-md-4 mb-4">

                <div class="advantage-card">

                    <h3>Интересно</h3>

                    <p>
                        Открывай живописные места, лесные тропы
                        и красивые природные маршруты.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="bikes-section" id="bikes">

    <div class="container">

        <div class="section-heading text-center">

            <span class="section-label">НАШ ТРАНСПОРТ</span>

            <h2>Выбери свой электровелосипед</h2>

            <p>
                Подходящая модель для любой прогулки.
            </p>

        </div>

        <div class="row">

            <!-- КАРТОЧКА 1: EcoRide City -->
            <div class="col-md-4 mb-4">
                <?= Html::a(
                    '<div class="bike-card">' .
                        Html::img(Yii::getAlias('@web') . '/images/bike-city.jpg', ['alt' => 'Городской электровелосипед', 'class' => 'img-fluid']) .
                        '<div class="bike-card-body">' .
                            '<h3>EcoRide City</h3>' .
                            '<p>Для спокойных прогулок по паркам и городским дорожкам.</p>' .
                            '<div class="bike-price">от 500 ₽ <span>/ час</span></div>' .
                        '</div>' .
                    '</div>',
                    ['/rental/create', 'bike_id' => 2], // <--- ID велосипеда EcoRide City (проверьте в базе!)
                    [
                        'class' => 'text-decoration-none d-block', 
                        'style' => 'color: inherit;'
                    ]
                ) ?>
            </div>

            <!-- КАРТОЧКА 2: EcoRide Trek -->
            <div class="col-md-4 mb-4">
                <?= Html::a(
                    '<div class="bike-card">' .
                        Html::img(Yii::getAlias('@web') . '/images/bike-trek.jpg', ['alt' => 'Туристический электровелосипед', 'class' => 'img-fluid']) .
                        '<div class="bike-card-body">' .
                            '<h3>EcoRide Trek</h3>' .
                            '<p>Для лесных дорог, длинных прогулок и путешествий.</p>' .
                            '<div class="bike-price">от 700 ₽ <span>/ час</span></div>' .
                        '</div>' .
                    '</div>',
                    ['/rental/create', 'bike_id' => 1], // <--- ID велосипеда EcoRide Trek (проверьте в базе!)
                    [
                        'class' => 'text-decoration-none d-block', 
                        'style' => 'color: inherit;'
                    ]
                ) ?>
            </div>

            <!-- КАРТОЧКА 3: EcoRide Adventure -->
            <div class="col-md-4 mb-4">
                <?= Html::a(
                    '<div class="bike-card">' .
                        Html::img(Yii::getAlias('@web') . '/images/bike-adventure.jpg', ['alt' => 'Электровелосипед для бездорожья', 'class' => 'img-fluid']) .
                        '<div class="bike-card-body">' .
                            '<h3>EcoRide Adventure</h3>' .
                            '<p>Для любителей приключений и сложных природных маршрутов.</p>' .
                            '<div class="bike-price">от 900 ₽ <span>/ час</span></div>' .
                        '</div>' .
                    '</div>',
                    ['/rental/create', 'bike_id' => 3], // <--- ID велосипеда EcoRide Adventure (проверьте в базе!)
                    [
                        'class' => 'text-decoration-none d-block', 
                        'style' => 'color: inherit;'
                    ]
                ) ?>
            </div>

        </div>

    </div>

</section>


<section class="routes-section" id="routes">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 mb-4 mb-lg-0">

                <img
                    src="<?= Yii::getAlias('@web') ?>/images/forest-route.jpg"
                    alt="Живописная лесная велосипедная тропа"
                    class="img-fluid routes-image"
                >

            </div>

            <div class="col-lg-6 routes-content">

                <span class="section-label">ТВОЁ ПРИКЛЮЧЕНИЕ НАЧИНАЕТСЯ ЗДЕСЬ</span>

                <h2>Покоряй новые маршруты</h2>

                <p>
                    Отправляйся навстречу свежему воздуху,
                    красивым пейзажам и незабываемым впечатлениям.
                    Выбирай маршрут под своё настроение
                    и наслаждайся каждой минутой прогулки.
                </p>

                <?= Html::a('Подробнее о маршрутах', ['/site/contact'], [
                    'class' => 'btn btn-eco'
                ]) ?>

            </div>

        </div>

    </div>

</section>