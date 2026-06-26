<?php

use app\models\User;
use yii\db\Migration;

class m260625_213020_insert_admin_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $adminExists = User::find()->where(['role' => User::ROLE_ADMIN])->exists();

        if (!$adminExists) {
            $user = new User();
            $user->username = 'admin';
            $user->email = 'admin@flowershop.com';
            $user->setPassword('admin123');
            $user->generateAuthKey();
            $user->role = User::ROLE_ADMIN;
            $user->save();

            echo "Администратор создан: admin / admin123\n";
        } else {
            echo "Администратор уже существует\n";
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        User::deleteAll(['username' => 'admin']);
        echo "Администратор удален\n";
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260625_213020_insert_admin_user cannot be reverted.\n";

        return false;
    }
    */
}
