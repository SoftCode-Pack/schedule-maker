<?php
/**
 * @var string $name
 * @var string $verificationLink
*/

use yii\helpers\Html;

?>
<h3><?= Yii::t('app','Dear {name},', ['name' => Html::encode($name)]); ?></h3>

<p><?= Yii::t('app','You started a registration for Schedule Maker, please confirm your email address.'); ?></p>

<a href="<?= $verificationLink ?>"><?= Yii::t('app','Confirm'); ?></a>
