<?php

use app\models\User;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Регистрация';
$needsAdminCode = $model->role === User::ROLE_ADMIN;
?>
<div class="auth-card">
    <h1>Регистрация</h1>
    <p class="muted">Создайте аккаунт сотрудника или администратора</p>

    <?php $form = ActiveForm::begin(['id' => 'signup-form']); ?>
        <?= $form->field($model, 'name')->textInput() ?>
        <?= $form->field($model, 'email')->textInput(['type' => 'email']) ?>
        <?= $form->field($model, 'password')->passwordInput() ?>
        <?= $form->field($model, 'password_repeat')->passwordInput() ?>
        <?= $form->field($model, 'role')->dropDownList([
            User::ROLE_EMPLOYEE => 'Сотрудник',
            User::ROLE_ADMIN => 'Администратор (по приглашению)',
        ], [
            'id' => 'signup-role',
        ]) ?>

        <div id="admin-code-field" <?= $needsAdminCode ? '' : 'hidden' ?>>
            <?= $form->field($model, 'adminCode')
                ->passwordInput([
                    'autocomplete' => 'off',
                    'required' => $needsAdminCode,
                ])
                ->hint('Код нужен только для регистрации администратора.') ?>
        </div>

        <?= Html::submitButton('Создать аккаунт', [
            'class' => 'btn btn-primary w-100',
        ]) ?>
    <?php ActiveForm::end(); ?>

    <div class="auth-foot">
        Уже зарегистрированы? <?= Html::a('Войти', ['login']) ?>
    </div>
</div>
<?php
$this->registerJs(<<<'JS'
const roleSelect = document.getElementById('signup-role');
const adminCodeField = document.getElementById('admin-code-field');

if (roleSelect && adminCodeField) {
    const updateAdminCodeVisibility = () => {
        const requiresCode = roleSelect.value === 'admin';
        adminCodeField.hidden = !requiresCode;

        const codeInput = adminCodeField.querySelector('input');
        if (codeInput) {
            codeInput.required = requiresCode;
        }
    };

    roleSelect.addEventListener('change', updateAdminCodeVisibility);
    updateAdminCodeVisibility();
}
JS);
?>
