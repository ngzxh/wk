<?php

namespace app\modules\doc\widget;
use app\modules\doc\models\DocReal;
use yii\base\Widget;
use Yii;
class DocrecWidget extends Widget
{

    public $doc;
    public function init()
    {

    }

    public function run()
    {
        $recDocList = [];
        //增加缓存机制
        $ids = string2array(Yii::$app->cache->get('docrec_ids'));
        if(empty($ids))
        {
            //推荐文档
            $recDocList = DocReal::find()->where("is_recommend=1 and cat_id=".$this->doc->cat_id." and status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
            if(is_array($recDocList))foreach($recDocList as $recDoc)
            {
                $existIds[] = $recDoc->id;
            }
            if(count($recDocList)<10)
            {
                $limit = 10-count($recDocList);
                if(!empty($existIds))
                {
                    $addRecList = DocReal::find()->where('cat_id='.$this->doc->cat_id.' and status=1 and is_delete=0 and id not in('.join(",",$existIds).') and doc_type!=2')->orderBy(['downs'=>SORT_DESC])->limit($limit)->all();
                }
                else
                {
                    $addRecList = DocReal::find()->where('cat_id='.$this->doc->cat_id.' and status=1 and is_delete=0 and doc_type!=2')->orderBy(['downs'=>SORT_DESC])->limit($limit)->all();
                }
                $recDocList = array_merge($recDocList,$addRecList);
            }
            foreach($recDocList as $recDoc)
            {
                $ids[] = $recDoc->id;
            }
            Yii::$app->cache->set('docrec_ids', array2string($ids),24*3600);
        }
        else
        {
            $recDocList = DocReal::findAll($ids);
        }
        return $this->render('docrec',['recDocList'=>$recDocList]);
    }



}