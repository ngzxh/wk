<?php
namespace app\common\widget;
use app\common\helpers\Identify;
use app\modules\doc\models\DocReal;
use app\modules\ucenter\models\User;
use yii\base\Widget;
use Yii;

class ShareWidget extends Widget
{

	public function init()
	{

	}

	public function run()
	{
        $view = defined('IN_WAP')&&IN_WAP==TRUE?'share/wap':'share/pc';
        //文档详情页显示佣金
        if(Yii::$app->controller->moduleName=='doc'&&isset($_GET['id']))
        {
            $id = intval($_GET['id']);
            $doc = DocReal::findOne($id);
            if(Yii::$app->controller->module->commissionconfig['on'])
            {
                $commission = (Yii::$app->controller->module->commissionconfig['doc_commission_level1_rate']/100)*$doc->coin_price.Yii::$app->controller->module->coinconfig['coin_name'];
                if(Identify::hasLogined())
                {
                    $temUserInfo = Identify::getUserInfo();
                    $tempUser = User::findOne($temUserInfo['user_id']);
                    if($tempUser&&$tempUser->vipInfo())
                    {
                        $vipSettings = $tempUser->vipSettings();
                        $vipcommissionConfig = $vipSettings;
                    }
                }
            }
        }

        return $this->render($view,['commission'=>$commission,'vipcommissionConfig'=>$vipcommissionConfig]);
	}
	

}