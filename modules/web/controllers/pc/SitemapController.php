<?php
namespace app\modules\web\controllers\pc;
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

    //PC网站地图（最新）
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
        if($page==1){
            $categoryList = Category::find()->where("content_model_id=".getSysconfigValue('default_search_model')." and has_child=0")->all();
            if(is_array($categoryList))foreach($categoryList as $catObj){
                if(strpos(SiteUrl::docList(),'.html')!==false)
                {
                    $url = MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catObj['cat_id'])))->createSearchCondition();
                }
                else
                {
                    $url = MultiSearchUrl::getSelfInstance(array('url'=>rtrim(SiteUrl::docList(),'/').'/','conditions'=>array('c'=>$catObj['cat_id'])))->createSearchCondition();
                    $url = rtrim($url,'/').'/';
                }
                echo "<url>";
                echo "<loc>".$url."</loc>";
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
                echo "<loc>".SiteUrl::docDetail($doc['id'])."</loc>";
            }
            else
            {
                echo "<loc>".rtrim(SiteUrl::docDetail($doc['id']),'/').'/'."</loc>";
            }
            echo "<changefreq>hourly</changefreq>";
            echo "</url>";
        }
        echo "</urlset>";
        exit;
    }





    //PC网站地图(随机)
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
                echo "<loc>".SiteUrl::docDetail($doc['id'])."</loc>";
            }
            else
            {
                echo "<loc>".rtrim(SiteUrl::docDetail($doc['id']),'/').'/'."</loc>";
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
                echo "<loc>".SiteUrl::docDetail($doc['id'])."</loc>";
            }
            else
            {
                echo "<loc>".rtrim(SiteUrl::docDetail($doc['id']),'/').'/'."</loc>";
            }
            echo "<changefreq>hourly</changefreq>";
            echo "</url>";
        }
        echo "</urlset>";
        exit;
    }

    //百度推送
    public function actionBaidu()
    {
        $token = Yii::$app->controller->module->baiduconfig['baidumap_token'];
        $max_num = Yii::$app->controller->module->baiduconfig['max_num'];
        $docList = DocReal::find()->select(['id','ext'])->where("status=1 and trans_status=1 and doc_type=1 and theme='' and is_delete!=1")->limit($max_num)->orderBy(['id'=>SORT_DESC])->all();
        if(is_array($docList))foreach($docList as $doc){
            if(strpos(SiteUrl::docDetail($doc['id']),'.html')!==false)
            {
                $urls[] = SiteUrl::docDetail($doc['id']);
                $mUrls[] = str_replace(WEB_URL,WAP_URL,SiteUrl::docDetail($doc['id']));
            }
            else
            {
                $urls[] = rtrim(SiteUrl::docDetail($doc['id']),'/').'/';
                $mUrls[] = str_replace(WEB_URL,WAP_URL,rtrim(SiteUrl::docDetail($doc['id']),'/').'/');
            }
        }
        if(empty($mUrls))exit("没有新网址");
        //提交手机端地址
        $api = 'http://data.zz.baidu.com/urls?site='.rtrim(WAP_URL,'/').'&token='.$token;
        $ch = curl_init();
        $options =  array(
            CURLOPT_URL => $api,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => implode("\n", $mUrls),
            CURLOPT_HTTPHEADER => array('Content-Type: text/plain'),
        );
        curl_setopt_array($ch, $options);
        $result = curl_exec($ch);
        $result = json_decode($result,true);
        if($result['error'])
        {
            exit($result['message']);
        }
        //提交PC端地址
        $api = 'http://data.zz.baidu.com/urls?site='.rtrim(WEB_URL,'/').'&token='.$token;
        $ch = curl_init();
        $options =  array(
            CURLOPT_URL => $api,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => implode("\n", $urls),
            CURLOPT_HTTPHEADER => array('Content-Type: text/plain'),
        );
        curl_setopt_array($ch, $options);
        $result = curl_exec($ch);
        $result = json_decode($result,true);
        if($result['error'])
        {
            exit($result['message']);
        }
        if($result['remain']==0)
        {
            exit("今日份额提交完毕");
        }
        if(is_array($docList))foreach($docList as $doc){
            Yii::$app->db->createCommand("UPDATE {{%doc_real}} SET theme='api' WHERE id=".$doc->id)->execute();
        }
        echo "<script>";
        echo "window.location.reload();";
        echo "</script>";
    }

    //百度小程序资源提交
    public function actionBdapp()
    {
        $bdappconfig = Yii::$app->controller->module->bdappconfig;
        $url = "https://openapi.baidu.com/oauth/2.0/token?grant_type=client_credentials&client_id=".$bdappconfig['client_id']."&client_secret=".$bdappconfig['client_secret']."&scope=smartapp_snsapi_base";
        $result = json_decode(https_request($url),true);
        if($result['access_token'])
        {
            $access_token = $result['access_token'];
            $docList = DocReal::find()->select(['id','ext'])->where("status=1 and trans_status=1 and doc_type=1 and is_delete!=1")->limit($bdappconfig['path_num'])->orderBy(['id'=>SORT_DESC])->all();
            if(is_array($docList))foreach($docList as $doc){
                $urls[] = "/pages/doc/doc?id=".$doc['id'];
            }
            if($urls)
            {
                $data['type'] = 0;
                $data['url_list'] = implode(",", $urls);
                $api = 'https://openapi.baidu.com/rest/2.0/smartapp/access/submitsitemap/api?access_token='.$access_token;
                $ch = curl_init();
                $options =  array(
                    CURLOPT_URL => $api,
                    CURLOPT_POST => true,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_NOBODY => false,
                    CURLOPT_POSTFIELDS => http_build_query($data),
                    CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'),
                );
                curl_setopt_array($ch, $options);
                $result = curl_exec($ch);
                print_r($result);
            }
        }
        else
        {
            print_r($result);
        }


    }
}
