<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class AttendanceSearch extends Model
{
    public $date;
    public $type;
    public $status;
    public $employee;

    public function rules()
    {
        return [
            [['date', 'type', 'status', 'employee'], 'safe'],
        ];
    }

    public function search($params, $admin = false)
    {
        $query = AttendanceRecord::find()
            ->with('user')
            ->orderBy([
                'date' => SORT_DESC,
                'id' => SORT_DESC,
            ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        if ($this->date) {
            $query->andWhere(['date' => $this->date]);
        }

        if ($this->type) {
            $query->andWhere(['type' => $this->type]);
        }

        if ($this->status) {
            $query->andWhere(['status' => $this->status]);
        }

        if ($admin && $this->employee) {
            $query->joinWith('user')->andWhere([
                'or',
                ['like', 'users.name', $this->employee],
                ['like', 'users.email', $this->employee],
            ]);
        }

        return $dataProvider;
    }
}
