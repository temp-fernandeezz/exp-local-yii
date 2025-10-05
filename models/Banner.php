<?php
namespace app\models;

use yii\db\ActiveRecord;

class Banner extends ActiveRecord
{
    public static function tableName(){ return '{{%banner}}'; }
    public function rules(){
        return [
            [['title','image_url','target_url'], 'required'],
            [['title','image_url','target_url'], 'string', 'max'=>255],
        ];
    }
}
