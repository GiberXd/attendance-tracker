<?php

namespace app\commands;

use app\models\AttendanceRecord;
use app\models\User;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

class DemoController extends Controller
{
    private const ADMIN_EMAIL = 'admin@attendance.test';
    private const EMPLOYEE_EMAIL = 'employee@attendance.test';
    private const ADMIN_PASSWORD = 'AdminDemo2026!';
    private const EMPLOYEE_PASSWORD = 'EmployeeDemo2026!';

    public function actionSeed(): int
    {
        if (defined('YII_ENV') && YII_ENV === 'prod') {
            $this->stderr("Демо-данные запрещено создавать в production.\n");

            return ExitCode::NOPERM;
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $admin = $this->ensureUser(
                'Демо администратор',
                self::ADMIN_EMAIL,
                self::ADMIN_PASSWORD,
                User::ROLE_ADMIN
            );
            $employee = $this->ensureUser(
                'Демо сотрудник',
                self::EMPLOYEE_EMAIL,
                self::EMPLOYEE_PASSWORD,
                User::ROLE_EMPLOYEE
            );

            $this->ensureRecord(
                $employee,
                date('Y-m-d'),
                'late',
                'Автобус задержался в пути.',
                AttendanceRecord::PENDING
            );
            $this->ensureRecord(
                $employee,
                date('Y-m-d', strtotime('-7 days')),
                'vacation',
                'Плановый отпуск.',
                AttendanceRecord::APPROVED
            );
            $this->ensureRecord(
                $employee,
                date('Y-m-d', strtotime('-2 days')),
                'unpaid',
                'Не удалось выйти на работу.',
                AttendanceRecord::REJECTED,
                'Добавьте подтверждающие сведения.'
            );

            $transaction->commit();
        } catch (\Throwable $exception) {
            $transaction->rollBack();
            $this->stderr($exception->getMessage() . "\n");

            return ExitCode::DATAERR;
        }

        $this->stdout("Демо-аккаунты и заявки подготовлены.\n");
        $this->stdout('Администратор: ' . self::ADMIN_EMAIL . "\n");
        $this->stdout('Сотрудник: ' . self::EMPLOYEE_EMAIL . "\n");

        return ExitCode::OK;
    }

    private function ensureUser($name, $email, $password, $role): User
    {
        $user = User::findByEmail($email);

        if ($user !== null) {
            if ($user->role !== $role) {
                throw new \RuntimeException(
                    "У {$email} уже задана другая роль; запись оставлена без изменений."
                );
            }

            return $user;
        }

        $user = new User([
            'name' => $name,
            'email' => $email,
            'role' => $role,
        ]);
        $user->setPassword($password);

        if (!$user->save()) {
            throw new \RuntimeException(implode("\n", $user->getFirstErrors()));
        }

        return $user;
    }

    private function ensureRecord(
        User $employee,
        string $date,
        string $type,
        string $reason,
        string $status,
        ?string $adminComment = null
    ): void {
        $existing = AttendanceRecord::findOne([
            'user_id' => $employee->id,
            'reason' => $reason,
        ]);

        if ($existing !== null) {
            return;
        }

        $record = new AttendanceRecord([
            'user_id' => $employee->id,
            'date' => $date,
            'type' => $type,
            'reason' => $reason,
            'status' => $status,
            'admin_comment' => $adminComment,
        ]);

        if (!$record->save()) {
            throw new \RuntimeException(implode("\n", $record->getFirstErrors()));
        }
    }
}
