<?php
namespace app\modules\cms\controllers\backend;
use app\common\controllers\BController;
use app\modules\cms\models\Category;
use app\modules\cms\models\CategoryType;
use app\modules\cms\models\CategoryTypeRel;
use app\models\ContentModel;
use Yii;

class TypeController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $query = CategoryType::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('CategoryType');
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
                $resultList = $query->orderBy(['type_id'=>SORT_ASC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('type_id'=>$result->type_id,'content_model_id'=>$result->content_model_id?ContentModel::modelOptions($result->content_model_id):'','type_name'=>$result->type_name,'description'=>$result->description,'list_order'=>$result->list_order,'disabled'=>$result->disabled);
            }

            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'type_id','title'=>CategoryType::getAttributeName('type_id'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'content_model_id','title'=>CategoryType::getAttributeName('content_model_id'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'type_name','title'=>CategoryType::getAttributeName('type_name'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'list_order','title'=>CategoryType::getAttributeName('list_order'),'align'=>'center','sortable'=>true,'formatter'=>'editFormatter','class'=>'col-md-2'),
            array('field'=>'disabled','title'=>CategoryType::getAttributeName('disabled'),'align'=>'center','formatter'=>'switchFormatter','class'=>'col-md-2'),
            array('field'=>'operate','title'=>CategoryType::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );

        $this->tableConfig = array('table'=>CategoryType::shortTableName(),'url'=>$this->createRealUrl(['cms/type/list']),'setFieldUrl'=>$this->createRealUrl(['cms/type/setfield']),'idField'=>CategoryType::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>false,'pagesize'=>20,'refresh'=>true);
        return $this->render('list',array('model'=>new CategoryType()));


    }

    //添加
    function actionAdd()
    {
        $model = new CategoryType();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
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
        $id = $this->getKeyId('type_id');
        $model = CategoryType::findOne($id);
        check_record_exists($model);
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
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
        $type_id = $this->getKeyId('type_id');
        $model = CategoryType::findOne($type_id);
        check_record_exists($model);
        if($model->delete())
        {
            CategoryTypeRel::deleteAll(['type_id'=>$type_id]);
            $msgdata = ['error' => 0,'msg' => '操作成功！'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }


    //关联
    function actionRel()
    {
        $type_id = $this->getKeyId('type_id');
        $model = CategoryType::findOne($type_id);
        check_record_exists($model);
        if(Yii::$app->request->isAjax&&Yii::$app->request->post())
        {
            CategoryTypeRel::deleteAll(['type_id'=>$type_id]);
            if(Yii::$app->request->post('innerIds'))
            {
                $innerIds = explode(",",Yii::$app->request->post('innerIds'));
                $rows = [];
                if(is_array($innerIds))foreach($innerIds as $innerId)
                {
                    Category::updateTypes($innerId);
                    $rows[] = array('type_id'=>$type_id,'cat_id'=>$innerId);
                }
                if(!empty($rows))
                {
                    Yii::$app->db->createCommand()->batchInsert(CategoryTypeRel::tableName(), ['type_id','cat_id'], $rows)->execute();
                }
            }
            $msgdata = ['error' => 0,'msg' => '操作成功'];
            echo_json($msgdata);
        }

        $catIds = CategoryTypeRel::find()->where(['type_id'=>$type_id])->select('cat_id')->column();
        if (Yii::$app->request->isAjax&&Yii::$app->request->get('getdata')) {
            $data = [];
            if($model->content_model_id>0)
            {
                $resultList = Category::find()->where("content_model_id=0 or content_model_id=".$model->content_model_id)->orderBy(['cat_id'=>SORT_ASC,'list_order'=>SORT_ASC])->all();
            }
            else
            {
                $resultList = Category::find()->orderBy(['cat_id'=>SORT_ASC,'list_order'=>SORT_ASC])->all();
            }

            foreach($resultList as $result)
            {
                $data[] = array('cat_id'=>$result->cat_id,'parent_id'=>$result->parent_id,'cat_name'=>$result->cat_name,'disabled'=>$result->disabled,'list_order'=>$result->list_order,'check'=>in_array($result->cat_id,$catIds)?true:false);
            }
            echo_json($data);
        }

        $tableTitle = array(
            array('field'=>'cat_id','checkbox'=>false,'formatter'=>'checkboxFormatter','width'=>'20px'),
            array('field'=>'cat_name','title'=>'菜单','align'=>'left'),
        );

        $tableConfig = array('table'=>Category::shortTableName(),'idField'=>Category::modelPrimaryKey(),'url'=>$this->createRealUrl(['cms/type/rel','getdata'=>1,'type_id'=>$type_id]),'checkbox'=>1,'dropmenu'=>1,'tree'=>1,'parentIdField'=>'parent_id','treeShowField'=>'cat_name','expand'=>true,'refresh'=>true);

        return $this->renderAjax('rel',array('model'=>$model,'tableTitle'=>$tableTitle,'tableConfig'=>$tableConfig));




    }


}

