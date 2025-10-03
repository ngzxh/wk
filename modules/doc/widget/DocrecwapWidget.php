<?php
namespace app\modules\doc\widget;
use app\modules\doc\models\DocReal;
use yii\base\Widget;
use Yii;
class DocrecwapWidget extends Widget
{
    public $doc;
    public function init()
    {

    }

    public function run()
    {
        //推荐文档
        $recDocList = DocReal::find()->where("is_recommend=1 and cat_id=".$this->doc->cat_id." and status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->select(['id','thumb','ext','title','description','views','downs','coin_price','create_time','page_num'])->limit(10)->all();
        if(is_array($recDocList))foreach($recDocList as $recDoc)
        {
            $existIds[] = $recDoc->id;
        }

        if(count($recDocList)<10)
        {
            $limit = 10-count($recDocList);
            if(!empty($existIds))
            {
                $addRecList = DocReal::find()->where('cat_id='.$this->doc->cat_id.' and status=1 and is_delete=0 and id not in('.join(",",$existIds).') and doc_type!=2')->orderBy(['id'=>SORT_DESC])->select(['id','thumb','ext','title','description','views','downs','coin_price','create_time','page_num'])->limit($limit)->all();
            }
            else
            {
                $addRecList = DocReal::find()->where('cat_id='.$this->doc->cat_id.' and status=1 and is_delete=0 and doc_type!=2')->orderBy(['id'=>SORT_DESC])->select(['id','thumb','ext','title','description','views','downs','coin_price','create_time','page_num'])->limit($limit)->all();
            }
            $recDocList = array_merge($recDocList,$addRecList);
        }
        return $this->render('docrecwap',['recDocList'=>$recDocList,'doc'=>$this->doc]);
    }



}