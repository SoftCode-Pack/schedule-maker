<?php

declare(strict_types=1);

namespace app\models\site;

use app\models\User;
use Yii;
use yii\base\InvalidArgumentException;
use yii\base\Model;
use yii\db\Exception;

class ResetPasswordForm extends Model
{
    public string $password = '';
    public string $password_confirm = '';
    private ?User $_user = null;
    public function __construct(string $token, array $config = [])
    {
        if ($token === '') {
            throw new InvalidArgumentException('Password reset token cannot be blank.');
        }
        $this->_user = User::findByPasswordResetToken($token);
        if (!$this->_user) {
            throw new InvalidArgumentException('Wrong password reset token.');
        }
        parent::__construct($config);
    }

    public function attributeLabels(): array
    {
        return [
            'password' => \Yii::t('app', 'Password'),
            'password_confirm' => \Yii::t('app', 'Confirm password'),
        ];
    }
    public function rules(): array
    {
        return [
            ['password', 'required'],
            [
                'password',
                'string',
                'min' => Yii::$app->params['user.passwordMinLength']],
            [
                'password_confirm',
                'compare',
                'compareAttribute' => 'password', 'message' => \Yii::t('app', 'Passwords do not match')
            ],
        ];
    }

    /**
     * @throws Exception
     * @throws \yii\base\Exception
     */
    public function resetPassword(): bool
    {
        $user = $this->_user;
        $user->setPassword($this->password);
        $user->removePasswordResetToken();
        $user->generateAuthKey();

        return $user->save(false);
    }
}
