<?php
namespace app\modules\cms\controllers\backend;
use app\common\controllers\BController;
use app\models\Announce;
use Yii;

class AnnounceController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $query = Announce::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('Announce',[]);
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
                $resultList = $query->orderBy(['id'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('id'=>$result->id,'title'=>$result->title,'hits'=>$result->hits,'start_time'=>get_date($result->start_time),'end_time'=>get_date($result->end_time),'disabled'=>$result->disabled,'create_time'=>get_date($result->create_time));
            }

            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','title'=>Announce::getAttributeName('id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'title','title'=>Announce::getAttributeName('title'),'align'=>'center','class'=>'col-md-3'),
            array('field'=>'hits','title'=>Announce::getAttributeName('hits'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'start_time','title'=>Announce::getAttributeName('start_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
            array('field'=>'end_time','title'=>Announce::getAttributeName('end_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
            array('field'=>'disabled','title'=>Announce::getAttributeName('disabled'),'align'=>'center','formatter'=>'switchFormatter','class'=>'col-md-1'),
            array('field'=>'create_time','title'=>Announce::getAttributeName('create_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
            array('field'=>'operate','title'=>Announce::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>Announce::shortTableName(),'url'=>$this->createRealUrl(['cms/announce/list']),'setFieldUrl'=>$this->createRealUrl(['cms/announce/setfield']),'idField'=>Announce::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('list',array('model'=>new Announce()));
    }

    //添加
    function actionAdd()
    {
        $model = new Announce();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->create_time = TIMESTAMP;
            $model->start_time = str_to_time($model->start_time);
            $model->end_time = str_to_time($model->end_time);
            $model->admin_id = $this->admin_id;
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

    //编辑
    function actionEdit()
    {
        $id = $this->getKeyId();
        $model = Announce::findOne($id);
        check_record_exists($model);
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->start_time = str_to_time($model->start_time);
            $model->end_time = str_to_time($model->end_time);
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
        return $this->renderAjax('edit',array('model'=>$model));
    }

    //删除
    public function actionDel()
    {
        $type_id = $this->getKeyId();
        $model = Announce::findOne($type_id);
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

