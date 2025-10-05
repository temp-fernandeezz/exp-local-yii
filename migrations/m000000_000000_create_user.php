<?php
use yii\db\Migration;

class m000000_000000_create_user extends Migration
{
    public function safeUp() {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'email' => $this->string()->notNull(),
            'name' => $this->string()->notNull(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }
    public function safeDown(){ $this->dropTable('{{%user}}'); }
}
