<?php
namespace app\modules\admin\controllers;
use app\common\controllers\BController;
use app\models\Module;
use Yii;

class ModuleController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $query = Module::find();
        $moduleList = [];
        $params = [];
        $query = mergeParams($query,$params);
        $resultList = $query->orderBy(['id'=>SORT_ASC])->all();
        foreach($resultList as $result)
        {
            $moduleList[] = array('id'=>$result->id,'module'=>$result->module,'name'=>$result->name,'is_core'=>$result->is_core,'is_core_txt'=>$result->boolOptions($result->is_core),'version'=>$result->version,'lastversion'=>$result->version,'list_order'=>$result->list_order,'install_time'=>get_date($result->install_time,'Y-m-d H:i'),'update_time'=>get_date($result->update_time,'Y-m-d H:i'));
        }
        return $this->render('list',array('model'=>new Module(),'moduleList'=>$moduleList));
    }


}

