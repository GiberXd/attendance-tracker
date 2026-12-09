<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class AttendanceRecord extends ActiveRecord
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';

    public const TYPES = [
        'late' => 'Опоздание',
        'absence' => 'Прогул',
        'vacation' => 'Отпуск',
        'unpaid' => 'Отсутствие за свой счет',
    ];

    public const STATUSES = [
        self::PENDING => 'Ожидает подтверждения',
        self::APPROVED => 'Подтверждено',
        self::REJECTED => 'Отклонено',
    ];

    public static function tableName()
    {
        return '{{%attendance_records}}';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => time(),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['user_id', 'date', 'type', 'reason', 'status'], 'required'],
            ['user_id', 'integer'],
            ['date', 'date', 'format' => 'php:Y-m-d'],
            ['type', 'in', 'range' => array_keys(self::TYPES)],
            ['status', 'in', 'range' => array_keys(self::STATUSES)],
            ['reason', 'string', 'max' => 2000],
            ['admin_comment', 'string', 'max' => 2000],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getTypeLabel()
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getStatusLabel()
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
