<?php
namespace app\modules\datacenter\controllers;
use app\common\controllers\BController;
use app\models\EmailRecord;
use Yii;

class EmailController extends BController
{
    public $layout = 'main';

    public function actionIndex()
    {
        if (Yii::$app->request->isAjax) {
            $query = EmailRecord::find();
            $data = [];
            $params = Yii::$app->request->get('EmailRecord',[]);
            $query = mergeParams($query,$params);
            $countQuery = clone $query;
            //分页
            if(isset($_GET['limit'])){ $query->limit(intval($_GET['limit']));}
            if(isset($_GET['offset'])){ $query->offset(intval($_GET['offset']));}
            //排序
            if(isset($_GET['sort'])&&isset($_GET['sortOrder']))
            {
                $sortWay = $_GET['sortOrder']=='asc'?SORT_ASC:SORT_DESC;
                $resultList = $query->orderBy([$_GET['sort']=>$sortWay])->all();
            }
            else
            {
                $resultList = $query->orderBy(['sent_time'=>SORT_DESC])->all();
            }

            foreach($resultList as $result)
            {
                $data[] = array('id'=>$result->id,'title'=>$result->title,'content'=>$result->content,'address'=>$result->address,'type'=>EmailRecord::typeOptions($result->type),'sent_time'=>get_date($result->sent_time,'Y/m/d H:i:s'));
            }

            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'id','title'=>Yii::t('attr','email_record.id'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
            array('field'=>'title','title'=>Yii::t('attr','email_record.title'),'align'=>'center','class'=>'col-md-4'),
            array('field'=>'content','title'=>Yii::t('attr','email_record.content'),'align'=>'center','class'=>'col-md-4'),
            array('field'=>'address','title'=>Yii::t('attr','email_record.address'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'sent_time','title'=>Yii::t('attr','email_record.sent_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>EmailRecord::shortTableName(),'url'=>$this->createRealUrl(['datacenter/email/index']),'setFieldUrl'=>$this->createRealUrl(['datacenter/email/setfield']),'idField'=>EmailRecord::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('index',array('model'=>new EmailRecord()));
    }
}

