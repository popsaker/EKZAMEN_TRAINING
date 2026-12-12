<?php

namespace app\controllers;

use app\models\Rental;
use app\models\RentalSearch;
use app\models\Bike;
use app\models\RentalStatus;
use app\models\User;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException; // Для ошибки 403
use yii\filters\VerbFilter;
use yii\filters\AccessControl;     // Для ограничения доступа
use yii\helpers\ArrayHelper;
use Yii;

class RentalController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Только авторизованные пользователи
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new RentalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Запрещаем смотреть чужую заявку обычному пользователю
        if (!Yii::$app->user->identity->isAdmin() && $model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Вы не можете просматривать чужую заявку.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Rental();

        // Читаем bike_id из URL (если пользователь кликнул на карточку)
        $bikeId = Yii::$app->request->get('bike_id');
        if ($bikeId) {
            $model->bike_id = $bikeId; 
        }

        // Автоподстановка ID пользователя, если он не админ
        if (!Yii::$app->user->identity->isAdmin()) {
            $model->user_id = Yii::$app->user->id;
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Заявка на аренду успешно создана.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'bikes' => ArrayHelper::map(Bike::find()->all(), 'id', 'name'),
            'statuses' => ArrayHelper::map(RentalStatus::find()->all(), 'id', 'status'),
            'users' => ArrayHelper::map(User::find()->all(), 'id', 'email'),
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        // Запрет на редактирование чужой заявки
        if (!Yii::$app->user->identity->isAdmin() && $model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Вы не можете редактировать чужую заявку.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'bikes' => ArrayHelper::map(Bike::find()->all(), 'id', 'name'),
            'statuses' => ArrayHelper::map(RentalStatus::find()->all(), 'id', 'status'),
            'users' => ArrayHelper::map(User::find()->all(), 'id', 'email'),
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // Запрет на удаление чужой заявки
        if (!Yii::$app->user->identity->isAdmin() && $model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Вы не можете удалять чужую заявку.');
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Rental::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}