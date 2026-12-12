<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'Административная панель';
?>

<div class="admin-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>Выберите раздел для управления:</p>

    <div class="row">

        <div class="col-md-4 mb-3">
            <?= Html::a('Заявки на аренду', ['/rental/index'], ['class' => 'btn btn-primary btn-lg w-100']) ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= Html::a('Пользователи', ['/user/index'], ['class' => 'btn btn-primary btn-lg w-100']) ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= Html::a('Электровелосипеды', ['/bike/index'], ['class' => 'btn btn-primary btn-lg w-100']) ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= Html::a('Типы велосипедов', ['/bike-type/index'], ['class' => 'btn btn-outline-secondary w-100']) ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= Html::a('Статусы велосипедов', ['/bike-status/index'], ['class' => 'btn btn-outline-secondary w-100']) ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= Html::a('Статусы аренды', ['/rental-status/index'], ['class' => 'btn btn-outline-secondary w-100']) ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= Html::a('Роли', ['/role/index'], ['class' => 'btn btn-outline-secondary w-100']) ?>
        </div>

    </div>

</div>