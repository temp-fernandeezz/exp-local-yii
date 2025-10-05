<?php
namespace app\models;

use yii\db\ActiveRecord;

class BannerStat extends ActiveRecord
{
    public static function tableName(){ return '{{%banner_stat}}'; }

    public static function upsertView(int $bannerId, string $clientId): self {
        $stat = static::findOne(['banner_id'=>$bannerId,'client_id'=>$clientId]);
        if(!$stat){ $stat = new static(['banner_id'=>$bannerId,'client_id'=>$clientId]); }
        $stat->impressions = (int)$stat->impressions + 1;
        $stat->last_seen_at = date('Y-m-d H:i:s');
        $stat->save(false);
        return $stat;
    }

    public static function upsertClick(int $bannerId, string $clientId): self {
        $stat = static::findOne(['banner_id'=>$bannerId,'client_id'=>$clientId]);
        if(!$stat){ $stat = new static(['banner_id'=>$bannerId,'client_id'=>$clientId]); }
        $stat->clicks = (int)$stat->clicks + 1;
        $stat->last_clicked_at = date('Y-m-d H:i:s');
        $stat->save(false);
        return $stat;
    }
}
