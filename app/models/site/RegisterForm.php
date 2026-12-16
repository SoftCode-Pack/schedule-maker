<?php

namespace app\models\site;

use app\components\MailerHelper;
use app\models\User;
use Yii;
use yii\base\Model;

class RegisterForm extends Model
{
    public ?string $username = null;
    public ?string $email = null;
    public ?string $password = null;
    public ?string $password_confirm = null;
    public ?User $user = null;

    public function attributeLabels()
    {
        return [
            'username' => \Yii::t('app', 'Your name'),
            'email' => \Yii::t('app', 'Your email address'),
            'password' => \Yii::t('app', 'Password'),
            'password_confirm' => \Yii::t('app', 'Confirm password'),
        ];
    }
    public function rules(): array
    {
        return [

            [
                ['username','email', 'password', 'password_confirm'],
                'required'
            ],
            [
                'email',
                'email',
                'message' => \Yii::t('app', 'Your email address is not a valid email address')
            ],
            [
                'email',
                'unique',
                'targetClass' => User::class,
                'targetAttribute' => 'email',
                'message' => \Yii::t('app', 'This email address has already been taken')
            ],
            [
                'password_confirm',
                'compare',
                'compareAttribute' => 'password', 'message' => \Yii::t('app', 'Passwords do not match')
            ],
        ];
    }
    public function register() : bool
    {
        try
        {
            $this->user = new User();
            $this->user->username = $this->username;
            $this->user->email = $this->email;
            $this->user->setPassword($this->password);
            $this->user->generatePasswordResetToken();
            $this->user->generateEmailVerificationToken();
            $this->user->generateAuthKey();
            $this->user->status = User::INACTIVE_STATUS;
            $this->user->save();
        } catch (\yii\db\Exception|\yii\base\Exception $e)
        {
            Yii::error($e->getMessage(), __METHOD__);
            return false;
        }
        return true;
    }

    public function sendMail() : bool
    {
        $mailer = new MailerHelper();
        return $mailer->registrationEmailVerfication($this->user);
    }

}
