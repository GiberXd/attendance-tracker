<?php

namespace app\models;

use yii\base\Model;

class SignupForm extends Model
{
    public $name;
    public $email;
    public $password;
    public $password_repeat;
    public $role = User::ROLE_EMPLOYEE;
    public $adminCode;

    public function rules()
    {
        return [
            [
                ['name', 'email', 'password', 'password_repeat', 'role'],
                'required',
            ],
            ['name', 'string', 'max' => 120],
            ['email', 'email'],
            [
                'email',
                'unique',
                'targetClass' => User::class,
                'targetAttribute' => 'email',
            ],
            [
                'role',
                'in',
                'range' => [User::ROLE_EMPLOYEE, User::ROLE_ADMIN],
            ],
            ['password', 'string', 'min' => 8],
            [
                'password_repeat',
                'compare',
                'compareAttribute' => 'password',
                'message' => 'Пароли не совпадают.',
            ],
            ['adminCode', 'string', 'max' => 255],
            [
                'adminCode',
                'validateAdminCode',
                'skipOnEmpty' => false,
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Имя',
            'email' => 'Email',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
            'role' => 'Роль',
            'adminCode' => 'Код приглашения администратора',
        ];
    }

    public function validateAdminCode($attribute)
    {
        if ($this->role !== User::ROLE_ADMIN) {
            return;
        }

        $configuredCode = getenv('ADMIN_SIGNUP_CODE');
        $providedCode = (string) $this->$attribute;

        if (
            !is_string($configuredCode)
            || $configuredCode === ''
            || $providedCode === ''
            || !hash_equals($configuredCode, $providedCode)
        ) {
            $this->addError(
                $attribute,
                'Введите действующий код приглашения администратора.'
            );
        }
    }

    public function create()
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User([
            'name' => $this->name,
            'email' => mb_strtolower($this->email),
            'role' => $this->role,
        ]);
        $user->setPassword($this->password);

        return $user->save() ? $user : null;
    }
}
