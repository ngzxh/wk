<?php
namespace app\modules\cms\controllers\pc;
use app\common\controllers\FController;
use app\common\components\MultiSearchUrl;
use app\common\components\SiteUrl;
use app\modules\cms\models\Category;
use app\models\ContentModel;
use yii\data\Pagination;
use Yii;
/**
 * 前台资讯
 */
class NewsController extends FController
{

    public $layout = 'main';
    public $shortTableName;
    public $tableName;
    public $tableDataName;
    public $categoryList;
    public $filterConfig;
    public function behaviors()
    {
        parent::behaviors();
        $contentModel = ContentModel::findOne(Yii::$app->controller->module->cmsconfig['news_model_id']);
        $this->shortTableName = $contentModel->table_name;
        $this->tableName = Yii::$app->db->tablePrefix.$contentModel->table_name;
        $this->tableDataName = Yii::$app->db->tablePrefix.$contentModel->table_name.'_data';
        //栏目
        $this->categoryList = Category::find()->where("content_model_id=".Yii::$app->controller->module->cmsconfig['news_model_id']." and is_delete=0 and disabled=0  and parent_id=0")->orderBy(['list_order'=>SORT_ASC])->All();
        $this->filterConfig = $this->filterConfig['news'];
        return [];
    }

    //初始化
    public function init()
    {
        parent::init();

    }


    public function actionHome()
    {
        //面包屑
        $this->breadcrumbs[] =  ['label' => Yii::$app->controller->module->cmsconfig['news_breadname'],'url' =>'javascript:;'];
        //首页BANNER
        $bannerList = $this->getAdData(8);
        //首页小图
        $picList = $this->getAdData(9);
        //右侧广告
        $rightPicList = $this->getAdData(10);
        //最新信息
        $query = new \yii\db\Query();
        $query->from($this->tableName);
        $query->where("is_new=1 and status=1");
        $resultList = $query->orderBy(['id'=>SORT_DESC])->limit(10)->all();
        //热门资讯
        $query = new \yii\db\Query();
        $query->from($this->tableName);
        $query->where("is_hot=1 and status=1");
        $hotList = $query->orderBy(['id'=>SORT_DESC])->limit(10)->all();
        //推荐资讯
        $query = new \yii\db\Query();
        $query->from($this->tableName);
        $query->where("is_recommend=1 and status=1");
        $recommendList = $query->orderBy(['id'=>SORT_DESC])->limit(10)->all();

        //SEO信息
        $metaInfo = [
            Yii::$app->controller->module->cmsconfig['news_meta_title'],
            Yii::$app->controller->module->cmsconfig['news_meta_keywords'],
            Yii::$app->controller->module->cmsconfig['news_meta_description']
        ];

        return $this->render('home',['metaInfo'=>$metaInfo,'bannerList'=>$bannerList,'picList'=>$picList,'rightPicList'=>$rightPicList,'categoryList'=>$this->categoryList,'resultList'=>$resultList,'hotList'=>$hotList,'recommendList'=>$recommendList]);
    }

    //列表
    public function actionList()
    {
        $multiSearch = MultiSearchUrl::getSelfInstance(array('fieldConfig'=> $this->filterConfig['fieldConfig'],'sortConfig'=>$this->filterConfig['sortConfig']));
        $searchConditions = $multiSearch->getSearchConditions();
        $conditionsTypes = $multiSearch->getConditionsTypes();
        //序列化多维度筛选
        $sqlInfo  = $multiSearch->sqllizeConditions();
        $catId = $multiSearch->getConditionValueByType($searchConditions,'c');
        $st = $multiSearch->getConditionValueByType($searchConditions,'st');
        if($catId)
        {
            //初始面包屑
            $this->breadcrumbs[] =  ['label' => Yii::$app->controller->module->cmsconfig['news_breadname'],'url' =>SiteUrl::newsHome()];
            $category = Category::findOne($catId);
            //面包屑
            $catBreads = Category::getParentCatRs($catId);
            if(is_array($catBreads))foreach($catBreads as $k=>$catBread)
            {
                if(($k+1)==count($catBreads))
                {
                    $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>'javascript:;'];
                }
                else
                {
                    $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('c'=>$catBread['cat_id']),'filterAll'=>true))->createSearchCondition()];
                }
            }
            //栏目SEO设置
            $cat_name = $category->cat_name;
            $categorySeoSettings = Category::getCatSeoSettings($catId);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}'],
                'values'=>[Yii::$app->controller->module->baseconfig['brand'],$cat_name],
                'pre'=>''
            );
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);
        }
        else
        {
            //初始面包屑
            $this->breadcrumbs[] =  ['label' => Yii::$app->controller->module->cmsconfig['news_breadname'],'url' =>SiteUrl::newsHome()];
            $this->breadcrumbs[] =  ['label' =>'列表','url' =>'javascript:;'];
            //SEO信息
            $metaInfo = [
                Yii::$app->controller->module->cmsconfig['news_meta_title'],
                Yii::$app->controller->module->cmsconfig['news_meta_keywords'],
                Yii::$app->controller->module->cmsconfig['news_meta_description']
            ];
        }
        //资讯列表
        $query = new \yii\db\Query();
        $query->from($this->tableName);
        $sql = " 1=1 ";
        if($sqlInfo['where']) $sql.= $sqlInfo['where'];
        $sql .= " and status=1 ";
        $query->where($sql);
        if(empty($sqlInfo['order']))$sqlInfo['order']="order by create_time desc";
        $query->orderBy(str_replace('order by ','',$sqlInfo['order']));
        //分页
        $countQuery = clone $query;
        $pageSize = 20;//每页显示数量
        $pages = new Pagination([
            'totalCount' => $countQuery->count(),
            'pageSize'   => $pageSize,
            'defaultPageSize' => $pageSize //添加默认
        ]);

        $resultList =  $query->offset($pages->offset)->limit($pages->limit)->all();
        //热门资讯
        $query = new \yii\db\Query();
        $query->from($this->tableName);
        $query->where("is_hot=1 and status=1");
        $hotList = $query->orderBy(['id'=>SORT_DESC])->limit(10)->all();
        //推荐资讯
        $query = new \yii\db\Query();
        $query->from($this->tableName);
        $query->where("is_recommend=1 and status=1");
        $recommendList = $query->orderBy(['id'=>SORT_DESC])->limit(10)->all();
        //右侧广告
        $rightPicList = $this->getAdData(10);
        return $this->render('list',['metaInfo'=>$metaInfo,'resultList'=>$resultList,'hotList'=>$hotList,'recommendList'=>$recommendList,'rightPicList'=>$rightPicList,'conditionsTypes'=>$conditionsTypes,'searchConditions'=>$searchConditions,'st'=>$st,'count'=>$countQuery->count(),'pages'=>$pages,'pageCount'=>ceil($countQuery->count()/$pageSize),'catId'=>$catId,'cat_name'=>$cat_name,'categoryList'=>$this->categoryList]);
    }

    //详情
    public function actionDetail()
    {
        $id = Yii::$app->request->get('id');
        if(!empty($id))
        {
            $sql = "select * from(select * from ".$this->tableName." where id=$id) a left join ".$this->tableDataName." b on a.id=b.id";
            $result = Yii::$app->db->createCommand($sql)->queryOne();
            $cat_id = $result['cat_id'];
            $category = Category::findOne($cat_id);
            $cat_name = $category->cat_name;
            //面包屑
            $this->breadcrumbs[] =  ['label' => Yii::$app->controller->module->cmsconfig['news_breadname'],'url' =>SiteUrl::newsHome()];
            $catBreads = Category::getParentCatRs($cat_id);
            if(is_array($catBreads))foreach($catBreads as $k=>$catBread)
            {
                if(($k+1)==count($catBreads))
                {
                    $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>'javascript:;'];
                }
                else
                {
                    $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('c'=>$catBread['cat_id']),'filterAll'=>true))->createSearchCondition()];
                }
            }
            //SEO信息设置
            $seosettingsPre = 'pccontent_';
            $categorySeoSettings = Category::getCatSeoSettings($cat_id,$seosettingsPre);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}','{title}','{keywords}','{tags}','{description}'],
                'values'=>[Yii::$app->controller->module->baseconfig['brand'],$cat_name,$result['title'],$result['keywords'],$result['tags'],$result['description']],
                'pre'=>$seosettingsPre
            );
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);
            //最新资讯
            $query = new \yii\db\Query();
            $query->from($this->tableName);
            $query->where("is_new=1 and status=1");
            $newsList = $query->orderBy(['id'=>SORT_DESC])->limit(10)->all();
            //热门资讯
            $query = new \yii\db\Query();
            $query->from($this->tableName);
            $query->where("is_hot=1 and status=1");
            $hotList = $query->orderBy(['id'=>SORT_DESC])->limit(10)->all();

            $preNews = Yii::$app->db->createCommand("select * from ".$this->tableName." where cat_id=".$cat_id." and id<$id and status=1")->queryOne();
            $nxtNews = Yii::$app->db->createCommand("select * from ".$this->tableName." where cat_id=".$cat_id." and id>$id and status=1")->queryOne();

            return $this->render('detail',['metaInfo'=>$metaInfo,'result'=>$result,'newsList'=>$newsList,'hotList'=>$hotList,'preNews'=>$preNews,'nxtNews'=>$nxtNews]);
        }
    }



}
