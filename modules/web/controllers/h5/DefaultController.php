<?php
namespace app\modules\web\controllers\h5;
use app\common\components\MultiSearchUrl;
use app\common\components\SiteUrl;
use app\common\controllers\FController;
use app\common\helpers\Identify;
use app\modules\doc\models\DocReal;
use app\modules\doc\models\DocPaylog;
use app\modules\ucenter\models\UserNum;
use app\modules\cms\models\Category;
use app\modules\cms\models\Page;
use app\modules\ucenter\models\UserVipType;
use app\modules\ucenter\models\UserVipOrder;
use app\modules\ucenter\models\User;
use app\models\Tag;
use app\models\SearchRecord;
use Yii;
/**
 * 前台默认类
 */
class DefaultController extends FController
{

    public $layout = 'main';
    public $docFilterConfig;
    public function behaviors()
    {
        parent::behaviors();
        return [];
    }
    //初始化
    public function init()
    {
        parent::init();
        $this->docFilterConfig = $this->filterConfig['doc'];

    }

    public function actionIndex()
    {
        //文档总数
        //$docnum = DocReal::find()->where('is_delete=0 and status=1')->count();
        $docnum = Yii::$app->cache->get('docnum');
        if(empty($docnum))
        {
            $docnumResult = Yii::$app->db->createCommand("SELECT count(*) as total FROM {{%doc_real}} where is_delete=0 and status=1")->queryOne();
            $docnum = $docnumResult['total'];
            Yii::$app->cache->set('docnum', $docnum,3600);
        }
        $docnum = $docnum+Yii::$app->controller->module->docconfig['virtualnum'];
        //昨日上传文档数
        $preDate = get_date(strtotime("-1 day"),"Y-m-d");
        $predayNum = UserNum::find()->where("date='".$preDate."'")->sum('doc_uploadnum');
        $predayNum = $predayNum+Yii::$app->controller->module->docconfig['virtualaddnum'];
        //首页BANNER
        $bannerList = $this->getAdData(5);
        //首页菜单
        $this->wapMenuList = $this->getNavData(7);
        //首页广告
        $adList = $this->getAdData(6);
        if(Yii::$app->controller->module->docconfig['readnew'])
        {
            //最新文档
            $newDocList = DocReal::find()->where("status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
            //最新合辑
            $newColList = DocReal::find()->where("status=1 and is_delete=0 and doc_type=2")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
        }
        else
        {
            //最新文档
            $newDocList = DocReal::find()->where("is_new=1 and status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
            //最新合辑
            $newColList = DocReal::find()->where("is_new=1 and status=1 and is_delete=0 and doc_type=2")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
        }


        return  $this->render('index',array('title'=>Yii::$app->controller->module->wapconfig['title'],'keywords'=>Yii::$app->controller->module->wapconfig['keywords'],'description'=>Yii::$app->controller->module->wapconfig['description'],'docnum'=>$docnum,'predayNum'=>$predayNum,'bannerList'=>$bannerList,'adList'=>$adList,'newDocList'=>$newDocList,'newColList'=>$newColList));

    }

    public function actionCatlist()
    {
        $menuList = Category::getDocCatMenus(Yii::$app->controller->module->docconfig['content_model_id']);
        return  $this->render('catlist',array('title'=>'分类-'.Yii::$app->controller->module->baseconfig['brand'],'menuList'=>$menuList));
    }




    //开通VIP
    public function actionVip()
    {

        if(!Yii::$app->controller->module->baseconfig['open_vip'])
        {
            $this->showMessage(array('class'=>'error','message'=>'暂未启用该功能','url'=>SiteUrl::home(),'time'=>2000),1);
        }
        $vipTypeList = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and showit=1")->orderBy(['list_order'=>SORT_ASC])->all();
        $selVipType = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and is_recommend=1")->orderBy(['list_order'=>SORT_ASC])->one();
        $selSettings = string2array($selVipType->settings);
        //获取当前用户开通的VIP信息
        if(Identify::hasLogined()&&$this->userInfo['vip_info'])
        {
            $selVipType = UserVipType::findOne($this->userInfo['vip_info']['vip_type']);
            $selSettings = string2array($selVipType->settings);
            $view = 'revip';
        }
        else
        {
            $view = 'vip';
        }
        $agreements = Page::findOne(getSysconfigValue('vip_agreements'));
        Yii::$app->view->params['selVipType'] = $selVipType;
        Yii::$app->view->params['selSettings'] = $selSettings;
        $downNum = DocPaylog::find()->where("user_id='".$this->userInfo['user_id']."'")->count();
        $vipNum = UserVipOrder::find()->where("status=1")->count();
        $vipNum = $vipNum+intval(Yii::$app->controller->module->baseconfig['virtualvips']);

        $latestOrders = UserVipOrder::find()->where("status=1 and vip_type in(select id from {{%user_vip_type}} where vip_cat='doc_vip_settings' and status=1 and showit=1)")->orderBy(['create_time'=>SORT_DESC])->limit(20)->all();
        $latestInfo = [];
        if(is_array($latestOrders))foreach($latestOrders as $order)
        {
            $latestInfo[] = array('avatar'=>Yii::$app->controller->makeAvatar($order->user->avatar,120,120),'nick_name'=>hide_user_name($order->user->nick_name),'vip_title'=>$order->viptype->title,'create_time'=>Yii::$app->controller->module->docconfig['fucktime']?'刚刚':info_last_time($order->create_time),'diccount_price'=>($order->viptype->old_price-$order->viptype->price)>0?'优惠了'.intval($order->viptype->old_price-$order->viptype->price).'元':'');
            $sort[] = $order->create_time;
        }

        //如果开启虚拟数据
        if(Yii::$app->controller->module->baseconfig['open_virtual'])
        {
            $virtualVipList = \app\modules\ucenter\models\UserVirtual::find()->where("vip_type>0 and open_time<".TIMESTAMP." and vip_type in(select id from {{%user_vip_type}} where vip_cat='doc_vip_settings' and status=1 and showit=1)")->orderBy(['open_time'=>SORT_DESC])->limit(20)->all();

            if(is_array($virtualVipList))foreach($virtualVipList as $virtualVip)
            {
                $latestInfo[] = array('avatar'=>$virtualVip->avatar,'nick_name'=>hide_user_name($virtualVip->nick_name),'vip_title'=>$virtualVip->vipinfo->title,'create_time'=>Yii::$app->controller->module->docconfig['fucktime']?'刚刚':info_last_time($virtualVip->open_time),'diccount_price'=>($virtualVip->vipinfo->old_price-$virtualVip->vipinfo->price)>0?'优惠了'.intval($virtualVip->vipinfo->old_price-$virtualVip->vipinfo->price).'元':'');
                $sort[] = $virtualVip->open_time;
            }

        }
        if(!empty($latestInfo))array_multisort($sort,SORT_DESC, $latestInfo);
        //生成分享链接
        if(Identify::hasLogined()&&Yii::$app->controller->module->commissionconfig['on'])
        {
            $data_id = Identify::getUserInfo(NULL,'user_id');
            $table_name = User::shortTableName();
            $shareLog = createShareNo($table_name,$data_id,$data_id);
            $shareUrl = SiteUrl::home($shareLog->share_no);
        }
        else
        {
            $shareUrl = SiteUrl::home();
        }
        return $this->render($view,array('title'=>'开通VIP'.' - '.Yii::$app->controller->module->baseconfig['brand'],'vipTypeList'=>$vipTypeList,'selVipType'=>$selVipType,'selSettings'=>$selSettings,'agreements'=>$agreements,'downNum'=>$downNum,'vipNum'=>$vipNum,'latestInfo'=>$latestInfo,'shareUrl'=>$shareUrl));
    }

    //搜索中转(合成基本URL)
    public function actionSearchswitch()
    {
        $model_id = intval($_GET['model_id']);
        $keywords = safe_replace(urldecode($_GET['keywords']));
        if($keywords&&$model_id)
        {
            $url = SiteUrl::search($model_id,$keywords);
            $this->redirect($url);
        }
        else
        {
            $this->showMessage(array('class'=>'danger','message'=>'非法操作'),1);
        }
    }
    //搜索
    public function actionSearch()
    {

        $kw = safe_replace(urldecode($_GET['kw']));
        $model_id = intval($_GET['model_id']);
        if(empty($model_id))
        {
            $this->showMessage(array('class'=>'danger','message'=>'非法操作'),1);
        }
        else
        {
            if(!empty($kw))
            {
                $searchReturn = $this->doSearch($kw,$model_id);
                extract($searchReturn);
                //对敏感词返回结果做其他处理
                if(!$logined&&$badword)
                {
                    echo "<script>";
                    echo "window.location.href='".\app\common\components\SiteUrl::loginhome(get_url())."'";
                    echo "</script>";
                    exit;
                }
                if(is_array($resultList))foreach($resultList as $k=>$result)
                {
                    $tempDocType = $result['doc_type1']?$result['doc_type1']:$result['doc_type'];
                    $resultList[$k]['doc_type'] = $tempDocType;
                }
            }

            if (Yii::$app->request->isAjax) {
                return $this->renderPartial('ajax_search_'.$model_id,array('resultList'=>$resultList,'count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'pageSize'=>$pageSize));
            }
            else
            {
                //搜索热词
                $hotWords = SearchRecord::find()->where("recommend=1")->orderBy(['times'=>SORT_DESC])->limit(8)->all();
                return  $this->render('search_'.$model_id,['title'=>'搜索 - '.Yii::$app->controller->module->baseconfig['brand'],'hotWords'=>$hotWords,'kw'=>$kw,'model_id'=>$model_id,'resultList'=>$resultList,'searchConditions'=>$searchConditions,'st'=>$st,'count'=>$count,'pages'=>$pages,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'pageSize'=>$pageSize,'contentFilterConfig'=>$contentFilterConfig]);
            }

        }
    }


    //tag
    public function actionTag()
    {
        $pinyin = Yii::$app->request->get('pinyin');
        if(!empty($pinyin))
        {
            $tag = Tag::find()->where("pinyin='".$pinyin."'")->one();
            if($tag)
            {
                $url = SiteUrl::search(getSysconfigValue('default_search_model'),$tag->tag);
                $this->redirect($url);
            }
            else
            {
                $this->showMessage(array('class'=>'error','message'=>'标签不存在','time'=>2000),1);
            }
        }
        else
        {
            $this->showMessage(array('class'=>'error','message'=>'系统错误','time'=>2000),1);
        }

    }

    public function actionLinkdown()
    {
        return  $this->render('linkdown',['title'=>'下载文件 - '.Yii::$app->controller->module->baseconfig['brand'],'downurl'=>base64_decode($_GET['downurl'])]);
    }

    //个人主页
    public function actionUhome()
    {
        $user_id = Yii::$app->request->get('user_id',0);
        if(!empty($user_id))
        {
            User::refreshData($user_id);
            $userInfo = Identify::getUserInfo($user_id);
            $title = $this->getOwnername($user_id,$userInfo['nick_name']);
            $this->breadcrumbs[] =  ['label' => $title,'url' =>'javascript:;'];
            $keywords = $this->getOwnerkeywords($user_id);
            $desc = $this->getOwnerdes($user_id,$userInfo['signature']);
            $metaInfo = [$title.' - '.Yii::$app->controller->module->baseconfig['brand'],$keywords,$desc];
            //初始化查询语句
            $multiSearch = MultiSearchUrl::getSelfInstance(array('fieldConfig'=> $this->docFilterConfig['fieldConfig'],'sortConfig'=>$this->docFilterConfig['sortConfig']));
            $searchConditions = $multiSearch->getSearchConditions();
            $conditionsTypes = $multiSearch->getConditionsTypes();
            $kw = $multiSearch->getKeyword($searchConditions);
            //序列化多维度筛选
            $sqlInfo  = $multiSearch->sqllizeConditions();
            $st = $multiSearch->getConditionValueByType($searchConditions,'st');
            $query = DocReal::find()->asArray();
            $sql  = " 1=1 ";
            $sql .= " and user_name='".$userInfo['user_name']."'  and status=1 and is_delete=0 ";
            if($sqlInfo['where']) $sql.= $sqlInfo['where'];
            if(!empty($kw)) $sql .= " and title like '%".$kw."%' ";
            $return = $this->doList($query,$sql,$sqlInfo,'doc',10);
            $count = $return['count'];
            $pages = $return['pages'];
            $pageSize = $return['pageSize'];
            $resultList = $return['resultList'];
            $currentPage = Yii::$app->request->get('page',1);
            //数据统计
            $downs = DocReal::find()->where("user_id=".$user_id."")->sum('downs');
            $views = DocReal::find()->where("user_id=".$user_id."")->sum('views');
            if(is_array($resultList))foreach($resultList as $k=>$result)
            {
                $tempDocType = $result['doc_type1']?$result['doc_type1']:$result['doc_type'];
                $resultList[$k]['doc_type'] = $tempDocType;
            }
            if (Yii::$app->request->isAjax) {
                return $this->renderPartial('ajax_uhome',array('resultList'=>$resultList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
            }
            else
            {
                return $this->render('uhome',array('title'=>$title.' - '.Yii::$app->controller->module->baseconfig['brand'],'userInfo'=>$userInfo,'metaInfo'=>$metaInfo,'user_id'=>$user_id,'resultList'=>$resultList,'count'=>$count,'pages'=>$pages,'pageCount'=>ceil($count/$pageSize),'downs'=>numconvert($downs),'views'=>numconvert($views),'conditionsTypes'=>$conditionsTypes,'searchConditions'=>$searchConditions,'kw'=>$kw,'st'=>$st,'currentPage'=>$currentPage));
            }
        }
        else
        {
            $this->showMessage(array('class'=>'error','message'=>'不存在该用户','time'=>2000),1);
        }
    }


}
