<?php
use app\models\AttendanceRecord;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Заявки сотрудников';
?>
<div class="page-head">
    <div>
        <h1>Все заявки</h1>
        <p class="muted">Поиск и рассмотрение заявок сотрудников</p>
    </div>
</div>
<div class="panel filter-panel">
    <?= Html::beginForm(['records'], 'get', ['class' => 'row g-2 align-items-end']) ?>
        <div class="col-md-3">
            <label class="form-label">Сотрудник</label>
            <input class="form-control" name="AttendanceSearch[employee]" value="<?= Html::encode($search->employee) ?>" placeholder="Имя или email">
        </div>
        <div class="col-md-2">
            <label class="form-label">Дата</label>
            <input type="date" class="form-control" name="AttendanceSearch[date]" value="<?= Html::encode($search->date) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Тип</label>
            <?= Html::dropDownList('AttendanceSearch[type]', $search->type, AttendanceRecord::TYPES, ['prompt' => 'Все типы', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-2">
            <label class="form-label">Статус</label>
            <?= Html::dropDownList('AttendanceSearch[status]', $search->status, AttendanceRecord::STATUSES, ['prompt' => 'Все статусы', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <?= Html::submitButton('Применить', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Сбросить', ['records'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    <?= Html::endForm() ?>
</div>
<div class="panel table-panel">
    <?= GridView::widget([
        'dataProvider' => $provider,
        'summary' => '',
        'emptyText' => 'Заявок пока нет.',
        'tableOptions' => ['class' => 'table align-middle mb-0'],
        'columns' => [
            ['label' => 'Сотрудник', 'value' => fn ($record) => $record->user->name],
            ['attribute' => 'date', 'label' => 'Дата'],
            ['label' => 'Тип', 'value' => fn ($record) => $record->typeLabel],
            ['attribute' => 'reason', 'label' => 'Причина'],
            [
                'attribute' => 'status',
                'label' => 'Статус',
                'format' => 'raw',
                'value' => fn ($record) => '<span class="badge status-' . $record->status . '">'
                    . Html::encode($record->statusLabel) . '</span>',
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function ($record) {
                    $button = Html::a('Просмотр', ['view', 'id' => $record->id], [
                        'class' => 'btn btn-sm btn-outline-primary',
                    ]);
                    if ($record->status === AttendanceRecord::PENDING) {
                        $button .= ' ' . Html::beginForm(['approve', 'id' => $record->id], 'post', ['class' => 'd-inline']);
                        $button .= Html::submitButton('Подтвердить', ['class' => 'btn btn-sm btn-success']);
                        $button .= Html::endForm();
                    }
                    return $button;
                },
            ],
        ],
    ]) ?>
</div>
