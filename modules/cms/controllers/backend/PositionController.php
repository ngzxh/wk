<?php
namespace app\modules\cms\controllers\backend;
use app\common\controllers\BController;
use app\modules\cms\models\Position;
use app\modules\cms\models\PositionData;
use app\modules\cms\models\Category;
use app\common\components\FormElements;
use app\models\ContentModel;
use Yii;

class PositionController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $query = Position::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('Position');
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
                $resultList = $query->orderBy(['position_id'=>SORT_ASC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('position_id'=>$result->position_id,'name'=>$result->name,'content_model_id'=>$result->content_model_id?ContentModel::modelOptions($result->content_model_id):'','cat_id'=>$result->cat->cat_name,'max_num'=>$result->max_num,'list_order'=>$result->list_order);
            }

            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'position_id','title'=>Position::getAttributeName('position_id'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'name','title'=>Position::getAttributeName('name'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'max_num','title'=>Position::getAttributeName('max_num'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'content_model_id','title'=>Position::getAttributeName('content_model_id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'cat_id','title'=>Position::getAttributeName('cat_id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'list_order','title'=>Position::getAttributeName('list_order'),'align'=>'center','sortable'=>true,'formatter'=>'editFormatter','class'=>'col-md-2'),
            array('field'=>'operate','title'=>Position::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>Position::shortTableName(),'url'=>$this->createRealUrl(['cms/position/list']),'setFieldUrl'=>$this->createRealUrl(['cms/position/setfield']),'idField'=>Position::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>false,'pagesize'=>20,'refresh'=>true);
        return $this->render('list',array('model'=>new Position()));
    }

    //添加
    function actionAdd()
    {
        $model = new Position();
        $categoryList = Category::find()->where("disabled=0")->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $parentStr = FormElements::getInstCls()->tree_select($datas,'',$model->cat_id,'Position[cat_id]',Yii::t('admin','please select'),'',' class=\'form-select \' data-dselect-clearable=\'true\'');
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->content_model_id = intval($model->content_model_id);
            $model->cat_id = intval($model->cat_id);
            $model->max_num = intval($model->max_num);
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
        return $this->renderAjax('add',array('model'=>$model,'parentStr'=>$parentStr));
    }

    //编辑
    function actionEdit()
    {
        $id = $this->getKeyId('position_id');
        $model = Position::findOne($id);
        check_record_exists($model);
        $categoryList = Category::find()->where("disabled=0")->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $parentStr = FormElements::getInstCls()->tree_select($datas,'',$model->cat_id,'Position[cat_id]',Yii::t('admin','please select'),'',' class=\'form-select \' data-dselect-clearable=\'true\'');
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->content_model_id = intval($model->content_model_id);
            $model->cat_id = intval($model->cat_id);
            $model->max_num = intval($model->max_num);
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
        return $this->renderAjax('add',array('model'=>$model,'parentStr'=>$parentStr));
    }

    //删除
    public function actionDel()
    {
        $id = $this->getKeyId('position_id');
        $model = Position::findOne($id);
        check_record_exists($model);
        if($model->delete())
        {
            PositionData::deleteAll("position_id=".$id);
            $msgdata = ['error' => 0,'msg' => '操作成功！'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }
}

