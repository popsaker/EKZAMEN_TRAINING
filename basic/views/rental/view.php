<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Rental */

$this->title = 'Аренда №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Аренды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="rental-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить эту заявку?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'label' => 'Пользователь',
                'value' => function($model) { return $model->user ? $model->user->email : '—'; }
            ],
            [
                'attribute' => 'bike_id',
                'label' => 'Электровелосипед',
                'value' => function($model) { return $model->bike ? $model->bike->name : '—'; }
            ],
            'start_time:datetime',
            'end_time:datetime',
            [
                'attribute' => 'status_id',
                'label' => 'Статус аренды',
                'value' => function($model) { return $model->status ? $model->status->status : '—'; }
            ],
        ],
    ]) ?>

</div>