<?php

namespace app\modules\doc\widget;
use app\modules\doc\models\DocReal;
use app\common\helpers\Identify;
use yii\base\Widget;
use Yii;
class DocwriterWidget extends Widget
{

    public $doc;
    public function init()
    {

    }

    public function run()
    {
        if($this->doc->user_id)
        {
            $userInfo = json_decode(Yii::$app->cache->get('userinfo_'.$this->doc->user_id),true);
            if(empty($userInfo))
            {
                $userInfo = Identify::getUserInfo($this->doc->user_id);
                Yii::$app->cache->set('userinfo_'.$this->doc->user_id, json_encode($userInfo),24*3600);
            }
            $recDocList = [];
            //增加缓存机制
            $ids = string2array(Yii::$app->cache->get('docwriter_ids_'.$this->doc->user_id));
            if(empty($ids))
            {
                $ids = Yii::$app->db->createCommand("SELECT id FROM {{%doc_real}} WHERE  user_id=".$this->doc->user_id." ORDER BY create_time DESC LIMIT 20")->queryColumn();
                Yii::$app->cache->set('docwriter_ids_'.$this->doc->user_id, array2string($ids),24*3600);
            }
            if(!empty($ids))
            {
                $resultList = DocReal::findAll($ids);
                if(is_array($resultList))foreach($resultList as $result)
                {
                    if($result['id']!=$this->doc->id&&$result['is_delete']==0&&$result['status']==1&&$result['doc_type']==1&&count($recDocList)<2)
                    {
                        $recDocList[] = $result;
                    }

                }

            }

            return $this->render('docwriter',['doc'=>$this->doc,'userInfo'=>$userInfo,'recDocList'=>$recDocList]);
        }

    }



}