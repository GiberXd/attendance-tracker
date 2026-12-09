<?php

use yii\helpers\Html;

/** @var bool $footer */
$footer = $footer ?? false;
$brandClass = $footer ? 'brand brand--footer' : 'brand';
?>
<a class="<?= $brandClass ?>" href="<?= Html::encode(Yii::$app->homeUrl) ?>" aria-label="AttendanceTracker">
    <span class="brand__name"><span>Attendance</span><em>Tracker</em></span>
</a>
