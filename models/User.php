<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public const ROLE_EMPLOYEE = 'employee';
    public const ROLE_ADMIN = 'admin';

    public static function tableName()
    {
        return '{{%users}}';
    }

    public function rules()
    {
        return [
            [['name', 'email', 'role', 'password_hash'], 'required'],
            ['name', 'string', 'max' => 120],
            ['email', 'email'],
            ['email', 'string', 'max' => 190],
            ['email', 'unique'],
            [
                'role',
                'in',
                'range' => [self::ROLE_EMPLOYEE, self::ROLE_ADMIN],
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Имя',
            'email' => 'Email',
            'role' => 'Роль',
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByEmail($email)
    {
        return static::find()
            ->where(['email' => $email])
            ->one();
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return (string) $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return hash_equals(
            (string) $this->auth_key,
            (string) $authKey
        );
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword(
            $password,
            $this->password_hash
        );
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash(
            $password
        );
    }

    public function beforeSave($insert)
    {
        if ($insert) {
            if (!$this->auth_key) {
                $this->auth_key = Yii::$app->security->generateRandomString();
            }

            $this->created_at = time();
        }

        return parent::beforeSave($insert);
    }
}
