<?php
use yii\helpers\Html;

$this->title = 'Панель администратора';
?>
<div class="page-head">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="muted">Сводка по сотрудникам и заявкам</p>
    </div>
    <?= Html::a('Все заявки', ['records'], ['class' => 'btn btn-primary']) ?>
</div>
<div class="stats-grid">
    <div class="stat-card"><span>Сотрудники</span><strong><?= $employees ?></strong></div>
    <div class="stat-card"><span>На рассмотрении</span><strong><?= $pending ?></strong></div>
    <div class="stat-card"><span>Подтверждено</span><strong><?= $approved ?></strong></div>
    <div class="stat-card"><span>Отклонено</span><strong><?= $rejected ?></strong></div>
</div>
<div class="section-title">
    <h2>Последние заявки</h2>
    <?= Html::a('Открыть список →', ['records']) ?>
</div>
<div class="panel table-panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Сотрудник</th><th>Дата</th><th>Тип</th><th>Статус</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($records as $record): ?>
                <tr>
                    <td><?= Html::encode($record->user->name) ?></td>
                    <td><?= Html::encode($record->date) ?></td>
                    <td><?= Html::encode($record->typeLabel) ?></td>
                    <td><span class="badge status-<?= Html::encode($record->status) ?>"><?= Html::encode($record->statusLabel) ?></span></td>
                    <td><?= Html::a('Открыть', ['view', 'id' => $record->id], ['class' => 'btn btn-sm btn-outline-primary']) ?></td>
                </tr>
            <?php endforeach ?>
            <?php if (!$records): ?>
                <tr><td colspan="5" class="text-center muted py-4">Заявок пока нет.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
