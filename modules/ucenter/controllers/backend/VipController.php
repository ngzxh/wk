<?php
namespace app\modules\ucenter\controllers\backend;
use app\common\controllers\BController;
use app\modules\ucenter\models\UserVipType;
use app\models\ContentModel;
use Yii;

class VipController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $query = UserVipType::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('UserVipType');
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
                $data[] = array('id'=>$result->id,'title'=>$result->title,'months'=>$result->months,'days'=>$result->days,'old_price'=>$result->old_price,'price'=>$result->price,'status'=>$result->status,'showit'=>$result->showit,'is_recommend'=>$result->is_recommend,'forever'=>$result->forever,'vip_cat'=>UserVipType::sysconfigOptions('vip_cat',$result->vip_cat),'list_order'=>$result->list_order);
            }

            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','title'=>UserVipType::getAttributeName('id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'title','title'=>UserVipType::getAttributeName('title'),'sortable'=>true,'align'=>'center','class'=>'col-md-1'),
            array('field'=>'days','title'=>UserVipType::getAttributeName('days'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'old_price','title'=>UserVipType::getAttributeName('old_price'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'price','title'=>UserVipType::getAttributeName('price'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'status','title'=>UserVipType::getAttributeName('status'),'align'=>'center','formatter'=>'switchFormatter','sortable'=>true,'class'=>'col-md-1'),
            array('field'=>'showit','title'=>UserVipType::getAttributeName('showit'),'align'=>'center','formatter'=>'switchFormatter','sortable'=>true,'class'=>'col-md-1'),
            array('field'=>'is_recommend','title'=>UserVipType::getAttributeName('is_recommend'),'align'=>'center','formatter'=>'switchFormatter','sortable'=>true,'class'=>'col-md-1'),
            array('field'=>'vip_cat','title'=>UserVipType::getAttributeName('vip_cat'),'sortable'=>true,'align'=>'center','class'=>'col-md-1'),
            array('field'=>'list_order','title'=>UserVipType::getAttributeName('list_order'),'align'=>'center','sortable'=>true,'formatter'=>'editFormatter','class'=>'col-md-1'),
            array('field'=>'operate','title'=>UserVipType::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>UserVipType::shortTableName(),'url'=>$this->createRealUrl(['ucenter/vip/list']),'setFieldUrl'=>$this->createRealUrl(['ucenter/vip/setfield']),'idField'=>UserVipType::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>false,'pagesize'=>20,'refresh'=>true);
        return $this->render('list',array('model'=>new UserVipType()));
    }

    //添加
    function actionAdd()
    {
        $model = new UserVipType();
        if($model->load(Yii::$app->request->post())){
            $model->create_time = TIMESTAMP;
            $model->months = intval($model->months);
            $model->old_price = floatval($model->old_price);
            $model->list_order = intval($model->list_order);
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
        $id = $this->getKeyId();
        $model = UserVipType::findOne($id);
        $vipsettings = UserVipType::sysconfigOptions($model->vip_cat);
        check_record_exists($model);
        if($model->load(Yii::$app->request->post())){
            $post = Yii::$app->request->post();
            $model->is_recommend = $post['UserVipType']['is_recommend']?$post['UserVipType']['is_recommend']:0;
            $model->status = $post['UserVipType']['status']?$post['UserVipType']['status']:0;
            $model->forever = $post['UserVipType']['forever']?$post['UserVipType']['forever']:0;
            $model->settings = array2string(Yii::$app->request->post('settings'));
            $model->months = intval($model->months);
            $model->old_price = floatval($model->old_price);
            $model->list_order = intval($model->list_order);
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    if(Yii::$app->request->post('synorder'))
                    {
                        \app\modules\ucenter\models\UserVipOrder::updateAll(['settings' => $model->settings],['vip_type'=>$id]);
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
        $settings = string2array($model->settings);
        return $this->renderAjax('edit',array('model'=>$model,'vipsettings'=>$vipsettings,'settings'=>$settings));
    }

    //删除
    public function actionDel()
    {
        $id = $this->getKeyId();
        $model = UserVipType::findOne($id);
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

