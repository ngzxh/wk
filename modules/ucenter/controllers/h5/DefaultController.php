<?php
namespace app\modules\ucenter\controllers\h5;
use yii\db\Query;
use app\common\controllers\UController;
use app\modules\doc\models\DocPaylog;
use app\modules\doc\models\DocReal;
use app\modules\shopping\models\ShoppingOrder;
use app\common\helpers\Identify;
use app\common\helpers\Cookie;
use app\common\components\SiteUrl;
use app\components\WeiXin\WeiXin;
use app\common\components\Wallet;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserFavorite;
use app\modules\ucenter\models\UserOpenAuth;
use app\modules\ucenter\models\UserCoinLog;
use app\modules\ucenter\models\UserMoneyLog;
use app\modules\ucenter\models\UserPointLog;
use app\modules\ucenter\models\UserApplyCert;
use app\modules\ucenter\models\UserWithdraw;
use app\modules\ucenter\models\Message;
use app\modules\ucenter\models\MessageRead;
use app\modules\ucenter\models\ShareLog;
use app\modules\cms\models\Page;
use yii\data\Pagination;
use Yii;

class DefaultController extends UController
{

    public $layout = 'main';
    public function behaviors()
    {
        parent::behaviors();
        return [
            [
                'class' => 'app\common\filters\FrontEndAuthFilter',
                'except' => ['loginhome','login','register','forgetpwd','mplogin','automplogin','bindmp']
            ],
            [
                'class' => 'app\common\filters\FrontEndLoginedFilter',
                'only' => ['loginhome','login','register']
            ],
            [
                'class' => 'app\common\filters\FrontEndTokenFilter',
                'except' => ['loginhome','login','register','forgetpwd','mplogin','automplogin','bindmp']
            ],
        ];
    }

    public function actionIndex()
    {
        $docpayNum = DocPaylog::find()->where("user_id=".$this->userInfo['user_id'])->count();
        $orderNum = ShoppingOrder::find()->where("user_id=".$this->userInfo['user_id']." and status>0")->count();
        $favorNum = UserFavorite::find()->where("user_id=".$this->userInfo['user_id']." and table_name='doc_real'")->count();
        $inviteNum = User::find()->where("referer_id=".$this->userInfo['user_id'])->count();
        return  $this->render('index',array('title'=>'用户中心 - '.Yii::$app->controller->module->baseconfig['brand'],'docpayNum'=>$docpayNum,'orderNum'=>$orderNum,'favorNum'=>$favorNum,'inviteNum'=>$inviteNum));
    }

    public function actionLoginhome()
    {
        $homeLogin = false;
        //生成微信登录链接
        if(Yii::$app->params['openauth']['openMpLogin']&&check_micromsg()){
            $mploginResult = Yii::$app->runAction('openauth/mplogin');
            $wxloginUrl = $mploginResult['data']['url'];
            $homeLogin = true;
        }
        if(!$homeLogin&&Yii::$app->params['openauth']['m_openQqLogin'])
        {
            $homeLogin = true;
        }

        if($homeLogin)
        {
            return  $this->render('loginhome',array('登录 - '.Yii::$app->controller->module->baseconfig['brand'],
                'wxloginUrl'=>$wxloginUrl));
        }
        else
        {
            echo "<script>";
            echo "window.location.href='".SiteUrl::login()."';";
            echo "</script>";
        }

    }




    //公众号登录(对接PC扫码登录)
    public function actionMplogin()
    {
        if(!check_micromsg())
        {
            exit('请使用微信操作');
        }

        if(Identify::hasLogined())
        {
            Identify::logout();
            Cookie::deleteCookie(Yii::$app->params['access_token_name']);
            Cookie::deleteCookie(Yii::$app->params['referPageName']);
            Cookie::deleteCookie(Yii::$app->params['shareArgName']);
            echo "<script>";
            echo "window.location.reload();";
            echo "</script>";
        }

        $state = Yii::$app->request->get('state');
        $scene_id = Yii::$app->request->get('scene_id');
        $redirect = Yii::$app->request->get('redirect');
        $smooth = Yii::$app->request->get('smooth');
        //PC端传绑定操作标识符,先执行登录
        $uauth = Yii::$app->request->get('uauth');
        if(!empty($uauth))
        {
            $user_id = sys_auth($uauth,'DECODE');
        }
        $args = array(
            'appId'=>Yii::$app->params['openauth']['mpAppId'],
            'appSecret'=>Yii::$app->params['openauth']['mpAppSecret'],
            'token'=>Yii::$app->params['openauth']['mpToken'],
        );
        $weixin = new WeiXin($args);
        $weixin->init();
        if($state=='MR8888')
        {
            if(isset($_GET['code'])&&$_GET['code']!=''&&$smooth==1)//此处为配合主动授权登录，实现无感登录
            {
                $userInfo = $weixin->getOauthAccessToken($_GET['code']);
                if(empty($userInfo['nick_name']))$userInfo['nick_name'] = Yii::$app->params['defaultNickName'];
            }
            else
            {
                $userInfo =  $weixin->getWebAuthUserInfo();
            }
            if(Yii::$app->params['openauth']['openUnionId']==1&&$userInfo['unionid'])
            {
                $existAuth = UserOpenAuth::find()->where("app_unionname='wx' and app_unionid='".$userInfo['unionid']."'")->orderBy(['id'=>SORT_DESC])->one();
            }
            if(empty($existAuth)){
                $existAuth = UserOpenAuth::find()->where("app_uid='".$userInfo['openid']."' and app='mp'")->one();
            }


            if($existAuth)
            {
                $existAuth->scene_id = $scene_id;
                if(empty($existAuth->app_unionid))$existAuth->app_unionid = $userInfo['unionid']?$userInfo['unionid']:'';
                $existAuth->user_info = base64_encode(array2string($userInfo));
                if($user_id)$existAuth->user_id = $user_id;
                $existAuth->save();
                if(!empty($existAuth->share_no))
                {
                    Cookie::setCookie(Yii::$app->params['shareArgName'],$existAuth->share_no,365*24*3600);
                }
                //删除无用记录
                UserOpenAuth::deleteAll("scene_id='$scene_id' and app_uid='0'");
                $hash = $existAuth->hash;
            }
            else
            {
                $userOpenAuth = UserOpenAuth::find()->where("scene_id='$scene_id' and app_uid='0'")->orderBy(['id'=>SORT_DESC])->one();
                if($userOpenAuth)
                {
                    $userOpenAuth->app_uid = $userInfo['openid'];
                    $userOpenAuth->user_info = base64_encode(array2string($userInfo));
                    $userOpenAuth->hash = md5($userOpenAuth->app.$userInfo['openid']);
                    if(empty($userOpenAuth->app_unionid))$userOpenAuth->app_unionid = $userInfo['unionid']?$userInfo['unionid']:'';
                    if($user_id)$userOpenAuth->user_id = $user_id;
                    if(!$userOpenAuth->save())
                    {
                        exit($userOpenAuth->returnFirstError());
                    }
                    if(!empty($userOpenAuth->share_no))
                    {
                        Cookie::setCookie(Yii::$app->params['shareArgName'],$userOpenAuth->share_no,365*24*3600);
                    }

                }
                $hash = $userOpenAuth->hash;
            }
            $redirectUrl = SiteUrl::bindMp($hash);
            header("Location:$redirectUrl");
        }
        else
        {
            Cookie::setCookie('mplogin_scene_id',$scene_id);
            $redirectUrl = urlencode(get_url());
            if($smooth==1)//无感登录
            {
                $authUrl = $weixin->getWebAuthUrl($redirectUrl,'snsapi_base','MR8888');
            }
            else
            {
                $authUrl = $weixin->getWebAuthUrl($redirectUrl,$scope='snsapi_userinfo',$state='MR8888');
            }
            if($redirect==1)//手机端点击直接跳转
            {
                echo "<script>";
                echo "window.location.href='".$authUrl."'";
                echo "</script>";
            }
            else//PC端扫码后，显示停留页面
            {
                return $this->render('mplogin',array('title'=>'微信登录 - '.Yii::$app->controller->module->baseconfig['brand'],'authUrl'=>$authUrl));
            }

        }

    }

    //绑定公众号登录
    public function actionBindmp()
    {
        $hash = Yii::$app->request->get(Yii::$app->params['authHashName']);
        $refer_repage = Cookie::getCookie(Yii::$app->params['referPageName'])?Cookie::getCookie(Yii::$app->params['referPageName']):Yii::$app->request->get(Yii::$app->params['referPageName'],SiteUrl::home());
        if($hash){
            $userOpenAuth = UserOpenAuth::find()->where("hash='".$hash."'")->one();
            if(!$userOpenAuth->user_id)
            {
                if(Identify::hasLogined())//已登录用户，执行绑定操作
                {
                    $userOpenAuth->user_id = Identify::getUserInfo(NULL,'user_id');
                    $userOpenAuth->save();
                    $this->showMessage(array('class'=>'success','message'=>'绑定成功','time'=>2000,'url'=>SiteUrl::bindaccount()));
                }
                else
                {
                    //生成新用户
                    $newUser = Identify::createUser($userOpenAuth,getSysconfigValue('default_user_model'));
                    if($newUser)
                    {
                        $userOpenAuth->user_id = $newUser->user_id;
                        $userOpenAuth->save();
                        ob_clean();
                        $newUser->generateAccessToken($newUser,REQUEST_FROM);
                        Identify::doLogin($newUser);
                        $this->showMessage(array('class'=>'success','message'=>'登录成功','url'=>$refer_repage,'time'=>2000));
                    }
                    else
                    {
                        exit('登录失败');
                    }
                }
            }
            else
            {
                if(!Identify::hasLogined())
                {
                    $user = User::find()->where("user_id='".$userOpenAuth->user_id."'")->one();
                    if($user->is_lock)
                    {

                        exit('你的账号已被锁定，请联系管理员');
                    }
                    if($user->disabled)
                    {

                        exit('你的账号已被禁用，请联系管理员');
                    }
                    if($user->is_delete)
                    {

                        exit('账号被永久禁用，请联系管理员');
                    }
                    ob_clean();
                    $wxuserinfo = string2array(base64_decode($userOpenAuth->user_info));
                    if(!empty($wxuserinfo['nick_name'])&&($user->nick_name==Yii::$app->params['defaultNickName']||$user->nick_name==''))
                    {
                        $user->nick_name = strval($wxuserinfo['nick_name']);
                        $user->avatar =  strval($wxuserinfo['avatar']);
                        $user->save();
                    }
                    $user->generateAccessToken($user,REQUEST_FROM);
                    Identify::doLogin($user);
                    $this->showMessage(array('class'=>'success','message'=>'登录成功', 'url'=>$refer_repage,'time'=>0));

                }
                else
                {
                    if(Identify::getUserInfo(NULL,'user_id')!=$userOpenAuth->user_id)
                    {

                        $this->showMessage(array('class'=>'danger','message'=>'微信已有绑定用户，无法绑定当前用户','url'=>SiteUrl::bindaccount(),'time'=>2000),1);

                    }
                    $this->showMessage(array('class'=>'success','message'=>'登录成功', 'url'=>$refer_repage,'time'=>0));
                }
            }
        }
        else
        {
            $this->showMessage(array('class'=>'success','message'=>'登录成功','url'=>$refer_repage,'time'=>0));
        }



    }


    //用户退出
    public function actionLogout()
    {
        Identify::logout();
        Cookie::deleteCookie(Yii::$app->params['access_token_name']);
        Cookie::deleteCookie(Yii::$app->params['referPageName']);
        Cookie::deleteCookie(Yii::$app->params['shareArgName']);
        $this->showMessage(array('message'=>'您已安全退出','url'=>SiteUrl::home(),'time'=>2000));
    }

    //用户登录
    public function actionLogin()
    {
        if(Yii::$app->params['openauth']['commonAccountType']=='mobile'){
            $commonTips = '请输入手机号';
            $layVerify = 'required|phone|number';
        }
        else if(Yii::$app->params['openauth']['commonAccountType']=='email'){
            $commonTips = '请输入邮箱';
            $layVerify = 'required|email';
        }else if(Yii::$app->params['openauth']['commonAccountType']=='all'){
            $commonTips = '请输入手机号或邮箱';
            $layVerify = 'required';
        }


        $agreements = Page::findOne(getSysconfigValue('user_agreements_cat_id'));
        $privacy = Page::findOne(getSysconfigValue('privacy_agreements_cat_id'));
        return $this->render('login',array('title'=>'登录 - '.Yii::$app->controller->module->baseconfig['brand'],'agreements'=>$agreements,'privacy'=>$privacy,'commonTips'=>$commonTips,'layVerify'=>$layVerify));
    }

    //用户注册
    public function actionRegister()
    {

        $agreements = Page::findOne(getSysconfigValue('user_agreements_cat_id'));
        return $this->render('register',array('title'=>'注册账号 - '.Yii::$app->controller->module->baseconfig['brand'],'agreements'=>$agreements));

    }

    //找回密码
    public function actionForgetpwd()
    {
        if(Yii::$app->params['openauth']['commonAccountType']=='mobile'){
            $commonTips = '手机号';
        }
        else if(Yii::$app->params['openauth']['commonAccountType']=='email'){
            $commonTips = '邮箱';
        }else if(Yii::$app->params['openauth']['commonAccountType']=='all'){
            $commonTips = '手机号/邮箱';
        }

        return $this->render('forgetpwd',array('title'=>'找回密码 - '.Yii::$app->controller->module->baseconfig['brand'],'commonTips'=>$commonTips));
    }


    //我的下载
    public function actionDocpaylog()
    {
        $subQuery = DocPaylog::find()
            ->where(['user_id' => $this->userInfo['user_id']]);
        $query = (new Query())
            ->from(['paylog' => $subQuery]) // 在这里使用了子查询
            ->leftJoin(['doc' => DocReal::tableName()], 'paylog.doc_id = doc.id')
            ->select('paylog.*,doc.title,doc.thumb,doc.description,doc.coin_price,doc.doc_type,doc.ext,doc.views,doc.downs,doc.id as data_id');
        $params = Yii::$app->request->get('DocReal',[]);
        $query = mergeParams($query,$params);
        $countQuery = clone $query;
        //分页
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $dataList = [];
        $resultList =  $query->orderBy(['create_time' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();

        foreach($resultList as $result)
        {
            $result['table_name'] = 'doc_real';
            $url = getContentLink($result);
            $dataList[] = array('log_id'=>$result['log_id'],'title'=>$result['title'],'desc'=>$result['description'],'url'=>$url,'thumb'=>$result['thumb'],'views'=>$result['views'],'downs'=>$result['downs'],'ext'=>$result['ext'],'coin_num'=>$result['coin_num'],'coin_price'=>$result['coin_price'],'create_time'=>get_date($result['create_time'],'Y-m-d H:i'));
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_docpaylog',array('title'=>'我的下载 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
        else
        {
            return $this->render('docpaylog',array('title'=>'我的下载 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }

    }


    //我的钱包
    public function actionWallet()
    {

        $coinInfo = explode(".",Yii::$app->controller->userInfo['coin']);
        $moneyInfo = explode(".",Yii::$app->controller->userInfo['money']);
        $pointInfo = explode(".",Yii::$app->controller->userInfo['point']);
        return $this->render('wallet',array('title'=>'我的钱包 - '.Yii::$app->controller->module->baseconfig['brand'],'coinInfo'=>$coinInfo,'moneyInfo'=>$moneyInfo,'pointInfo'=>$pointInfo));
    }

    //金币明细
    public function actionCoinlog()
    {
        $type = Yii::$app->request->get('type',1);
        $query = UserCoinLog::find();
        $params = Yii::$app->request->get('UserCoinLog',[]);
        $initParams = ['user_id'=>$this->userInfo['user_id']];
        if($type==1)
        {
            $otherParams = [['=', 'field', 'coin']];
        }
        else
        {
            $otherParams = [['=', 'field', 'coin_income']];
        }
        $query = mergeParams($query,$params,$initParams,$otherParams);
        $countQuery = clone $query;
        //分页
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $dataList = [];
        $resultList =  $query->orderBy(['create_time' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();
        foreach($resultList as $result)
        {
            $dataList[] = array('id'=>$result->id,'before_num'=>$result->before_num,'after_num'=>$result->after_num,'change_num'=>($result->change_type==1?'+':'-').$result->change_num,'change_type'=>$result->change_type,'create_time'=>get_date($result->create_time,'Y-m-d'),'bak'=>$result->bak);
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_coinlog',array('title'=>Yii::$app->controller->module->coinconfig['coin_name'].'明细 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize,'type'=>$type));
        }
        else
        {
            return $this->render('coinlog',array('title'=>Yii::$app->controller->module->coinconfig['coin_name'].'明细 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize,'type'=>$type));
        }
    }

    //余额明细
    public function actionMoneylog()
    {
        $query = UserMoneyLog::find();
        $params = Yii::$app->request->get('UserMoneyLog',[]);
        $initParams = ['user_id'=>$this->userInfo['user_id']];
        $otherParams = [['>','status',0]];
        $query = mergeParams($query,$params,$initParams,$otherParams);
        $countQuery = clone $query;
        //分页
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $dataList = [];
        $resultList =  $query->orderBy(['create_time' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();
        foreach($resultList as $result)
        {
            $dataList[] = array('id'=>$result->id,'before_num'=>$result->before_num,'after_num'=>$result->after_num,'change_num'=>($result->change_type==1?'+':'-').$result->change_num,'change_type'=>$result->change_type,'create_time'=>get_date($result->create_time,'Y-m-d'),'bak'=>$result->bak);
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_moneylog',array('title'=>'余额明细 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
        else
        {
            return $this->render('moneylog',array('title'=>'余额明细 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
    }

    //积分明细
    public function actionPointlog()
    {
        $query = UserPointLog::find();
        $initParams = ['user_id'=>$this->userInfo['user_id']];
        $params = Yii::$app->request->get('UserPointLog',[]);
        $query = mergeParams($query,$params,$initParams);
        $countQuery = clone $query;
        //分页
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $dataList = [];
        $resultList =  $query->orderBy(['create_time' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();

        foreach($resultList as $result)
        {
            $dataList[] = array('id'=>$result->id,'before_num'=>$result->before_num,'after_num'=>$result->after_num,'change_num'=>($result->change_type==1?'+':'-').$result->change_num,'change_type'=>$result->change_type,'create_time'=>get_date($result->create_time,'Y-m-d'),'bak'=>$result->bak);
        }
        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_pointlog',array('title'=>Yii::$app->controller->module->pointconfig['point_name'].'明细 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
        else
        {
            return $this->render('pointlog',array('title'=>Yii::$app->controller->module->pointconfig['point_name'].'明细 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
    }

    //金币充值
    public function actionCoincharge()
    {
        $coin_name = Yii::$app->controller->module->coinconfig['coin_name'];
        $coin_recharge_rate = Yii::$app->controller->module->coinconfig['coin_recharge_rate'];
        $chargenums = explode(",",Yii::$app->controller->module->coinconfig['chargenums']);
        $default_chargenum = Yii::$app->controller->module->coinconfig['default_chargenum'];
        return $this->render('coincharge',array('title'=>$coin_name.'充值 -'.Yii::$app->controller->module->baseconfig['brand'],'coin_name'=>$coin_name,'coin_recharge_rate'=>$coin_recharge_rate,'return_url'=>Yii::$app->request->get(Yii::$app->params['referPageName'])?Yii::$app->request->get(Yii::$app->params['referPageName']):SiteUrl::wallet(),'chargenums'=>$chargenums,'default_chargenum'=>$default_chargenum));
    }

    //积分兑换
    public function actionPoint2coin()
    {

        return $this->render('point2coin',array('title'=>Yii::$app->controller->module->pointconfig['point_name'].'兑换 - '.Yii::$app->controller->module->baseconfig['brand']));
    }

    //购买记录
    public function actionMyorder()
    {
        $query = ShoppingOrder::find();
        $initParams = ['user_id'=>$this->userInfo['user_id'],'parent_order_id'=>0];
        $params = Yii::$app->request->get('ShoppingOrder',[]);
        $otherParams = [
            ['>', 'status', 0],
        ];
        $query = mergeParams($query,$params,$initParams,$otherParams);
        $countQuery = clone $query;
        //分页
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $dataList = [];
        $resultList =  $query->orderBy(['order_id' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();

        foreach($resultList as $result)
        {
            $orderInfo = array(
                'order_id'=>$result->order_id,
                'order_sn'=>$result->order_sn,
                'pay_credit'=>$result->pay_credit,
                'total_price'=>$result->total_price,
                'remark'=>$result->remark,
                'create_time'=>get_date($result->create_time,'Y-m-d H:i'),
                'pay_time'=>get_date($result->pay_time,'Y-m-d H:i'),
                'pay_method'=>$result->pay_method,
                'is_virtual'=>$result->is_virtual,
                'status'=>$result->status,
                'typename'=>$result->typename,
                'goodslist'=>$result->goodslist,
            );

            $dataList[] = $orderInfo;
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_myorder',array('title'=>'购买记录 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
        else
        {
            return $this->render('myorder',array('title'=>'购买记录 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }

    }

    //我的收藏
    public function actionMyfavorite()
    {
        $searchModelName = 'DocReal';
        $searchModel = new DocReal();
        $table_name = Yii::$app->request->get('table_name','doc_real');
        $subQuery = UserFavorite::find()
            ->where(['user_id' => $this->userInfo['user_id'],'table_name'=>$table_name]);
        $query = (new Query())
            ->from(['favorite' => $subQuery]) // 在这里使用了子查询
            ->leftJoin(['content' => Yii::$app->db->tablePrefix.$table_name], 'favorite.data_id = content.id')
            ->select('favorite.id as favorid ,favorite.table_name,favorite.data_id,favorite.create_time as favortime,content.*');
        //配合搜索，这里找了个通用表名
        $params = Yii::$app->request->get($searchModelName,[]);
        $query = mergeParams($query,$params,[],[['!=','table_name','user']]);
        $countQuery = clone $query;
        //分页
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $dataList = [];
        $resultList =  $query->orderBy(['favortime' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();

        foreach($resultList as $result)
        {
            $url = getContentLink($result);
            $dataList[] = array('id'=>$result['favorid'],'title'=>$result['title'],'desc'=>$result['description'],'url'=>$url,'thumb'=>$result['thumb'],'views'=>$result['views'],'downs'=>$result['downs'],'ext'=>$result['ext'],'coin_price'=>$result['coin_price'],'create_time'=>get_date($result['favortime'],'Y-m-d H:i'));
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_myfavorite',array('title'=>'我的收藏 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
        else
        {
            return $this->render('myfavorite',array('title'=>'我的收藏 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
    }

    //我的消息
    public function actionMymsg()
    {
        $type = Yii::$app->request->get('type',0);

        //系统消息数量统计
        $sysmsgCount = Message::find()->where("message_type=1")->count();
        $delsysmsgCount = MessageRead::find()->where("user_id=".$this->userInfo['user_id']." and is_delete=1")->count();
        $sysmsgCount -= $delsysmsgCount;
        //站内信数量统计
        $commsgCount = Message::find()->where("message_type=0 and to_user=".$this->userInfo['user_id']." and to_delete=0")->count();

        //已读站内信
        $comreadedIds = Yii::$app->db->createCommand("SELECT m_id FROM {{%message}} where message_type=0 and to_user=".$this->userInfo['user_id']." and have_read=1 and to_delete=0")->queryColumn();
        //已读系统消息
        $sysreadedIds = Yii::$app->db->createCommand("SELECT m_id FROM {{%message_read}} where user_id=".$this->userInfo['user_id']." and is_delete=0")->queryColumn();
        $readedIds = array_merge($comreadedIds,$sysreadedIds);
        //已删除站内信
        $comdelIds = Yii::$app->db->createCommand("SELECT m_id FROM {{%message}} where message_type=0 and to_user=".$this->userInfo['user_id']." and to_delete=1")->queryColumn();
        //已删除系统消息
        $sysdelIds = Yii::$app->db->createCommand("SELECT m_id FROM {{%message_read}} where user_id=".$this->userInfo['user_id']."  and is_delete=1")->queryColumn();
        $delIds = array_merge($comdelIds,$sysdelIds);

        $query = Message::find();
        $initParams = $type==1?[]:['to_user'=>$this->userInfo['user_id']];
        $otherParams = [['=','message_type',$type]];
        if(!empty($delIds))$otherParams[] = ['not in','m_id',$delIds];
        $params = Yii::$app->request->get('Message',[]);
        $query = mergeParams($query,$params,$initParams,$otherParams);
        $countQuery = clone $query;
        //分页
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $dataList = [];
        $resultList =  $query->orderBy(['sent_time' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();
        foreach($resultList as $result)
        {
            $dataList[] = array(
                'm_id'=>$result->m_id,
                'subject'=>$result->subject,
                'content'=>$result->content,
                'sent_time'=>get_date($result->sent_time,'Y-m-d H:i'),
            );
        }
        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_mymsg',array('title'=>'我的消息 - '.Yii::$app->controller->module->baseconfig['brand'],'sysmsgCount'=>$sysmsgCount,'commsgCount'=>$commsgCount,'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize,'type'=>$type,'readedIds'=>$readedIds));
        }
        else
        {
            return $this->render('mymsg',array('title'=>'我的消息 - '.Yii::$app->controller->module->baseconfig['brand'],'sysmsgCount'=>$sysmsgCount,'commsgCount'=>$commsgCount,'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize,'type'=>$type,'readedIds'=>$readedIds));
        }


    }

    //提现账户
    public function actionSetbank()
    {
        if(!$this->userInfo['cert_'.getSysconfigValue('com_cert_type_id')]&&!$this->userInfo['cert_'.getSysconfigValue('user_cert_type_id')])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无操作权限，请进行实名认证','url'=>SiteUrl::certindex(),'time'=>2000),1);
        }
        $type = Yii::$app->request->get('type',1);
        //获取认证名称
        $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('com_cert_type_id'))->one();
        if($certModel)
        {
            $certInfo = string2array($certModel->cert_info);
            $real_name = $certInfo['com_name'];
        }
        else
        {
            $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('user_cert_type_id'))->one();
            $certInfo = string2array($certModel->cert_info);
            $real_name = $certInfo['real_name'];
        }
        $bankTypes = getSysconfigValue('bank_type');
        return $this->render('setbank',array('title'=>'提现账户 - '.Yii::$app->controller->module->baseconfig['brand'],'type'=>$type,'real_name'=>$real_name,'userInfo'=>$this->userInfo,'bankTypes'=>$bankTypes));
    }


    //我的账户
    public function actionAccount()
    {

        $model = User::findOne($this->userInfo['user_id']);
        return $this->render('account',array('title'=>'账户设置 - '.Yii::$app->controller->module->baseconfig['brand'],'model'=>$model));
    }

    //个人资料
    public function actionMyinfo()
    {

        $model = User::findOne($this->userInfo['user_id']);
        return $this->render('myinfo',array('title'=>'个人资料 - '.Yii::$app->controller->module->baseconfig['brand'],'model'=>$model));
    }

    //修改密码
    public function actionChangepwd()
    {

        return $this->render('changepwd',array('title'=>'修改密码 - '.Yii::$app->controller->module->baseconfig['brand']));
    }

    //认证主页
    public function actionCertindex()
    {
        $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('user_cert_type_id'))->one();
        $certcomModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('com_cert_type_id'))->one();
        if($this->userInfo['cert_'.getSysconfigValue('user_cert_type_id')]||$certModel)
        {
            Yii::$app->controller->redirect(SiteUrl::certuser());
        }

        if($this->userInfo['cert_'.getSysconfigValue('com_cert_type_id')]||$certcomModel)
        {
            Yii::$app->controller->redirect(SiteUrl::certorg());
        }
        return $this->render('certindex',array('title'=>'实名认证 - '.Yii::$app->controller->module->baseconfig['brand']));
    }

    public function actionCertuser()
    {

        $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('user_cert_type_id'))->one();
        if($certModel)$certInfo = string2array($certModel->cert_info);
        return  $this->render('certuser',array('title'=>'个人认证 - '.Yii::$app->controller->module->baseconfig['brand'],'certInfo'=>$certInfo,'certModel'=>$certModel));
    }

    public function actionCertorg()
    {

        $certModel = UserApplyCert::find()->where("user_id=".$this->userInfo['user_id']." and cert_type=".getSysconfigValue('com_cert_type_id'))->one();
        if($certModel)$certInfo = string2array($certModel->cert_info);
        return  $this->render('certorg',array('title'=>'企业认证 - '.Yii::$app->controller->module->baseconfig['brand'],'certInfo'=>$certInfo,'certModel'=>$certModel));
    }

    public function actionIncome()
    {
        $timeList = getTimeList(1);
        //今日金币收益
        $todayCoinIncome = UserCoinLog::find()->where("user_id=".$this->userInfo['user_id']." and change_type=1 and field='coin_income' and (create_time>=".$timeList['dayStart']." and create_time<=".$timeList['dayEnd'].")")->sum('change_num');
        //今日现金收益
        $todayMoneyIncome = UserMoneyLog::find()->where("user_id=".$this->userInfo['user_id']." and change_type=1 and field='money' and (create_time>=".$timeList['dayStart']." and create_time<=".$timeList['dayEnd'].") and status=1")->sum('change_num');
        $coinInfo = explode(".",Yii::$app->controller->userInfo['coin_income']);
        $moneyInfo = explode(".",Yii::$app->controller->userInfo['money']);
        return  $this->render('income',array('title'=>'我的收益 - '.Yii::$app->controller->module->baseconfig['brand'],'todayCoinIncome'=>$todayCoinIncome,'todayMoneyIncome'=>$todayMoneyIncome,'coinInfo'=>$coinInfo,'moneyInfo'=>$moneyInfo));
    }

    //金币兑换
    public function actionCoin2money()
    {

        return $this->render('coin2money',array('title'=>Yii::$app->controller->module->coinconfig['coin_name'].'兑换 - '.Yii::$app->controller->module->baseconfig['brand']));
    }



    //提现
    public function actionWithdraw()
    {
        if(!$this->userInfo['cert_'.getSysconfigValue('com_cert_type_id')]&&!$this->userInfo['cert_'.getSysconfigValue('user_cert_type_id')])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无操作权限，请进行实名认证','url'=>SiteUrl::certindex(),'time'=>2000),1);
        }

        if(!$this->userInfo['alipay_account']&&!$this->userInfo['bank_no'])
        {
            $this->showMessage(array('class'=>'error','message'=>'您暂无操作权限，请设置提现账户','url'=>SiteUrl::setbank(),'time'=>2000),1);
        }
        $tab = Yii::$app->request->get('tab',1);
        $bankTypes = getWithdrawBank($this->userInfo);
        if($tab==2)
        {
            $query = UserWithdraw::find();
            $initParams = ['user_id'=>$this->userInfo['user_id']];
            $params = Yii::$app->request->get('UserWithdraw',[]);
            $query = mergeParams($query,$params,$initParams);
            $countQuery = clone $query;
            //分页
            $currentPage = Yii::$app->request->get('page',1);
            $pageSize = 10;//每页显示数量
            $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
            //获取当前页内容
            $dataList = [];
            $resultList =  $query->orderBy(['create_time' => SORT_DESC])
                ->offset($pages->offset)
                ->limit($pages->limit)
                ->all();
            foreach($resultList as $result)
            {
                $dataList[] = array(
                    'id'=>$result->id,
                    'title'=>$result->title,
                    'real_name'=>$result->real_name,
                    'account'=>$result->account,
                    'money'=>$result->money,
                    'fee'=>$result->fee,
                    'real_money'=>$result->real_money,
                    'process_result_v'=>$result->process_result,
                    'process_result'=>getSysconfigValue('withdraw_process_result',$result->process_result)?getSysconfigValue('withdraw_process_result',$result->process_result):'待处理',
                    'bak'=>$result->bak,
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i'),
                    'process_time'=>$result->process_time>0?get_date($result->process_time,'Y-m-d H:i'):''
                );
            }
            if (Yii::$app->request->isAjax) {
                return $this->renderPartial('ajax_withdraw',array('dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
            }
            else
            {
                return $this->render('withdraw',array('title'=>'申请提现 - '.Yii::$app->controller->module->baseconfig['brand'],'tab'=>$tab,'bankTypes'=>$bankTypes,'userInfo'=>$this->userInfo,'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
            }
        }
        else
        {
            return $this->render('withdraw',array('title'=>'申请提现 - '.Yii::$app->controller->module->baseconfig['brand'],'tab'=>$tab,'bankTypes'=>$bankTypes,'userInfo'=>$this->userInfo));
        }


    }

    //我的推广
    public function actionMyinvite()
    {
        $tab = Yii::$app->request->get('tab',1);
        $table_name = 'user';
        $data_id = $this->userInfo['user_id'];
        $shareLog = ShareLog::find()->where("table_name='".$table_name."' and data_id=".$data_id." and agent_id = ".$data_id)->one();
        if(empty($shareLog))
        {
            $shareLog = new ShareLog();
            $shareLog->table_name = $table_name;
            $shareLog->data_id = $data_id;
            $shareLog->agent_id = $data_id;
            $shareLog->share_no = getShareNo();
            $shareLog->create_time = TIMESTAMP;
            $shareLog->status = 1;
            $shareLog->save();
        }
        $shareUrl = SiteUrl::home($shareLog->share_no);
        if($tab==2)
        {
            $query = User::find();
            $initParams = ['referer_id'=>$this->userInfo['user_id']];
            $params = Yii::$app->request->get('User',[]);
            $query = mergeParams($query,$params,$initParams);
            $countQuery = clone $query;
            $currentPage = Yii::$app->request->get('page',1);
            $pageSize = 10;//每页显示数量
            $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
            //获取当前页内容
            $dataList = [];
            $resultList =  $query->orderBy(['register_time' => SORT_DESC])
                ->offset($pages->offset)
                ->limit($pages->limit)
                ->all();
            foreach($resultList as $result)
            {
                $avatar = Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($result->user_id,$result->avatar),200,200);
                $nick_name = Yii::$app->controller->getOwnername($result->user_id,$result->nick_name);
                $dataList[] = array(
                    'user_id'=>$result->user_id,
                    'nick_name'=>$nick_name,
                    'avatar'=>$avatar,
                    'register_time'=>get_date($result->register_time,'Y-m-d H:i')
                );
            }
            if (Yii::$app->request->isAjax) {
                return $this->renderPartial('ajax_myinvite',array('dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
            }
            else
            {
                return $this->render('myinvite',array('title'=>'我的推广 - '.Yii::$app->controller->module->baseconfig['brand'],'shareUrl'=>$shareUrl,'tab'=>$tab,'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
            }

        }
        else
        {
            $inviteNum = User::find()->where("referer_id = ".$this->userInfo['user_id'])->count();
            return $this->render('myinvite',array('title'=>'我的推广 - '.Yii::$app->controller->module->baseconfig['brand'],'shareUrl'=>$shareUrl,'tab'=>$tab,'inviteNum'=>$inviteNum));
        }
    }


    //联系我们
    public function actionContact()
    {
        return $this->render('contact',array('title'=>'联系我们 - '.Yii::$app->controller->module->baseconfig['brand']));
    }


    //账号绑定
    public function actionBindaccount()
    {

        $model = User::findOne($this->userInfo['user_id']);
        $bindWx = UserOpenAuth::find()->where("user_id=".$this->userInfo['user_id']." and app='mp'")->one();
        $bindQq = UserOpenAuth::find()->where("user_id=".$this->userInfo['user_id']." and app='qq'")->one();
        $bindMpmsg = UserOpenAuth::find()->where("user_id=".$this->userInfo['user_id']." and app='mpmsg'")->one();

        //生成微信绑定链接
        if(Yii::$app->params['openauth']['openMpLogin']&&check_micromsg()&&!$bindWx){
            $mploginResult = Yii::$app->runAction('openauth/mplogin');
            $scene_id = $mploginResult['data']['scene_id'];
            $tobindMpUrl = SiteUrl::tobindmp($scene_id);
        }

        //生成微信消息绑定链接
        if(Yii::$app->params['mp']['openmsg']&&check_micromsg()&&!$bindMpmsg){
            $mpmsgResult = Yii::$app->runAction('openauth/mpmsg');
            $msgscene_id = $mpmsgResult['data']['scene_id'];
            $bindMpmsgUrl = SiteUrl::bindmpmsg($msgscene_id);
        }

        $bindMobUrl = SiteUrl::bindmob();
        $bindEmailUrl = SiteUrl::bindemail();
        return $this->render('bindaccount',array('title'=>'账号绑定 - '.Yii::$app->controller->module->baseconfig['brand'],'model'=>$model,'bindWx'=>$bindWx,'bindQq'=>$bindQq,'bindMpmsg'=>$bindMpmsg,'tobindMpUrl'=>$tobindMpUrl,'bindMpmsgUrl'=>$bindMpmsgUrl,'bindMobUrl'=>$bindMobUrl,'bindEmailUrl'=>$bindEmailUrl));
    }
    //公众号登录绑定预处理
    public function actionTobindmp()
    {
        if(!check_micromsg())
        {
            exit('请使用微信操作');
        }
        $args = array(
            'appId'=>Yii::$app->params['openauth']['mpAppId'],
            'appSecret'=>Yii::$app->params['openauth']['mpAppSecret'],
            'token'=>Yii::$app->params['openauth']['mpToken'],
        );
        $weixin = new WeiXin($args);
        $weixin->init();
        $state = Yii::$app->request->get('state');
        $scene_id = Yii::$app->request->get('scene_id');
        if($state=='MR8888')
        {
            $userInfo =  $weixin->getWebAuthUserInfo();
            if(Yii::$app->params['openauth']['openUnionId']==1&&$userInfo['unionid'])
            {

                $existAuth = UserOpenAuth::find()->where("app_unionname='wx' and app_unionid='".$userInfo['unionid']."'")->orderBy(['id'=>SORT_DESC])->one();
            }
            if(empty($existAuth)){
                $existAuth = UserOpenAuth::find()->where("app_uid='".$userInfo['openid']."' and app='mp'")->one();
            }

            if($existAuth)
            {
                $existAuth->scene_id = $scene_id;
                if(empty($existAuth->app_unionid))$existAuth->app_unionid = $userInfo['unionid']?$userInfo['unionid']:'';
                $existAuth->user_info = base64_encode(array2string($userInfo));
                $existAuth->save();
                //删除无用记录
                UserOpenAuth::deleteAll("scene_id='$scene_id' and app_uid='0'");
                $hash = $existAuth->hash;
            }
            else
            {
                $userOpenAuth = UserOpenAuth::find()->where("scene_id='$scene_id' and app_uid='0'")->orderBy(['id'=>SORT_DESC])->one();
                if($userOpenAuth)
                {
                    $userOpenAuth->app_uid = $userInfo['openid'];
                    $userOpenAuth->user_info = base64_encode(array2string($userInfo));
                    $userOpenAuth->hash = md5($userOpenAuth->app.$userInfo['openid']);
                    if(empty($userOpenAuth->app_unionid))$userOpenAuth->app_unionid = $userInfo['unionid']?$userInfo['unionid']:'';
                    $userOpenAuth->save();

                }
                $hash = $userOpenAuth->hash;
            }
            $redirectUrl = SiteUrl::bindMp($hash);
            header("Location:$redirectUrl");
        }
        else
        {
            $redirectUrl = urlencode(get_url());
            $authUrl = $weixin->getWebAuthUrl($redirectUrl,$scope='snsapi_userinfo',$state='MR8888');
            echo "<script>";
            echo "window.location.href='".$authUrl."'";
            echo "</script>";
        }
    }

    //公众号消息绑定处理
    public function actionBindmpmsg()
    {
        if(!check_micromsg())
        {
            exit('请使用微信操作');
        }
        $args = array(
            'appId'=>Yii::$app->params['mp']['mpAppId'],
            'appSecret'=>Yii::$app->params['mp']['mpAppSecret'],
            'token'=>Yii::$app->params['mp']['mpToken'],
        );
        $weixin = new WeiXin($args);
        $weixin->init();
        $state = Yii::$app->request->get('state');
        $scene_id = Yii::$app->request->get('scene_id');
        if($state=='MR8888')
        {
            $userInfo =  $weixin->getWebAuthUserInfo();
            $existAuth = UserOpenAuth::find()->where("app_uid='".$userInfo['openid']."' and app='mpmsg'")->one();
            if($existAuth)
            {
                $existAuth->scene_id = $scene_id;
                if(empty($existAuth->app_unionid))$existAuth->app_unionid = $userInfo['unionid']?$userInfo['unionid']:'';
                $existAuth->user_info = base64_encode(array2string($userInfo));
                $existAuth->save();
                //删除无用记录
                UserOpenAuth::deleteAll("scene_id='$scene_id' and app_uid='0'");
                if(empty($existAuth->user_id))
                {
                    $existAuth->user_id = Identify::getUserInfo(NULL,'user_id');
                    $existAuth->save();
                    //积分奖励
                    if(Yii::$app->controller->module->pointconfig['bindmpmsg_prize']>0)
                    {
                        Wallet::pointChange($existAuth->user_id,Yii::$app->controller->module->pointconfig['bindmpmsg_prize'],'绑定微信消息',1,'point');
                    }
                    $this->showMessage(array('class'=>'success','message'=>'绑定成功','time'=>2000,'url'=>SiteUrl::bindaccount()));
                }
                else
                {
                    if($existAuth->user_id==Identify::getUserInfo(NULL,'user_id'))
                    {
                        $this->showMessage(array('class'=>'success','message'=>'绑定成功','time'=>2000,'url'=>SiteUrl::bindaccount()));
                    }
                    else
                    {
                        $this->showMessage(array('class'=>'danger','message'=>'微信已有绑定用户，无法绑定当前用户','url'=>SiteUrl::bindaccount(),'time'=>2000),1);
                    }
                }
            }
            else
            {
                $userOpenAuth = UserOpenAuth::find()->where("scene_id='$scene_id' and app_uid='0'")->orderBy(['id'=>SORT_DESC])->one();
                if($userOpenAuth)
                {
                    $userOpenAuth->app = 'mpmsg';
                    $userOpenAuth->app_uid = $userInfo['openid'];
                    $userOpenAuth->user_info = base64_encode(array2string($userInfo));
                    $userOpenAuth->hash = md5($userOpenAuth->app.$userInfo['openid']);
                    if(empty($userOpenAuth->app_unionid))$userOpenAuth->app_unionid = $userInfo['unionid']?$userInfo['unionid']:'';
                    $userOpenAuth->user_id = Identify::getUserInfo(NULL,'user_id');
                    $userOpenAuth->save();
                    //积分奖励
                    if(Yii::$app->controller->module->pointconfig['bindmpmsg_prize']>0)
                    {
                        Wallet::pointChange($userOpenAuth->user_id,Yii::$app->controller->module->pointconfig['bindmpmsg_prize'],'绑定微信消息',1,'point');
                    }
                    $this->showMessage(array('class'=>'success','message'=>'绑定成功','time'=>2000,'url'=>SiteUrl::bindaccount()));
                }

            }

        }
        else
        {
            $redirectUrl = urlencode(get_url());
            $authUrl = $weixin->getWebAuthUrl($redirectUrl,$scope='snsapi_userinfo',$state='MR8888');
            echo "<script>";
            echo "window.location.href='".$authUrl."'";
            echo "</script>";
            exit;
        }


    }

    //绑定手机
    public function actionBindmob()
    {
        return $this->render('bindmob',array('title'=>'绑定手机 - '.Yii::$app->controller->module->baseconfig['brand']));
    }

    //绑定邮箱
    public function actionBindemail()
    {
        return $this->render('bindemail',array('title'=>'绑定邮箱 - '.Yii::$app->controller->module->baseconfig['brand']));
    }


    //举报
    public function actionReport()
    {
        $table_name = Yii::$app->request->get('table_name');
        $data_id = Yii::$app->request->get('data_id');
        return $this->render('report',array('title'=>'举报 - '.Yii::$app->controller->module->baseconfig['brand'],'table_name'=>$table_name,'data_id'=>$data_id));
    }

    //兑换VIP
    public function  actionDuivip()
    {

        return $this->render('duivip',array('title'=>'兑换'.Yii::$app->controller->module->baseconfig['viptit'].' - '.Yii::$app->controller->module->baseconfig['brand']));

    }
}
