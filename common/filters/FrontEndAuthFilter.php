<?php
namespace app\common\filters;
use Yii;
use yii\base\ActionFilter;
class FrontEndAuthFilter extends ActionFilter
{
    public function beforeAction($action)
    {

        $refer_page =  Yii::$app->request->get(Yii::$app->params['referPageName'])?Yii::$app->request->get(Yii::$app->params['referPageName']):(\app\common\helpers\Cookie::getCookie(Yii::$app->params['referPageName'])?\app\common\helpers\Cookie::getCookie(Yii::$app->params['referPageName']):get_url());
        //未登录或COOKIE认证失败
        $identityInfo = Yii::$app->controller->getIdentityInfo();
        if(defined('IN_WAP')&&IN_WAP==TRUE)
        {
            $loginUrl = \app\common\components\SiteUrl::loginhome($refer_page);
        }
        else
        {
            $loginUrl = \app\common\components\SiteUrl::login($refer_page);
        }

        if(!empty($identityInfo)&&is_array($identityInfo))
        {

            if(sys_auth($identityInfo['cookieHash'],'DECODE')!=$identityInfo['user_name'])
            {
                Yii::$app->controller->showMessage(array('class'=>'warning','message'=>'您还没有登录，请先登录！','url'=>$loginUrl,'time'=>0));
                return false;
            }
        }
        else
        {
            Yii::$app->controller->showMessage(array('class'=>'warning','message'=>'您还没有登录，请先登录！','url'=>$loginUrl,'time'=>0));
            return false;

        }
        return true;

    }


}