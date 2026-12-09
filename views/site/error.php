<?php
use yii\helpers\Html;

/** @var string $name */
/** @var string $message */
/** @var Exception $exception */
$this->title = $name;
?>
<section class="page-intro">
    <span class="eyebrow">Что-то пошло не так</span>
    <h1><?= Html::encode($this->title) ?></h1>
</section>
<div class="alert alert-danger">
    <?= nl2br(Html::encode($message)) ?>
</div>
<p>Попробуйте вернуться на предыдущую страницу или начать с главной.</p>
<?= Html::a('На главную', ['/site/index'], ['class' => 'button button--green']) ?>
