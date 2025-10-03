<?php
namespace app\modules\doc\widget;
use app\modules\ucenter\models\User;
use yii\base\Widget;
use Yii;
class RecwriterWidget extends Widget
{

    public $doc;
    public function init()
    {

    }

    public function run()
    {
        $userList = User::find()->where("is_lock=0 and is_delete=0 and disabled=0 and open_upload=1")->orderBy(['amount_coin_income'=>SORT_DESC])->limit(6)->all();
        if(count($userList)>0)
        {
            return $this->render('recwriter',['userList'=>$userList]);
        }
    }



}