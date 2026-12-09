<?php

namespace app\controllers;

use app\models\AttendanceRecord;
use app\models\AttendanceSearch;
use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class AdminController extends Controller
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
                'actions' => [
                    'approve' => ['POST'],
                    'reject' => ['POST'],
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (Yii::$app->user->identity->role !== User::ROLE_ADMIN) {
            throw new \yii\web\ForbiddenHttpException(
                'Доступ только для администратора.'
            );
        }

        return true;
    }

    public function actionDashboard()
    {
        return $this->render('dashboard', [
            'employees' => User::find()
                ->where(['role' => User::ROLE_EMPLOYEE])
                ->count(),
            'pending' => AttendanceRecord::find()
                ->where(['status' => AttendanceRecord::PENDING])
                ->count(),
            'approved' => AttendanceRecord::find()
                ->where(['status' => AttendanceRecord::APPROVED])
                ->count(),
            'rejected' => AttendanceRecord::find()
                ->where(['status' => AttendanceRecord::REJECTED])
                ->count(),
            'records' => AttendanceRecord::find()
                ->with('user')
                ->orderBy(['created_at' => SORT_DESC])
                ->limit(8)
                ->all(),
        ]);
    }

    public function actionRecords()
    {
        $search = new AttendanceSearch();
        $provider = $search->search(Yii::$app->request->queryParams, true);

        return $this->render('records', [
            'search' => $search,
            'provider' => $provider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findRecord($id),
        ]);
    }

    public function actionApprove($id)
    {
        $record = $this->findRecord($id);

        if ($record->status === AttendanceRecord::PENDING) {
            $record->status = AttendanceRecord::APPROVED;
            $record->admin_comment = null;
            $record->save(false);
        }

        return $this->redirect(
            Yii::$app->request->referrer ?: ['records']
        );
    }

    public function actionReject($id)
    {
        $record = $this->findRecord($id);

        if ($record->load(Yii::$app->request->post())) {
            $record->status = AttendanceRecord::REJECTED;
            $record->save(false);
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    public function actionUpdate($id)
    {
        $record = $this->findRecord($id);

        if (
            $record->load(Yii::$app->request->post())
            && $record->save()
        ) {
            Yii::$app->session->setFlash('success', 'Запись сохранена.');

            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('form', ['model' => $record]);
    }

    public function actionDelete($id)
    {
        $this->findRecord($id)->delete();
        Yii::$app->session->setFlash('success', 'Запись удалена.');

        return $this->redirect(['records']);
    }

    private function findRecord($id)
    {
        $record = AttendanceRecord::find()
            ->with('user')
            ->where(['id' => $id])
            ->one();

        if ($record === null) {
            throw new NotFoundHttpException('Запись не найдена.');
        }

        return $record;
    }
}
