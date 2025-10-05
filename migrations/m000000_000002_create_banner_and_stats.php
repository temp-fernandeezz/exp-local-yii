<?php
use yii\db\Migration;

class m000000_000002_create_banner_and_stats extends Migration
{
    public function safeUp() {
        $this->createTable('{{%banner}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'image_url' => $this->string()->notNull(),
            'target_url' => $this->string()->notNull(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
        $this->createTable('{{%banner_stat}}', [
            'id' => $this->primaryKey(),
            'banner_id' => $this->integer()->notNull(),
            'client_id' => $this->string()->notNull(),
            'impressions' => $this->integer()->defaultValue(0),
            'clicks' => $this->integer()->defaultValue(0),
            'last_seen_at' => $this->dateTime(),
            'last_clicked_at' => $this->dateTime(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
        $this->addForeignKey('fk_banner_stat_banner','{{%banner_stat}}','banner_id','{{%banner}}','id','CASCADE','CASCADE');
    }
    public function safeDown() {
        $this->dropTable('{{%banner_stat}}');
        $this->dropTable('{{%banner}}');
    }
}
