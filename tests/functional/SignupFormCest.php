<?php

use app\models\User;

class SignupFormCest
{
    private $email;
    private $previousInviteCode;

    public function _before(\FunctionalTester $I)
    {
        $this->email = 'signup-' . bin2hex(random_bytes(6)) . '@example.test';
        $this->previousInviteCode = getenv('ADMIN_SIGNUP_CODE');
        putenv('ADMIN_SIGNUP_CODE=');

        $I->amOnRoute('site/signup');
    }

    public function _after()
    {
        User::deleteAll(['email' => $this->email]);

        if ($this->previousInviteCode === false) {
            putenv('ADMIN_SIGNUP_CODE');
        } else {
            putenv('ADMIN_SIGNUP_CODE=' . $this->previousInviteCode);
        }
    }

    public function pageOffersRolesAndInvitationField(\FunctionalTester $I)
    {
        $I->see('Регистрация', 'h1');
        $I->seeElement('#signup-form');
        $I->seeElement('#signup-role');
        $I->see('Код приглашения администратора');
    }

    public function employeeCanRegisterWithoutInvitationCode(\FunctionalTester $I)
    {
        $I->submitForm('#signup-form', [
            'SignupForm[name]' => 'Тестовый сотрудник',
            'SignupForm[email]' => $this->email,
            'SignupForm[password]' => 'test-password-2026',
            'SignupForm[password_repeat]' => 'test-password-2026',
            'SignupForm[role]' => User::ROLE_EMPLOYEE,
        ]);

        $I->see('Мои опоздания и отсутствия', 'h1');
        $I->see('Выйти');
        $I->assertSame(
            User::ROLE_EMPLOYEE,
            User::findByEmail($this->email)->role
        );
    }

    public function administratorCannotRegisterWithoutInvitationCode(\FunctionalTester $I)
    {
        $I->submitForm('#signup-form', [
            'SignupForm[name]' => 'Тестовый администратор',
            'SignupForm[email]' => $this->email,
            'SignupForm[password]' => 'test-password-2026',
            'SignupForm[password_repeat]' => 'test-password-2026',
            'SignupForm[role]' => User::ROLE_ADMIN,
        ]);

        $I->see('Введите действующий код приглашения администратора.');
        $I->assertNull(User::findByEmail($this->email));
    }
}
