<?php
namespace api\controllers;
use app\common\helpers\Identify;
use app\common\helpers\Rsasign;
use app\modules\doc\models\Doc;
use app\modules\doc\models\DocRealData;
use app\modules\shopping\models\ShoppingStore;
use app\modules\ucenter\models\UserCoinLog;
use app\modules\ucenter\models\UserOpenAuth;
use app\modules\ucenter\models\UserVipType;
use app\modules\ucenter\models\UserVipOrder;
use app\modules\ucenter\models\UserVirtual;
use yii\db\Query;
use app\common\controllers\AController;
use app\common\controllers\CController;
use app\models\Nav;
use app\modules\admin\models\Config;
use app\modules\ad\models\AdData;
use app\modules\doc\models\DocPaylog;
use app\modules\doc\models\DocReal;
use app\modules\doc\models\DocMapp;
use app\modules\shopping\models\ShoppingOrder;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserFavorite;
use app\modules\ucenter\models\UserNum;
use app\modules\ucenter\models\UserPointLog;
use app\modules\ucenter\models\Message;
use app\modules\ucenter\models\MessageRead;
use app\assets\WapAsset;
use app\modules\cms\models\Category;
use app\common\components\MultiSearchUrl;
use app\modules\cms\models\Page;
use app\common\components\Upload;
use app\common\components\SimpleOss;
use app\common\components\Wallet;
use app\common\components\MessageOne;
use WeChatPay\Builder;
use WeChatPay\Crypto\Rsa;
use WeChatPay\Util\PemUtil;
use WeChatPay\Crypto\AesGcm;
use WeChatPay\Formatter;



use yii\data\Pagination;
use Yii;
class MappController  extends AController
{

    public $assetsUrl;
    public $transferDir;
    public $ossConfig;
    public $oss;
    public $config;
    public $transferConfig;
    public $attachmentConfig;
    public $simpleOss;
    public $wechatPay;
    public $optional1 = [
        'config',
        'index',
        'catlist',
        'catconfig',
        'doclist',
        'search',
        'vip',
        'detail',
        'createorder',
        'adddowncode',
        'wxlogin',
        'simplewxlogin',
        'ttlogin',
        'simplettlogin',
    ];


    public function init()
    {
        $this->optional = array_merge($this->optional,$this->optional1);

        $view = $this->getView();
        $assets = WapAsset::register($view);
        $this->assetsUrl = API_URL.ltrim($assets->baseUrl,'/').'/';
        parent::init();
        $this->transferDir = UPLOAD_PATH.'transfer'.DIRECTORY_SEPARATOR;
        //全局OSS
        $ossConfigResult = Yii::$app->db->createCommand("select * from {{%config}} where name='oss'")->queryOne();
        $this->ossConfig = string2array($ossConfigResult['value']);
        if($this->ossConfig['OPEN_OSS'])
        {
            $this->oss = new \app\common\components\Oss();
            $initResult = $this->oss->init($this->ossConfig['OPEN_INTERNAL']);
            if($initResult['error'])
            {
                exit("OSS初始化出错");
            }
        }
        $transferConfigResult = Yii::$app->db->createCommand("select * from {{%config}} where name='transfer'")->queryOne();
        $this->transferConfig = string2array($transferConfigResult['value']);
        $attachmentConfigResult = Yii::$app->db->createCommand("select * from {{%config}} where name='attachment'")->queryOne();
        $this->attachmentConfig = string2array($attachmentConfigResult['value']);
        //小程序用OSS
        $request_from = $_GET['request_from']?$_GET['request_from']:$_POST['request_from'];
        if(empty($request_from))$request_from = REQUEST_FROM;
        if($request_from)
        {
            //百度小程序
            if($request_from==3)
            {
                $configResult = Config::find()->where("name = 'bdapp'")->limit(1)->one();
            }
            //微信小程序
            if($request_from==4)
            {
                $configResult = Config::find()->where("name = 'wxapp'")->limit(1)->one();
            }
            //抖音小程序
            if($request_from==6)
            {
                $configResult = Config::find()->where("name = 'ttapp'")->limit(1)->one();
            }
            $this->config = string2array($configResult->value);
            if($this->config['OSS_ACCESS_KEY'])
            {
                $this->simpleOss = new SimpleOss();
                $this->simpleOss->init($this->config);
            }
            //初始化一个微信支付中间件
            if($this->config['weixin_appid'])
            {
                // 商户号
                $merchantId = $this->config['weixin_mchid'];
                // 从本地文件中加载「商户API私钥」，「商户API私钥」会用来生成请求的签名
                $merchantPrivateKeyFilePath = 'file://'.Yii::$app->params['wxappPayCertPath'].$this->config['weixin_apiclient_key'];
                $merchantPrivateKeyInstance = Rsa::from($merchantPrivateKeyFilePath, Rsa::KEY_TYPE_PRIVATE);
                // 「商户API证书」的「证书序列号」
                $merchantCertificateSerial = $this->config['weixin_serialnumber'];
                // 从本地文件中加载「微信支付平台证书」，用来验证微信支付应答的签名
                $platformCertificateFilePath = 'file://'.Yii::$app->params['wxappPayCertPath'].$this->config['weixin_cert'];
                $platformPublicKeyInstance = Rsa::from($platformCertificateFilePath, Rsa::KEY_TYPE_PUBLIC);
                // 从「微信支付平台证书」中获取「证书序列号」
                $platformCertificateSerial = PemUtil::parseCertificateSerialNo($platformCertificateFilePath);
                // 构造一个 APIv3 客户端实例
                $this->wechatPay = Builder::factory([
                    'mchid'      => $merchantId,
                    'serial'     => $merchantCertificateSerial,
                    'privateKey' => $merchantPrivateKeyInstance,
                    'certs'      => [
                        $platformCertificateSerial => $platformPublicKeyInstance,
                    ],
                ]);

            }


        }
        //对文库配置重置
        $this->docconfig['fucktime'] =  $this->docconfig['fucktime']?true:false;
        $this->docconfig['readnew'] = $this->docconfig['readnew']?true:false;
        $this->docconfig['vipicon'] = $this->docconfig['vipicon']?true:false;
        $this->docconfig['logindown'] = $this->docconfig['logindown']?true:false;
        $this->docconfig['loginvip'] =  $this->docconfig['loginvip']?true:false;
        $this->docconfig['hidecoin'] =  $this->docconfig['hidecoin']?true:false;
        $this->docconfig['hidedowns'] =  $this->docconfig['hidedowns']?true:false;
        $this->docconfig['hidestars'] =  $this->docconfig['hidestars']?true:false;
        $this->docconfig['hideownernick'] =  $this->docconfig['hideownernick']?true:false;
        $this->docconfig['freebyscan'] = $this->docconfig['freebyscan']?true:false;
        $this->docconfig['freebyaccount'] =  $this->docconfig['freebyaccount']?true:false;
        $this->docconfig['iconthumb'] =  $this->docconfig['iconthumb']?true:false;
        $this->docconfig['paperdoc'] =  $this->docconfig['paperdoc']?true:false;


    }

    //读取小程序配置
    public function actionConfig()
    {
        $request_from = $this->get['request_from'];
        //百度小程序
        if($request_from==3)
        {
            $configResult = Config::find()->where("name = 'bdapp'")->limit(1)->one();
        }
        //微信小程序
        if($request_from==4)
        {
            $configResult = Config::find()->where("name = 'wxapp'")->limit(1)->one();
        }
        //抖音小程序
        if($request_from==6)
        {
            $configResult = Config::find()->where("name = 'ttapp'")->limit(1)->one();
        }

        $config = string2array($configResult->value);
        $config['logo'] = getFileUrl($config['logo']);
        $config['shortlogo'] = getFileUrl($config['shortlogo']);
        $config['bigfilesize'] = $config['bigfilesize']*1024*1024;
        $config['bigfilesize_time'] = $config['bigfilesize_time']*60*60;
        //附加配置
        $hotWords = \app\models\SearchRecord::find()->where("recommend=1")->orderBy(['times'=>SORT_DESC])->limit(5)->all();
        $config['hotWords'] = $hotWords;
        $config['docname'] = $this->docconfig['docname']?$this->docconfig['docname']:'文档';
        $config['colname'] = $this->docconfig['colname']?$this->docconfig['colname']:'合辑';
        $config['coin_name'] = $this->coinconfig['coin_name'];
        $config['point_name'] = $this->pointconfig['point_name'];
        $config['doc_model_id'] = $this->docconfig['content_model_id'];
        $config['assetsUrl'] =  $this->assetsUrl;
        $config['fastAccountType'] = $this->openauthconfig['fastAccountType'];
        $config['commonAccountType'] = $this->openauthconfig['commonAccountType'];
        if($config['fastAccountType']=='mobile')
        {
            $config['fastAccountTip'] = '手机号';
        }
        else if($config['fastAccountType']=='email')
        {
            $config['fastAccountTip'] = '邮箱';
        }
        else if($config['fastAccountType']=='all')
        {
            $config['fastAccountTip'] = '手机号/邮箱';
        }
        if($config['commonAccountType']=='mobile')
        {
            $config['commonAccountTip'] = '手机号';
        }
        else if($config['commonAccountType']=='email')
        {
            $config['commonAccountTip'] = '邮箱';
        }
        else if($config['commonAccountType']=='all')
        {
            $config['commonAccountTip'] = '手机号/邮箱';
        }
        $config['certTimeOut'] = $this->smsconfig['certTimeOut'];
        $config['certValidTime'] = $this->smsconfig['certValidTime'].'分钟';
        $config['user_model_id'] = getSysconfigValue('default_user_model');
        $config['share_arg_name'] = Yii::$app->params['shareArgName'];
        $config['refer_page_name'] = Yii::$app->params['referPageName'];
        $agreements = Page::findOne(getSysconfigValue('user_agreements_cat_id'));
        $privacy = Page::findOne(getSysconfigValue('privacy_agreements_cat_id'));
        $vipagreements = Page::findOne(getSysconfigValue('vip_agreements'));
        $config['agreements'] = $agreements;
        $config['privacy'] = $privacy;
        $config['vipagreements'] = $vipagreements;
        $config['vipad'] = $this->baseconfig['vipad'];
        $config['viptit'] = $this->baseconfig['viptit'];
        //客服配置
        $config['wx_personcode'] = getFileUrl($this->csrconfig['wx_personcode']);
        $config['tel'] = $this->csrconfig['tel'];
        $config['onlinetime'] = $this->csrconfig['onlinetime'];

        //文档类型tab配置
        $tabTitle[] = $this->docconfig['docname']?$this->docconfig['docname']:'文档';
        $tabTitle[] = $this->docconfig['colname']?$this->docconfig['colname']:'合辑';
        $config['tabTitle'] = $tabTitle;
        $config['docconfig'] = $this->docconfig;
        $config['pointconfig'] = $this->pointconfig;

        return [
            'error' => 0,
            'msg' => '操作成功',
            'data' => ['config'=>$config],
            'code'=>200
        ];

    }

    //首页
    public function actionIndex()
    {
       $request_from = $this->get['request_from'];
       //首页BANNER
       $bannerList = $this->_getAdData(12);
       if(is_array($bannerList))foreach($bannerList as $k=>$banner)
       {
           $bannerList[$k]['thumb'] = getFileUrl($banner['thumb']);
       }

        //文档数量
        $docnum = Yii::$app->cache->get('docnum');
        if(empty($docnum))
        {
            $docnum = DocReal::find()->where('is_delete=0 and status=1')->count();
            Yii::$app->cache->set('docnum', $docnum,3600);
        }
       $totalNum = docnumConvert($docnum + $this->docconfig['virtualnum']);
       $preDate = get_date(strtotime("-1 day"),"Y-m-d");
       $predayNum = UserNum::find()->where("date='".$preDate."'")->sum('doc_uploadnum');
       $predayNum = $predayNum+$this->docconfig['virtualaddnum'];
       //首页菜单
       if($request_from==3)//百度小程序
       {
          $menuList = Nav::find()->where("type=81 and disabled=0")->orderBy(['list_order'=>SORT_ASC])->asArray()->all();
       }

       if($request_from==4)//微信小程序
       {
          $menuList = Nav::find()->where("type=91 and disabled=0")->orderBy(['list_order'=>SORT_ASC])->asArray()->all();
       }

        if($request_from==6)//抖音小程序
        {
            $menuList = Nav::find()->where("type=92 and disabled=0")->orderBy(['list_order'=>SORT_ASC])->asArray()->all();
        }
       //首页横幅广告
       $adList = $this->_getAdData(13);
       if(is_array($adList))foreach($adList as $k=>$ad)
       {
           $adList[$k]['thumb'] = getFileUrl($ad['thumb']);
       }

       //最新文档
        if($this->docconfig['readnew'])
        {
            $newDocList = DocReal::find()->where("status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->asArray()->limit(10)->all();
        }
        else
        {
            $newDocList = DocReal::find()->where("is_new=1 and status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->asArray()->limit(10)->all();
        }

       if(is_array($newDocList))foreach($newDocList as $newDoc)
       {
           $ids[] = $newDoc['id'];
       }
       if(!empty($ids))
       {
           $newDocDataList = DocRealData::find()->where("id in(".join(",",$ids).")")->asArray()->all();
       }

       if(is_array($newDocList))foreach($newDocList as $k=>$newDoc)
       {
          $newDocList[$k]['thumb'] = $this->makeThumb($newDoc['thumb'],320,340);
          $newDocList[$k]['icon'] =  $this->assetsUrl.'images/icon/'.DocReal::getExtImgName($newDoc['ext']).'.png';
          $newDocList[$k]['views'] = $this->getDocView($newDoc['views']);
          $newDocList[$k]['downs'] = $this->getDocDowns($newDoc['downs']);
          $newDocList[$k]['create_time'] = get_date($newDoc['create_time'],'Y-m-d');
          if(is_array($newDocDataList))foreach($newDocDataList as $newDocData)
          {
              if($newDocData['id']==$newDoc['id']&&($newDoc['page_num']||$newDocData['packfiles']))
              {
                  $newDocList[$k]['page_num'] = DocReal::getShowPageNum($newDoc['page_num'],$newDoc['ext'],string2array($newDocData['packfiles']),'文件');
              }
          }

       }

       //最新合辑
        if($this->docconfig['readnew'])
        {
            $newColList = DocReal::find()->where("status=1 and is_delete=0 and doc_type=2")->orderBy(['create_time' => SORT_DESC])->asArray()->limit(10)->all();
        }
        else
        {
            $newColList = DocReal::find()->where("is_new=1 and status=1 and is_delete=0 and doc_type=2")->orderBy(['create_time' => SORT_DESC])->asArray()->limit(10)->all();
        }
       if(is_array($newColList))foreach($newColList as $k=>$newCol)
       {
         $newColList[$k]['thumb'] = $this->makeThumb($newCol['thumb'],354,254);
         $newColList[$k]['icon'] =  $this->assetsUrl.'images/icon/'.DocReal::getExtImgName($newCol['ext']).'.png';
         $newColList[$k]['views'] = $this->getDocView($newCol['views']);
         $newColList[$k]['downs'] = $this->getDocDowns($newCol['downs']);
         $newColList[$k]['create_time'] = get_date($newCol['create_time'],'Y-m-d');
       }
       $tabTitle[] = $this->docconfig['docname']?$this->docconfig['docname']:'文档';
       $tabTitle[] = $this->docconfig['colname']?$this->docconfig['colname']:'合辑';
        return [
            'error' => 0,
            'msg' => '操作成功',
            'data' => ['bannerList'=>$bannerList,'adList'=>$adList,'menuList'=>$menuList,'totalNum'=>$totalNum,'predayNum'=>$predayNum,'tabTitle'=>$tabTitle,'newDocList'=>$newDocList,'newColList'=>$newColList,'assetsUrl'=>$this->assetsUrl],
            'code'=>200
        ];
    }

    //获取栏目列表
    public function actionCatlist()
    {
        $level = $this->docconfig['catlevel'];
        $menuList = Category::getDocCatMenus($this->docconfig['content_model_id']);
        foreach($menuList as $i=>$menu)
        {

            if(empty($menu['childs']))
            {
                $menuList[$i]['childs'][] = ['title'=>$menu['title'],'cat_id'=>$menu['cat_id']];
            }
            else
            {
                foreach($menu['childs'] as $k=>$subMenu)
                {
                    if(empty($subMenu['childs']))
                    {
                        $menuList[$i]['childs'][$k]['childs'][] = ['title'=>$subMenu['title'],'cat_id'=>$subMenu['cat_id']];
                    }
                }
            }

            //对抖音做出特殊处理
            if($this->config['appid']=='ttcd65bbd85256d64201'&&REQUEST_FROM==6)
            {
                if($menu['cat_id']==61)unset($menuList[$i]);
            }


        }
        return [
            'error' => 0,
            'msg' => '操作成功',
            'data' => ['menuList'=>$menuList,'level'=>$level],
            'code'=>200
        ];
    }

    //获取栏目配置
    public function actionCatconfig()
    {
        $cat_id =  $this->get['cat_id'];
        $controller = new \app\common\controllers\FController('default','web');
        $controller->initFilterConfig();
        $docFilterConfig = $controller->filterConfig['doc'];
        if($cat_id>0)
        {
            $category = Category::findOne($cat_id);
            //栏目扩展配置(加入SEO)
            $extConfigList = $category->getExtconfig($docFilterConfig['xConfig']);
        }

        return [
            'error' => 0,
            'msg' => '操作成功',
            'data' => ['extConfigList'=>$extConfigList,'spConfig'=>$docFilterConfig['spConfig'],'vpConfig'=>$docFilterConfig['vpConfig'],'sortConfig'=>$docFilterConfig['sortConfigWap']],
            'code'=>200
        ];
    }

    //文档列表
    public function actionDoclist()
    {

        $doc_type = $this->get['doc_type'];
        $searchConditions = [];
        if(is_array($this->get))foreach($this->get as $k=>$v)
        {
            if($v==0||$k=='page'||$k=='doc_type')continue;
            $searchConditions[] = $k.$v;
        }
        //序列化筛选条件
        $controller = new \app\common\controllers\FController('default','web');
        $controller->initFilterConfig();
        $docFilterConfig = $controller->filterConfig['doc'];
        $multiSearch = MultiSearchUrl::getSelfInstance(array('fieldConfig'=> $docFilterConfig['fieldConfig'],'sortConfig'=>$docFilterConfig['sortConfig']));
        $multiSearch->existConditions = $searchConditions;
        $sqlInfo  = $multiSearch->sqllizeConditions();
        $catId = $multiSearch->getConditionValueByType($searchConditions,'c');
        $st = $multiSearch->getConditionValueByType($searchConditions,'st');
        if($catId)
        {
            $category = Category::findOne($catId);
            //栏目扩展配置(加入SEO)
            $extConfigList = $category->getExtconfig($docFilterConfig['xConfig']);
            if(is_array($extConfigList))foreach($extConfigList as $extname=>$extConfig){
                if(is_array($extConfig['options']))foreach($extConfig['options'] as $k=>$v){
                    if(in_array($extConfig['key'].$k,$searchConditions)){
                        $$extname = $v;
                    }
                }
            }

            //栏目SEO设置
            $seosettingsPre = 'wap_';
            $cat_name = $category->cat_name;
            $categorySeoSettings = Category::getCatSeoSettings($catId,$seosettingsPre);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}','{ext_type_1}','{ext_type_2}','{ext_type_3}','{ext_type_4}','{ext_type_5}'],
                'values'=>[$this->baseconfig['brand'],$cat_name,$ext_type_1,$ext_type_2,$ext_type_3,$ext_type_4,$ext_type_5],
                'pre'=>$seosettingsPre
            );
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);
        }
        else
        {
            $metaInfo = [$this->docconfig['meta_title'],$this->docconfig['meta_keywords'],$this->docconfig['meta_description']];
        }

        //初始化查询语句
        $query = DocReal::find()->asArray();
        $sql = " 1=1 ";
        if($sqlInfo['where']) $sql.= $sqlInfo['where'];
        if($doc_type==2)
        {
            $sql .= " and doc_type=2 and status=1 and is_delete=0";
        }
        else
        {
            $sql .= " and doc_type!=2 and status=1 and is_delete=0";
        }
        $currentPage = Yii::$app->request->get('page',1);
        $return = $controller->doList($query,$sql,$sqlInfo,'doc',10,$this->higherconfig);
        $pages = $return['pages'];
        $resultList = $return['resultList'];
        //摘要部分作替换
        if(is_array($resultList))foreach($resultList as $k=>$result)
        {
            $sesResult = sensitive($result['description']);
            if(!empty($sesResult['after']))
            {
                $resultList[$k]['description'] = $sesResult['after'];
            }

        }
        //获取副表数据
        if(is_array($resultList))foreach($resultList as $uresult)
        {
            $ids[] = $uresult['id'];
        }
        if(!empty($ids))
        {
            $resultDataList = DocRealData::find()->where("id in(".join(",",$ids).")")->asArray()->all();
        }

        if(is_array($resultList))foreach($resultList as $k=>$result)
        {
            $tempDocType = $result['doc_type1']?$result['doc_type1']:$result['doc_type'];
            if($tempDocType==2)
            {
                $resultList[$k]['thumb'] = $this->makeThumb($result['thumb'],354,254);
            }
            else
            {
                $resultList[$k]['thumb'] = $this->makeThumb($result['thumb'],320,340);
            }
            $resultList[$k]['icon'] =  $this->assetsUrl.'images/icon/'.DocReal::getExtImgName($result['ext']).'.png';
            $resultList[$k]['views'] = $this->getDocView($result['views']);
            $resultList[$k]['downs'] = $this->getDocDowns($result['downs']);
            $resultList[$k]['doc_type'] = $tempDocType;
            $resultList[$k]['doc_num'] = $result['doc_num'];
            $resultList[$k]['coin_price'] = number_format($result['coin_price'],1);
            $resultList[$k]['title'] = str_replace(array("&ldquo;","&rdquo;"),"",$result['title']);
            $resultList[$k]['create_time'] = get_date($result['create_time'],'Y-m-d');
            if(is_array($resultDataList))foreach($resultDataList as $uresultData)
            {
                if($uresultData['id']==$result['id']&&($result['page_num']||$uresultData['packfiles']))
                {
                    $resultList[$k]['page_num'] = DocReal::getShowPageNum($result['page_num'],$result['ext'],string2array($uresultData['packfiles']),'文件');
                }
            }
        }

        $result = [
            'error' => 0,
            'msg' => '请求成功',
            'data' => ['resultList'=>$resultList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize,'metaInfo'=>$metaInfo],
            'code'=>200
        ];
        //这里针对某些特殊字符导致错误，进行特殊输出处理
        echo json_encode($result,JSON_INVALID_UTF8_IGNORE);
        exit;

    }

    //搜索
    public function actionSearch()
    {

        $kw = safe_replace(urldecode($_GET['kw']));
        $model_id = intval($_GET['model_id']);
        if($kw&&$model_id)
        {
            $controller = new \app\common\controllers\FController('default','web');
            $controller->initFilterConfig();
            $searchReturn = $controller->doSearch($kw,$model_id,$this->higherconfig);
            extract($searchReturn);
            if(is_array($resultList))foreach($resultList as $k=>$result) {
                $resultList[$k]['doc_type'] = $result['doc_type1'] ? $result['doc_type1'] : $result['doc_type'];
            }
            return [
                'error' => 0,
                'msg' => '请求成功',
                'data' => ['resultList'=>$resultList,'count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'pageSize'=>$pageSize],
                'code'=>200
            ];
        }

    }

    //刷新token
    public function actionRefreshtoken()
    {
        extract($this->post);
        if($user_id&&$request_from)
        {
            $user = User::findOne($user_id);
            $tokenObj = $user->generateAccessToken($user,$request_from);
            return [
                'error' => 0,
                'msg' => '操作成功',
                'data' => ['access_token'=>$tokenObj->token,'access_token_expire_time'=>$tokenObj->create_time+Yii::$app->params['apiTokenExpire']],
                'code'=>200
            ];
        }
        else
        {
            return [
                'error' => 1,
                'msg' => '请求失败',
                'data' => [],
                'code'=>200
            ];
        }

    }



    //获取用户信息
    public function actionUserinfo()
    {
        $this->userInfo['avatar'] = $this->makeAvatar($this->userInfo['avatar'],120,120);
        $docpayNum = DocPaylog::find()->where("user_id=".$this->userInfo['user_id'])->count();
        $orderNum = ShoppingOrder::find()->where("user_id=".$this->userInfo['user_id']." and status>0")->count();
        $favorNum = UserFavorite::find()->where("user_id=".$this->userInfo['user_id']." and table_name='doc_real'")->count();
        $inviteNum = User::find()->where("referer_id=".$this->userInfo['user_id'])->count();
        $this->userInfo['docpayNum'] = $docpayNum;
        $this->userInfo['orderNum'] = $orderNum;
        $this->userInfo['favorNum'] = $favorNum;
        $this->userInfo['inviteNum'] = $inviteNum;
        $this->userInfo['openCommission'] = $this->commissionconfig['open'];
        $this->userInfo['coin'] = number_format($this->userInfo['coin'],2);
        $this->userInfo['point'] = number_format($this->userInfo['point'],2);
        $this->userInfo['money'] = number_format($this->userInfo['money'],2);
        $this->userInfo['coin_income'] = number_format($this->userInfo['coin_income'],2);
        $this->userInfo['amount_money_income'] = number_format($this->userInfo['amount_money_income'],2);
        $this->userInfo['amount_coin_income'] = number_format($this->userInfo['amount_coin_income'],2);
        $coinEx = explode(".",$this->userInfo['coin']);
        $this->userInfo['coin_ex0'] = $coinEx[0];
        $this->userInfo['coin_ex1'] = $coinEx[1];
        $pointEx = explode(".",$this->userInfo['point']);
        $this->userInfo['point_ex0'] = $pointEx[0];
        $this->userInfo['point_ex1'] = $pointEx[1];
        $moneyEx = explode(".",$this->userInfo['money']);
        $this->userInfo['money_ex0'] = $moneyEx[0];
        $this->userInfo['money_ex1'] = $moneyEx[1];
        $coincomeEx = explode(".",$this->userInfo['coin_income']);
        $this->userInfo['coin_income_ex0'] = $coincomeEx[0];
        $this->userInfo['coin_income_ex1'] = $coincomeEx[1];
        $amountMoneyIncomeEx = explode(".",$this->userInfo['amount_money_income']);
        $this->userInfo['amount_money_income_ex0'] = $amountMoneyIncomeEx[0];
        $this->userInfo['amount_money_income_ex1'] = $amountMoneyIncomeEx[1];

        return [
            'error' => 0,
            'msg' => '请求成功',
            'data' => ['userInfo'=>$this->userInfo],
            'code'=>200
        ];
    }

    //我的下载
    public function actionDocpaylog()
    {
        //条件
        $doc_type = $this->get['doc_type'];
        //查询
        $subQuery = DocPaylog::find()
            ->where(['user_id' => $this->userInfo['user_id'],'doc_type'=>$doc_type]);
        $query = (new Query())
            ->from(['paylog' => $subQuery]) // 在这里使用了子查询
            ->leftJoin(['doc' => DocReal::tableName()], 'paylog.doc_id = doc.id')
            ->select('paylog.*,doc.title,doc.description,doc.thumb,doc.coin_price,doc.doc_type,doc.ext,doc.views,doc.downs,doc.doc_num,doc.page_num');

        $params = Yii::$app->request->get('DocReal',[]);
        $query = mergeParams($query,$params);
        $countQuery = clone $query;
        //分页
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $resultList =  $query->orderBy(['create_time' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();
        //获取副表数据
        if(is_array($resultList))foreach($resultList as $uresult)
        {
            $ids[] = $uresult['doc_id'];
        }
        if(!empty($ids))
        {
            $resultDataList = DocRealData::find()->where("id in(".join(",",$ids).")")->asArray()->all();
        }

        if(is_array($resultList))foreach($resultList as $k=>$result)
        {
            $resultList[$k]['id'] = $result['doc_id'];
            if($result['doc_type']==2)
            {
                $resultList[$k]['thumb'] = $this->makeThumb($result['thumb'],354,254);
            }
            else
            {
                $resultList[$k]['thumb'] = $this->makeThumb($result['thumb'],320,340);
            }
            $resultList[$k]['icon'] =  $this->assetsUrl.'images/icon/'.DocReal::getExtImgName($result['ext']).'.png';
            $resultList[$k]['views'] = $this->getDocView($result['views']);
            $resultList[$k]['downs'] = $this->getDocDowns($result['downs']);
            $resultList[$k]['doc_num'] = $result['doc_num'];
            $resultList[$k]['coin_price'] = number_format($result['coin_price'],1);
            $resultList[$k]['create_time'] = get_date($result['create_time'],'Y-m-d');
            if(is_array($resultDataList))foreach($resultDataList as $uresultData)
            {
                if($uresultData['id']==$result['doc_id']&&($result['page_num']||$uresultData['packfiles']))
                {
                    $resultList[$k]['page_num'] = DocReal::getShowPageNum($result['page_num'],$result['ext'],string2array($uresultData['packfiles']),'文件');
                }
            }
        }

        return [
            'error' => 0,
            'msg' => '请求成功',
            'data' => ['resultList'=>$resultList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize],
            'code'=>200
        ];
    }

    //金币充值
    public function actionCoincharge()
    {
        $coin_recharge_rate = $this->coinconfig['coin_recharge_rate'];
        $chargenums = explode(",",$this->coinconfig['chargenums']);
        $default_chargenum = $this->coinconfig['default_chargenum'];
        return [
            'error' => 0,
            'msg' => '请求成功',
            'data' => ['coin_recharge_rate'=>$coin_recharge_rate,'chargenums'=>$chargenums,'default_chargenum'=>$default_chargenum],
            'code'=>200
        ];
    }

    //初始化订单
    public function actionCreateorder()
    {

        $order_sn = getUniOrderNo();
        $initData = $_POST;
        extract($initData);
        if(!empty($act)&&!empty($pay_method))
        {
            //充值金币
            if($act=='coinrecharge'){
                $pay_credit = $act.'_'.$coin_num;
                $order_type = 2;
                $remark = '充值'.$this->coinconfig['coin_name'];
                $total_price = $coin_num/$this->coinconfig['coin_recharge_rate'];
                //如果有折扣需要考虑折扣优惠
                $discount_price = 0;
            }

            //开通VIP
            if($act=='buyvip'){
                $userVipType = UserVipType::findOne($vip_type);
                $pay_credit = $act.'_'.$vip_type;
                $order_type = 3;
                $remark = '开通VIP-'.$userVipType->title;
                $total_price = $userVipType->price;
                //如果有折扣需要考虑折扣优惠
                $discount_price = $userVipType->old_price?($userVipType->old_price-$userVipType->price):0;
            }

            //购买文档
            if($act=='buydoc'){
                $pay_credit = $act.'_'.$id;
                $order_type = 1;
                $remark = '购买文档';
            }

            $order = new ShoppingOrder();
            $order->user_id = intval($this->userInfo['user_id']);
            $order->order_sn = $order_sn;
            $order->pay_credit = $pay_credit;
            $order->total_price = parseNumber($total_price);
            $order->discount_price = parseNumber($discount_price);
            $order->remark = $remark;
            $order->order_type = $order_type;
            $order->status = 0;
            $order->request_from = $request_from;
            $order->create_time = TIMESTAMP;
            if($order->save())
            {
                //下面参数用于微信小程序
                if($pay_method==101)
                {
                    try {
                        $pay_money = max($order->total_price, 0.01);
                        $resp = $this->wechatPay->chain('v3/pay/transactions/jsapi')
                            ->post(['json' => [
                                'appid'        => $this->config['weixin_appid'],
                                'mchid'        => $this->config['weixin_mchid'],
                                'out_trade_no' => $order_sn,
                                'description'  => $order->remark,
                                'notify_url'   => $this->config['weixin_notify_url'],
                                'amount'       => [
                                    'total'    => intval($pay_money*100),
                                    'currency' => 'CNY'
                                ],
                                'payer'       => [
                                    'openid'=>$openid
                                ],
                        ]]);

                        if($resp->getStatusCode()==200)
                        {
                            $respBody = json_decode($resp->getBody(),true);
                            $prepay_id = $respBody['prepay_id'];
                            if($prepay_id)
                            {
                                $jsApiParameters = [
                                    'appId' => $this->config['weixin_appid'],
                                    'timeStamp' => (string)Formatter::timestamp(),
                                    'nonceStr'  => Formatter::nonce(),
                                    'package' => 'prepay_id=' . $respBody['prepay_id'],

                                ];
                                $merchantPrivateKeyFilePath = 'file://'.Yii::$app->params['wxappPayCertPath'].$this->config['weixin_apiclient_key'];
                                $merchantPrivateKeyInstance = Rsa::from($merchantPrivateKeyFilePath, Rsa::KEY_TYPE_PRIVATE);
                                $jsApiParameters += ['paySign' => Rsa::sign(
                                    Formatter::joinedByLineFeed(...array_values($jsApiParameters)),
                                    $merchantPrivateKeyInstance
                                ), 'signType' => 'RSA'];
                                return [
                                    'error' => 0,
                                    'msg' => '创建订单成功',
                                    'data' => ['orderInfo'=>$jsApiParameters,'order_id'=>$order->order_id],
                                    'code'=>200
                                ];
                            }
                            else
                            {
                                return [
                                    'error' => 1,
                                    'msg' => '支付失败',
                                    'data' => [],
                                    'code'=>200
                                ];
                            }

                        }
                        else
                        {
                            return [
                                'error' => 1,
                                'msg' => '支付失败',
                                'data' => [],
                                'code'=>200
                            ];
                        }

                    } catch (\Exception $e) {
                        // 进行错误处理
                        return [
                            'error' => 1,
                            'msg' => $e->getMessage(),
                            'data' => [],
                            'code'=>200
                        ];
                    }

                }

                //下面参数用于百度小程序
                if($pay_method==102)
                {
                    $orderInfo = [];
                    $orderInfo['appKey']  = $this->bdappconfig['appkey'];
                    $orderInfo['dealId']  = $this->bdappconfig['dealid'];
                    $orderInfo['totalAmount']  = $order->total_price*100;//转化成分
                    $orderInfo['tpOrderId'] = $order->order_sn;
                    $orderInfo['dealTitle'] = $order->remark;
                    $orderInfo['signFieldsRange']  = 1;
                    $signArgs = array('appKey'=>$orderInfo['appKey'],'dealId'=>$orderInfo['dealId'],'tpOrderId'=>$orderInfo['tpOrderId'],'totalAmount'=>$orderInfo['totalAmount']);
                    $orderInfo['rsaSign'] = Rsasign::sign( $signArgs ,$this->bdappconfig['privatekey']);
                    return [
                        'error' => 0,
                        'msg' => '创建订单成功',
                        'data' => ['orderInfo'=>$orderInfo,'order_id'=>$order->order_id],
                        'code'=>200
                    ];
                }

                //下面参数用于抖音小程序
                if($pay_method==103)
                {
                    try{
                        $pay_money = max($order->total_price, 0.01);
                        $arr = [
                            'app_id' => $this->config['appid'], //抖音appid
                            'out_order_no' => $order_sn,
                            'total_amount' => intval($pay_money*100),
                            'subject' => $order->remark,
                            'body' => $order->remark,
                            'valid_time' => 300,
                            'notify_url' => $this->config['notify_url'],
                        ];
                        $arr['sign'] =  $this->ttsign($arr,$this->config['salt']);
                        $url = 'https://developer.toutiao.com/api/apps/ecpay/v1/create_order';
                        //获取信息
                        $result = $this->getJson($url, $arr);
                        $result = json_decode($result, true);
                        if($result['err_no']==0)
                        {
                            return [
                                'error' => 0,
                                'msg' => '创建订单成功',
                                'data' => ['orderInfo'=>$result['data'],'order_id'=>$order->order_id],
                                'code'=>200
                            ];
                        }
                        else
                        {
                            return [
                                'error' => 1,
                                'msg' => '支付失败',
                                'data' => [],
                                'code'=>200
                            ];
                        }

                    }catch (\Exception $e) {
                        // 进行错误处理
                        return [
                            'error' => 1,
                            'msg' => $e->getMessage(),
                            'data' => [],
                            'code'=>200
                        ];
                    }
                }
            }
            else
            {
                return [
                    'error' => 1,
                    'msg' => $order->returnFirstError(),
                    'data' => [],
                    'code'=>200
                ];
            }


        }
        else
        {
            return [
                'error' => 1,
                'msg' => '初始化订单失败',
                'data' => [],
                'code'=>200
            ];
        }






    }

    //金币日志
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

        if(is_array($resultList))foreach($resultList as $result)
        {
            $dataList[] = array('id'=>$result->id,'before_num'=>$result->before_num,'after_num'=>$result->after_num,'change_num'=>($result->change_type==1?'+':'-').$result->change_num,'change_type'=>$result->change_type,'create_time'=>get_date($result->create_time,'Y-m-d'),'bak'=>$result->bak);
        }

        return [
            'error' => 0,
            'msg' => '请求成功',
            'data' => ['resultList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize],
            'code'=>200
        ];


    }


    //积分日志
    public function actionPointlog()
    {
        $query = UserPointLog::find();
        $params = Yii::$app->request->get('UserPointLog',[]);
        $initParams = ['user_id'=>$this->userInfo['user_id']];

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
        if(is_array($resultList))foreach($resultList as $result)
        {
            $dataList[] = array('id'=>$result->id,'before_num'=>$result->before_num,'after_num'=>$result->after_num,'change_num'=>($result->change_type==1?'+':'-').$result->change_num,'change_type'=>$result->change_type,'create_time'=>get_date($result->create_time,'Y-m-d'),'bak'=>$result->bak);
        }
        return [
            'error' => 0,
            'msg' => '请求成功',
            'data' => ['resultList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize],
            'code'=>200
        ];


    }

    //我的订单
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
                'order_status'=>getSysconfigValue('order_status',$result->status)
            );
            $dataList[] = $orderInfo;
        }

        return [
            'error' => 0,
            'msg' => '请求成功',
            'data' => ['resultList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize],
            'code'=>200
        ];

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
                'shortcontent'=>str_cut(strip_tags($result->content),0,20),
                'content'=>strip_tags($result->content),
                'sent_time'=>get_date($result->sent_time,'Y-m-d H:i'),
                'readed'=>in_array($result->m_id,$readedIds)?true:false
            );
        }

        return [
            'error' => 0,
            'msg' => '请求成功',
            'data' => ['resultList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize,'sysmsgCount'=>$sysmsgCount,'commsgCount'=>$commsgCount,'readedIds'=>$readedIds],
            'code'=>200
        ];

    }

    //我的收藏
    public function actionMyfavor()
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

            if($result['doc_type']==2)
            {
                $result['thumb'] = $this->makeThumb($result['thumb'],354,254);
            }
            else
            {
                $result['thumb'] = $this->makeThumb($result['thumb'],320,340);
            }

            $result['icon'] =  $this->assetsUrl.'images/icon/'.DocReal::getExtImgName($result['ext']).'.png';
            $result['views'] = $this->getDocView($result['views']);
            $result['downs'] = $this->getDocDowns($result['downs']);
            $result['coin_price'] = number_format($result['coin_price'],1);
            $dataList[] = array('id'=>$result['data_id'],'title'=>$result['title'],'desc'=>$result['description'],'thumb'=>$result['thumb'], 'icon'=>$result['icon'],'views'=>$result['views'],'downs'=>$result['downs'],'ext'=>$result['ext'],'coin_price'=>$result['coin_price'],'create_time'=>get_date($result['favortime'],'Y-m-d H:i'),'doc_type'=>$result['doc_type']);
        }

        return [
            'error' => 0,
            'msg' => '请求成功',
            'data' => ['resultList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize],
            'code'=>200
        ];
    }

    //上传文件
    public function actionUpload()
    {
        try {
            $model = new Upload();
            $info = $model->upImage();
            if ($info && is_array($info)){
                ob_clean();
                return [
                    'error' => 0,
                    'msg' => '上传成功',
                    'data' => $info,
                    'code'=>200
                ];
            }else {
                ob_clean();
                return [
                    'error' => 1,
                    'msg' => 'error',
                    'data' =>$info,
                    'code'=>200
                ];
            }
        } catch (\Exception $e) {
            ob_clean();
            return [
                'error' => 1,
                'msg' => $e->getMessage(),
                'data' => [],
                'code'=>500
            ];
        }
    }

    //读取VIP开通所需配置
    public function actionVip()
    {

        if(REQUEST_FROM==6&&$this->config['hideios'])
        {
            $vipTypeList = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and showit=1")->orderBy(['price'=>SORT_ASC])->limit(1)->all();
        }
        else
        {
            $vipTypeList = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and showit=1")->orderBy(['list_order'=>SORT_ASC])->all();
        }

        $vip_type = Yii::$app->request->get('vip_type');
        if(empty($vip_type))
        {
            if(REQUEST_FROM==6&&$this->config['hideios']) {
                $selVipType = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and showit=1")->orderBy(['price' => SORT_ASC])->one();
            }
            else
            {
                $selVipType = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and is_recommend=1")->orderBy(['list_order' => SORT_ASC])->one();
            }

        }
        else
        {
            $selVipType = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and id=".$vip_type)->orderBy(['list_order'=>SORT_ASC])->one();
        }
        $selSettings = string2array($selVipType->settings);


        $vipNum = UserVipOrder::find()->where("status=1")->count();
        $vipNum = $vipNum+intval($this->baseconfig['virtualvips']);


        $latestOrders = UserVipOrder::find()->where("status=1 and vip_type in(select id from {{%user_vip_type}} where vip_cat='doc_vip_settings' and status=1 and showit=1)")->orderBy(['create_time'=>SORT_DESC])->limit(20)->all();
        $latestInfo = [];
        if(is_array($latestOrders))foreach($latestOrders as $order)
        {
            $latestInfo[] = array('avatar'=>$this->makeAvatar($order->user->avatar,120,120),'nick_name'=>hide_user_name($order->user->nick_name),'vip_title'=>$order->viptype->title,'create_time'=>$this->docconfig['fucktime']?'刚刚':info_last_time($order->create_time),'diccount_price'=>($order->viptype->old_price-$order->viptype->price)>0?'优惠了'.intval($order->viptype->old_price-$order->viptype->price).'元':'');
            $sort[] = $order->create_time;
        }

        //如果开启虚拟数据
        if($this->baseconfig['open_virtual'])
        {
            $virtualVipList = UserVirtual::find()->where("vip_type>0 and open_time<".TIMESTAMP." and vip_type in(select id from {{%user_vip_type}} where vip_cat='doc_vip_settings' and status=1 and showit=1)")->orderBy(['open_time'=>SORT_DESC])->limit(20)->all();
            if(is_array($virtualVipList))foreach($virtualVipList as $virtualVip)
            {
                $latestInfo[] = array('avatar'=>$virtualVip->avatar,'nick_name'=>hide_user_name($virtualVip->nick_name),'vip_title'=>$virtualVip->vipinfo->title,'create_time'=>$this->docconfig['fucktime']?'刚刚':info_last_time($virtualVip->open_time),'diccount_price'=>($virtualVip->vipinfo->old_price-$virtualVip->vipinfo->price)>0?'优惠了'.intval($virtualVip->vipinfo->old_price-$virtualVip->vipinfo->price).'元':'');
                $sort[] = $virtualVip->open_time;
            }

        }
        if(!empty($latestInfo))array_multisort($sort,SORT_DESC, $latestInfo);
        return [
            'error' => 0,
            'msg' => '获取成功',
            'data' => ['vipTypeList'=>$vipTypeList,'selVipType'=>$selVipType,'selSettings'=>$selSettings,'vipNum'=>$vipNum,'latestInfo'=>$latestInfo],
            'code'=>200
        ];



    }


    //返回文档浏览数
    public  function getDocView($views)
    {
        $virtualViews = $views+intval($this->docconfig['virtualviews']);
        return $virtualViews>=999?'999+':$virtualViews;
    }

    //返回文档下载数
    public  function getDocDowns($downs)
    {
        $virtualDowns = $downs+intval($this->docconfig['virtualdowns']);
        return $virtualDowns>=99?'99+':$virtualDowns;
    }

    //返回前台创作者名称信息
    public function getOwnername($user_id,$nick_name='')
    {
        if(empty($user_id))return '游客';
        $store = ShoppingStore::find()->where("user_id=$user_id")->one();
        if($store)
        {
            return $store->store_name;
        }
        else
        {
            if(!empty($nick_name))
            {
                return $nick_name;
            }
            else
            {
                $user = \app\modules\ucenter\models\User::findOne($user_id);
                return $user->nick_name;
            }
        }
    }

    //获取广告数据
    private function _getAdData($space_id)
    {
        $dataList = AdData::find()->where("space_id='".$space_id."' and status=1 and end_time>".TIMESTAMP)->orderBy(['list_order'=>SORT_ASC])->asArray()->all();
        return $dataList;
    }

    //文档详情(含预览转换)
    public function actionDetail()
    {
        $request_from = $this->get['request_from'];
        $id = $this->get['id'];
        if($id&&$request_from)
        {
            $doc = DocReal::findOne($id);
            if($doc->is_delete==1)
            {
                return [
                    'error' => 1,
                    'msg' => '暂不支持预览',
                    'data' => [],
                    'code'=>200
                ];
            }
            //摘要部分作替换
            $sesResult = sensitive($doc->description);
            if(!empty($sesResult['after']))
            {
                $doc->description = $sesResult['after'];
            }
            $docData = DocRealData::findOne($id);
            $docMapp = DocMapp::findOne($id);
            if(empty($docMapp))
            {
                $docMapp = new DocMapp();

                if($docData->file)
                {
                    $file = sys_auth($docData->file,'DECODE',$docData->hash);
                    $downResult = $this->_locateFile(getFileUrl($file),$doc['ext']);
                    $transferFolder = $downResult['data'][0];
                    $transferFile = $downResult['data'][1];
                    $relativeFolder = $downResult['data'][2];
                    $relativeFile = $downResult['data'][3];
                    $workPath = $this->_initWorkPath($transferFile);
                    $uploadResult = $this->simpleOss->Upload($transferFile,$relativeFile);
                    $remoteFileUrl = $uploadResult['data']['url'];
                    $pageInfo  = $this->_getRemoteFilePage($remoteFileUrl,$doc);
                    if($pageInfo['error']==0)
                    {
                        $imgcode  = [];
                        for($i=1;$i<=$pageInfo['data']['transferPage'];$i++) {
                            $tempUrl = $this->simpleOss->previewImg($remoteFileUrl, $i);
                            if($this->config['REMOTE_READ'])
                            {
                                $imgcode[] = $tempUrl;
                            }
                            else
                            {
                                //写图片到平台存储
                                $unitFile = $workPath.$i.'.jpg';
                                $requestData = https_request($tempUrl);
                                if(file_put_contents($unitFile,$requestData))
                                {
                                    $result = $this->simpleOss->Upload($unitFile,str_replace($this->transferDir,'',$unitFile));
                                    if($result['error']==0)
                                    {
                                        if($this->attachmentConfig['absolute_url'])
                                        {
                                            $imgcode[] = str_replace($this->config['OSS_INTERNAL_ENDPOINT'],$this->config['OSS_ENDPOINT'],$result['data']['url']);
                                        }
                                        else
                                        {
                                            $imgcode[] = $result['data']['path'];
                                        }

                                    }
                                    else
                                    {

                                        return [
                                            'error' => 1,
                                            'msg' => $result['msg']
                                        ];
                                    }
                                }
                            }


                        }
                        $preview_num = $this->_getPreviewNum($pageInfo['data']['pageNum'],$pageInfo['data']['transferPage']);
                        $page_num = $pageInfo['data']['pageNum'];
                        $docMapp->id = $id;
                        $docMapp->preview_num = $preview_num;
                        $docMapp->page_num = $page_num;
                        $docMapp->imgcode = json_encode($imgcode);
                        $docMapp->save();
                        if(!$this->config['REMOTE_READ'])
                        {
                            $this->simpleOss->delete($relativeFile);
                        }



                    }
                }
            }
            else
            {
                $imgcode = json_decode($docMapp->imgcode,true);
                $preview_num  = $docMapp->preview_num;
                $page_num  = $docMapp->page_num;

            }
            if(is_array($imgcode))foreach($imgcode as $k=>$v)
            {
                $imgcode[$k] = $this->_getFileUrl($v);
            }
            //SEO信息设置
            $seosettingsPre = 'wapcontent_';
            $category = Category::findOne($doc->cat_id);
            $categorySeoSettings = Category::getCatSeoSettings($doc->cat_id,$seosettingsPre);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}','{title}','{keywords}','{tags}','{description}'],
                'values'=>[$this->baseconfig['brand'],$category->cat_name,$doc->title,$doc->keywords,$doc->tags,$doc->description],
                'pre'=>$seosettingsPre
            );
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);
            //文档预览配置信息
            if(!empty($this->user_id))
            {
                $hasRights = DocReal::checkUserRights($doc,$this->user_id);
            }
            if($doc->doc_type==1)
            {
                if(in_array($doc->ext,['zip','rar'])){
                    $view='detail_yasuo';
                }else if(in_array($doc->ext,['mp3','mp4'])){
                    $view = 'detail_media';
                    $media_thumb = getFileUrl($doc->thumb);
                    $preview_time = secondTime($doc->preview_num);
                    $previewConfig = [
                        'id'=> $doc->id,
                        'media_thumb'=>$media_thumb,
                        'preview_time'=>$preview_time,
                        'ext'=>$doc->ext
                    ];
                }
                else
                {
                    $view = 'detail';
                    //预览配置
                    $preview_num =  $hasRights?count($imgcode):intval($preview_num);
                    $left_preview_num = $preview_num;
                    $init_preview_num = $this->docconfig['init_preview_num']?$this->docconfig['init_preview_num']:3;
                    if($init_preview_num>=$preview_num){
                        $init_preview_num = $preview_num;
                    }
                    $left_page_num = $page_num;
                    $step_preview_num = $this->docconfig['step_preview_num']?$this->docconfig['step_preview_num']:3;
                    $previewConfig = [
                        'page_num'=>$page_num,
                        'preview_num'=>$preview_num,
                        'left_preview_num'=>$left_preview_num,
                        'init_preview_num'=>$init_preview_num,
                        'left_page_num'=>$left_page_num,
                        'step_preview_num'=>$step_preview_num,
                        'start_page'=>0,
                    ];
                }
            }
            else if($doc->doc_type==3)
            {
                $view = 'detail_pan';
            }
            else if($doc->doc_type==4)
            {
                $view = 'detail_paper';
            }

            //文档关键信息
            $vipfreeDown = 0;
            $old_price = number_format($doc->coin_price/$this->coinconfig['coin_recharge_rate'],2);
            $old_pay_price = floatval($doc->coin_price/$this->coinconfig['coin_recharge_rate']);
            $old_coin_price = $doc->coin_price;
            if(!empty($this->userInfo['vip_settings']))
            {
                $discount = ($this->userInfo['vip_settings']['buy_doc_discount']/100);
                $discountTxt = ($this->userInfo['vip_settings']['buy_doc_discount']/10);
                $pay_price = number_format($old_pay_price*$discount,2);
                //$if_pay_price = $pay_price;
                //VIP免费文档且当前用户是VIP
                if($doc->vip_free==1)
                {
                    $vipfreeDown = 1;
                    $pay_coin_price = 0;
                    $discountAd = '尊敬的'.$this->userInfo['vip_name'].'，您可以免费下载';
                }
                else
                {
                    if($discount==0)$vipfreeDown = 1;
                    $pay_coin_price = number_format($old_coin_price*$discount,2);
                    $discountAd = '尊敬的'.$this->userInfo['vip_name'].'，您可以享受'.$discountTxt.'折优惠下载';
                }
            }
            else
            {
                $recVipType = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and is_recommend=1")->orderBy(['list_order'=>SORT_ASC])->one();
                $recVipSettings = string2array($recVipType->settings);
                $discount = ($recVipSettings['buy_doc_discount']/100);
                $discountTxt = ($recVipSettings['buy_doc_discount']/10);
                $pay_price = number_format($old_pay_price,2);
                $if_pay_price = number_format($old_pay_price*$discount,2);
                $pay_coin_price = number_format($old_coin_price,2);
                $if_coin_price = number_format($old_coin_price*$discount,2);
                //VIP免费文档
                if($doc->vip_free==1)
                {
                    $discountAd = '开通会员免费下载';
                }
                else
                {
                    $discountAd = '开通会员享'.$discountTxt.'折优惠下载（仅需'.$if_pay_price.'元）';
                }
            }
            //对于免费折扣表述做处理
            if($discount==1)
            {
                $discountAd = '';
            }
            else
            {
                $discountAd = str_replace('0折优惠','免费',$discountAd);
                $discountAd = str_replace('（仅需0.00元）','',$discountAd);
                $discountAd = str_replace('（仅需0元）','',$discountAd);
            }
            //判断收藏状态
            $favored = false;
            if($this->user_id)
            {
                $exist = UserFavorite::find()->where("user_id=".$this->user_id." and table_name='".DocReal::shortTableName()."' and data_id='".$doc->id."'")->exists();
                if($exist)
                {
                    $favored = true;
                }
            }

            $docConfig = [
                'id' =>$doc->id,
                'doc_type'=>$doc->doc_type,
                'realfree'=>$doc->realfree,
                'vip_free'=>$doc->vip_free,
                'is_vip'=>$doc->is_vip,
                'freebyaccount'=>$this->docconfig['freebyaccount'],
                'freebyscan'=>$this->docconfig['freebyscan'],
                'title'=>$doc->title,
                'vipTit'=>DocReal::getVipTit($doc->is_vip,$doc->vip_free,$doc->is_free,$doc->coin_price),
                'ext'=>$doc->ext?$doc->ext:DocReal::typeOptions($doc->doc_type),
                'filesize'=>sizecount($doc->filesize),
                'real_filesize'=>intval($doc->filesize),
                'pagenum'=>DocReal::getShowPageNum($doc->page_num,$doc->ext,string2array($doc->data->packfiles)),
                'real_pagenum'=>$doc->page_num,
                'coin_price'=>$doc->coin_price,
                'old_price'=>$old_price,
                'pay_price'=>$pay_price,
                'discount_price'=>(parseNumber($old_price)-parseNumber($pay_price)),
                'old_coin_price'=>$old_coin_price,
                'pay_coin_price'=>$pay_coin_price,
                'if_pay_price'=>$if_pay_price,
                'coin_name'=>$this->coinconfig['coin_name'],
                'coin'=>$this->userInfo['coin'],
                'discountTip'=>'',
                'discountAd'=>$discountAd,
                'vipfreeDown'=>$vipfreeDown,
                'hasRights'=>$hasRights,
                'iamvip'=>!empty($this->userInfo['vip_settings'])?1:0,
                'extimg'=>$this->assetsUrl.'images/icon/s-'.DocReal::getExtImgName($doc->ext).'.png',
                'downs'=>$this->getDocDowns($doc->downs),
                'create_time'=>get_date($doc->create_time,'Y-m-d'),
                'owner_nick'=>$this->getOwnername($doc->user_id),
                'size'=>sizecount($doc->filesize),
                'topcatname'=>DocReal::getTopCatName($doc->root_cat_id),
            ];

            //推荐文档
            if($doc->doc_type!=2)
            {
                $recDocList = DocReal::find()->where("is_recommend=1 and cat_id=".$doc->cat_id." and status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->select(['id','thumb','ext','title','description','views','downs','coin_price','create_time','page_num'])->limit(5)->all();
                if(is_array($recDocList))foreach($recDocList as $recDoc)
                {
                    $existIds[] = $recDoc->id;
                }

                if(count($recDocList)<5)
                {
                    $limit = 5-count($recDocList);
                    if(!empty($existIds))
                    {
                        $addRecList = DocReal::find()->where('cat_id='.$doc->cat_id.' and status=1 and is_delete=0 and id not in('.join(",",$existIds).') and doc_type!=2')->orderBy(['id'=>SORT_DESC])->select(['id','thumb','ext','title','description','views','downs','coin_price','create_time','page_num'])->limit($limit)->all();
                    }
                    else
                    {
                        $addRecList = DocReal::find()->where('cat_id='.$doc->cat_id.' and status=1 and is_delete=0 and doc_type!=2')->orderBy(['id'=>SORT_DESC])->select(['id','thumb','ext','title','description','views','downs','coin_price','create_time','page_num'])->limit($limit)->all();
                    }
                    $recDocList = array_merge($recDocList,$addRecList);
                }
                $recResultList = [];
                if(!empty($recDocList))foreach($recDocList as $k=>$recDoc)
                {
                    $recResultList[$k] = array(
                        'id'=> $recDoc->id,
                        'thumb'=> $this->makeThumb($recDoc->thumb,320,340),
                        'icon' =>  $this->assetsUrl.'images/icon/'.DocReal::getExtImgName($recDoc->ext).'.png',
                        'ext'=> $recDoc->ext,
                        'title'=> $recDoc->title,
                        'description'=> $recDoc->description,
                        'views'=> $this->getDocView($recDoc->views),
                        'downs'=> $this->getDocDowns($recDoc->downs),
                        'coin_price'=> $recDoc->coin_price,
                        'create_time'=> get_date($recDoc->create_time,'Y-m-d'),
                        'page_num'=> DocReal::getShowPageNum($recDoc->page_num,$recDoc->ext,string2array($recDoc->data['packfiles']),'文件')
                    );

                }
            }
            else
            {
                //查询合辑关联的文档
                $controller = new \app\common\controllers\FController('default','web');
                $controller->initFilterConfig();
                $docFilterConfig = $controller->filterConfig['doc'];
                $multiSearch = MultiSearchUrl::getSelfInstance(array('fieldConfig'=> $docFilterConfig['fieldConfig'],'sortConfig'=>$docFilterConfig['sortConfig']));
                $searchConditions = $multiSearch->getSearchConditions();
                $conditionsTypes = $multiSearch->getConditionsTypes();
                $kw = $multiSearch->getKeyword($searchConditions);
                //序列化多维度筛选
                $sqlInfo  = $multiSearch->sqllizeConditions();
                $st = $multiSearch->getConditionValueByType($searchConditions,'st');
                $docIds = Yii::$app->db->createCommand("SELECT doc_id FROM {{%doc_col}} where col_id=$id")->queryColumn();
                if(!empty($docIds))
                {
                    //初始化查询语句
                    $query = DocReal::find()->asArray();
                    $sql = " 1=1 ";
                    if(!empty($docIds)) $sql .= " and id in (".join(',',$docIds).") ";
                    if(!empty($kw)) $sql .= " and title like '%".$kw."%'";
                    if($sqlInfo['where']) $sql.= $sqlInfo['where'];
                    $query->where($sql);
                    //没有排序条件，默认按最新上传时间
                    if(empty($sqlInfo['order']))$sqlInfo['order']="order by create_time desc";
                    $query->orderBy(str_replace('order by ','',$sqlInfo['order']));
                    //分页
                    $countQuery = clone $query;
                    $currentPage = Yii::$app->request->get('page',1);
                    $pageSize = 20;//每页显示数量
                    $pages = new Pagination([
                        'totalCount' => $countQuery->count(),
                        'pageSize'   => $pageSize,
                        'defaultPageSize' => $pageSize //添加默认
                    ]);
                    $resultList =  $query->offset($pages->offset)->limit($pages->limit)->all();
                    //获取副表数据
                    if(is_array($resultList))foreach($resultList as $uresult)
                    {
                        $ids[] = $uresult['id'];
                    }
                    if(!empty($ids))
                    {
                        $resultDataList = DocRealData::find()->where("id in(".join(",",$ids).")")->asArray()->all();
                    }

                    if(is_array($resultList))foreach($resultList as $k=>$result)
                    {
                        $resultList[$k]['thumb'] = $this->makeThumb($result['thumb'],320,340);
                        $resultList[$k]['icon'] =  $this->assetsUrl.'images/icon/'.DocReal::getExtImgName($result['ext']).'.png';
                        $resultList[$k]['views'] = $this->getDocView($result['views']);
                        $resultList[$k]['downs'] = $this->getDocDowns($result['downs']);
                        $resultList[$k]['doc_num'] = $result['doc_num'];
                        $resultList[$k]['coin_price'] = number_format($result['coin_price'],1);
                        $resultList[$k]['create_time'] = get_date($result['create_time'],'Y-m-d');
                        if(is_array($resultDataList))foreach($resultDataList as $uresultData)
                        {
                            if($uresultData['id']==$result['id']&&($result['page_num']||$uresultData['packfiles']))
                            {
                                $resultList[$k]['page_num'] = DocReal::getShowPageNum($result['page_num'],$result['ext'],string2array($uresultData['packfiles']),'文件');
                            }
                        }
                    }
                }


            }
            if($doc->doc_type==2)
            {
                return [
                    'error' => 0,
                    'msg' => '转换成功',
                    'data' => ['imgcode'=>$imgcode,'previewConfig'=>$previewConfig,'docConfig'=>$docConfig,'view'=>$view,'metaInfo'=>$metaInfo,'doc'=>$doc,'docData'=>$docData,'recResultList'=>$recResultList,'favored'=>$favored,'table_name'=>DocReal::shortTableName(),'resultList'=>$resultList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize,'colthumb'=>getFileUrl($doc->thumb)],
                    'code'=>200
                ];
            }
            else
            {
                return [
                    'error' => 0,
                    'msg' => '转换成功',
                    'data' => ['imgcode'=>$imgcode,'previewConfig'=>$previewConfig,'docConfig'=>$docConfig,'view'=>$view,'metaInfo'=>$metaInfo,'doc'=>$doc,'docData'=>$docData,'recResultList'=>$recResultList,'favored'=>$favored,'table_name'=>DocReal::shortTableName()],
                    'code'=>200
                ];
            }

        }
        else
        {
            return [
                'error' => 1,
                'msg' => '缺少参数',
                'data' => [],
                'code'=>200
            ];
        }




    }
    //付款后，单篇文档处理
    public function actionAdddowncode()
    {
        try
        {
            $doc_id = $this->post['doc_id'];
            $order_id  = $this->post['order_id'];
            if(empty($doc_id)||empty($order_id))
            {
                return [
                    'error' => 1,
                    'msg' => '缺少参数',
                    'data' => [],
                    'code'=>200
                ];
            }
            $order = ShoppingOrder::findOne($order_id);
            $doc = DocReal::findOne($doc_id);
            $downCode = new \app\modules\doc\models\DocDowncode();
            $downCode->doc_id = $doc_id;
            $downCode->user_id = intval($order->user_id);
            $downCode->openid = $order->order_sn;
            $downCode->downcode =  strval(getDowncode($doc->id));
            $downCode->doc_user_id = $doc->user_id;
            $downCode->type = 2;
            $downCode->create_time = TIMESTAMP;
            $downCode->save();
            //判断用户VIP权限情况
            if($order->user_id) $vipSettings = User::findOne($order->user_id)->vipSettings();
            //如果是机构推广文档,标记推广文档订单
            if($doc->is_ad)
            {
                $store = \app\modules\shopping\models\ShoppingStore::find()->where("user_id=".$doc->user_id)->one();
                if($store)
                {
                    $order->store_id = $store->store_id;
                    $order->save();
                }

            }

            //将价格转成金币数量
            $coin_num =  $order->total_price*Yii::$app->params['coin']['coin_recharge_rate'];
            //生成支付记录
            $paylog = new \app\modules\doc\models\DocPaylog();
            $paylog->user_id = intval($order->user_id);
            $paylog->doc_user_id = intval($doc->user_id);
            $paylog->doc_id = $doc->id;
            $paylog->cat_id = $doc->cat_id;
            $paylog->cat_ids = $doc->cat_ids;
            $paylog->doc_type = $doc->doc_type;
            $paylog->is_vip = ($doc->is_vip||(!empty($vipSettings)&&$vipSettings['buy_doc_discount']<100))?1:0;
            $paylog->coin_price = $doc->coin_price;
            $paylog->coin_num = $coin_num;
            $paylog->agent_id = intval($order->user->referer_id);
            $paylog->agent_ids = strval($order->user->referer_ids);
            $paylog->create_time = TIMESTAMP;
            if($paylog->save())
            {
                $doc->updateCounters(['sales'=>1]);
                $left_coin = $coin_num;
                $point_num = intval($order->total_price*Yii::$app->params['point']['rmb_price_rate']);
                //购买方
                $logTitleBuy = '购买'.DocReal::typeOptions($doc->doc_type);
                if($order->user_id)
                {
                    Wallet::pointChange($order->user_id,$point_num,$logTitleBuy,1,'point',DocReal::shortTableName(),$doc->id);
                    //处理分销
                    $left_coin = Wallet::docCommission($order->user_id,$doc,$paylog,$left_coin);
                }

                //出售方
                $logTitleSell = '出售'.DocReal::typeOptions($doc->doc_type);

                if($left_coin>0&&$doc->user_id)
                {
                    //金币变化
                    Wallet::coinChange($doc->user_id,$left_coin,$logTitleSell,1,'coin_income',DocReal::shortTableName(),$doc->id);
                    //消息通知
                    MessageOne::soldDoc($logTitleSell,$doc,$left_coin);
                }
                return  [
                    'error' => 0,
                    'msg' => '请求成功',
                    'data' => ['url'=>WEB_URL.'ajax/downdoc/?direct=1&downcode='.$downCode->downcode],
                ];
            }
            else
            {

                return [
                    'error' => 1,
                    'msg' => $paylog->returnFirstError(),
                    'data' => [],
                    'code'=>200
                ];
            }
        }
        catch(\Exception $e)
        {

            return [
                'error' => 1,
                'msg' => $e->getMessage(),
                'data' => [],
                'code'=>200
            ];
        }
    }

    //下载文件到转码目录
    private function _locateFile($file,$ext)
    {
        if(!check_remote_file_exists($file))return array('error'=>1,'msg'=>'文件不存在');
        //if(in_array($ext,array('jpg','jpeg','gif','png','bmp')))return array('error'=>0,'msg'=>'无需下载');
        $result = parse_url($file);
        $result['path'] = str_replace('/upload/','',$result['path']);
        $relativeFile = ltrim(str_replace('/',DIRECTORY_SEPARATOR,$result['path']),DIRECTORY_SEPARATOR);
        $relativeFolder = dirname($relativeFile).DIRECTORY_SEPARATOR;
        $transferFile = $this->transferDir.$relativeFile;
        $transferFolder = dirname($transferFile).DIRECTORY_SEPARATOR;
        dir_create($transferFolder);
        if(file_exists($transferFile))
        {
            return   array('error'=>0,'msg'=>'下载成功','data'=>[$transferFolder,$transferFile,$relativeFolder,$relativeFile]);
        }
        if($this->ossConfig['OPEN_OSS'])
        {
            $downresult = $this->oss->downLoad($transferFile,$relativeFile);
            if($downresult['error']==0)
            {
                return   array('error'=>0,'msg'=>'下载成功','data'=>[$transferFolder,$transferFile,$relativeFolder,$relativeFile]);
            }
            else
            {
                return   array('error'=>1,'msg'=>$downresult['msg']);
            }
        }
        else
        {
            if(is_net_file($file))
            {
                file_put_contents($transferFile,file_get_contents($file));
            }
            else
            {
                file_put_contents($transferFile,file_get_contents(UPLOAD_URL.ltrim($result['path'],'/')));
            }
            return   array('error'=>0,'msg'=>'下载成功','data'=>[$transferFolder,$transferFile,$relativeFolder,$relativeFile]);
        }


    }
    //根据临时转换文件路径，生成目标子目录
    private function _initWorkPath($transferFile)
    {
        $ext = fileext($transferFile);
        $basename = basename($transferFile,'.'.$ext);
        $workPath = dirname($transferFile).DIRECTORY_SEPARATOR.md5($basename).DIRECTORY_SEPARATOR;
        dir_create($workPath);
        return $workPath;
    }

    //获取远程文件总页数
    private  function _getRemoteFilePage($remoteFileUrl,$doc)
    {
        if($doc->page_num>0)
        {
            $pageNum = $doc->page_num;
            if($this->transferConfig['fullpage'])
            {
                $transferPage = $pageNum;
            }
            else
            {
                if($this->transferConfig['transferpage_type']=='page')
                {
                    $transferPage = $this->transferConfig['transferpage'];
                }
                else
                {
                    $transferPagePercent = (float)$this->transferConfig['transferpage']/100;
                    $transferPage = ceil($transferPagePercent*$pageNum);
                }
            }

            if($this->transferConfig['transfermaxpage']>0&&$transferPage>$this->transferConfig['transfermaxpage'])
            {

                $transferPage = $this->transferConfig['transfermaxpage'];
            }

            if($transferPage>$pageNum)$transferPage = $pageNum;
            if($transferPage==0)$transferPage = 1;
            return [
                'error' => 0,
                'msg' => '获取页数成功',
                'data'=>['pageNum'=>$pageNum,'transferPage'=>$transferPage]
            ];
        }
        else
        {
            $min_page = 0;
            $max_page = 0;
            //精算页码（1000范围内）
            for($i=1;$i<=10;$i++)
            {
                $try_min_page = ($i-1)*100;
                $try_max_page = $i*100;
                //最小页检测
                $tryMinUrl =  $this->simpleOss->previewImg($remoteFileUrl,$try_min_page);
                $minHeaderInfo = get_headers($tryMinUrl);
                $minStatusCode = substr($minHeaderInfo[0], 9, 3);

                //最大页检测
                $tryMaxUrl =  $this->simpleOss->previewImg($remoteFileUrl,$try_max_page);

                $maxHeaderInfo = get_headers($tryMaxUrl);
                $maxStatusCode = substr($maxHeaderInfo[0], 9, 3);
                if($minStatusCode=='200'&&$maxStatusCode=='404')
                {
                    $min_page = $try_min_page;
                    $max_page = $try_max_page;
                    break;
                }
            }

            //继续精算页码
            for($i=1;$i<=10;$i++)
            {
                $try_page = $min_page+($i*10);
                $tryUrl =  $this->simpleOss->previewImg($remoteFileUrl,$try_page);
                $headerInfo = get_headers($tryUrl);
                $statusCode = substr($headerInfo[0], 9, 3);
                if($statusCode=='404')
                {
                    $max_page = $try_page;
                    $min_page = $try_page-10;
                    break;
                }
            }

            for($i=$min_page;$i<=$max_page;$i++)
            {
                $tempUrl = $this->simpleOss->previewImg($remoteFileUrl,$i);
                $headerInfo = get_headers($tempUrl);
                $statusCode = substr($headerInfo[0], 9, 3);
                if($statusCode=='404')
                {
                    $pageNum =  ($i-1);
                    if($this->transferConfig['fullpage'])
                    {
                        $transferPage = $pageNum;
                    }
                    else
                    {
                        if($this->transferConfig['transferpage_type']=='page')
                        {
                            $transferPage = $this->transferConfig['transferpage'];
                        }
                        else
                        {
                            $transferPagePercent = (float)$this->transferConfig['transferpage']/100;
                            $transferPage = ceil($transferPagePercent*$pageNum);
                        }
                    }

                    if($this->transferConfig['transfermaxpage']>0&&$transferPage>$this->transferConfig['transfermaxpage'])
                    {

                        $transferPage = $this->transferConfig['transfermaxpage'];
                    }

                    if($transferPage>$pageNum)$transferPage = $pageNum;
                    if($transferPage==0)$transferPage = 1;
                    return [
                        'error' => 0,
                        'msg' => '获取页数成功',
                        'data'=>['pageNum'=>$pageNum,'transferPage'=>$transferPage]
                    ];

                }

            }
            return [
                'error' => 1,
                'msg' => '获取页数失败',
                'data'=>[]
            ];
        }



    }

    //获取预览页数
    private function _getPreviewNum($pageNum,$transferPage)
    {
        if($this->transferConfig['previewfullpage'])
        {
            $preview_num = $pageNum;
        }
        else
        {
            if($this->transferConfig['previewmaxpage_type']=='page')
            {
                $preview_num = $this->transferConfig['previewmaxpage'];
            }
            else
            {
                $previewPagePercent = (float)$this->transferConfig['previewmaxpage']/100;
                $preview_num = ceil($previewPagePercent*$pageNum);
            }
        }
        if($preview_num>$pageNum)$preview_num = $pageNum;
        if($preview_num==0)$preview_num = 1;
        if($this->transferConfig['transfermaxpage']>0&&$preview_num>$this->transferConfig['transfermaxpage']){
            $preview_num = $this->transferConfig['transfermaxpage'];
        }
        if($preview_num>$transferPage)$preview_num = $transferPage;
        return $preview_num;
    }

    //获得文件绝对路径
    private function _getFileUrl($path,$internal=0)
    {
        if(empty($path)) return;
        if(strpos($path,'http')!==false)
        {
            $path = str_replace(array('https://','http://'),array(SITE_PROTOCOL,SITE_PROTOCOL),$path);
        }
        else
        {
            if($internal==1)
            {
                $internalOssUrl = SITE_PROTOCOL.$this->config['OSS_BUCKET'].'.'.$this->config['OSS_INTERNAL_ENDPOINT'].'/';
                $path =  $internalOssUrl.$path;
            }
            else
            {
                $ossUrl = SITE_PROTOCOL.$this->config['OSS_BUCKET'].'.'.$this->config['OSS_ENDPOINT'].'/';
                $path =  $ossUrl.$path;
            }

        }
        if(IN_WAP)
        {
            $path = str_replace(WEB_URL,WAP_URL,$path);
        }
        return $path;
    }





    //微信登录
    public function actionWxlogin()
    {
        $get = $this->get;
        extract($get);
        if($code&&$encryptedData&&$iv)
        {
            $loginUrl = 'https://api.weixin.qq.com/sns/jscode2session?appid='.$this->config['weixin_appid'].'&secret='.$this->config['weixin_appsecret'].'&js_code='.$code.'&grant_type=authorization_code';
            $result = json_decode(https_request($loginUrl),true);
            if($result['openid'])
            {
                //解密手机号
                $decoder = new WXBizDataCrypt($this->config['weixin_appid'], $result['session_key']);
                $errCode = $decoder->decryptData($encryptedData, $iv, $decodeData );
                $decodeData = json_decode($decodeData,true);
                if($errCode==0)
                {
                    $openAuthInfo['app'] = 'wxapp';
                    $openAuthInfo['app_uid'] = strval($result['openid']);
                    $openAuthInfo['app_unionname'] = 'wx';
                    $openAuthInfo['app_unionid'] = strval($result['unionid']);
                    $openAuthInfo['mobile'] = strval($decodeData['phoneNumber']);
                    $openAuthInfo['share_no'] = strval($get[Yii::$app->params['shareArgName']]);
                    $openAuthInfo['refer_page'] = strval($get[Yii::$app->params['referPageName']]);
                    $return = $this->_doOpenAuthLogin($openAuthInfo);
                }
                else
                {
                    $return = [
                        'error' => 1,
                        'msg' => '登录失败(001)',
                        'data'=>[]
                    ];
                }
            }
            else
            {
                $return = [
                    'error' => 1,
                    'msg' => '登录失败(002)',
                    'data'=>[]
                ];
            }
        }
        else
        {
            $return = [
                'error' => 1,
                'msg' => '登录失败(003)',
                'data'=>[]
            ];
        }
        return $return;
    }

    //简单获取微信openid
    public function actionSimplewxlogin()
    {
        $get = $this->get;
        extract($get);
        if($code)
        {
            $loginUrl = 'https://api.weixin.qq.com/sns/jscode2session?appid='.$this->config['weixin_appid'].'&secret='.$this->config['weixin_appsecret'].'&js_code='.$code.'&grant_type=authorization_code';
            $result = json_decode(https_request($loginUrl),true);
            if($result['openid'])
            {
                $return = [
                    'error' => 0,
                    'msg' => '登录成功',
                    'data'=>['openid'=>$result['openid']]
                ];
            }
            else
            {
                $return = [
                    'error' => 1,
                    'msg' => '登录失败',
                    'data'=>[]
                ];
            }

        }
        else
        {
            $return = [
                'error' => 1,
                'msg' => '登录失败',
                'data'=>[]
            ];
        }
        return $return;
    }


    //抖音登录
    public function actionTtlogin()
    {
        $get = $this->get;
        extract($get);
        if($openid)
        {
            $openAuthInfo['app'] = 'ttapp';
            $openAuthInfo['app_uid'] = strval($openid);
            $openAuthInfo['app_unionname'] = 'tt';
            $openAuthInfo['app_unionid'] = strval($unionid);
            $openAuthInfo['mobile'] = '';
            $openAuthInfo['nick_name'] = $nickName;
            $openAuthInfo['avatar'] = $avatarUrl;
            $openAuthInfo['share_no'] = strval($get[Yii::$app->params['shareArgName']]);
            $openAuthInfo['refer_page'] = strval($get[Yii::$app->params['referPageName']]);
            $return = $this->_doOpenAuthLogin($openAuthInfo);
        }
        else
        {
            $return = [
                'error' => 1,
                'msg' => '登录失败(001)',
                'data'=>[]
            ];
        }
        return $return;
    }


    //简单获取抖音openid
    public function actionSimplettlogin()
    {
        $get = $this->get;
        extract($get);
        if($code)
        {
            $arr = [
                'appid' => $this->config['appid'], //抖音appid
                'secret' => $this->config['appsecret'], //抖音secret
                'code' => $code, //前台获取的code
                'anonymous_code' => '',
            ];
            $url = 'https://developer.toutiao.com/api/apps/v2/jscode2session'; //抖音接口地址
            //获取信息
            $result = $this->getJson($url, $arr);
            $result = json_decode($result, true);

            if($result['data']['openid'])
            {
                $return = [
                    'error' => 0,
                    'msg' => '登录成功',
                    'data'=>['openid'=>$result['data']['openid'],'unionid'=>$result['data']['unionid']]
                ];
            }
            else
            {
                $return = [
                    'error' => 1,
                    'msg' => '登录失败',
                    'data'=>[]
                ];
            }

        }
        else
        {
            $return = [
                'error' => 1,
                'msg' => '登录失败',
                'data'=>[]
            ];
        }
        return $return;
    }

    //执行第三方授权登录
    private function _doOpenAuthLogin($openAuthInfo)
    {
        //如果微信开启了联合登录
        if(Yii::$app->params['openauth']['openUnionId']==1&&$openAuthInfo['app_unionname']=='wx'&&!empty($openAuthInfo['app_unionid']))
        {
          $openAuth = UserOpenAuth::find()->where("app_unionname='".$openAuthInfo['app_unionname']."' and app_unionid='".$openAuthInfo['app_unionid']."'")->orderBy(['id'=>SORT_DESC])->one();
        }
        else
        {
            $openAuth = UserOpenAuth::find()->where("app='".$openAuthInfo['app']."' and app_uid='".$openAuthInfo['app_uid']."'")->one();
        }
        if($openAuth->user_id>0)
        {
            $user = User::findOne($openAuth->user_id);
        }
        else
        {

            //如果没有关联记录
            if(empty($openAuth)){
                $userInfo['mobile'] = $openAuthInfo['mobile'];
                if($openAuthInfo['avatar'])$userInfo['avatar'] = $openAuthInfo['avatar'];
                if($openAuthInfo['nick_name'])$userInfo['nick_name'] = $openAuthInfo['nick_name'];
                $openAuth = new UserOpenAuth();
                $openAuth->app = $openAuthInfo['app'];
                $openAuth->app_uid = $openAuthInfo['app_uid'];
                $openAuth->scene_id = '';
                $openAuth->user_info = base64_encode(array2string($userInfo));
                $openAuth->bind_time = TIMESTAMP;
                $openAuth->hash = md5($openAuth->app.$openAuth->app_uid);
                $openAuth->app_unionid = $openAuthInfo['unionid']?$openAuthInfo['unionid']:'';
                $openAuth->app_unionname = $openAuthInfo['app_unionname'];
                $openAuth->share_no = $openAuthInfo['share_no'];
                $openAuth->save();
            }

            //如果有手机账号关联
            if($openAuthInfo['mobile'])
            {
                $user = User::find()->where("mobile='".$openAuthInfo['mobile']."'")->limit(1)->one();
                if(empty($openAuth->user_id)&&$user){
                    $openAuth->user_id = $user->user_id;
                    $openAuth->save();
                }
            }

            //创建新用户
            if(empty($openAuth->user_id)&&empty($user))
            {
                $user = Identify::createUser($openAuth,getSysconfigValue('default_user_model'));
                $openAuth->user_id = $user->user_id;
                $openAuth->save();

            }

        }

        //请求登录
        $tokenObj = $user->generateAccessToken($user,REQUEST_FROM);
        $access_token = $user->access_token;
        return [
            'error' => 0,
            'msg' => '登录成功，页面跳转中...',
            'data' => ['refer_page'=>$openAuthInfo['refer_page'],'access_token'=>$access_token,'access_token_expire_time'=>$tokenObj->create_time+Yii::$app->params['apiTokenExpire']],
            'code'=>200
        ];
    }

    //curl请求 调用抖音接口
    protected function getJson($url, $data, $ssl = true)
    {
        //curl完成
        $curl = curl_init();
        $data   = json_encode($data);
        //设置curl选项
        curl_setopt($curl, CURLOPT_URL, $url); //URL
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '
Mozilla/5.0 (Windows NT 6.1; WOW64; rv:38.0) Gecko/20100101 Firefox/38.0 FirePHP/0.7.4';
        curl_setopt($curl, CURLOPT_USERAGENT, $user_agent); //user_agent，请求代理信息
        curl_setopt($curl, CURLOPT_AUTOREFERER, true); //referer头，请求来源
        curl_setopt($curl, CURLOPT_TIMEOUT, 30); //设置超时时间
        //SSL相关
        if ($ssl) {
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); //禁用后cURL将终止从服务端进行验证
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2); //检查服务器SSL证书中是否存在一个公用名(common name)。
        }
        // 处理post相关选项
        curl_setopt($curl, CURLOPT_POST, true); // 是否为POST请求
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data); // 处理请求数据
        // 处理响应结果
        curl_setopt($curl, CURLOPT_HEADER, false); //是否处理响应头
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); //curl_exec()是否返回响应结果

        // 发出请求
        $response = curl_exec($curl);
        if (false === $response) {
            echo '<br>', curl_error($curl), '<br>';
            return false;
        }
        curl_close($curl);
        return $response;
    }
    //抖音预下单签名 - start
    public function ttsign($map,$salt) {
        $rList = [];
        foreach($map as $k =>$v) {
            if ($k == "other_settle_params" || $k == "app_id" || $k == "sign" || $k == "thirdparty_id")
                continue;

            $value = trim(strval($v));
            if (is_array($v)) {
                $value = $this->arrayToStr($v);
            }

            $len = strlen($value);
            if ($len > 1 && substr($value, 0,1)=="\"" && substr($value, $len-1)=="\"")
                $value = substr($value,1, $len-1);
            $value = trim($value);
            if ($value == "" || $value == "null")
                continue;
            $rList[] = $value;
        }
        $rList[] = $salt;
        sort($rList, SORT_STRING);
        return md5(implode('&', $rList));
    }

    public function arrayToStr($map) {
        $isMap = $this->isArrMap($map);
        $result = "";
        if ($isMap){
            $result = "map[";
        }
        $keyArr = array_keys($map);
        if ($isMap) {
            sort($keyArr);
        }

        $paramsArr = array();
        foreach($keyArr as  $k) {
            $v = $map[$k];
            if ($isMap) {
                if (is_array($v)) {
                    $paramsArr[] = sprintf("%s:%s", $k, $this->arrayToStr($v));
                } else  {
                    $paramsArr[] = sprintf("%s:%s", $k, trim(strval($v)));
                }
            } else {
                if (is_array($v)) {
                    $paramsArr[] = $this->arrayToStr($v);
                } else  {
                    $paramsArr[] = trim(strval($v));
                }
            }
        }

        $result = sprintf("%s%s", $result, join(" ", $paramsArr));
        if (!$isMap) {
            $result = sprintf("[%s]", $result);
        } else {
            $result = sprintf("%s]", $result);
        }

        return $result;
    }

    public function isArrMap($map) {
        foreach($map as $k =>$v) {
            if (is_string($k)){
                return true;
            }
        }

        return false;
    }


    public  function actionPushorder(){
        extract($this->post);
        $order = ShoppingOrder::findOne($order_id);
        $data=[];//获取订单信息
        $api = "https://developer.toutiao.com/api/apps/order/v2/push";
        //组装商品
        $item_list = [
            [
                'item_code' => $order->pay_credit,
                'title'=>$order->remark,
                'img'=>getFileUrl($this->config['shortlogo']),
                'amount'=>1,
                'price'=>(int)($order->total_price*100)
            ]
        ];//参数对应请查看官方文档，注意字段类型
        if(strpos($order->pay_credit,'buyvip')!==false)
        {
            $detailUrl = '/pages/ucenter/vip/vip';
        }
        if(strpos($order->pay_credit,'buydoc')!==false)
        {
            $docId = str_replace('buydoc_','',$order->pay_credit);
            $detailUrl = '/pages/doc/doc?id='.$docId;
        }
        if(strpos($order->pay_credit,'coinrecharge')!==false)
        {
            $detailUrl = '/pages/ucenter/coincharge/coincharge';
        }
        // 组装订单
        $detail = [
            'order_id'=>$order->order_sn,
            'create_time'=>$order->create_time*1000,
            'status'=>"已支付",
            'amount'=>1,
            'total_price'=>(int)($order->total_price*100),
            'detail_url'=>$detailUrl,
            'item_list'=>$item_list
        ];
       //var_dump($detail);
        //file_put_contents(UPLOAD_PATH.'test.txt',var_export($detail,true));
        $param = [
            'access_token'=>$this->getDouyinAccessTokens(),
            'app_name'=>"douyin",
            'open_id'=>$openid,
            'order_detail'=>json_encode($detail),
            'order_status'=>1,
            'order_type'=>0,
            'update_time'=>$this->getMillisecond()
        ];
        $result =$this->getJson($api,$param);
        //{"err_code":0,"err_msg":"success","body":""}
    }
    /**
     * 获取抖音AccessToken
     */
    public  function getDouyinAccessTokens(){
        $api = "https://developer.toutiao.com/api/apps/v2/token";
        $param = ['appid'=>$this->config['appid'],'secret'=>$this->config['appsecret'],'grant_type'=>"client_credential"];
        $access_token = Yii::$app->cache->get('dy_accessToken');
        if(empty($access_token)){
            $data = $this->getJson($api,$param);
            //var_dump($data);die;
            $data = json_decode($data,true);
            if($data['err_no'] == 0){
                $access_token = $data['data']['access_token'];
                Yii::$app->cache->set('dy_accessToken',$access_token,$data['data']['expires_in']);
            }
        }
        return $access_token;
    }

    public  function getMillisecond() {
        list($t1, $t2) = explode(' ', microtime());
        return (float)sprintf('%.0f',(floatval($t1)+floatval($t2))*1000);
    }


    //抖音预下单签名 - end


}


/**
 * 对微信小程序用户加密数据的解密示例代码.
 *
 * @copyright Copyright (c) 1998-2014 Tencent Inc.
 */


/**
 * error code 说明.
 * <ul>
 *    <li>-41001: encodingAesKey 非法</li>
 *    <li>-41003: aes 解密失败</li>
 *    <li>-41004: 解密后得到的buffer非法</li>
 *    <li>-41005: base64加密失败</li>
 *    <li>-41016: base64解密失败</li>
 * </ul>
 */
class ErrorCode
{
	public static $OK = 0;
	public static $IllegalAesKey = -41001;
	public static $IllegalIv = -41002;
	public static $IllegalBuffer = -41003;
	public static $DecodeBase64Error = -41004;
}


class WXBizDataCrypt
{
    private $appid;
    private $sessionKey;

    /**
     * 构造函数
     * @param $sessionKey string 用户在小程序登录后获取的会话密钥
     * @param $appid string 小程序的appid
     */
    public function __construct($appid, $sessionKey)
    {
        $this->sessionKey = $sessionKey;
        $this->appid = $appid;
    }


    /**
     * 检验数据的真实性，并且获取解密后的明文.
     * @param $encryptedData string 加密的用户数据
     * @param $iv string 与用户数据一同返回的初始向量
     * @param $data string 解密后的原文
     *
     * @return int 成功0，失败返回对应的错误码
     */
    public function decryptData($encryptedData, $iv, &$data)
    {
        if (strlen($this->sessionKey) != 24) {
            return ErrorCode::$IllegalAesKey;
        }
        $aesKey = base64_decode($this->sessionKey);


        if (strlen($iv) != 24) {
            return ErrorCode::$IllegalIv;
        }
        $aesIV = base64_decode($iv);

        $aesCipher = base64_decode($encryptedData);

        $result = openssl_decrypt($aesCipher, "AES-128-CBC", $aesKey, 1, $aesIV);

        $dataObj = json_decode($result);
        if ($dataObj == NULL) {
            return ErrorCode::$IllegalBuffer;
        }
        if ($dataObj->watermark->appid != $this->appid) {
            return ErrorCode::$IllegalBuffer;
        }
        $data = $result;
        return ErrorCode::$OK;
    }

}
