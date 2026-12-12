<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * RentalSearch represents the model behind the search form of `app\models\Rental`.
 */
class RentalSearch extends Rental
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'bike_id', 'status_id'], 'integer'],
            [['start_time', 'end_time'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Rental::find();

        // Важно: добавляем жадную загрузку связей
        $query->with(['user', 'bike', 'status']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // --- ФИЛЬТРАЦИЯ ПО РОЛЯМ ---
        $currentUser = Yii::$app->user->identity;
        
        // Если пользователь авторизован и он НЕ админ — показываем только его заявки
        if ($currentUser && !$currentUser->isAdmin()) {
            $query->andWhere(['user_id' => $currentUser->id]);
        }

        // Стандартные фильтры
        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'bike_id' => $this->bike_id,
            'status_id' => $this->status_id,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
        ]);

        return $dataProvider;
    }
}