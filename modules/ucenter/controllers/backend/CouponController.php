<?php
namespace app\modules\ucenter\controllers\backend;
use app\common\controllers\BController;
use app\modules\ucenter\models\UserVipCoupon;
use app\modules\ucenter\models\UserVipType;
use Yii;

class CouponController extends BController
{
    public $layout = 'main';
    public function actionList()
    {
        $query = UserVipCoupon::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('UserVipCoupon');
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
                $data[] = array('id'=>$result->id,'coupon_no'=>$result->coupon_no,'vip_type'=>UserVipCoupon::viptypeOptions($result->vip_type),'sell_price'=>$result->sell_price,'payed_money'=>$result->payed_money,'user_id'=>$result->user?($result->user->nick_name.'('.$result->user->user_name.')'):'','platform'=>UserVipCoupon::sysconfigOptions('coupon_platform',$result->platform),'used'=>$result->used,'used_txt'=>UserVipCoupon::boolOptions($result->used),'create_time'=>get_date($result->create_time),'use_time'=>get_date($result->use_time));
            }

            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','checkbox'=>false,'formatter'=>'checkboxFormatter','class'=>'col-md-1'),
            array('field'=>'coupon_no','title'=>UserVipCoupon::getAttributeName('coupon_no'),'sortable'=>true,'align'=>'center','class'=>'col-md-2'),
            array('field'=>'vip_type','title'=>UserVipCoupon::getAttributeName('vip_type'),'sortable'=>true,'align'=>'center','class'=>'col-md-1'),
            array('field'=>'sell_price','title'=>UserVipCoupon::getAttributeName('sell_price'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'payed_money','title'=>UserVipCoupon::getAttributeName('payed_money'),'align'=>'center','formatter'=>'editFormatter','class'=>'col-md-1'),
            array('field'=>'user_id','title'=>UserVipCoupon::getAttributeName('user_id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'platform','title'=>UserVipCoupon::getAttributeName('platform'),'align'=>'center','sortable'=>true,'class'=>'col-md-1'),
            array('field'=>'used_txt','title'=>UserVipCoupon::getAttributeName('used'),'align'=>'center','sortable'=>true,'class'=>'col-md-1'),
            array('field'=>'use_time','title'=>UserVipCoupon::getAttributeName('use_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
            array('field'=>'operate','title'=>UserVipCoupon::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );

        $this->tableConfig = array('table'=>UserVipCoupon::shortTableName(),'url'=>$this->createRealUrl(['ucenter/coupon/list']),'setFieldUrl'=>$this->createRealUrl(['ucenter/coupon/setfield']),'idField'=>UserVipCoupon::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);

        return $this->render('list',array('model'=>new UserVipCoupon()));
    }


    //添加
    function actionAdd()
    {
        $model = new UserVipCoupon();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                $num = Yii::$app->request->post('num');
                $userVipType = UserVipType::findOne($model->vip_type);
                if($num>0)
                {
                    for($i=0;$i<$num;$i++)
                    {
                        $coupon_no = getUniCouponNo();
                        $newModel = new UserVipCoupon();
                        $newModel->coupon_no = $coupon_no;
                        $newModel->vip_type = $model->vip_type;
                        $newModel->sell_price = $userVipType->price;
                        $newModel->payed_money = $model->payed_money;
                        $newModel->platform = $model->platform;
                        $newModel->create_time = TIMESTAMP;
                        $newModel->save();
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

    function actionEdit()
    {
        $rold_id = $this->getKeyId();
        $model = UserVipCoupon::findOne($rold_id);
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
        return $this->renderAjax('edit',array('model'=>$model));
    }

    //删除
    public function actionDel()
    {
        $id = $this->getKeyId();
        $model = UserVipCoupon::findOne($id);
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

    //批量删除
    public function actionMultidel()
    {
        $ids = Yii::$app->request->get('ids');
        if(!empty($ids))
        {
            UserVipCoupon::deleteAll("id in(".$ids.")");
            $msgdata = ['error' => 0,'msg' => '操作成功'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '请选择操作记录'];
        }
        echo_json($msgdata);
    }
}

