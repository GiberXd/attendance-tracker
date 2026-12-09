<?php
use yii\helpers\Html;

$this->title = 'О сервисе';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="page-intro">
    <span class="eyebrow">Attendance Tracker</span>
    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        Сервис помогает сотрудникам сообщать об опозданиях и отсутствии,
        а команде — видеть статус каждой заявки и историю решений.
    </p>
</section>
<div class="feature-grid">
    <article class="feature-card">
        <span class="feature-card__icon" aria-hidden="true">✎</span>
        <h2>Сотрудникам</h2>
        <p>Создавайте и отслеживайте собственные заявки в личном кабинете.</p>
    </article>
    <article class="feature-card">
        <span class="feature-card__icon" aria-hidden="true">◷</span>
        <h2>Администраторам</h2>
        <p>Рассматривайте заявки, оставляйте комментарии и ведите историю.</p>
    </article>
</div>
