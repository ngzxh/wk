<?php
namespace app\modules\ucenter\controllers\backend;
use app\common\controllers\BController;
use app\modules\shopping\models\ShoppingStore;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserApplyCert;
use app\modules\admin\models\Attachment;
use Yii;

class StoreController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $query = ShoppingStore::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $initParams = ['disabled'=>0];
            $params = Yii::$app->request->get('ShoppingStore',[]);
            $query = mergeParams($query,$params,$initParams);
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
                $resultList = $query->orderBy(['store_id'=>SORT_ASC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('store_id'=>$result->store_id,'logo'=>'<div class="avatar-xs" style="margin:0 auto;"><img src="'.Yii::$app->controller->makeAvatar($result->logo,120,120).'" class="avatar-title rounded-circle"></div>','store_name'=>$result->store_name, 'keywords'=>$result->keywords, 'user_id'=>$result->user->nick_name.'('.$result->user->user_name.')','list_order'=>$result->list_order, 'is_recommend'=>$result->is_recommend, 'disabled'=>$result->disabled,'create_time'=>get_date($result->create_time,'Y-m-d H:i'));
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'store_id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'store_id','title'=>ShoppingStore::getAttributeName('store_id'),'align'=>'center','sortable'=>true),
            array('field'=>'logo','title'=>ShoppingStore::getAttributeName('logo'),'align'=>'center'),
            array('field'=>'store_name','title'=>ShoppingStore::getAttributeName('store_name'),'align'=>'center'),
            array('field'=>'keywords','title'=>ShoppingStore::getAttributeName('keywords'),'align'=>'center'),
            array('field'=>'user_id','title'=>ShoppingStore::getAttributeName('user_id'),'align'=>'center'),
            array('field'=>'list_order','title'=>ShoppingStore::getAttributeName('list_order'),'align'=>'center','sortable'=>true,'formatter'=>'editFormatter','class'=>'col-md-1'),
            array('field'=>'is_recommend','title'=>ShoppingStore::getAttributeName('is_recommend'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'disabled','title'=>ShoppingStore::getAttributeName('disabled'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'create_time','title'=>ShoppingStore::getAttributeName('create_time'),'align'=>'center'),
            array('field'=>'operate','title'=>ShoppingStore::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );
        $this->tableConfig = array('table'=>ShoppingStore::shortTableName(),'url'=>$this->createRealUrl(['ucenter/store/list']),'setFieldUrl'=>$this->createRealUrl(['ucenter/store/setfield']),'idField'=>ShoppingStore::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true,'fixed'=>count($this->tableTitle)>16?true:false,'fixedNum'=>2,'fixedRightNumber'=>1);
        return $this->render('list',array('model'=>new ShoppingStore()));
    }

    //添加
    function actionAdd()
    {
        $model = new ShoppingStore();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                $model->create_time = TIMESTAMP;
                $model->update_time = TIMESTAMP;
                $model->keywords = str_replace('，',',',$model->keywords);
                if($model->save())
                {
                    Attachment::relateAttachmentByTable($model->logo,ShoppingStore::shortTableName(),'logo',$model->store_id);
                    //更新认证状态
                    if($model->user_id)
                    {
                        $user = User::findOne($model->user_id);
                        $userTableName = userDetailTable($user->content_model_id);
                        $certField = 'cert_'.getSysconfigValue('store_cert_type_id');
                        $sql = "update $userTableName set $certField=1 where user_id=".$model->user_id."";
                        Yii::$app->db->createCommand($sql)->execute();
                    }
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
        $id = $this->getKeyId('store_id');
        $model = ShoppingStore::findOne($id);
        check_record_exists($model);
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->update_time = TIMESTAMP;
            $model->keywords = str_replace('，',',',$model->keywords);
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    Attachment::relateAttachmentByTable($model->logo,ShoppingStore::shortTableName(),'logo',$model->store_id);
                    //更新认证状态
                    if($model->user_id)
                    {
                        $user = User::findOne($model->user_id);
                        $userTableName = userDetailTable($user->content_model_id);
                        $certField = 'cert_'.getSysconfigValue('store_cert_type_id');
                        $sql = "update $userTableName set $certField=1 where user_id=".$model->user_id."";
                        Yii::$app->db->createCommand($sql)->execute();
                    }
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
        $id = $this->getKeyId('store_id');
        $model = ShoppingStore::findOne($id);
        check_record_exists($model);
        if($model->delete())
        {
            //更新认证状态
            if($model->user_id)
            {
                $user = User::findOne($model->user_id);
                $userTableName = userDetailTable($user->content_model_id);
                $certField = 'cert_'.getSysconfigValue('store_cert_type_id');
                $sql = "update $userTableName set $certField=0 where user_id=".$model->user_id."";
                Yii::$app->db->createCommand($sql)->execute();
            }
            //删除认证信息
            if($model->cert_id)
            {
                $certModel = UserApplyCert::findOne($model->cert_id);
                $certModel->delete();
            }
            //释放附件
            Attachment::releaseAttachmentByTable($model->store_id,ShoppingStore::shortTableName(),'logo');
            $msgdata = ['error' => 0,'msg' => '操作成功！','sql'=>$sql];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }



}

