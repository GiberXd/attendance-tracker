<?php
use app\assets\AppAsset;
use app\widgets\Alert;
use yii\helpers\Html;
use yii\widgets\Breadcrumbs;

AppAsset::register($this);
$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag([
    'name' => 'viewport',
    'content' => 'width=device-width, initial-scale=1',
]);
$this->beginPage();
?>
<!doctype html>
<html lang="ru">
<head>
    <title><?= Html::encode($this->title ?: Yii::$app->name) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<header class="site-header">
    <div class="container site-header__inner">
        <?= $this->render('_brand', ['footer' => false]) ?>

        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation">
            <span class="visually-hidden">Открыть меню</span>
            <span></span><span></span><span></span>
        </button>

        <div class="site-header__menu" id="main-navigation">
            <nav class="main-nav" aria-label="Основная навигация">
                <?php if (!Yii::$app->user->isGuest): ?>
                    <?php if (Yii::$app->user->identity->role === 'admin'): ?>
                        <?= Html::a('Панель', ['/admin/dashboard']) ?>
                        <?= Html::a('Заявки', ['/admin/records']) ?>
                    <?php endif ?>
                        <?= Html::a('Мой кабинет', ['/employee/dashboard']) ?>
                        <?= Html::a('Новая запись', ['/employee/create']) ?>

                <?php endif ?>
            </nav>
            <div class="account-nav">
                <?php if (Yii::$app->user->isGuest): ?>
                    <?= Html::a('Войти', ['/site/login'], ['class' => 'account-link']) ?>
                    <?= Html::a('Регистрация', ['/site/signup'], ['class' => 'button button--small button--gold']) ?>
                <?php else: ?>
                    <span class="account-nav__name"><?= Html::encode(Yii::$app->user->identity->name) ?></span>
                    <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline']) ?>
                        <?= Html::submitButton('Выйти', ['class' => 'button button--small button--outline-light']) ?>
                    <?= Html::endForm() ?>
                <?php endif ?>
            </div>
        </div>
    </div>
</header>

<main class="site-main">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget([
                'links' => $this->params['breadcrumbs'],
                'options' => ['class' => 'breadcrumbs'],
            ]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer class="site-footer">
    <div class="container site-footer__inner">
        <?= $this->render('_brand', ['footer' => true]) ?>

        <div class="site-footer__message">
            <span class="site-footer__eyebrow">Рабочие будни — под контролем</span>
            <p>Заявки, статусы и история в одном спокойном рабочем пространстве.</p>
        </div>

        <span class="site-footer__copy">© <?= date('Y') ?> Attendance Tracker</span>
    </div>
</footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
