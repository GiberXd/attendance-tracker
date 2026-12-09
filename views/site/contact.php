<?php
use app\models\ContactForm;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;
use yii\helpers\Html;

/** @var ContactForm $model */
$this->title = 'Связаться с нами';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="page-intro">
    <span class="eyebrow">На связи</span>
    <h1><?= Html::encode($this->title) ?></h1>
    <p>Оставьте сообщение — мы ответим вам в ближайшее время.</p>
</section>

<?php if (Yii::$app->session->hasFlash('contactFormSubmitted')): ?>
    <div class="alert alert-success">
        Спасибо за сообщение. Мы свяжемся с вами как можно скорее.
    </div>
<?php else: ?>
    <div class="panel form-panel">
        <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>
            <?= $form->field($model, 'name')->textInput(['autofocus' => true]) ?>
            <?= $form->field($model, 'email')->textInput(['type' => 'email']) ?>
            <?= $form->field($model, 'subject')->textInput() ?>
            <?= $form->field($model, 'body')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                'template' => '<div class="row"><div class="col-sm-4">{image}</div><div class="col-sm-8">{input}</div></div>',
            ]) ?>
            <div class="form-group">
                <?= Html::submitButton('Отправить сообщение', [
                    'class' => 'btn btn-primary',
                    'name' => 'contact-button',
                ]) ?>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
<?php endif ?>
