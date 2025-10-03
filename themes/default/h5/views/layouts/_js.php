<?php
use app\common\helpers\Identify;
use app\common\helpers\Cookie;
use app\modules\ucenter\models\User;
$qqlogin_url = Yii::$app->runAction('openauth/qqloginurl');
//生成token
if(Identify::hasLogined()&&Cookie::getCookie(Yii::$app->params['access_token_name'])=='')
{
    $user_id = Identify::getUserInfo(null,'user_id');
    $tokenModel = User::getToken($user_id,REQUEST_FROM);
    //无效token，重新生成token
    if(!($tokenModel&&User::isValidToken($tokenModel->token)))
    {
        $user = User::findOne($user_id);
        $tokenModel = $user->generateAccessToken($user,REQUEST_FROM);
    }
    Cookie::setCookie(Yii::$app->params['access_token_name'],$tokenModel->token);
}
//如果手机端开启主动授权
if(Yii::$app->params['openauth']['openMpLogin']&&Yii::$app->params['openauth']['mpAutoLoginWap']&&check_micromsg()){
    $mploginResult = Yii::$app->runAction('openauth/mplogin');
    $wxloginUrl = $mploginResult['data']['url'];
    $wxloginUrl .= "&smooth=1";//增加无感登录标记
}
?>
<script type="text/javascript">
var charset = '<?php echo CHARSET;?>';
var api_url = '<?php echo API_URL;?>';
var app_url = '<?php echo APP_URL;?>';
var request_from = '<?php echo REQUEST_FROM;?>';
var qqlogin_url = '<?php echo $qqlogin_url;?>';
var wxlogin_url = '<?php echo $wxloginUrl;?>';
var current_url = '<?php echo get_url();?>';
var refer_page_name = '<?php echo Yii::$app->params['referPageName'];?>';
var refer_page = '<?php echo Yii::$app->request->get(Yii::$app->params['referPageName'])?Yii::$app->request->get(Yii::$app->params['referPageName']):(\app\common\helpers\Cookie::getCookie(Yii::$app->params['referPageName'])?\app\common\helpers\Cookie::getCookie(Yii::$app->params['referPageName']):(in_array(Yii::$app->controller->actionName,['register','login','loginhome'])?APP_URL:get_url()));?>';
var sharearg = '<?php echo \app\common\helpers\Cookie::getInitCls()->getCookie(Yii::$app->params['shareArgName'])?\app\common\helpers\Cookie::getInitCls()->getCookie(Yii::$app->params['shareArgName']):Yii::$app->request->get(Yii::$app->params['shareArgName'],'');?>';
var sharearg_name = '<?php echo Yii::$app->params['shareArgName'];?>';
var access_token_name = '<?php echo Yii::$app->params['access_token_name'];?>';
var access_token = '<?php echo Cookie::getCookie(Yii::$app->params['access_token_name'])?Cookie::getCookie(Yii::$app->params['access_token_name']):$tokenModel->token;?>';
var cert_timeout = '<?php echo Yii::$app->controller->module->smsconfig['certTimeOut'];?>';
var cert_validtime = '<?php echo Yii::$app->controller->module->smsconfig['certValidTime'];?>';
var open_imgvalid = '<?php echo Yii::$app->controller->module->smsconfig['open_imgvalid'];?>';
var first_login_way = '<?php echo Yii::$app->params['openauth']['firstLoginWay'];?>';
var open_mpsublogin = '<?php echo Yii::$app->params['openauth']['openMpSubLogin'];?>';
var fast_account_type = '<?php echo Yii::$app->params['openauth']['fastAccountType'];?>';
var common_account_type = '<?php echo Yii::$app->params['openauth']['commonAccountType'];?>';
var captcha_id = '<?php echo Yii::$app->params['capcha'];?>';//图形验证码隐藏域ID
var user_model_id = '<?php echo getSysconfigValue('default_user_model');?>';
var user_cert_type_id = '<?php echo getSysconfigValue('user_cert_type_id');?>';
var com_cert_type_id = '<?php echo getSysconfigValue('com_cert_type_id');?>';
var coin_name = '<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>';
var coin_recharge_rate = '<?php echo Yii::$app->controller->module->coinconfig['coin_recharge_rate'];?>';
var coin_recharge_discount_time = '<?php echo Yii::$app->controller->module->coinconfig['discount_end_date']?str_to_time(Yii::$app->controller->module->coinconfig['discount_end_date'])-TIMESTAMP:0;?>';
var coin_recharge_discount = '<?php echo (Yii::$app->controller->module->coinconfig['recharge_discount']>0&&Yii::$app->controller->module->coinconfig['discount_end_date']&&str_to_time(Yii::$app->controller->module->coinconfig['discount_end_date'])-TIMESTAMP>0)?Yii::$app->controller->module->coinconfig['recharge_discount']:1;?>';
var has_logined = <?php echo intval(Yii::$app->controller->hasLogined());?>;
var logout_url = '<?php echo \app\common\components\SiteUrl::logout();?>';
var openposter = <?php echo intval(Yii::$app->controller->module->posterconfig['open']);?>;
var logindown = <?php echo intval(Yii::$app->controller->module->docconfig['logindown']);?>;
var docname = '<?php echo Yii::$app->controller->module->docconfig['docname']; ?>';
var colname = '<?php echo Yii::$app->controller->module->docconfig['colname']; ?>';
<?php
//微信主动授权登录
if(Yii::$app->params['openauth']['openMpLogin']&&Yii::$app->params['openauth']['mpAutoLoginWap']&&check_micromsg()&&!Yii::$app->controller->hasLogined()&&strpos(get_url(),'scene_id')===false){ ?>
window.location.href=wxlogin_url;
<?php }?>

</script>

<?php
//引入JS API
if(check_micromsg()&&Yii::$app->params['mp']['mpAppId'])
{
    $args = array(
    'appId'=>Yii::$app->params['mp']['mpAppId'],
    'appSecret'=>Yii::$app->params['mp']['mpAppSecret'],
    'token'=>Yii::$app->params['mp']['mpToken'],
    );
    $weixin = new \app\components\WeiXin\WeiXin($args);
    $apiInfo = $weixin->init()->getJsApiTicket();
    echo  '<script type="text/javascript" src="'.SITE_PROTOCOL.'res.wx.qq.com/open/js/jweixin-1.6.0.js"></script>';
    include_once BASE_PATH."components".DIRECTORY_SEPARATOR."WeiXin".DIRECTORY_SEPARATOR."jsconfig.php";
    $wxshareUrl = get_url();
    //如果开启了分销
    if(\app\common\helpers\Identify::hasLogined()&&(Yii::$app->controller->module->commissionconfig['on']||Yii::$app->controller->module->posterconfig['on']))
    {
        $wxshareUrl = explode("?",$wxshareUrl);
        $wxshareUrl = $wxshareUrl[0];
        $data_id = \app\common\helpers\Identify::getUserInfo(NULL,'user_id');
        $table_name = \app\modules\ucenter\models\User::shortTableName();
        $shareLog = createShareNo($table_name,$data_id,$data_id);
        if(strpos($wxshareUrl,Yii::$app->params['shareArgName'])===false)
        {
            if(strpos($wxshareUrl,'?')===false)
            {
                $wxshareUrl .= "?".Yii::$app->params['shareArgName'].'='.$shareLog->share_no;
            }
            else
            {
                $wxshareUrl .= "&".Yii::$app->params['shareArgName'].'='.$shareLog->share_no;
            }

        }

    }
?>

<script>
//自定义分享
window.share_config = {
    "share": {
        "imgUrl": "<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['wapshortlogo']);?>",
        "desc" : "<?php echo Yii::$app->controller->module->baseconfig['slogan'];?>",
        "title" : document.title,
        "link": "<?php echo $wxshareUrl;?>",//分享出去后的链接，这里可以将链接设置为另一个页面。
        "success":function(){//分享成功后的回调函数

        },
        'cancel': function () {
            // 用户取消分享后执行的回调函数
        }
    }
};
wx.ready(function () {
    wx.onMenuShareAppMessage(share_config.share);//分享给好友
    wx.onMenuShareTimeline(share_config.share);//分享到朋友圈
    wx.onMenuShareQQ(share_config.share);//分享给手机QQ
});
</script>

<?php } ?>




