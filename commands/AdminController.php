<?php

namespace app\commands;

use app\models\User;
use yii\console\Controller;
use yii\console\ExitCode;

class AdminController extends Controller
{
    public function actionCreate($name, $email)
    {
        $password = $this->prompt(
            'Пароль (не менее 8 символов):',
            ['required' => true]
        );

        if (strlen($password) < 8) {
            $this->stderr("Пароль должен быть не короче 8 символов.\n");

            return ExitCode::DATAERR;
        }

        $user = User::findByEmail($email) ?? new User();
        $user->name = $name;
        $user->email = $email;
        $user->role = User::ROLE_ADMIN;
        $user->setPassword($password);

        if (!$user->save()) {
            $this->stderr(implode("\n", $user->getFirstErrors()) . "\n");

            return ExitCode::DATAERR;
        }

        $this->stdout(sprintf("Администратор %s создан.\n", $email));

        return ExitCode::OK;
    }
}
