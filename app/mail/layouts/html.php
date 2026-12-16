<?php

use yii\helpers\Html;

/** @var \yii\web\View $this view component instance */
/** @var \yii\mail\MessageInterface $message the message being composed */
/** @var string $content main view render result */
?>
<?php $this->beginPage() ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=<?= Yii::$app->charset ?>" />
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <style type="text/css">
        body {
            background-color: #98d3e6;
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 1.5rem;
            margin: 2rem;
        }
        .footer {
            color: #0a1530;
            font-style: italic;
            text-shadow: 0 3px 5px #2f3a67;
            font-size: 2rem;
            text-align: center;
        }
        a {
            display: inline-block;
            padding: 12px 24px;
            margin: 1rem 0;
            border-radius: 0.75rem;
            background-color: #b8771d;
            color: #0a1530;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover {
            background-color: #0a1530;
            color: #b8771d;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <?php $this->beginBody() ?>
    <?= $content ?>
    <div class="footer">
        <br>
        Schedule Maker
    </div>
    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
