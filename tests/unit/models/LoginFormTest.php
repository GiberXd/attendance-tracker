<?php

namespace tests\unit\models;

use app\models\LoginForm;

class LoginFormTest extends \Codeception\Test\Unit
{
    public function testEmailAndPasswordAreRequired()
    {
        $form = new LoginForm();

        verify($form->validate())->false();
        verify($form->errors)->arrayHasKey('email');
        verify($form->errors)->arrayHasKey('password');
    }

    public function testInvalidEmailIsRejectedWithoutDatabaseLookup()
    {
        $form = new LoginForm([
            'email' => 'not-an-email',
            'password' => 'some-password',
        ]);

        verify($form->validate())->false();
        verify($form->errors)->arrayHasKey('email');
    }

    public function testRememberMeMustBeBoolean()
    {
        $form = new LoginForm([
            'rememberMe' => 'sometimes',
        ]);

        verify($form->validate(['rememberMe']))->false();
        verify($form->errors)->arrayHasKey('rememberMe');
    }
}
