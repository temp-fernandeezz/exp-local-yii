<?php
namespace app\controllers;

use Yii;
use yii\rest\ActiveController;
use app\models\BannerStat;

class BannerController extends ActiveController
{
    public $modelClass = 'app\models\Banner';

    private function clientId(): string {
        return Yii::$app->request->headers->get('X-Client-ID','anonymous');
    }

    public function actionImpression($id) {
        BannerStat::upsertView((int)$id, $this->clientId());
        return ['ok'=>true];
    }

    public function actionClick($id) {
        BannerStat::upsertClick((int)$id, $this->clientId());
        return ['ok'=>true];
    }
}
