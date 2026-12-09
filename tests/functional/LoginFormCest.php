<?php

use app\models\User;

class LoginFormCest
{
    private $email;

    public function _before(\FunctionalTester $I)
    {
        $this->email = 'login-' . bin2hex(random_bytes(6)) . '@example.test';

        $user = new User([
            'name' => 'Тестовый сотрудник',
            'email' => $this->email,
            'role' => User::ROLE_EMPLOYEE,
        ]);
        $user->setPassword('test-password-2026');

        if (!$user->save()) {
            throw new RuntimeException('Не удалось создать тестового пользователя.');
        }

        $I->amOnRoute('site/login');
    }

    public function _after()
    {
        User::deleteAll(['email' => $this->email]);
    }

    public function openLoginPage(\FunctionalTester $I)
    {
        $I->see('Вход в систему', 'h1');
        $I->seeElement('#login-form');
        $I->seeElement('input[name="LoginForm[email]"]');
        $I->seeElement('input[name="LoginForm[password]"]');
    }

    public function loginWithEmptyCredentials(\FunctionalTester $I)
    {
        $I->submitForm('#login-form', []);

        $I->see('Необходимо заполнить «Email».');
        $I->see('Необходимо заполнить «Пароль».');
    }

    public function loginWithWrongCredentials(\FunctionalTester $I)
    {
        $I->submitForm('#login-form', [
            'LoginForm[email]' => $this->email,
            'LoginForm[password]' => 'wrong-password',
        ]);

        $I->see('Неверный email или пароль.');
    }

    public function loginSuccessfully(\FunctionalTester $I)
    {
        $I->submitForm('#login-form', [
            'LoginForm[email]' => $this->email,
            'LoginForm[password]' => 'test-password-2026',
        ]);

        $I->see('Мои опоздания и отсутствия', 'h1');
        $I->see('Выйти');
    }
}
