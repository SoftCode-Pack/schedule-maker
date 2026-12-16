<?php

declare(strict_types=1);

namespace app\models\site;

use app\models\User;
use yii\base\InvalidArgumentException;
use yii\base\Model;
use yii\db\Exception;

class VerifyEmailForm extends Model
{
    private User|null $_user = null;
    /**
     * Creates a form model with given token.
     *
     * @param string $token
     * @param array $config name-value pairs that will be used to initialize the object properties
     * @throws InvalidArgumentException if token is empty or not valid
     */
    public function __construct(string $token, array $config = [])
    {
        if ($token === '') {
            throw new InvalidArgumentException('Verify email token cannot be blank.');
        }

        $this->_user = User::findByVerificationToken($token);

        if ($this->_user === null) {
            throw new InvalidArgumentException('Wrong verify email token.');
        }

        parent::__construct($config);
    }

    /**
     * @throws Exception
     */
    public function verifyEmail(): User|null
    {
        $user = $this->_user;

        $user->status = User::ACTIVE_STATUS;

        return $user->save(false) ? $user : null;
    }
}
