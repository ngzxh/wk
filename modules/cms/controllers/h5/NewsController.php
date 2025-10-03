<?php
namespace app\modules\cms\controllers\h5;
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

        //首页BANNER
        $bannerList = $this->getAdData(11);

        //最新信息
        $query = new \yii\db\Query();
        $query->from($this->tableName);
        $query->where("is_new=1 and status=1");
        $resultList = $query->orderBy(['id'=>SORT_DESC])->limit(5)->all();


        //SEO信息
        $metaInfo = [
            Yii::$app->controller->module->cmsconfig['news_meta_title'],
            Yii::$app->controller->module->cmsconfig['news_meta_keywords'],
            Yii::$app->controller->module->cmsconfig['news_meta_description']
        ];

        return $this->render('home',['metaInfo'=>$metaInfo,'bannerList'=>$bannerList,'categoryList'=>$this->categoryList,'resultList'=>$resultList]);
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
            $category = Category::findOne($catId);
            //栏目SEO设置
            $seosettingsPre = 'wap_';
            $cat_name = $category->cat_name;
            $categorySeoSettings = Category::getCatSeoSettings($catId,$seosettingsPre);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}'],
                'values'=>[Yii::$app->controller->module->baseconfig['brand'],$cat_name],
                'pre'=>$seosettingsPre
            );
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);
        }
        else
        {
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
        $currentPage = Yii::$app->request->get('page',1);
        $countQuery = clone $query;
        $pageSize = 10;//每页显示数量
        $pages = new Pagination([
            'totalCount' => $countQuery->count(),
            'pageSize'   => $pageSize,
            'defaultPageSize' => $pageSize //添加默认
        ]);

        $resultList =  $query->offset($pages->offset)->limit($pages->limit)->all();

        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_list',array('resultList'=>$resultList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
        else
        {
            //首页BANNER
            $bannerList = $this->getAdData(11);
            return $this->render('list',array('metaInfo'=>$metaInfo,'resultList'=>$resultList,'catId'=>$catId,'cat_name'=>$cat_name,'conditionsTypes'=>$conditionsTypes,'searchConditions'=>$searchConditions,'st'=>$st,'count'=>$countQuery->count(),'pages'=>$pages,'pageCount'=>ceil($countQuery->count()/$pageSize),'currentPage'=>$currentPage,'bannerList'=>$bannerList,'categoryList'=>$this->categoryList));
        }
    }

    //详细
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

            //SEO信息设置
            $seosettingsPre = 'wapcontent_';
            $categorySeoSettings = Category::getCatSeoSettings($cat_id,$seosettingsPre);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}','{title}','{keywords}','{tags}','{description}'],
                'values'=>[Yii::$app->controller->module->baseconfig['brand'],$cat_name,$result['title'],$result['keywords'],$result['tags'],$result['description']],
                'pre'=>$seosettingsPre
            );
            //热门资讯
            $query = new \yii\db\Query();
            $query->from($this->tableName);
            $query->where("is_hot=1 and status=1");
            $hotList = $query->orderBy(['id'=>SORT_DESC])->limit(5)->all();
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);
            return $this->render('detail',['metaInfo'=>$metaInfo,'result'=>$result,'hotList'=>$hotList]);
        }


    }





}
