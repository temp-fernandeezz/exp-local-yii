<?php
namespace app\models;

use yii\db\ActiveRecord;

class Event extends ActiveRecord
{
    public static function tableName(){ return '{{%event}}'; }
    public function rules(){
        return [
            [['title','created_by'], 'required'],
            [['description','blocked_reason'], 'string'],
            [['created_by'], 'integer'],
            [['starts_at','ends_at','created_at','updated_at'], 'safe'],
            [['is_blocked'], 'boolean'],
            [['title'], 'string', 'max'=>255],
        ];
    }
}
