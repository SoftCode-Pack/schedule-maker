<?php

declare(strict_types=1);

namespace app\models\site;

use app\components\MailerHelper;
use app\models\User;
use yii\base\Model;

class ResendVerificationEmailForm extends Model
{
    public string $email = '';

    public function getAttributeLabels(): array
    {
        return [
            'email' => \Yii::t('app', 'Email'),
        ];
    }
    public function rules(): array
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'exist',
                'targetClass' => User::class,
                'filter' => ['status' => User::INACTIVE_STATUS],
                'message' => 'There is no user with this email address or it has been already activated.',
            ],
        ];
    }
    public function sendEmail(): bool
    {
        $user = User::findOne([
            'email' => $this->email,
            'status' => User::INACTIVE_STATUS,
        ]);

        if ($user === null) {
            return false;
        }

        $mailer = new MailerHelper();
        return $mailer->registrationEmailVerfication($user);
    }
}
