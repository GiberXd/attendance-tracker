<?php
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Вход';
?>
<div class="auth-card">
    <h1>Вход в систему</h1>
    <p class="muted">Введите email и пароль</p>
    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
        <?= $form->field($model, 'email')->textInput(['type' => 'email', 'autofocus' => true]) ?>
        <?= $form->field($model, 'password')->passwordInput() ?>
        <?= $form->field($model, 'rememberMe')->checkbox() ?>
        <?= Html::submitButton('Войти', ['class' => 'btn btn-primary w-100']) ?>
    <?php ActiveForm::end(); ?>
    <div class="auth-foot">Нет аккаунта? <?= Html::a('Зарегистрироваться', ['signup']) ?></div>
</div>
