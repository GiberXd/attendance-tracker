<?php

namespace tests\unit\models;

use app\models\User;

class UserTest extends \Codeception\Test\Unit
{
    public function testPasswordIsHashedAndValidated()
    {
        $user = new User();
        $user->setPassword('correct-password');

        verify($user->password_hash)->notEquals('correct-password');
        verify($user->validatePassword('correct-password'))->true();
        verify($user->validatePassword('wrong-password'))->false();
    }

    public function testAuthKeyValidation()
    {
        $user = new User();
        $user->auth_key = 'test-auth-key';

        verify($user->validateAuthKey('test-auth-key'))->true();
        verify($user->validateAuthKey('wrong-auth-key'))->false();
    }
}
