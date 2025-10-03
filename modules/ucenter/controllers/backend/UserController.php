<?php
namespace app\modules\ucenter\controllers\backend;
use app\common\controllers\BController;
use app\modules\shopping\models\ShoppingOrder;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserCoinLog;
use app\modules\ucenter\models\UserGroup;
use app\modules\ucenter\models\UserGroupLevel;
use app\modules\admin\models\Attachment;
use app\common\components\CacheId;
use app\models\ContentModel;
use app\modules\ucenter\models\UserMoneyLog;
use app\modules\ucenter\models\UserVipOrder;
use app\modules\ucenter\models\UserVipType;
use Yii;

class UserController extends BController
{
    public $layout = 'main';

    public function actionList()
    {
        $query = User::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $initParams = ['is_delete'=>0];
            $params = Yii::$app->request->get('User',[]);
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
                $resultList = $query->orderBy(['user_id'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('user_id'=>$result->user_id,'avatar'=>'<div class="avatar-xs" style="margin:0 auto;"><img src="'.Yii::$app->controller->makeAvatar($result->avatar,120,120).'" class="avatar-title rounded-circle"></div>','nick_name'=>$result->nick_name,'mobile'=>$result->mobile,'email'=>$result->email,'money'=>$result->money,'coin'=>$result->coin,'point'=>$result->point,'content_model_id'=>$result->content_model_id?ContentModel::userModelOptions($result->content_model_id):'','group_id'=>$result->group->group_name,'user_group_level'=>$result->grouplevel->name,'request_from'=>$result->request_from?getSysconfigValue('request_from',$result->request_from):'','last_login_time'=>get_date($result->last_login_time,'Y-m-d H:i'),'register_time'=>get_date($result->register_time,'Y-m-d H:i'),'open_upload'=>$result->open_upload,'is_lock'=>$result->is_lock,'disabled'=>$result->disabled,'vip_name'=>$result->vipName(),'cert_3'=>$result->detail['cert_3']?'已认证':'未认证','cert_4'=>$result->detail['cert_4']?'已认证':'未认证','referer_id'=>$result->referer_id);
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'user_id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'user_id','title'=>User::getAttributeName('user_id'),'align'=>'center','sortable'=>true),
            array('field'=>'avatar','title'=>User::getAttributeName('avatar'),'align'=>'center'),
            array('field'=>'nick_name','title'=>User::getAttributeName('nick_name'),'align'=>'center'),
            array('field'=>'mobile','title'=>User::getAttributeName('mobile'),'align'=>'center'),
            array('field'=>'email','title'=>User::getAttributeName('email'),'align'=>'center'),
            array('field'=>'money','title'=>User::getAttributeName('money'),'align'=>'center','sortable'=>true),
            array('field'=>'coin','title'=>User::getAttributeName('coin'),'align'=>'center','sortable'=>true),
            array('field'=>'point','title'=>User::getAttributeName('point'),'align'=>'center','sortable'=>true),
            array('field'=>'content_model_id','title'=>User::getAttributeName('content_model_id'),'align'=>'center'),
            array('field'=>'group_id','title'=>User::getAttributeName('group_id'),'align'=>'center'),
            array('field'=>'user_group_level','title'=>User::getAttributeName('user_group_level'),'align'=>'center'),
            array('field'=>'vip_name','title'=>'VIP','align'=>'center'),
            array('field'=>'cert_3','title'=>'个人实名','align'=>'center'),
            array('field'=>'cert_4','title'=>'企业实名','align'=>'center'),
            array('field'=>'request_from','title'=>User::getAttributeName('request_from'),'align'=>'center'),
            array('field'=>'last_login_time','title'=>User::getAttributeName('last_login_time'),'align'=>'center','sortable'=>true),
            array('field'=>'register_time','title'=>User::getAttributeName('register_time'),'align'=>'center','sortable'=>true),
            array('field'=>'is_lock','title'=>User::getAttributeName('is_lock'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'open_upload','title'=>User::getAttributeName('open_upload'),'align'=>'center','formatter'=>'switchFormatter','sortable'=>true),
            array('field'=>'referer_id','title'=>User::getAttributeName('referer_id'),'align'=>'center'),
            array('field'=>'operate','title'=>User::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );

        $this->tableConfig = array('table'=>User::shortTableName(),'url'=>$this->createRealUrl(['ucenter/user/list']),'setFieldUrl'=>$this->createRealUrl(['ucenter/user/setfield']),'idField'=>User::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true,'fixed'=>count($this->tableTitle)>16?true:false,'fixedNum'=>2,'fixedRightNumber'=>1);
        return $this->render('list',array('model'=>new User()));
    }
    public function actionAdd()
    {
        $model = new User();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            if(empty($model->nick_name)||empty($model->user_pwd))
            {
                $msgdata = ['error' => 1,'msg' => '请完善表单'];
                echo_json($msgdata);
            }

            $exist = User::find()->where("nick_name='".$model->nick_name."'")->exists();
            if($exist)
            {
                $msgdata = ['error' => 1,'msg' => '该昵称已被使用，添加失败'];
                echo_json($msgdata);
            }
            if($model->mobile)
            {
                $exist = User::find()->where("mobile='".$model->mobile."'")->exists();
                if($exist)
                {
                    $msgdata = ['error' => 1,'msg' => '该手机号已被使用，添加失败'];
                    echo_json($msgdata);
                }
            }

            if($model->email)
            {
                $exist = User::find()->where("email='".$model->email."'")->exists();
                if($exist)
                {
                    $msgdata = ['error' => 1,'msg' => '该邮箱已被使用，添加失败'];
                    echo_json($msgdata);
                }
            }

            $baseconfigResult = \app\modules\admin\models\Config::find()->where("name='baseconfig'")->one();
            $baseconfig = string2array($baseconfigResult->value);
            $user_model_id = getSysconfigValue('default_user_model');
            $max_user = User::find()->orderBy(['user_id'=>SORT_DESC])->one();
            $model->request_from = 1;
            $model->user_id = $max_user->user_id+1;
            $model->user_name = $baseconfig['username_pre'].str_pad($max_user->user_id+1,10,'0',STR_PAD_LEFT);
            $model->content_model_id = $user_model_id;
            $model->group_id = getDefaultUserGroup($user_model_id);//默认用户组
            $model->user_group_level = getDefaultUserGroupLevel($user_model_id);//默认用户等级
            $model->user_pwd = generatePwd($model->user_pwd);
            $model->register_time = TIMESTAMP;
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    $tableName = userDetailTable($user_model_id);
                    $sql = "insert into $tableName set user_id=".$model->user_id."";
                    Yii::$app->db->createCommand($sql)->execute();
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
    public function actionEdit()
    {
        $user_id = $this->getKeyId('user_id');
        $model = User::findOne($user_id);
        check_record_exists($model);
        $contentModel = ContentModel::findOne($model->content_model_id);
        $tableName =  $contentModel->table_name;
        $field_list = json_decode(Yii::$app->cache->get(CacheId::modelFieldCacheId($model->content_model_id)),true);
        //查询附表内容
        $sql = "select * from {{%".$tableName."}} a  where a.user_id = ".$user_id."";
        $connection = Yii::$app->db;
        $data=$connection->createCommand($sql)->queryOne();
        $old_pwd = $model->user_pwd;
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $post = Yii::$app->request->post();
            if(!empty($model->user_pwd)){
                $model->user_pwd = generatePwd($model->user_pwd);
            }
            else
            {
                $model->user_pwd =$old_pwd;
            }
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {

                if($model->save())
                {
                    Attachment::relateAttachmentByTable($model->avatar,User::shortTableName(),'avatar',$model->user_id);
                    //更新附表内容
                    $table_1_update = array();
                    $table_1_upload_field = array();

                    if(is_array($field_list))foreach($field_list as $v)
                    {

                        $field_type = $this->_getFieldType($v['form_type']);
                        $setting = string2array($v['setting']);
                        if(isset($setting['decimal_digits'])) $decimal_digits = intval($setting['decimal_digits']);
                        if($v['is_system'])
                        {
                            if(in_array($field_type,array('tinyint','number','smallint','int','mediumint','timestamp')))
                            {
                                if(isset($decimal_digits)&&$decimal_digits!=0&&$field_type=='number')
                                {
                                    $table_1_update[] = $v['field'].'='.floatval($post['info'][$v['field']]);
                                }
                                else
                                {
                                    $table_1_update[] = $v['field'].'='.intval($post['info'][$v['field']]);
                                }
                            }
                            else
                            {

                                //关于时间和日期的处理
                                if($v['form_type']=='datetime')
                                {

                                    $table_1_update[] = $v['field'].'='.$this->_timeProcess($setting,isset($post['info'][$v['field']])?$post['info'][$v['field']]:null,$v['field']);

                                }
                                else if($v['form_type']=='group_id'||$v['form_type']=='box'||$v['form_type']=='ext_type'||$v['form_type']=='sysconfig')
                                {
                                    $idsValue = isset($post['info'][$v['field']])?(is_array($post['info'][$v['field']])?"'".join(",",$post['info'][$v['field']])."'":"'".$post['info'][$v['field']]."'"):"''";
                                    $table_1_update[] = $v['field'].'='.$idsValue;

                                }
                                else
                                {
                                    if(in_array($v['form_type'],array('image','images','downfiles','downfile')))//获取文件上传对应的字段信息
                                    {
                                        $table_1_upload_field[] = $v;
                                    }
                                    else
                                    {
                                        if(isset($post['info'][$v['field']])) $table_1_update[] = $v['field'].'='."'".$post['info'][$v['field']]."'";
                                    }
                                }
                            }
                        }
                    }
                    //图片和文件
                    if(is_array($table_1_upload_field)&&!empty($table_1_upload_field))foreach($table_1_upload_field as $upload_field)
                    {
                        $fileVal = is_array($post[$upload_field['field']])?implode(',', $post[$upload_field['field']]):$post[$upload_field['field']];
                        $table_1_update[] = $upload_field['field'].'='."'".$fileVal."'";
                        $table_1_attachment[$upload_field['field']] = $fileVal;
                    }
                    //更新信息
                    if(!empty($table_1_update))
                    {
                        $sql = "update {{%".$tableName."}} set ".join(",",$table_1_update)." where user_id=".$user_id." ";
                        $connection->createCommand($sql)->execute();
                        if(is_array($table_1_attachment))foreach($table_1_attachment as $k1=>$v1)
                        {
                            Attachment::relateAttachmentByTable($v1,str_replace('%','',$tableName),$k1,$user_id);
                        }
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
        $model->user_pwd = '';
        require_once CACHE_PATH.'content_form.class.php';
        $content_form = new \content_form($model->content_model_id);
        $formList = $content_form->get($data);

        return $this->renderAjax('edit',array('model'=>$model,'formList'=>$formList));

    }

    //根据表单类型获取字段数据类型
    private function _getFieldType($form_type)
    {
        require BASE_PATH.'common'.DIRECTORY_SEPARATOR.'widget'.DIRECTORY_SEPARATOR.'fields'.DIRECTORY_SEPARATOR.$form_type.DIRECTORY_SEPARATOR.'config.inc.php';
        return $field_type;
    }

    //时间日期处理

    private function _timeProcess($setting,$value,$field)
    {

        if(empty($value))
        {
            if(in_array($field,array('create_time','update_time')))
            {
                if($setting['save_format']=='datetime')$table_value = "'".get_date(TIMESTAMP,'Y-m-d H:i:s')."'";
                if($setting['save_format']=='date')$table_value = "'".get_date(TIMESTAMP,'Y-m-d')."'";
                if($setting['save_format']=='int')$table_value = TIMESTAMP;
            }
            else
            {
                if($setting['save_format']=='datetime')$table_value = '0';
                if($setting['save_format']=='date')$table_value = '0';
                if($setting['save_format']=='int')$table_value = '0';
            }
        }
        else
        {
            if($setting['save_format']=='int')
            {
                $table_value = isset($value)?str_to_time($value):"0";
            }
            else
            {
                $table_value = isset($value)?"'".$value."'":"''";
            }
        }
        return $table_value;
    }

    //删除
    public function actionDel()
    {
        $user_id = $this->getKeyId('user_id');
        $model = User::findOne($user_id);
        check_record_exists($model);
        $model->is_delete = 1;
        if($model->save())
        {
            $msgdata = ['error' => 0,'msg' => '操作成功！'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }

    //资产明细
    public function actionAssets()
    {
        $user_id = $this->getKeyId('user_id');
        $model = User::findOne($user_id);
        check_record_exists($model);
        $moneyLogList = UserMoneyLog::find()->where("user_id=".$user_id." and field='money'")->orderBy(['create_time'=>SORT_DESC])->all();
        $coinLogList = UserCoinLog::find()->where("user_id=".$user_id." and field='coin'")->orderBy(['create_time'=>SORT_DESC])->all();
        $coinincomeLogList = UserCoinLog::find()->where("user_id=".$user_id." and field='coin_income'")->orderBy(['create_time'=>SORT_DESC])->all();
        return $this->renderAjax('assets',array('moneyLogList'=>$moneyLogList,'coinLogList'=>$coinLogList,'coinincomeLogList'=>$coinincomeLogList));
    }

    //添加VIP
    public function actionAddvip()
    {
        $model = new UserVipOrder();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            if(empty($model->user_id))
            {
                $msgdata = ['error' => 1,'msg' => '请输入用户ID'];
            }
            else if(empty($model->vip_type))
            {
                $msgdata = ['error' => 1,'msg' => '请选择VIP类型'];
            }
            else
            {

                $userVipType = UserVipType::findOne($model->vip_type);
                $order = new ShoppingOrder();
                $order->user_id = $model->user_id;
                $order->order_sn = getUniOrderNo();
                $order->pay_credit = 'adminaddvip_' . $model->vip_type;
                $order->total_price = 0;
                $order->discount_price = 0;
                $order->remark = '后台添加' . $userVipType->title;
                $order->order_type = 3;
                $order->status = 9;
                $order->pay_time = TIMESTAMP;
                $order->request_from = REQUEST_FROM;
                $order->create_time = TIMESTAMP;
                if ($order->save()) {
                    $model->order_id = $order->order_id;
                    $model->money = 0;
                    $model->days = $userVipType->days;
                    $model->settings = $userVipType->settings;
                    if(!empty($_POST['UserVipOrder']['expire_time']))
                    {
                        $model->expire_time = str_to_time($_POST['UserVipOrder']['expire_time']);
                    }
                    else
                    {
                        $model->expire_time = $userVipType->forever == 1 ? 0 : TIMESTAMP + $userVipType->days * 24 * 3600;
                    }
                    $model->create_time = TIMESTAMP;
                    $model->status = 1;
                    if($model->save())
                    {
                        $msgdata = ['error' => 0,'msg' => '操作成功！'];
                    }
                    else
                    {
                        $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
                    }
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => $order->returnFirstError()];
                }
            }
            echo_json($msgdata);
        }
        return $this->renderAjax('addvip',array('model'=>$model));
    }

}

