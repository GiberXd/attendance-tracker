<?php

use yii\db\Migration;

class m261123_000001_create_attendance_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(120)->notNull(),
            'email' => $this->string(190)->notNull()->unique(),
            'password_hash' => $this->string()->notNull(),
            'role' => $this->string(20)->notNull()->defaultValue('employee'),
            'auth_key' => $this->string(64)->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%attendance_records}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'date' => $this->date()->notNull(),
            'type' => $this->string(20)->notNull(),
            'reason' => $this->text()->notNull(),
            'status' => $this->string(20)->notNull()->defaultValue('pending'),
            'admin_comment' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            'idx-attendance-user-date',
            '{{%attendance_records}}',
            ['user_id', 'date']
        );
        $this->createIndex(
            'idx-attendance-status',
            '{{%attendance_records}}',
            'status'
        );
        $this->addForeignKey(
            'fk-attendance-user',
            '{{%attendance_records}}',
            'user_id',
            '{{%users}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-attendance-user', '{{%attendance_records}}');
        $this->dropTable('{{%attendance_records}}');
        $this->dropTable('{{%users}}');
    }
}
