<?php
namespace app\modules\ucenter\controllers\backend;
use app\common\controllers\BController;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserApplyCert;
use app\modules\admin\models\Attachment;
use app\common\components\Sms;
use app\common\components\Emailer;
use app\models\ContentModel;
use app\common\components\Wallet;
use Yii;

class CertController extends BController
{
    public $layout = 'main';

    public function actionList()
    {
        $query = UserApplyCert::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('UserApplyCert',[]);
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
                $resultList = $query->orderBy(['create_time'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('id'=>$result->id,'user_id'=>$result->user_id,'nick_name'=>$result->user->nick_name,'mobile'=>$result->user->mobile,'email'=>$result->user->email,'cert_type'=>getSysconfigValue('user_cert_type',$result->cert_type),'process_txt'=>getSysconfigValue('cert_process',$result->process),'process'=>$result->process,'process_result'=>getSysconfigValue('cert_process_result',$result->process_result),'reason'=>$result->reason,'create_time'=>get_date($result->create_time,'Y-m-d H:i'),'process_time'=>$result->process_time>0?get_date($result->process_time,'Y-m-d H:i'):'');
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'user_id','title'=>UserApplyCert::getAttributeName('user_id'),'align'=>'center'),
            array('field'=>'nick_name','title'=>User::getAttributeName('nick_name'),'align'=>'center'),
            array('field'=>'mobile','title'=>User::getAttributeName('mobile'),'align'=>'center'),
            array('field'=>'email','title'=>User::getAttributeName('email'),'align'=>'center'),
            array('field'=>'cert_type','title'=>UserApplyCert::getAttributeName('cert_type'),'align'=>'center'),
            array('field'=>'process_txt','title'=>UserApplyCert::getAttributeName('process'),'align'=>'center','sortable'=>true),
            array('field'=>'process_result','title'=>UserApplyCert::getAttributeName('process_result'),'align'=>'center','sortable'=>true),
            array('field'=>'reason','title'=>UserApplyCert::getAttributeName('reason'),'align'=>'center'),
            array('field'=>'create_time','title'=>UserApplyCert::getAttributeName('create_time'),'align'=>'center','sortable'=>true),
            array('field'=>'process_time','title'=>UserApplyCert::getAttributeName('process_time'),'align'=>'center','sortable'=>true),
            array('field'=>'operate','title'=>UserApplyCert::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );
        $this->tableConfig = array('table'=>UserApplyCert::shortTableName(),'url'=>$this->createRealUrl(['ucenter/cert/list']),'setFieldUrl'=>$this->createRealUrl(['ucenter/cert/setfield']),'idField'=>UserApplyCert::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('list',array('model'=>new UserApplyCert()));
    }

    function actionProcess()
    {
        $id = $this->getKeyId();
        $model = UserApplyCert::findOne($id);
        check_record_exists($model);
        $orgContentModel = ContentModel::findOne(getSysconfigValue('default_org_user_model'));
        $orgUserGroupId = getDefaultUserGroup($orgContentModel->model_id);
        $orgUserGroupLevelId = getDefaultUserGroupLevel($orgContentModel->model_id);
        $orgTableName = userDetailTable($orgContentModel->model_id);
        if(empty($orgContentModel)||empty($orgUserGroupId)||empty($orgUserGroupLevelId)||empty($orgTableName))
        {
            exit("系统配置出错");
        }

        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->process_time = TIMESTAMP;
            $model->process = 1;
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    if($model->process_result==1)
                    {
                        $user = User::findOne($model->user_id);
                        $userTableName = userDetailTable($user->content_model_id);
                        //如果是企业实名认证
                        if($model->cert_type==getSysconfigValue('com_cert_type_id'))
                        {

                            $sql = "replace into $orgTableName (select * from $userTableName where user_id=".$model->user_id.")";
                            Yii::$app->db->createCommand($sql)->execute();
                            $user->group_id = $orgUserGroupId;
                            $user->user_group_level =  $orgUserGroupLevelId;
                            $user->content_model_id = $orgContentModel->model_id;
                            $user->open_upload = 1;//开启上传权限
                            $user->save();
                            //更新副表字段
                            $certField = 'cert_'.getSysconfigValue('com_cert_type_id');
                            $sql = "update $orgTableName set $certField=1 where user_id=".$model->user_id."";
                            Yii::$app->db->createCommand($sql)->execute();
                            if(Yii::$app->controller->module->pointconfig['user_certification']>0)
                            {
                                Wallet::pointChange($model->user_id,Yii::$app->controller->module->pointconfig['user_certification'],'实名认证',1,'point');
                            }
                        }

                        //个人实名认证
                        if($model->cert_type==getSysconfigValue('user_cert_type_id'))
                        {
                            $user->open_upload = 1;//开启上传权限
                            $user->save();
                            //更新副表字段
                            $certField = 'cert_'.getSysconfigValue('user_cert_type_id');
                            $sql = "update $userTableName set $certField=1 where user_id=".$model->user_id."";
                            Yii::$app->db->createCommand($sql)->execute();
                            if(Yii::$app->controller->module->pointconfig['user_certification']>0)
                            {
                                Wallet::pointChange($model->user_id,Yii::$app->controller->module->pointconfig['user_certification'],'实名认证',1,'point');
                            }

                        }
                        //消息通知(实名认证)
                        if($model->cert_type==getSysconfigValue('user_cert_type_id')||$model->cert_type==getSysconfigValue('com_cert_type_id'))
                        {
                            if($user->mobile)
                            {
                                $sms = new Sms();
                                $sms->init();
                                $sms->send('audit',$user->mobile);
                            }
                            if($user->email)
                            {
                                $mailer = new Emailer();
                                $mailer->send('audit',$user->email);
                            }
                        }

                        //机构认证
                        if($model->cert_type==getSysconfigValue('store_cert_type_id'))
                        {


                        }

                    }
                }
                $msgdata = ['error' => 0,'msg' => '操作成功'];
            }
            echo_json($msgdata);
        }
        return $this->renderAjax('process',array('model'=>$model,'certInfo'=>string2array($model->cert_info)));
    }

    function actionView()
    {
        $id = $this->getKeyId();
        $model = UserApplyCert::findOne($id);
        check_record_exists($model);
        $orgContentModel = ContentModel::findOne(getSysconfigValue('default_org_user_model'));
        $orgUserGroupId = getDefaultUserGroup($orgContentModel->model_id);
        $orgUserGroupLevelId = getDefaultUserGroupLevel($orgContentModel->model_id);
        $orgTableName = userDetailTable($orgContentModel->model_id);
        if(empty($orgContentModel)||empty($orgUserGroupId)||empty($orgUserGroupLevelId)||empty($orgTableName))
        {
            exit("系统配置出错");
        }
        return $this->renderAjax('view',array('model'=>$model,'certInfo'=>string2array($model->cert_info)));
    }

    public function actionDel()
    {
        $id = $this->getKeyId();
        $model = UserApplyCert::findOne($id);
        check_record_exists($model);
        if($model->delete())
        {
            Attachment::releaseAttachmentByTable($model->id,'user_apply_cert','idcard_img');
            Attachment::releaseAttachmentByTable($model->id,'user_apply_cert','idcard_img_v');
            Attachment::releaseAttachmentByTable($model->id,'user_apply_cert','com_idcard_img');
            $msgdata = ['error' => 0,'msg' => '操作成功！'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }
}

