<?php
namespace app\modules\doc\widget;
use app\modules\doc\models\DocReal;
use yii\base\Widget;
use Yii;
class DocrelWidget extends Widget
{

    public $doc;
    public function init()
    {

    }

    public function run()
    {
        $recDocList = [];
        //增加缓存机制

        $ids = string2array(Yii::$app->cache->get('docrel_ids'));
        if(empty($ids))
        {
            if(Yii::$app->controller->module->docconfig['simplerel']){
                $ids = Yii::$app->db->createCommand("select id FROM {{%doc_real}} WHERE cat_id=".$this->doc->cat_id." and id!=".$this->doc->id." and status=1 and is_delete=0 and doc_type!=2  ORDER BY create_time DESC LIMIT 10")->queryColumn();
            }
            else
            {
                $ids = Yii::$app->db->createCommand("select id FROM {{%doc_real}} WHERE cat_id=".$this->doc->cat_id." and id!=".$this->doc->id." and status=1 and is_delete=0 and doc_type!=2  ORDER BY create_time DESC LIMIT 5")->queryColumn();
            }
            Yii::$app->cache->set('docrel_ids', array2string($ids),24*3600);
        }
        if(!empty($ids))
        {
            $recDocList = DocReal::findAll($ids);
        }
        if(count($recDocList)>0)
        {
            return $this->render('docrel',['doc'=>$this->doc,'recDocList'=>$recDocList]);
        }
    }



}