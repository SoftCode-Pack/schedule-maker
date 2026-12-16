<?php

use yii\db\Migration;

class m261202_193022_verification_and_pwdreset_add_to_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user}}','verification_token',$this->string()->null());
        $this->addColumn('{{%user}}','password_reset_token',$this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%user}}','verification_token');
        $this->dropColumn('{{%user}}','password_reset_token');
    }
}
