<?php
namespace app\modules\datacenter\controllers;
use app\common\controllers\BController;
use app\modules\doc\models\DocReal;
use app\modules\doc\models\DocRealData;
use app\modules\shopping\models\ShoppingOrder;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserPrintOrder;
use Yii;


class ShoppingController extends BController
{
    public $layout = 'main';

    public function actionOrderlist()
    {
        if (Yii::$app->request->isAjax) {
            $query = ShoppingOrder::find();
            $data = [];
            $initParams = ['parent_order_id'=>0];
            $otherParams = [
                ['>', 'status', 0],
            ];
            if(Yii::$app->request->get('start_date')&&Yii::$app->request->get('end_date'))
            {
                $otherParams[] = ['between', 'pay_time',str_to_time(Yii::$app->request->get('start_date').' 00:00:00'),str_to_time(Yii::$app->request->get('end_date').' 23:59:59') ];
            }
            $params = Yii::$app->request->get('ShoppingOrder',[]);
            //加入用户筛选条件
            $params1 = Yii::$app->request->get('User',[]);
            if($params1['nick_name'])
            {
                $user = User::find()->where("nick_name='".$params1['nick_name']."'")->one();
                if(!empty($user))
                {
                    $params['user_id'] = $user->user_id;
                }
            }


            $query = mergeParams($query,$params,$initParams,$otherParams);
            $countQuery = clone $query;
            //分页
            if(isset($_GET['limit'])){ $query->limit(intval($_GET['limit']));}
            if(isset($_GET['offset'])){ $query->offset(intval($_GET['offset']));}
            //排序
            if(isset($_GET['sort'])&&isset($_GET['sortOrder']))
            {
                $sortWay = $_GET['sortOrder']=='asc'?SORT_ASC:SORT_DESC;
                $resultList = $query->orderBy([$_GET['sort']=>$sortWay])->all();
            }
            else
            {
                $resultList = $query->orderBy(['create_time'=>SORT_DESC])->all();
            }

            foreach($resultList as $result)
            {
                $data[] = array(
                    'order_id'=>$result->order_id,
                    'order_sn'=>$result->order_sn,
                    'total_price'=>$result->total_price,
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i'),
                    'pay_time'=>get_date($result->pay_time,'Y-m-d H:i'),
                    'pay_method'=>getSysconfigValue('pay_method',$result->pay_method),
                    'status'=>getSysconfigValue('order_status',$result->status),
                    'remark'=>$result->remark,
                    'type_name'=>$result->typename,
                    'is_virtual'=>$result->is_virtual,
                    'user_name'=>$result->user?$result->user->nick_name.'('.$result->user->user_name.')':'',
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'order_id','title'=>ShoppingOrder::getAttributeName('order_id'),'align'=>'center','sortable'=>true,'class'=>'col-md-1'),
            array('field'=>'order_sn','title'=>ShoppingOrder::getAttributeName('order_sn'),'align'=>'center','class'=>'col-md-2'),
            array('field'=>'total_price','title'=>ShoppingOrder::getAttributeName('total_price'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'pay_method','title'=>ShoppingOrder::getAttributeName('pay_method'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'pay_time','title'=>ShoppingOrder::getAttributeName('pay_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
            array('field'=>'status','title'=>ShoppingOrder::getAttributeName('status'),'align'=>'center','sortable'=>true,'class'=>'col-md-1'),
            array('field'=>'type_name','title'=>ShoppingOrder::getAttributeName('remark'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'user_name','title'=>ShoppingOrder::getAttributeName('user_id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'operate','title'=>ShoppingOrder::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );
        $this->tableConfig = array('table'=>ShoppingOrder::shortTableName(),'url'=>$this->createRealUrl(['datacenter/shopping/orderlist']),'setFieldUrl'=>$this->createRealUrl(['datacenter/shopping/setfield']),'idField'=>ShoppingOrder::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true);
        return $this->render('orderlist',array('model'=>new ShoppingOrder(),'model1'=>new User()));
    }

    //查看详情
    public function actionOrderdetail()
    {
        $order_id = $this->getKeyId('order_id');
        $order = ShoppingOrder::findOne($order_id);
        check_record_exists($order);
        $printOrder = UserPrintOrder::findOne($order_id);
        if($printOrder)
        {
            $doc = DocReal::findOne($printOrder->print_doc_id);
            $docData = DocRealData::findOne($printOrder->print_doc_id);
        }
        return $this->renderAjax('orderdetail',array('order'=>$order,'doc'=>$doc,'docData'=>$docData,'printOrder'=>$printOrder));
    }

    //发货
    public function actionSend()
    {
        $order_id = $this->getKeyId('order_id');
        $model = ShoppingOrder::findOne($order_id);
        check_record_exists($model);
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $post = Yii::$app->request->post();
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                $model->status = 2;
                $model->send_time = TIMESTAMP;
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
        return $this->renderAjax('send',array('model'=>$model));

    }

}

