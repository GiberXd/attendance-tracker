<?php

namespace app\controllers;

use app\models\LoginForm;
use app\models\SignupForm;
use app\models\User;
use Yii;
use yii\captcha\CaptchaAction;
use yii\web\Controller;

class SiteController extends Controller
{
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['login']);
        }

        $route = Yii::$app->user->identity->role === User::ROLE_ADMIN
            ? ['/admin/dashboard']
            : ['/employee/dashboard'];

        return $this->redirect($route);
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->actionIndex();
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->actionIndex();
        }

        return $this->render('login', ['model' => $model]);
    }

    public function actionSignup()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->actionIndex();
        }

        $model = new SignupForm();

        if (
            $model->load(Yii::$app->request->post())
            && ($user = $model->create())
        ) {
            Yii::$app->user->login($user);
            Yii::$app->session->setFlash(
                'success',
                'Аккаунт создан. Добро пожаловать!'
            );

            $route = $user->role === User::ROLE_ADMIN
                ? ['/admin/dashboard']
                : ['/employee/dashboard'];

            return $this->redirect($route);
        }

        return $this->render('signup', ['model' => $model]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->redirect(['login']);
    }

    public function actions()
    {
        return [
            'error' => ['class' => 'yii\web\ErrorAction'],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => defined('YII_ENV') && YII_ENV === 'test'
                    ? 'testme'
                    : null,
            ],
        ];
    }
}
