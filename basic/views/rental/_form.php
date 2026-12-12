<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Rental */
/* @var $form yii\widgets\ActiveForm */
/* @var $bikes array */
/* @var $statuses array */
/* @var $users array */
?>

<div class="rental-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->dropDownList(
        $users,
        ['prompt' => 'Выберите пользователя']
    )->label('Пользователь (Email)') ?>

    <?= $form->field($model, 'bike_id')->dropDownList(
        $bikes,
        ['prompt' => 'Выберите велосипед']
    )->label('Электровелосипед') ?>

    <?= $form->field($model, 'status_id')->dropDownList(
        $statuses,
        ['prompt' => 'Выберите статус']
    )->label('Статус аренды') ?>

    <?= $form->field($model, 'start_time')->input('datetime-local')->label('Начало аренды') ?>

    <?= $form->field($model, 'end_time')->input('datetime-local')->label('Окончание аренды') ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>