<?php
namespace app\modules\cms\controllers\backend;
use app\common\controllers\BController;
use app\modules\cms\models\CopyFrom;
use Yii;

class CopyfromController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $query = CopyFrom::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('CopyFrom');
            $query = mergeParams($query,$params);
            $countQuery = clone $query;
            //分页
            if(isset($_GET['limit'])){ $query->limit(intval($_GET['limit']));}
            if(isset($_GET['offset'])){ $query->offset(intval($_GET['offset']));}
            //排序
            if(isset($_GET['sort'])&&isset($_GET['sortOrder']))
            {
                $resultList = $query->orderBy([$_GET['sort']=>($_GET['sortOrder']=='asc'?SORT_ASC:SORT_DESC)])->all();
            }
            else
            {
                $resultList = $query->orderBy(['id'=>SORT_ASC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('id'=>$result->id,'name'=>$result->name,'url'=>$result->url,'logo'=>$result->logo,'list_order'=>$result->list_order);
            }

            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'name','title'=>CopyFrom::getAttributeName('name'),'align'=>'center','class'=>'col-md-4'),
            array('field'=>'url','title'=>CopyFrom::getAttributeName('url'),'align'=>'center','class'=>'col-md-4'),
            array('field'=>'list_order','title'=>CopyFrom::getAttributeName('list_order'),'align'=>'center','sortable'=>true,'formatter'=>'editFormatter','class'=>'col-md-2'),
            array('field'=>'operate','title'=>CopyFrom::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>CopyFrom::shortTableName(),'url'=>$this->createRealUrl(['cms/copyfrom/list']),'setFieldUrl'=>$this->createRealUrl(['cms/copyfrom/setfield']),'idField'=>CopyFrom::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>false,'pagesize'=>20,'refresh'=>true);
        return $this->render('list',array('model'=>new CopyFrom()));

    }

    //添加
    function actionAdd()
    {
        $model = new CopyFrom();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $exist = CopyFrom::find()->where("name='".$model->name."'")->exists();
            if($exist)
            {
                $msgdata = ['error' => 1,'msg' => '已存在该来源，添加失败'];
                echo_json($msgdata);
            }
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }

            }
            echo_json($msgdata);
        }
        return $this->renderAjax('add',array('model'=>$model));
    }



    //删除
    public function actionDel()
    {
        $id = $this->getKeyId();
        $model = CopyFrom::findOne($id);
        check_record_exists($model);
        if($model->delete())
        {
            $msgdata = ['error' => 0,'msg' => '操作成功！'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }
}

