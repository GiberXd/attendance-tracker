<?php

namespace tests\unit\models;

use app\models\SignupForm;
use app\models\User;

class SignupFormTest extends \Codeception\Test\Unit
{
    private $originalAdminSignupCode;

    protected function _before()
    {
        $this->originalAdminSignupCode = getenv('ADMIN_SIGNUP_CODE');
    }

    protected function _after()
    {
        if ($this->originalAdminSignupCode === false) {
            putenv('ADMIN_SIGNUP_CODE');

            return;
        }

        putenv('ADMIN_SIGNUP_CODE=' . $this->originalAdminSignupCode);
    }

    public function testEmployeeIsTheDefaultSignupRole()
    {
        $form = new SignupForm();

        verify($form->role)->equals(User::ROLE_EMPLOYEE);
    }

    public function testEmployeeRegistrationDoesNotNeedAnInvitationCode()
    {
        putenv('ADMIN_SIGNUP_CODE');

        $form = new SignupForm([
            'role' => User::ROLE_EMPLOYEE,
        ]);

        verify($form->validate(['role', 'adminCode']))->true();
    }

    public function testAdministratorRegistrationIsDisabledWithoutACode()
    {
        putenv('ADMIN_SIGNUP_CODE');

        $form = new SignupForm([
            'role' => User::ROLE_ADMIN,
        ]);

        verify($form->validate(['role', 'adminCode']))->false();
        verify($form->errors)->arrayHasKey('adminCode');
    }

    public function testAdministratorRegistrationRejectsAnIncorrectCode()
    {
        putenv('ADMIN_SIGNUP_CODE=correct-invitation-code');

        $form = new SignupForm([
            'role' => User::ROLE_ADMIN,
            'adminCode' => 'incorrect-invitation-code',
        ]);

        verify($form->validate(['role', 'adminCode']))->false();
        verify($form->errors)->arrayHasKey('adminCode');
    }

    public function testAdministratorRegistrationAcceptsTheConfiguredCode()
    {
        putenv('ADMIN_SIGNUP_CODE=correct-invitation-code');

        $form = new SignupForm([
            'role' => User::ROLE_ADMIN,
            'adminCode' => 'correct-invitation-code',
        ]);

        verify($form->validate(['role', 'adminCode']))->true();
    }

    public function testUnknownRolesAreRejected()
    {
        $form = new SignupForm([
            'role' => 'superadmin',
        ]);

        verify($form->validate(['role']))->false();
        verify($form->errors)->arrayHasKey('role');
    }
}
