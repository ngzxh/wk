<?php
namespace app\modules\web\controllers\h5;
use app\common\components\SiteUrl;
use app\common\controllers\FController;
use app\modules\doc\models\DocReal;
use app\modules\cms\models\Category;
use app\common\components\MultiSearchUrl;
use yii\db\Expression;
use Yii;

class SitemapController extends FController
{

    public $layout = 'main';
    public function behaviors()
    {
        parent::behaviors();
        return [];
    }

    //WAP网站地图
    public function actionSitemap()
    {
        $page = isset($_GET['page'])?intval($_GET['page']):1;
        ob_clean();
        header('Content-Type: text/xml;');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
        echo "<urlset>";
        echo "<url>";
        echo "<loc>".APP_URL."</loc>";
        echo "<changefreq>hourly</changefreq>";
        echo "</url>";
        echo "<url>";
        echo "<loc>".APP_URL."favicon.ico</loc>";
        echo "<changefreq>hourly</changefreq>";
        echo "</url>";
        if($page==1) {
            $categoryList = Category::find()->where("content_model_id=" . getSysconfigValue('default_search_model') . " and has_child=0")->all();
            if (is_array($categoryList)) foreach ($categoryList as $catObj) {
                echo "<url>";
                if (strpos(SiteUrl::docList(), '.html') !== false) {
                    echo "<loc>" . str_replace(WEB_URL, WAP_URL, MultiSearchUrl::getSelfInstance(array('url' => SiteUrl::docList(), 'conditions' => array('c' => $catObj['cat_id'])))->createSearchCondition()) . "</loc>";
                } else {
                    echo "<loc>" . str_replace(WEB_URL, WAP_URL, trim(MultiSearchUrl::getSelfInstance(array('url' => rtrim(SiteUrl::docList(), '/') . '/', 'conditions' => array('c' => $catObj['cat_id'])))->createSearchCondition(), '/') . '/') . "</loc>";
                }

                echo "<changefreq>hourly</changefreq>";
                echo "</url>";
            }
        }
        $limit = 20000;
        $offset = ($page-1)*$limit;
        $docList = DocReal::find()->select(['id','ext'])->where("status=1 and trans_status=1 and doc_type=1 and is_delete!=1")->limit($limit)->offset($offset)->orderBy(['id'=>SORT_DESC])->asArray()->all();
        if(is_array($docList))foreach($docList as $doc){
            echo "<url>";
            if(strpos(SiteUrl::docDetail($doc['id']),'.html')!==false)
            {
                echo "<loc>".str_replace(WEB_URL,WAP_URL,SiteUrl::docDetail($doc['id']))."</loc>";
            }
            else
            {
                echo "<loc>".str_replace(WEB_URL,WAP_URL,rtrim(SiteUrl::docDetail($doc['id']),'/').'/')."</loc>";
            }
            echo "<changefreq>hourly</changefreq>";
            echo "</url>";
        }
        echo "</urlset>";
        exit;
    }

    //WAP网站地图(随机)
    public function actionSitemapr()
    {
        ob_clean();
        header('Content-Type: text/xml;');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
        echo "<urlset>";
        echo "<url>";
        echo "<loc>".APP_URL."</loc>";
        echo "<changefreq>hourly</changefreq>";
        echo "</url>";
        $docList = DocReal::find()->select(['id','ext'])->where("status=1 and trans_status=1 and doc_type=1 and is_delete!=1")->limit(20000)->orderBy(new Expression('rand()'))->asArray()->all();
        if(is_array($docList))foreach($docList as $doc){
            echo "<url>";
            if(strpos(SiteUrl::docDetail($doc['id']),'.html')!==false)
            {
                echo "<loc>".str_replace(WEB_URL,WAP_URL,SiteUrl::docDetail($doc['id']))."</loc>";
            }
            else
            {
                echo "<loc>".str_replace(WEB_URL,WAP_URL,rtrim(SiteUrl::docDetail($doc['id']),'/').'/')."</loc>";
            }
            echo "<changefreq>hourly</changefreq>";
            echo "</url>";
        }
        echo "</urlset>";
        exit;
    }
    //PC网站地图（死链）
    public function actionSitemapd()
    {
        $page = isset($_GET['page'])?intval($_GET['page']):1;
        ob_clean();
        header('Content-Type: text/xml;');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
        echo "<urlset>";
        $limit = 50000;
        $offset = ($page-1)*$limit;
        $docList = DocReal::find()->select(['id','ext'])->where("is_delete=1")->limit($limit)->offset($offset)->orderBy(['id'=>SORT_DESC])->asArray()->all();
        if(is_array($docList))foreach($docList as $doc){
            echo "<url>";
            if(strpos(SiteUrl::docDetail($doc['id']),'.html')!==false)
            {
                echo "<loc>".str_replace(WEB_URL,WAP_URL,SiteUrl::docDetail($doc['id']))."</loc>";
            }
            else
            {
                echo "<loc>".str_replace(WEB_URL,WAP_URL,rtrim(SiteUrl::docDetail($doc['id']),'/').'/')."</loc>";
            }
            echo "<changefreq>hourly</changefreq>";
            echo "</url>";
        }
        echo "</urlset>";
        exit;
    }

}
