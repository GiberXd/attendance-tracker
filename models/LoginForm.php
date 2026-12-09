<?php

namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $email;
    public $password;
    public $rememberMe = true;

    private $_user = false;

    public function rules()
    {
        return [
            [['email', 'password'], 'required'],
            ['email', 'email'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'email' => 'Email',
            'password' => 'Пароль',
            'rememberMe' => 'Запомнить меня',
        ];
    }

    public function validatePassword($attribute)
    {
        if (
            !$this->hasErrors()
            && !$this->getUser()?->validatePassword($this->password)
        ) {
            $this->addError($attribute, 'Неверный email или пароль.');
        }
    }

    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByEmail($this->email);
        }

        return $this->_user;
    }

    public function login()
    {
        if (!$this->validate()) {
            return false;
        }

        $duration = $this->rememberMe ? 30 * 24 * 60 * 60 : 0;

        return Yii::$app->user->login($this->getUser(), $duration);
    }
}
