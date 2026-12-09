<?php
use app\models\AttendanceRecord;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = $model->isNewRecord ? 'Новая запись' : 'Редактирование записи';
?>
<div class="page-head">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="muted">Заполните сведения для рассмотрения заявки</p>
    </div>
</div>
<div class="panel form-panel">
    <?php $form = ActiveForm::begin(['id' => 'attendance-form']); ?>
        <?= $form->field($model, 'date')->input('date') ?>
        <?= $form->field($model, 'type')->dropDownList(
            AttendanceRecord::TYPES,
            ['prompt' => 'Выберите тип']
        ) ?>
        <?= $form->field($model, 'reason')->textarea([
            'rows' => 5,
            'placeholder' => 'Кратко опишите причину',
        ]) ?>
        <?= Html::submitButton('Отправить на подтверждение', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Отмена', ['dashboard'], ['class' => 'btn btn-outline-secondary']) ?>
    <?php ActiveForm::end(); ?>
</div>
