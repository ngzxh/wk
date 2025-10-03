<?php
namespace app\modules\web\controllers\pc;
use app\common\components\CollectHelper;
use app\common\components\SiteUrl;
use app\common\controllers\FController;
use app\common\helpers\Identify;
use app\models\Announce;
use app\models\ContentModelField;
use app\models\FriendLink;
use app\modules\admin\models\Attachment;
use app\modules\doc\models\DocDownlog;
use app\modules\doc\models\Doc;
use app\modules\doc\models\DocReal;
use app\modules\doc\models\DocRealData;
use app\modules\shopping\models\ShoppingStore;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserNum;
use app\modules\ucenter\models\UserVipType;
use app\modules\ucenter\models\UserVipOrder;
use app\models\SearchRecord;
use app\models\Tag;
use app\models\ContentModel;
use app\modules\cms\models\Category;
use app\modules\cms\models\Page;
use app\common\components\MultiSearchUrl;
use yii\data\Pagination;
use Yii;
use Smalot\PdfParser\Parser;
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
        //获取首页导航
        $this->navList = $this->getNavData(1);
        //首页推荐链接
        $topLinkList = $this->getNavData(5);
        //首页搜索热词
        $hotWords = SearchRecord::find()->where("recommend=1")->orderBy(['times'=>SORT_DESC])->limit(5)->all();
        //首页BANNER
        $bannerList = $this->getAdData(2);
        //读取公告
        $announceList =  Announce::find()->where("disabled=0 and end_time>".TIMESTAMP)->orderBy(['create_time'=>SORT_DESC])->limit(5)->all();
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
        //横幅广告
        $imgAd = $this->getAdData(3);
        //最新文档
        if(Yii::$app->controller->module->docconfig['readnew'])
        {
            $newDocList = DocReal::find()->where("status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
        }
        else
        {
            $newDocList = DocReal::find()->where("is_new=1 and status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
        }

        //用户动态
        $deleteIds = [];
        $deleteResults = DocReal::find()->where("is_delete=1")->select(['id'])->all();
        if(is_array($deleteResults))foreach($deleteResults as $deleteResult)
        {
            $deleteIds[] = $deleteResult['id'];
        }
        if(!empty($deleteIds))
        {
            $newDownLogResultLists = DocDownlog::find()->groupBy(['doc_id','user_id'])->where(['not in','doc_id',$deleteIds])->orderBy(['log_id'=>SORT_DESC])->limit(10)->all();
        }
        else
        {
            $newDownLogResultLists = DocDownlog::find()->groupBy(['doc_id','user_id'])->orderBy(['log_id'=>SORT_DESC])->limit(10)->all();
        }

        if(is_array($newDownLogResultLists))foreach($newDownLogResultLists as $newDownLogResult)
        {
            $nick_name = Yii::$app->controller->getOwnername($newDownLogResult->user->user_id,$newDownLogResult->user->nick_name);
            $nick_name = str_cut($nick_name,0,7,'');
            $newDownLogs[] = array(
                'nick_name' => hide_user_name($nick_name),
                'avatar' => Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($newDownLogResult->user->user_id,$newDownLogResult->user->avatar),200,200),
                'url' =>$newDownLogResult->doc->doc_type==2?SiteUrl::colDetail($newDownLogResult->doc_id):SiteUrl::docDetail($newDownLogResult->doc_id),
                'title' => $newDownLogResult->doc->title,
                'time' => $newDownLogResult->create_time,
                'date' => info_last_time($newDownLogResult->create_time),
            );
            $sort[] = $newDownLogResult->create_time;
        }

        //如果开启虚拟数据
        if(Yii::$app->controller->module->baseconfig['open_virtual'])
        {
            if(!empty($deleteIds))
            {
                $virtualDownLogList = \app\modules\ucenter\models\UserVirtual::find()->where("doc_id>0 and down_time<".TIMESTAMP." and doc_id not in(".join(',',$deleteIds).")")->orderBy(['down_time'=>SORT_DESC])->limit(10)->all();
            }
            else
            {
                $virtualDownLogList = \app\modules\ucenter\models\UserVirtual::find()->where("doc_id>0 and down_time<".TIMESTAMP)->orderBy(['down_time'=>SORT_DESC])->limit(10)->all();
            }


            if(is_array($virtualDownLogList))foreach($virtualDownLogList as $virtualDownLog)
            {
                $newDownLogs[] = array(
                    'nick_name' => hide_user_name(str_cut($virtualDownLog->nick_name,0,7,'')),
                    'avatar' => $virtualDownLog->avatar,
                    'url' =>$virtualDownLog->docinfo->doc_type==2?SiteUrl::colDetail($virtualDownLog->doc_id):SiteUrl::docDetail($virtualDownLog->doc_id),
                    'title' => $virtualDownLog->docinfo->title,
                    'time' => $virtualDownLog->down_time,
                    'date' => info_last_time($virtualDownLog->down_time),
                );
                $sort[] = $virtualDownLog->down_time;
            }
        }

        if(!empty($newDownLogs))array_multisort($sort,SORT_DESC, $newDownLogs);

        //推荐文档
        $recDocList = DocReal::find()->where("is_recommend=1 and status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
        //获取日期信息
        $timeList = getTimeList(1);
        //热门周榜
        $weekDownLogIds = Yii::$app->db->createCommand("select doc_id from(select doc_id,count(log_id) as times from {{%doc_downlog}} where create_time >=".$timeList['weekStart']." and create_time<=".$timeList['weekEnd']." and doc_type!=2  and doc_id not in(select id from {{%doc_real}} where is_delete=1) group by doc_id order by times desc limit 10) as a")->queryColumn();
        $weekRankList = !empty($weekDownLogIds)?DocReal::findAll($weekDownLogIds):[];
        if(count($weekRankList)<10)
        {
            $limit = 10-count($weekRankList);
            if(!empty($weekDownLogIds))
            {
                $addRankList = DocReal::find()->where('is_hot=1 and status=1 and is_delete=0 and id not in('.join(",",$weekDownLogIds).') and doc_type!=2')->orderBy(['create_time'=>SORT_DESC])->limit($limit)->all();
            }
            else
            {
                $addRankList = DocReal::find()->where('is_hot=1 and status=1 and is_delete=0 and doc_type!=2')->orderBy(['create_time'=>SORT_DESC])->limit($limit)->all();
            }
            $weekRankList = array_merge($weekRankList,$addRankList);
        }

        //热门月榜
        $monthDownLogIds = Yii::$app->db->createCommand("select doc_id from(select doc_id,count(log_id) as times from {{%doc_downlog}} where create_time >=".$timeList['monthStart']." and create_time<=".$timeList['monthEnd']." and doc_type!=2   and doc_id not in(select id from {{%doc_real}} where is_delete=1)  group by doc_id order by times desc limit 10) as a")->queryColumn();
        $monthRankList = !empty($monthDownLogIds)?DocReal::findAll($monthDownLogIds):[];
        if(count($monthRankList)<10)
        {
            $limit = 10-count($monthRankList);
            if(!empty($monthDownLogIds))
            {
                $addRankList = DocReal::find()->where('is_hot=1 and status=1 and is_delete=0 and id not in('.join(",",$monthDownLogIds).') and doc_type!=2')->orderBy(['create_time'=>SORT_DESC])->limit($limit)->all();
            }
            else
            {
                $addRankList = DocReal::find()->where('is_hot=1 and status=1 and is_delete=0 and doc_type!=2')->orderBy(['create_time'=>SORT_DESC])->limit($limit)->all();
            }
            $monthRankList = array_merge($monthRankList,$addRankList);
        }
        //热门季榜
        $sesDownLogIds = Yii::$app->db->createCommand("select doc_id from(select doc_id,count(log_id) as times from {{%doc_downlog}} where create_time >=".$timeList['sesStart']." and create_time<=".$timeList['sesEnd']."  and doc_type!=2  and doc_id not in(select id from {{%doc_real}} where is_delete=1)  group by doc_id order by times desc limit 10) as a")->queryColumn();
        $sesRankList = !empty($sesDownLogIds)?DocReal::findAll($sesDownLogIds):[];
        if(count($sesRankList)<10)
        {
            $limit = 10-count($sesRankList);
            if(!empty($sesDownLogIds))
            {
                $addRankList = DocReal::find()->where('is_hot=1 and status=1 and is_delete=0 and id not in('.join(",",$sesDownLogIds).') and doc_type!=2')->orderBy(['create_time'=>SORT_DESC])->limit($limit)->all();
            }
            else
            {
                $addRankList = DocReal::find()->where('is_hot=1 and status=1 and is_delete=0 and doc_type!=2')->orderBy(['create_time'=>SORT_DESC])->limit($limit)->all();
            }
            $sesRankList = array_merge($sesRankList,$addRankList);
        }

        if(Yii::$app->controller->module->baseconfig['incomerank']){
            //收益排行(月榜)
            $monthRanks = Yii::$app->db->createCommand("SELECT a.*,b.avatar,b.nick_name,b.open_home FROM (SELECT user_id,SUM(change_num) AS ranknum FROM {{%user_coin_log}} where create_time >=".$timeList['monthStart']." and create_time<=".$timeList['monthEnd']." and table_name='".DocReal::shortTableName()."' and change_type=1 GROUP BY user_id  ORDER BY ranknum DESC LIMIT 10) a LEFT JOIN {{%user}} b ON a.user_id = b.user_id")->queryAll();
            //收益排行(年榜)
            $yearRanks = Yii::$app->db->createCommand("SELECT a.*,b.avatar,b.nick_name,b.open_home FROM (SELECT user_id,SUM(change_num) AS ranknum FROM {{%user_coin_log}} where create_time >=".$timeList['yearStart']." and create_time<=".$timeList['yearEnd']." and table_name='".DocReal::shortTableName()."' and change_type=1  GROUP BY user_id  ORDER BY ranknum DESC LIMIT 10) a LEFT JOIN {{%user}} b ON a.user_id = b.user_id")->queryAll();
            //收益排行(总榜)
            $allRanks = Yii::$app->db->createCommand("SELECT a.*,b.avatar,b.nick_name,b.open_home FROM (SELECT user_id,SUM(change_num) AS ranknum FROM {{%user_coin_log}} where  table_name='".DocReal::shortTableName()."' and change_type=1  GROUP BY user_id  ORDER BY ranknum DESC LIMIT 10) a LEFT JOIN {{%user}} b ON a.user_id = b.user_id")->queryAll();
        }
        else
        {
            //获取日期信息
            $timeList = getTimeList();
            //创作排行(月榜)
            $monthRanks =Yii::$app->db->createCommand("SELECT a.*,b.avatar,b.nick_name,b.open_home FROM (SELECT user_id,SUM(doc_uploadnum) AS ranknum FROM {{%user_num}} WHERE date >='".$timeList['monthStart']."' and date<='".$timeList['monthEnd']."' GROUP BY user_id  ORDER BY ranknum DESC LIMIT 10) a LEFT JOIN {{%user}} b ON a.user_id = b.user_id")->queryAll();
            //创作排行(年榜)
            $yearRanks =Yii::$app->db->createCommand("SELECT a.*,b.avatar,b.nick_name,b.open_home FROM (SELECT user_id,SUM(doc_uploadnum) AS ranknum FROM {{%user_num}} WHERE date >='".$timeList['yearStart']."' and date<='".$timeList['yearEnd']."'  GROUP BY user_id  ORDER BY ranknum DESC LIMIT 10) a LEFT JOIN {{%user}} b ON a.user_id = b.user_id")->queryAll();
            //$allRanks =Yii::$app->db->createCommand("SELECT a.*,b.avatar,b.nick_name,b.open_home FROM (SELECT user_id,SUM(doc_uploadnum) AS ranknum FROM {{%user_num}} WHERE 1=1  GROUP BY user_id  ORDER BY ranknum DESC LIMIT 10) a LEFT JOIN {{%user}} b ON a.user_id = b.user_id")->queryAll();
            $allRanks =Yii::$app->db->createCommand("SELECT a.*,b.avatar,b.nick_name,b.open_home FROM (SELECT user_id,SUM(doc_num) AS ranknum FROM {{%user_detail}} WHERE 1=1  GROUP BY user_id  ORDER BY ranknum DESC LIMIT 10) a LEFT JOIN {{%user}} b ON a.user_id = b.user_id")->queryAll();
        }

        //推荐合辑
        $recColList = DocReal::find()->where("doc_type=2 and is_recommend=1 and status=1 and is_delete=0")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();

        //推荐机构
        $storeList = ShoppingStore::find()->where('is_recommend=1 and disabled=0')->orderBy(['list_order'=>SORT_ASC])->limit(6)->all();

        //推荐标签
        $tagList = Tag::find()->where("recommend=1 and disabled=0")->orderBy(['quote_num'=>SORT_DESC])->limit(100)->all();

        //友情链接
        $friendLinkList = FriendLink::find()->where("disabled=0")->orderBy(['list_order'=>SORT_ASC])->limit(50)->all();

        //读取资讯
        if(Yii::$app->controller->module->baseconfig['readnews'])
        {
            $newsContentModel = ContentModel::findOne(Yii::$app->controller->module->cmsconfig['news_model_id']);
            $newsShortTableName = $newsContentModel->table_name;
            $newsTableName = Yii::$app->db->tablePrefix.$newsShortTableName;
            $newsTableDataName = Yii::$app->db->tablePrefix.$newsShortTableName.'_data';
            //最新资讯
            $query = new \yii\db\Query();
            $query->from($newsTableName);
            $query->where("status=1");
            $newsList = $query->orderBy(['id'=>SORT_DESC])->limit(8)->all();
            //热门资讯
            $query = new \yii\db\Query();
            $query->from($newsTableName);
            $query->where("is_hot=1 and status=1");
            $hotNewsList = $query->orderBy(['id'=>SORT_DESC])->limit(6)->all();

        }

        return  $this->render('index',['title'=>Yii::$app->controller->module->baseconfig['title'],'keywords'=>Yii::$app->controller->module->baseconfig['keywords'],'description'=>Yii::$app->controller->module->baseconfig['description'],'hotWords'=>$hotWords,'bannerList'=>$bannerList,'announceList'=>$announceList,'docnum'=>$docnum,'predayNum'=>$predayNum,'topLinkList'=>$topLinkList,'imgAd'=>$imgAd,'newDocList'=>$newDocList,'newDownLogs'=>$newDownLogs,'recDocList'=>$recDocList,'weekRankList'=>$weekRankList,'monthRankList'=>$monthRankList,'sesRankList'=>$sesRankList,'monthRanks'=>$monthRanks,'yearRanks'=>$yearRanks,'allRanks'=>$allRanks,'tagList'=>$tagList,'friendLinkList'=>$friendLinkList,'recColList'=>$recColList,'storeList'=>$storeList,'newsList'=>$newsList,'hotNewsList'=>$hotNewsList]);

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
                    echo "window.location.href='".\app\common\components\SiteUrl::login(get_url())."'";
                    echo "</script>";
                    exit;
                }
                if(is_array($resultList))foreach($resultList as $k=>$result)
                {
                    $tempDocType = $result['doc_type1']?$result['doc_type1']:$result['doc_type'];
                    $resultList[$k]['doc_type'] = $tempDocType;
                }
            }

        }
        $this->breadcrumbs[] =  ['label' => '搜索结果','url' =>'javascript:;'];
        //搜索热词
        $hotWords = SearchRecord::find()->where("recommend=1")->orderBy(['times'=>SORT_DESC])->limit(5)->all();
        return  $this->render('search_'.$model_id,['title'=>'搜索-'.Yii::$app->controller->module->baseconfig['brand'],'hotWords'=>$hotWords,'kw'=>$kw,'model_id'=>$model_id,'resultList'=>$resultList,'searchConditions'=>$searchConditions,'st'=>$st,'count'=>$count,'pages'=>$pages,'pageCount'=>$pageCount,'contentFilterConfig'=>$contentFilterConfig]);
    }


    public function actionLinkdown()
    {
        echo $_GET['downurl'];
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
        return $this->render('vip',array('title'=>'开通VIP'.' - '.Yii::$app->controller->module->baseconfig['brand'],'vipTypeList'=>$vipTypeList,'selVipType'=>$selVipType,'selSettings'=>$selSettings,'latestInfo'=>$latestInfo));
    }

    //单页聚合
    public function actionPage()
    {
        $pageCatId = getSysconfigValue('page_cat_id');
        $faqCatId = getSysconfigValue('doc_faq_cat_id');
        $catList = Category::find()->where('parent_id='.$pageCatId.'  and disabled=0 and is_delete=0')->orderBy(['list_order'=>SORT_ASC])->all();
        $catId = Yii::$app->request->get('cat_id',$catList[0]->cat_id);
        $pageContent = Page::findOne($catId);
        $this->breadcrumbs[] =  ['label' => $pageContent->title,'url' =>'javascript:;'];
        if($faqCatId==$catId)
        {
            $faqCatList = Category::find()->where('parent_id='.$faqCatId.' and disabled=0 and is_delete=0')->orderBy(['list_order'=>SORT_ASC])->all();
            if(is_array($faqCatList))foreach($faqCatList as $faqCat)
            {
                $faqCatIds[] = $faqCat->cat_id;
                $faqList[] = Page::findOne($faqCat->cat_id);
            }
            //$faqList = Page::findAll($faqCatIds);
            $view = 'page_faq';
        }
        else
        {
            $view = 'page';
        }

        return $this->render($view,array('title'=>$pageContent->title.' - '.Yii::$app->controller->module->baseconfig['brand'],'catList'=>$catList,'catId'=>$catId,'pageContent'=>$pageContent,'faqList'=>$faqList));
    }

    //公告页面
    public function actionAnnounce()
    {
        $id = Yii::$app->request->get('id',0);
        //单页栏目
        $pageCatId = getSysconfigValue('page_cat_id');
        $catList = Category::find()->where('parent_id='.$pageCatId.' and disabled=0 and is_delete=0')->orderBy(['list_order'=>SORT_ASC])->all();
        $this->breadcrumbs[] =  ['label' => '平台公告','url' =>'javascript:;'];
        if($id==0)
        {
            //初始化查询语句
            $query = Announce::find();
            $sql = " disabled=0 and end_time>".TIMESTAMP;
            $query->where($sql);
            $query->orderBy(['create_time'=>SORT_DESC]);
            //分页
            $countQuery = clone $query;
            $pageSize = 20;//每页显示数量
            $pages = new Pagination([
                'totalCount' => $countQuery->count(),
                'pageSize'   => $pageSize,
                'defaultPageSize' => $pageSize //添加默认
            ]);
            $resultList =  $query->offset($pages->offset)->limit($pages->limit)->all();
            return $this->render('announce',array('title'=>'平台公告 - '.Yii::$app->controller->module->baseconfig['brand'],'catList'=>$catList,'resultList'=>$resultList,'count'=>$countQuery->count(),'pages'=>$pages,'pageCount'=>ceil($countQuery->count()/$pageSize)));
        }
        else
        {
            $announce = Announce::findOne($id);
            $announce->hits++;
            $announce->save();
            return $this->render('announce_detail',array('title'=>$announce->title.' - '.Yii::$app->controller->module->baseconfig['brand'],'catList'=>$catList,'announce'=>$announce));
        }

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
            $return = $this->doList($query,$sql,$sqlInfo,'doc',24);
            $count = $return['count'];
            $pages = $return['pages'];
            $pageSize = $return['pageSize'];
            $resultList = $return['resultList'];
            //数据统计
            $downs = DocReal::find()->where("user_id=".$user_id."")->sum('downs');
            $views = DocReal::find()->where("user_id=".$user_id."")->sum('views');
            return $this->render('uhome',array('title'=>$title.' - '.Yii::$app->controller->module->baseconfig['brand'],'userInfo'=>$userInfo,'metaInfo'=>$metaInfo,'user_id'=>$user_id,'resultList'=>$resultList,'count'=>$count,'pages'=>$pages,'pageCount'=>ceil($count/$pageSize),'downs'=>numconvert($downs),'views'=>numconvert($views),'conditionsTypes'=>$conditionsTypes,'searchConditions'=>$searchConditions,'kw'=>$kw,'st'=>$st));
        }
        else
        {
            $this->showMessage(array('class'=>'error','message'=>'不存在该用户','time'=>2000),1);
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
                $model_id = Yii::$app->request->get('model_id',getSysconfigValue('default_search_model'));
                if(empty($model_id))
                {
                    $this->showMessage(array('class'=>'danger','message'=>'非法操作'),1);
                }
                else
                {
                    $this->breadcrumbs[] =  ['label' => '标签','url' =>'javascript:;'];
                    $kw = $tag->tag;
                    $searchReturn = $this->doSearch($kw,$model_id);
                    extract($searchReturn);
                    if(is_array($resultList))foreach($resultList as $k=>$result)
                    {
                        $tempDocType = $result['doc_type1']?$result['doc_type1']:$result['doc_type'];
                        $resultList[$k]['doc_type'] = $tempDocType;
                    }
                    //搜索热词
                    $hotWords = SearchRecord::find()->where("recommend=1")->orderBy(['times'=>SORT_DESC])->limit(5)->all();
                    return  $this->render('tag_'.$model_id,['title'=>$tag->tag.' - '.Yii::$app->controller->module->baseconfig['brand'],'hotWords'=>$hotWords,'kw'=>$kw,'model_id'=>$model_id,'resultList'=>$resultList,'searchConditions'=>$searchConditions,'st'=>$st,'count'=>$count,'pages'=>$pages,'pageCount'=>$pageCount,'contentFilterConfig'=>$contentFilterConfig,'pinyin'=>$pinyin]);
                }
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



}
