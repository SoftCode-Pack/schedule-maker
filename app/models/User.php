<?php

declare(strict_types=1);

namespace app\models;

use PHP_CodeSniffer\Sniffs\AbstractVariableSniff;
use Yii;
use yii\base\BaseObject;
use yii\base\Exception;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $email
 * @property string $username
 * @property string $password_hash
 * @property string verification_token
 * @property string password_reset_token
 * @property string auth_key
 * @property int $status
 * @property string created_at
 * @property string updated_at
 */

class User extends ActiveRecord implements IdentityInterface
{
    public const INACTIVE_STATUS = 0;
    public const ACTIVE_STATUS = 1;

    public static function tableName(): string
    {
        return '{{%user}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public static function findIdentity($id) : User|null
    {
        return self::findOne($id);
    }

    public function getId(): int|string
    {
        return $this->id;
    }
    public static function findByEmail(string $email): User|null
    {
        return self::findOne(
            [
                'email' => $email,
                'status' => self::ACTIVE_STATUS
            ]);
    }

    public static function findByVerificationToken(string $token): User|null
    {
        return static::findOne(
            [
                'verification_token' => $token,
                'status' => self::INACTIVE_STATUS,
            ],
        );
    }

    public static function findByPasswordResetToken(string $token): User|null
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::ACTIVE_STATUS,
        ]);
    }

    public static function isPasswordResetTokenValid(string|null $token): bool
    {
        if ($token === null || $token === '') {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);

        $expire = Yii::$app->params['user.passwordResetTokenExpire'];

        return $timestamp + $expire >= time();
    }

    /**
     * @throws Exception
     */
    public function generateAuthKey(): string
    {
        return $this->auth_key = Yii::$app->getSecurity()->generateRandomString();
    }

    public function getAuthKey(): string|null
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->auth_key === $authKey;
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        // TODO: Implement findIdentityByAccessToken() method.
    }

    /**
     * @throws Exception
     */
    public function setPassword(string $pwd): void
    {
        $this->password_hash = Yii::$app->getSecurity()->generatePasswordHash($pwd);
    }

    /**
     * @throws Exception
     */
    public function generateEmailVerificationToken(): void
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * @throws Exception
     */
    public function generatePasswordResetToken(): void
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function removePasswordResetToken(): void
    {
        $this->password_reset_token = null;
    }
}
