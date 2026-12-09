<?php
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Заявка №' . $model->id;
?>
<div class="page-head">
    <div>
        <h1>Заявка №<?= (int) $model->id ?></h1>
        <p class="muted">
            <?= Html::encode($model->user->name) ?>
            · <?= Html::encode($model->user->email) ?>
        </p>
    </div>
    <?= Html::a('К списку', ['records'], ['class' => 'btn btn-outline-secondary']) ?>
</div>
<div class="panel detail-panel">
    <dl class="detail-list">
        <dt>Дата</dt><dd><?= Html::encode($model->date) ?></dd>
        <dt>Тип</dt><dd><?= Html::encode($model->typeLabel) ?></dd>
        <dt>Статус</dt>
        <dd><span class="badge status-<?= Html::encode($model->status) ?>"><?= Html::encode($model->statusLabel) ?></span></dd>
        <dt>Причина</dt><dd><?= nl2br(Html::encode($model->reason)) ?></dd>
        <?php if ($model->admin_comment): ?>
            <dt>Комментарий администратора</dt>
            <dd><?= nl2br(Html::encode($model->admin_comment)) ?></dd>
        <?php endif ?>
    </dl>
    <div class="d-flex gap-2 flex-wrap mt-4">
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-outline-primary']) ?>
        <?php if ($model->status === 'pending'): ?>
            <?= Html::beginForm(['approve', 'id' => $model->id], 'post') ?>
                <?= Html::submitButton('Подтвердить', ['class' => 'btn btn-success']) ?>
            <?= Html::endForm() ?>
        <?php endif ?>
        <?php $form = ActiveForm::begin(['action' => ['reject', 'id' => $model->id], 'options' => ['class' => 'reject-form']]); ?>
            <?= $form->field($model, 'admin_comment')->textarea(['rows' => 2, 'placeholder' => 'Комментарий при отклонении'])->label(false) ?>
            <?= Html::submitButton('Отклонить', ['class' => 'btn btn-danger mt-2']) ?>
        <?php ActiveForm::end(); ?>
        <?= Html::beginForm(['delete', 'id' => $model->id], 'post', ['onsubmit' => "return confirm('Удалить заявку?')"]) ?>
            <?= Html::submitButton('Удалить', ['class' => 'btn btn-outline-danger']) ?>
        <?= Html::endForm() ?>
    </div>
</div>
