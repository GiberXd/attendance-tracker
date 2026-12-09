<?php
use app\models\AttendanceRecord;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Редактирование заявки';
?>
<div class="page-head"><h1><?= Html::encode($this->title) ?></h1></div>
<div class="panel form-panel">
    <?php $form = ActiveForm::begin(); ?>
        <?= $form->field($model, 'date')->input('date') ?>
        <?= $form->field($model, 'type')->dropDownList(AttendanceRecord::TYPES) ?>
        <?= $form->field($model, 'reason')->textarea(['rows' => 4]) ?>
        <?= $form->field($model, 'status')->dropDownList(AttendanceRecord::STATUSES) ?>
        <?= $form->field($model, 'admin_comment')->textarea(['rows' => 3]) ?>
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Назад', ['view', 'id' => $model->id], ['class' => 'btn btn-outline-secondary']) ?>
    <?php ActiveForm::end(); ?>
</div>
