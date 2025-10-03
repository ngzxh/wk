<?php
namespace app\common\controllers;
use Yii;
use \app\modules\admin\models\Resource;
use \app\modules\admin\models\Adminlog;
use app\modules\admin\models\Lang;
/**
 * 后台基类
 */
class BController extends CController
{

    public $resourceBlock;
    public $currentResource;//当前资源
    public $tableConfig;//列表页配置
    public $tableTitle;//列表页表头
    public $topLeftTableMenu;
    public $topRightTableMenu;
    public $operTableMenu;
    public $admin_id;
    public function init()
    {
        parent::init();
        $this->resourceBlock = array('main'=>'主体','modules'=>'模块','components'=>'组件','development'=>'开发');
        $this->admin_id = $this->getIdentityInfo('admin_id');

    }

    public function behaviors()
    {

        parent::behaviors();
        $module =  $this->moduleName;
        $controller = $this->controllerName;
        $actionName = $this->actionName;
        //获取当前管理页面的菜单
        $this->currentResource = Resource::find()->where('module = :module and controller=:controller and action=:action', [':module' => $module,':controller' => $controller,':action' => $actionName])->one();
        $userInfo = $this->getIdentityInfo();
        if($this->currentResource&&!empty($userInfo['role_id']))
        {
            if($userInfo['role_id']==1)
            {
                $this->topLeftTableMenu = Resource::find()->where("parent_hash=:parent_hash and menu_type in(2,3,4,10) and disabled=0",[':parent_hash'=>$this->currentResource->hash])->orderBy(['list_order' => SORT_ASC])->all();
                $this->topRightTableMenu = Resource::find()->where("parent_hash=:parent_hash and menu_type in(5,6,7,8,9) and disabled=0",[':parent_hash'=>$this->currentResource->hash])->orderBy(['list_order' => SORT_ASC])->all();
                $this->operTableMenu = Resource::find()->where("parent_hash=:parent_hash and menu_type in(11,12,13,14,15,16,17) and disabled=0",[':parent_hash'=>$this->currentResource->hash])->orderBy(['list_order' => SORT_ASC])->all();
            }
            else
            {
                $this->topLeftTableMenu = Resource::find()->where("parent_hash=:parent_hash and menu_type in(2,3,4,10) and disabled=0 and hash in(select hash from {{%role_resource}} where role_id=".$userInfo['role_id'].")",[':parent_hash'=>$this->currentResource->hash])->orderBy(['list_order' => SORT_ASC])->all();
                $this->topRightTableMenu = Resource::find()->where("parent_hash=:parent_hash and menu_type in(5,6,7,8,9) and disabled=0 and hash in(select hash from {{%role_resource}} where role_id=".$userInfo['role_id'].")",[':parent_hash'=>$this->currentResource->hash])->orderBy(['list_order' => SORT_ASC])->all();
                $this->operTableMenu = Resource::find()->where("parent_hash=:parent_hash and menu_type in(11,12,13,14,15,16,17) and disabled=0 and hash in(select hash from {{%role_resource}} where role_id=".$userInfo['role_id'].")",[':parent_hash'=>$this->currentResource->hash])->orderBy(['list_order' => SORT_ASC])->all();
            }
        }
        //写后台操作日志
        if(!empty($this->admin_id))
        {
            $log = new Adminlog();
            $log->module = $this->moduleName;
            $log->controller = $this->controllerName;
            $log->action = $this->actionName;
            $log->query_string = $_SERVER["QUERY_STRING"];
            $log->admin_id = $this->admin_id;
            $log->ip = MYIP;
            $log->create_time = TIMESTAMP;
            $log->save();
        }

        return [
            [
                'class' => 'app\common\filters\BackEndAuthFilter',
                'except' => ['login','logout','lockscreen','syndata']
            ],
            [
                'class' => 'app\common\filters\BackEndResourceFilter',
                'except' => ['login','logout','lockscreen','testfunction','fieldsetting','syndata']
            ],
        ];
    }

    public function getMyResource()
    {

        $userInfo = $this->getIdentityInfo();
        //获取左侧菜单
        if($userInfo['role_id'])
        {
            if($userInfo['role_id']==1)
            {
                $resultList = Resource::find()->where('disabled = :disabled', [':disabled' => 0])->orderBy(['list_order' => SORT_ASC])->all();
            }
            else
            {
                $resultList = Resource::findBySql('SELECT * FROM {{%resource}} where hash in(select hash from {{%role_resource}} where role_id='.$userInfo['role_id'].' order by role_resource_id asc) order by list_order asc' )->all();

            }

        }

        $resourceList = [];
        if(is_array($resultList))foreach($resultList as $result){

            $resourceList[$result['hash']] = single_object_to_array($result);

        }

        foreach($resourceList as $k=>$resource)
        {
            $sonList = [];
            $menuSonList = [];
            foreach($resourceList as $temp)
            {
                if($temp['parent_hash']==$resource['hash'])
                {
                    $sonList[] = $temp;
                    if($temp['menu_type']==1)
                    {
                        $menuSonList[] = $temp;
                    }
                }
            }
            $resourceList[$k]['sonList'] = $sonList;
            $resourceList[$k]['menuSonList'] = $menuSonList;
        }
        return $resourceList;

    }

    //更新语言表
    public function updateLang($key,$value,$file)
    {
        $lang = Yii::$app->language;
        //更新语言表数据
        $model = Lang::find()->where("lang='".$lang."' and lang_key='".$key."' and lang_file='".$file."'")->one();
        if(!$model)$model = new Lang;
        $model->lang  = $lang;
        $model->lang_key = $key;
        $model->lang_value = $value;
        $model->lang_file = $file;
        $model->save();
    }

    //更新语言包文件
    public function updateMessageFile($file)
    {
        $resourceDir = BASE_PATH.'messages'.DIRECTORY_SEPARATOR.Yii::$app->language.DIRECTORY_SEPARATOR;
        $resourcefile = $resourceDir.$file.'.php';
        if(!dir_writeable($resourceDir)) exit('Please chmod '.$resourceDir.' to 0777 !');
        $resourceList = Lang::find()->where("lang='".Yii::$app->language."' and lang_file='".$file."'")->all();
        $array = array();
        if(is_array($resourceList))foreach($resourceList as $resource) {

            $array[$resource['lang_key']] = trim($resource['lang_value']);
        }
        $resourceStr ="<?php ".PHP_EOL.'return '. array2string($array).';'.PHP_EOL."?>";
        Yii::$app->params['lockEx'] ? file_put_contents($resourcefile, $resourceStr, LOCK_EX) : file_put_contents($resourcefile, $resourceStr);
    }

    //单元格修改
    public function actionSetfield()
    {

        $table = strtolower(safe_replace($_GET['table']));
        $fileldName = safe_replace($_GET['field']);
        $fieldValue = safe_replace($_GET['value']);
        $pk = safe_replace($_GET['pk']);
        $pkField = \app\common\models\EActiveRecord::getPrikey($table);
        if(!empty($pk)&&!empty($fileldName))
        {
            $result  =  Yii::$app->db->createCommand("UPDATE {{%$table}} SET $fileldName='$fieldValue' WHERE $pkField='$pk'")->execute();
            if($result)
            {
                $msgdata = ['error' => 0,'msg' => '操作成功'];
            }
            else
            {

                $msgdata = ['error' => 1,'msg' => '操作失败'];
            }
        }
        else
        {

            $msgdata = ['error' => 1,'msg' => '操作失败'];
        }
        echo_json($msgdata);
    }



}
