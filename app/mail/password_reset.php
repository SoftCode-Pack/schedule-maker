<?php

declare(strict_types=1);

use yii\helpers\Html;

/**
 * @var string $name
 * @var string $resetLink
 */

?>
<h3><?= Yii::t('app','Dear {name},', ['name' => Html::encode($name)]); ?></h3>

<p><?= Yii::t('app','You can change your password by clicking on the button below.'); ?></p>

<a href="<?= $resetLink ?>"><?= Yii::t('app','Reset password'); ?></a>
