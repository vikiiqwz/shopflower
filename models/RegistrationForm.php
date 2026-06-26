<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\db\Exception;

class RegistrationForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $password_repeat;

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            [['username', 'email', 'password', 'password_repeat'], 'required'],
            ['username', 'unique', 'targetClass' => User::class, 'message' => 'Это имя уже занято'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Этот email уже зарегистрирован'],
            ['password', 'string', 'min' => 6],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли не совпадают'],
        ];
    }

    /**
     * @return bool
     * @throws Exception
     */
    public function register(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->role = User::ROLE_USER;

        return $user->save();
    }
}
