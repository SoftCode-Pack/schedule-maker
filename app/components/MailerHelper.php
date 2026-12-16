<?php
namespace app\components;

use app\models\User;
use Throwable;
use Yii;
use yii\helpers\Url;
use yii\mail\MailerInterface;
use yii\mail\MessageInterface;

class MailerHelper
{
    private MailerInterface $mailer;
    private string $senderEmail;


    public function __construct(?MailerInterface $mailer = null)
    {
        $this->mailer = $mailer ?? Yii::$app->mailer;
        $this->senderEmail = Yii::$app->params['senderEmail'];
    }

    public function send(MessageInterface $message): bool
    {
        try {
            return $this->mailer->send($message);
        } catch (Throwable $e) {
            Yii::error($e->getMessage(), __METHOD__);
            return false;
        }
    }

    public function registrationEmailVerfication(User $user): bool
    {
        $message = $this->mailer->compose(
            ['html' => 'email_confirmation'],
            [
                'name' => $user->username,
                'verificationLink' => Url::to(['site/verify-email', 'token' => $user->verification_token], true),
            ]
        )
            ->setFrom($this->senderEmail)
            ->setTo($user->email)
            ->setSubject(\Yii::t('app', 'Email address confirmation for registration'));

        return $this->send($message);
    }

    public function resetPassword(User $user): bool
    {
        $message = $this->mailer->compose(
            ['html' => 'password_reset.php'],
            [
                'name' => $user->username,
                'resetLink' => Url::to(['site/reset-password', 'token' => $user->password_reset_token], true),
            ]
        )
            ->setFrom($this->senderEmail)
            ->setTo($user->email)
            ->setSubject('Password reset');

        return $this->send($message);
    }
}
