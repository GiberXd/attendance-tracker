<?php
use app\models\AttendanceRecord;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Мои опоздания и отсутствия';
?>
<div class="page-head">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="muted">История ваших заявок и их текущий статус</p>
    </div>
    <?= Html::a('+ Добавить запись', ['create'], ['class' => 'btn btn-primary']) ?>
</div>
<div class="panel filter-panel">
    <?= Html::beginForm(['dashboard'], 'get', ['class' => 'row g-2 align-items-end']) ?>
        <div class="col-sm-4">
            <label class="form-label">Дата</label>
            <input type="date" name="AttendanceSearch[date]" value="<?= Html::encode($search->date) ?>" class="form-control">
        </div>
        <div class="col-sm-3">
            <label class="form-label">Тип</label>
            <?= Html::dropDownList('AttendanceSearch[type]', $search->type, AttendanceRecord::TYPES, [
                'prompt' => 'Все типы',
                'class' => 'form-select',
            ]) ?>
        </div>
        <div class="col-sm-3">
            <label class="form-label">Статус</label>
            <?= Html::dropDownList('AttendanceSearch[status]', $search->status, AttendanceRecord::STATUSES, [
                'prompt' => 'Все статусы',
                'class' => 'form-select',
            ]) ?>
        </div>
        <div class="col-sm-2 d-flex gap-2">
            <?= Html::submitButton('Фильтр', ['class' => 'btn btn-outline-primary']) ?>
            <?= Html::a('Сброс', ['dashboard'], ['class' => 'btn btn-link']) ?>
        </div>
    <?= Html::endForm() ?>
</div>
<div class="panel table-panel">
    <?= GridView::widget([
        'dataProvider' => $provider,
        'summary' => '',
        'emptyText' => 'Записей пока нет.',
        'tableOptions' => ['class' => 'table align-middle mb-0'],
        'columns' => [
            ['attribute' => 'date', 'label' => 'Дата'],
            ['attribute' => 'type', 'label' => 'Тип', 'value' => fn ($record) => $record->typeLabel],
            ['attribute' => 'reason', 'label' => 'Причина', 'contentOptions' => ['class' => 'reason-cell']],
            [
                'attribute' => 'status',
                'label' => 'Статус',
                'format' => 'raw',
                'value' => fn ($record) => '<span class="badge status-' . $record->status . '">'
                    . Html::encode($record->statusLabel) . '</span>',
            ],
            [
                'label' => 'Действие',
                'format' => 'raw',
                'value' => function ($record) {
                    $buttons = Html::a('Открыть', ['update', 'id' => $record->id], [
                        'class' => 'btn btn-sm btn-outline-primary',
                    ]);
                    if ($record->status === AttendanceRecord::PENDING) {
                        $buttons .= ' ' . Html::beginForm(['delete', 'id' => $record->id], 'post', [
                            'class' => 'd-inline',
                            'onsubmit' => "return confirm('Удалить запись?')",
                        ]);
                        $buttons .= Html::submitButton('Удалить', ['class' => 'btn btn-sm btn-outline-danger']);
                        $buttons .= Html::endForm();
                    }
                    return $buttons;
                },
            ],
        ],
    ]) ?>
</div>
