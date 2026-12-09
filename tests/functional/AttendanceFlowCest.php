<?php

use app\models\AttendanceRecord;
use app\models\User;

class AttendanceFlowCest
{
    private $users = [];
    private $recordIds = [];
    private $employee;
    private $otherEmployee;
    private $admin;
    private $employeeRecord;
    private $otherRecord;

    public function _before(\FunctionalTester $I)
    {
        $this->employee = $this->createUser(
            'Тестовый сотрудник',
            User::ROLE_EMPLOYEE
        );
        $this->otherEmployee = $this->createUser(
            'Другой сотрудник',
            User::ROLE_EMPLOYEE
        );
        $this->admin = $this->createUser(
            'Тестовый администратор',
            User::ROLE_ADMIN
        );

        $this->employeeRecord = $this->createRecord(
            $this->employee,
            'Причина сотрудника'
        );
        $this->otherRecord = $this->createRecord(
            $this->otherEmployee,
            'Чужая причина'
        );
    }

    public function _after()
    {
        if ($this->recordIds) {
            AttendanceRecord::deleteAll(['id' => $this->recordIds]);
        }
        if ($this->users) {
            User::deleteAll(['id' => $this->users]);
        }
    }

    public function guestsAreRedirectedToLogin(\FunctionalTester $I)
    {
        $I->amOnRoute('employee/dashboard');

        $I->see('Вход в систему', 'h1');
    }

    public function employeeSeesAndEditsOnlyOwnPendingRecords(\FunctionalTester $I)
    {
        $I->amLoggedInAs($this->employee);
        $I->amOnRoute('employee/dashboard');

        $I->see('Причина сотрудника');
        $I->dontSee('Чужая причина');

        $I->amOnRoute('employee/update', ['id' => $this->otherRecord->id]);
        $I->seeResponseCodeIs(404);

        $I->amOnRoute('employee/update', ['id' => $this->employeeRecord->id]);
        $I->submitForm('#attendance-form', [
            'AttendanceRecord[date]' => date('Y-m-d'),
            'AttendanceRecord[type]' => 'vacation',
            'AttendanceRecord[reason]' => 'Обновленная причина',
        ]);

        $I->see('Обновленная причина');
        $this->employeeRecord->refresh();
        $I->assertSame('vacation', $this->employeeRecord->type);
        $I->assertSame(AttendanceRecord::PENDING, $this->employeeRecord->status);
    }

    public function employeeCanSubmitANewRequest(\FunctionalTester $I)
    {
        $I->amLoggedInAs($this->employee);
        $I->amOnRoute('employee/create');
        $I->submitForm('#attendance-form', [
            'AttendanceRecord[date]' => date('Y-m-d'),
            'AttendanceRecord[type]' => 'absence',
            'AttendanceRecord[reason]' => 'Новая тестовая заявка',
        ]);

        $I->see('Новая тестовая заявка');
        $record = AttendanceRecord::findOne([
            'user_id' => $this->employee->id,
            'reason' => 'Новая тестовая заявка',
        ]);
        $I->assertNotNull($record);
        $I->assertSame(AttendanceRecord::PENDING, $record->status);
        $this->recordIds[] = $record->id;
    }

    public function adminCanSearchAndApproveRecords(\FunctionalTester $I)
    {
        $I->amLoggedInAs($this->admin);
        $I->amOnRoute('admin/records', [
            'AttendanceSearch[employee]' => $this->employee->name,
            'AttendanceSearch[date]' => date('Y-m-d'),
            'AttendanceSearch[type]' => 'late',
            'AttendanceSearch[status]' => AttendanceRecord::PENDING,
        ]);

        $I->see('Причина сотрудника');
        $I->dontSee('Чужая причина');

        $I->amOnRoute('admin/view', ['id' => $this->employeeRecord->id]);
        $I->submitForm('form[action*="approve"]', []);
        $I->see('Подтверждено');

        $this->employeeRecord->refresh();
        $I->assertSame(AttendanceRecord::APPROVED, $this->employeeRecord->status);

        $I->amOnRoute('admin/view', ['id' => $this->otherRecord->id]);
        $I->submitForm('form.reject-form', [
            'AttendanceRecord[admin_comment]' => 'Заявка отклонена для теста.',
        ]);
        $I->see('Отклонено');
        $I->see('Заявка отклонена для теста.');

        $this->otherRecord->refresh();
        $I->assertSame(AttendanceRecord::REJECTED, $this->otherRecord->status);
        $I->assertSame(
            'Заявка отклонена для теста.',
            $this->otherRecord->admin_comment
        );

        $I->amLoggedInAs($this->employee);
        $I->amOnRoute('employee/update', ['id' => $this->employeeRecord->id]);
        $I->seeResponseCodeIs(403);
    }

    private function createUser($name, $role)
    {
        $user = new User([
            'name' => $name,
            'email' => 'attendance-' . bin2hex(random_bytes(6)) . '@example.test',
            'role' => $role,
        ]);
        $user->setPassword('test-password-2026');

        if (!$user->save()) {
            throw new RuntimeException('Не удалось создать тестового пользователя.');
        }

        $this->users[] = $user->id;

        return $user;
    }

    private function createRecord(User $user, $reason)
    {
        $record = new AttendanceRecord([
            'user_id' => $user->id,
            'date' => date('Y-m-d'),
            'type' => 'late',
            'reason' => $reason,
            'status' => AttendanceRecord::PENDING,
        ]);

        if (!$record->save()) {
            throw new RuntimeException('Не удалось создать тестовую заявку.');
        }

        $this->recordIds[] = $record->id;

        return $record;
    }
}
