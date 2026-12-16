<?php

declare(strict_types=1);

namespace app\models\site;

use app\components\MailerHelper;
use app\models\User;
use yii\base\Exception;
use yii\base\Model;
class RequestPasswordResetForm extends Model
{
    public string $email = '';
    private ?User $user = null;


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
                'filter' => ['status' => User::ACTIVE_STATUS],
                'message' => \Yii::t('app','There is no user with this email address.'),
            ],
        ];
    }

    /**
     * @throws Exception
     */
    public function generatePasswordResetToken(): void
    {
        $this->user = User::findByEmail($this->email);
        $user = $this->user;

        $user->generatePasswordResetToken();
        $user->save();
    }

    public function sendEmail(): bool
    {
        $mailer = new MailerHelper();
        return $mailer->resetPassword($this->user);
    }

}
