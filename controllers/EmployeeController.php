<?php

namespace app\controllers;

use app\models\AttendanceRecord;
use app\models\AttendanceSearch;
use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class EmployeeController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (!in_array(
            Yii::$app->user->identity->role,
            [User::ROLE_EMPLOYEE, User::ROLE_ADMIN],
            true
        )) {
            throw new \yii\web\ForbiddenHttpException(
                'Доступ только для сотрудников.'
            );
        }

        return true;
    }

    public function actionDashboard()
    {
        $search = new AttendanceSearch();
        $search->load(Yii::$app->request->queryParams);

        $query = AttendanceRecord::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['date' => SORT_DESC]);

        if ($search->date) {
            $query->andWhere(['date' => $search->date]);
        }
        if ($search->type) {
            $query->andWhere(['type' => $search->type]);
        }
        if ($search->status) {
            $query->andWhere(['status' => $search->status]);
        }

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('dashboard', [
            'provider' => $provider,
            'search' => $search,
        ]);
    }

    public function actionCreate()
    {
        $record = new AttendanceRecord([
            'date' => date('Y-m-d'),
            'status' => AttendanceRecord::PENDING,
        ]);

        if ($record->load(Yii::$app->request->post())) {
            $record->user_id = Yii::$app->user->id;
            $record->status = AttendanceRecord::PENDING;

            if ($record->save()) {
                Yii::$app->session->setFlash(
                    'success',
                    'Заявка отправлена на подтверждение.'
                );

                return $this->redirect(['dashboard']);
            }
        }

        return $this->render('form', ['model' => $record]);
    }

    public function actionUpdate($id)
    {
        $record = $this->findOwnedRecord($id);

        if ($record->status !== AttendanceRecord::PENDING) {
            throw new \yii\web\ForbiddenHttpException(
                'Можно менять только ожидающие заявки.'
            );
        }

        if ($record->load(Yii::$app->request->post())) {
            $record->user_id = Yii::$app->user->id;
            $record->status = AttendanceRecord::PENDING;
            $record->admin_comment = null;

            if ($record->save()) {
                Yii::$app->session->setFlash('success', 'Запись обновлена.');

                return $this->redirect(['dashboard']);
            }
        }

        return $this->render('form', ['model' => $record]);
    }

    public function actionDelete($id)
    {
        $record = $this->findOwnedRecord($id);

        if ($record->status !== AttendanceRecord::PENDING) {
            throw new \yii\web\ForbiddenHttpException(
                'Можно удалить только ожидающие заявки.'
            );
        }

        $record->delete();
        Yii::$app->session->setFlash('success', 'Запись удалена.');

        return $this->redirect(['dashboard']);
    }

    private function findOwnedRecord($id)
    {
        $record = AttendanceRecord::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id,
        ]);

        if ($record === null) {
            throw new NotFoundHttpException('Запись не найдена.');
        }

        return $record;
    }
}
