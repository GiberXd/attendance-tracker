<?php
use yii\helpers\Html;

$this->title = 'Attendance Tracker — порядок в рабочих буднях';
?>
<section class="site-hero">
    <div class="site-hero__copy">
        <span class="eyebrow">Рабочий ритм без хаоса</span>
        <h1>Порядок начинается с <span>внимания</span> друг к другу</h1>
        <p>
            Удобное место, где можно сообщить об опоздании или отсутствии,
            следить за статусом заявки и быстро получить ответ.
        </p>
        <div class="site-hero__actions">
            <?= Html::a('Создать аккаунт', ['/site/signup'], ['class' => 'button button--gold']) ?>
            <?= Html::a('Войти в кабинет', ['/site/login'], ['class' => 'button button--outline-light']) ?>
        </div>
    </div>
    <div class="site-hero__art" aria-hidden="true">
        <div class="board-art">
            <div class="board-art__tile board-art__tile--one"></div>
            <div class="board-art__tile board-art__tile--two"></div>
            <div class="board-art__tile board-art__tile--three"></div>
            <div class="board-art__tile board-art__tile--four">✓</div>
            <span class="board-art__dot board-art__dot--one"></span>
            <span class="board-art__dot board-art__dot--two"></span>
        </div>
    </div>
</section>

<section class="feature-grid" aria-label="Возможности сервиса">
    <article class="feature-card">
        <span class="feature-card__icon" aria-hidden="true">✎</span>
        <h2>Одна понятная форма</h2>
        <p>Добавьте дату, тип отсутствия и коротко опишите причину.</p>
    </article>
    <article class="feature-card">
        <span class="feature-card__icon" aria-hidden="true">◷</span>
        <h2>Статус всегда под рукой</h2>
        <p>Проверяйте историю заявок и решение администратора в кабинете.</p>
    </article>
    <article class="feature-card">
        <span class="feature-card__icon" aria-hidden="true">⌂</span>
        <h2>Удобно для команды</h2>
        <p>Администратор видит заявки в одном месте и быстро отвечает.</p>
    </article>
</section>
