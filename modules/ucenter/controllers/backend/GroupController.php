<?php
namespace app\modules\ucenter\controllers\backend;
use app\common\controllers\BController;
use app\modules\ucenter\models\UserGroup;
use app\modules\ucenter\models\UserGroupLevel;
use app\models\ContentModel;
use Yii;

class GroupController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $query = UserGroup::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('UserGroup');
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
                $resultList = $query->orderBy(['group_id'=>SORT_ASC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('group_id'=>$result->group_id,'group_name'=>$result->group_name,'is_default'=>$result->is_default,'content_model_id'=>ContentModel::userModelOptions($result->content_model_id),'settings_config'=>$result->settings_config,'disabled'=>$result->disabled,'list_order'=>$result->list_order);
            }

            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'group_id','title'=>UserGroup::getAttributeName('group_id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'group_name','title'=>UserGroup::getAttributeName('group_name'),'sortable'=>true,'align'=>'center','class'=>'col-md-2'),
            array('field'=>'is_default','title'=>UserGroup::getAttributeName('is_default'),'align'=>'center','formatter'=>'switchFormatter','class'=>'col-md-2'),
            array('field'=>'content_model_id','title'=>UserGroup::getAttributeName('content_model_id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'settings_config','title'=>UserGroup::getAttributeName('settings_config'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'disabled','title'=>UserGroup::getAttributeName('disabled'),'align'=>'center','formatter'=>'switchFormatter','sortable'=>true,'class'=>'col-md-2'),
            array('field'=>'list_order','title'=>UserGroup::getAttributeName('list_order'),'align'=>'center','sortable'=>true,'formatter'=>'editFormatter','class'=>'col-md-2'),
            array('field'=>'operate','title'=>UserGroup::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );

        $this->tableConfig = array('table'=>UserGroup::shortTableName(),'url'=>$this->createRealUrl(['ucenter/group/list']),'setFieldUrl'=>$this->createRealUrl(['ucenter/group/setfield']),'idField'=>UserGroup::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>false,'pagesize'=>20,'refresh'=>true);
        return $this->render('list',array('model'=>new UserGroup()));
    }

    //添加
    function actionAdd()
    {
        $model = new UserGroup();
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

    function actionEdit()
    {
        $id = $this->getKeyId('group_id');
        $model = UserGroup::findOne($id);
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
        $id = $this->getKeyId('group_id');
        $model = UserGroup::findOne($id);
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


    public function actionLevellist()
    {
        $group_id = $this->getKeyId('group_id');
        $group = UserGroup::findOne($group_id);
        $query = UserGroupLevel::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = ['user_group_id'=>$group_id];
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
                $resultList = $query->orderBy(['user_group_id'=>SORT_ASC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('id'=>$result->id,'name'=>$result->name,'is_default'=>$result->is_default,'disabled'=>$result->disabled);
            }

            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','title'=>UserGroupLevel::getAttributeName('id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'name','title'=>UserGroupLevel::getAttributeName('name'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'is_default','title'=>UserGroupLevel::getAttributeName('is_default'),'align'=>'center','formatter'=>'switchFormatter','sortable'=>true,'class'=>'col-md-3'),
            array('field'=>'disabled','title'=>UserGroupLevel::getAttributeName('disabled'),'align'=>'center','formatter'=>'switchFormatter','sortable'=>true,'class'=>'col-md-3'),
            array('field'=>'operate','title'=>UserGroupLevel::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-3'),
        );

        $this->tableConfig = array('table'=>UserGroupLevel::shortTableName(),'url'=>$this->createRealUrl(['ucenter/group/levellist','group_id'=>$group_id]),'setFieldUrl'=>$this->createRealUrl(['ucenter/group/setfield']),'idField'=>UserGroupLevel::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>false,'pagesize'=>20,'refresh'=>true);
        return $this->render('levellist',array('model'=>new UserGroupLevel(),'group'=>$group));
    }


    //添加用户等级
    function actionAddlevel()
    {
        $group_id = $this->getKeyId('group_id');
        $group = UserGroup::findOne($group_id);
        $config = UserGroup::sysconfigOptions($group->settings_config);
        $model = new UserGroupLevel();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->user_group_id = $group_id;
            $model->settings = array2string(Yii::$app->request->post('settings'));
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
        return $this->renderAjax('addlevel',array('model'=>$model,'config'=>$config));
    }
    //编辑用户等级
    public function actionEditlevel()
    {

        $id = $this->getKeyId();
        $model = UserGroupLevel::findOne($id);
        check_record_exists($model);
        $group  = UserGroup::findOne($model->user_group_id);
        $config = UserGroup::sysconfigOptions($group->settings_config);
        if($model->load(Yii::$app->request->post())){
            $model->settings = array2string(Yii::$app->request->post('settings'));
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
        return $this->renderAjax('editlevel',array('model'=>$model,'config'=>$config,'settings'=>string2array($model->settings)));
    }

    //删除等级
    public function actionDellevel()
    {
        $id = $this->getKeyId();
        $model = UserGroupLevel::findOne($id);
        check_record_exists($model);
        if($model->delete())
        {
            $msgdata = ['error' => 0,'msg' => '成功'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '失败'];
        }
        echo_json($msgdata);
    }
}

