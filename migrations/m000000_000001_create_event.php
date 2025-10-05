<?php
use yii\db\Migration;

class m000000_000001_create_event extends Migration
{
    public function safeUp() {
        $this->createTable('{{%event}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'description' => $this->text(),
            'starts_at' => $this->dateTime(),
            'ends_at' => $this->dateTime(),
            'is_blocked' => $this->boolean()->defaultValue(false),
            'blocked_reason' => $this->string(),
            'created_by' => $this->integer()->notNull(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
        $this->addForeignKey('fk_event_user','{{%event}}','created_by','{{%user}}','id','CASCADE','CASCADE');
    }
    public function safeDown(){ $this->dropTable('{{%event}}'); }
}
