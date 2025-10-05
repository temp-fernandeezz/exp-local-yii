<?php
namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\rest\ActiveController;
use yii\web\NotFoundHttpException;
use app\models\Event;
use app\models\User;

class EventController extends ActiveController
{
    public $modelClass = Event::class;

    public function actions() {
        $a = parent::actions();
        $a['index']['prepareDataProvider'] = function($action) {
            $q = Event::find();
            if (Yii::$app->request->get('only_active','1') === '1') {
                $q->andWhere(['is_blocked'=>0]);
            }
            return new ActiveDataProvider(['query'=>$q]);
        };
        return $a;
    }

    public function actionBlock($id) {
        $model = Event::findOne($id);
        if(!$model) throw new NotFoundHttpException();
        $reason = Yii::$app->request->post('reason','Sem motivo informado');
        $model->is_blocked = 1;
        $model->blocked_reason = $reason;
        if ($model->save(false)) {
            $user = User::findOne($model->created_by);
            if ($user && $user->email) {
                Yii::$app->mailer->compose()
                    ->setTo($user->email)
                    ->setSubject('Seu evento foi bloqueado')
                    ->setTextBody('Motivo: '.$reason)
                    ->send();
            }
            return $model;
        }
        return ['error' => 'Falha ao bloquear'];
    }
}
