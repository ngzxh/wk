<?php
namespace app\modules\ucenter\controllers\pc;
use app\common\controllers\UController;
use app\common\components\SiteUrl;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserCoinLog;
use app\modules\ucenter\models\UserMoneyLog;
use app\modules\shopping\models\ShoppingCommissionLog;
use app\modules\ucenter\models\UserVipOrder;
use yii\db\Query;

use Yii;

class CommissionController extends UController
{
    public $brand;

    public function behaviors()
    {
        $this->brand = Yii::$app->controller->module->baseconfig['brand'];
        return parent::behaviors();

    }

    public function init()
    {
        parent::init();

    }

    public function actionIndex()
    {

        $this->breadcrumbs[] =  ['label' => '我的推广','url' =>SiteUrl::mycommission()];
        $table_name = User::shortTableName();
        $data_id = $this->userInfo['user_id'];
        $shareLog = createShareNo($table_name,$data_id,$data_id);
        $shareUrl = SiteUrl::home($shareLog->share_no);
        if (Yii::$app->request->isAjax) {
            $query = User::find();
            $data = [];
            $initParams = ['referer_id'=>$this->userInfo['user_id']];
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
                $resultList = $query->orderBy(['register_time'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $avatar = Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($result->user_id,$result->avatar),200,200);
                $data[] = array(
                    'user_id'=>$result->user_id,
                    'nick_name'=>$result->nick_name,
                    'avatar'=>$result->avatar,
                    'register_time'=>get_date($result->register_time,'Y-m-d H:i'),
                    'title'=>'<div class="avatar-xs" style="margin:0 auto;"><img src="'.$avatar.'" class="avatar-title rounded-circle" style="background:#fff;"></div>'.Yii::$app->controller->getOwnername($result->user_id,$result->nick_name),
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'','title'=>'ID','formatter'=>'numberFormatter','align'=>'center','sortable'=>false,'class'=>'col-md-2'),
            array('field'=>'title','title'=>'用户','align'=>'center','class'=>'col-md-8'),
            array('field'=>'register_time','title'=>User::getAttributeName('register_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );
        //数据统计
        $timeList = getTimeList();
        $todayStart = str_to_time($timeList['dayStart']);
        $todayEnd = str_to_time($timeList['dayEnd']);
        $todayCoinIncome = UserCoinLog::find()->where("user_id=".$this->userInfo['user_id']." and field='coin_income' and (create_time>=$todayStart and create_time<=$todayEnd) and change_type=1")->sum('change_num');
        $allCoinIncome = $this->userInfo['amount_coin_income'];
        $coinIncome = $this->userInfo['coin_income'];
        $todayMoneyIncome = UserMoneyLog::find()->where("user_id=".$this->userInfo['user_id']." and (create_time>=$todayStart and create_time<=$todayEnd) and change_type=1")->sum('change_num');
        $allMoneyIncome = $this->userInfo['amount_money_income'];
        $moneyIncome = $this->userInfo['money'];
        $todayRegister = User::find()->where("referer_id=".$this->userInfo['user_id']." and (register_time>=$todayStart and register_time<=$todayEnd)")->count();
        $allRegister = User::find()->where("referer_id=".$this->userInfo['user_id']."")->count();
        //分销配置
        $commissionconfigResult = Yii::$app->db->createCommand("select * from {{%config}} where name='commission'")->queryOne();
        $commissionConfig = string2array($commissionconfigResult['value']);
        $tempUser = User::findOne($this->userInfo['user_id']);
        if($tempUser&&$tempUser->vipInfo())
        {
            $vipSettings = $tempUser->vipSettings();
            $commissionConfig = array_merge($commissionConfig,$vipSettings);
        }

        $this->tableConfig = array('table'=>User::shortTableName(),'url'=>$this->createRealUrl(['ucenter/commission/index']),'setFieldUrl'=>$this->createRealUrl(['ucenter/commission/setfield']),'idField'=>User::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>10,'refresh'=>true);
        return $this->render('index',array('title'=>'分销中心 - '.$this->brand,'shareUrl'=>$shareUrl,'todayCoinIncome'=>$todayCoinIncome,'allCoinIncome'=>$allCoinIncome,'coinIncome'=>$coinIncome,'todayMoneyIncome'=>$todayMoneyIncome,'allMoneyIncome'=>$allMoneyIncome,'moneyIncome'=>$moneyIncome,'todayRegister'=>$todayRegister,'allRegister'=>$allRegister,'commissionConfig'=>$commissionConfig));


    }

    //我的团队
    public function actionTeam()
    {
        $this->breadcrumbs[] =  ['label' => '我的团队','url' =>SiteUrl::commissionteam()];
        $level = Yii::$app->request->get('level',1);
        //1级团队
        $level1UserList = User::find()->where("referer_id = ".$this->userInfo['user_id'])->all();
        if(is_array($level1UserList))foreach($level1UserList as $level1User)
        {
            $level1UserIds[] = $level1User->user_id;
        }

        if (Yii::$app->request->isAjax) {
            $query = User::find();
            $data = [];
            if($level==1){
                $initParams = ['referer_id'=>$this->userInfo['user_id']];
                $otherParams = [];
            }
            else if($level==2)
            {
                $initParams = [];
                if($level1UserIds)
                {
                    $otherParams[] =  ['in', 'referer_id', $level1UserIds];
                }
                else
                {
                    $otherParams[] =  ['in', 'user_id', ['a']];//加这个条件为了获不到值
                }
            }
            $params = Yii::$app->request->get('User',[]);
            $query = mergeParams($query,$params,$initParams,$otherParams);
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
                $resultList = $query->orderBy(['register_time'=>SORT_DESC])->all();
            }
            foreach($resultList as $result)
            {
                $avatar = Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($result->user_id,$result->avatar),200,200);
                $data[] = array(
                    'user_id'=>$result->user_id,
                    'avatar'=>'<div class="avatar-xs" style="margin:0 auto;"><img src="'.$avatar.'" class="avatar-title rounded-circle" style="background:#fff;"></div>',
                    'nick_name'=>Yii::$app->controller->getOwnername($result->user_id,$result->nick_name),
                    'register_time'=>get_date($result->register_time,'Y-m-d H:i'),
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'','title'=>'ID','formatter'=>'numberFormatter','align'=>'center','sortable'=>false,'class'=>'col-md-2'),
            array('field'=>'avatar','title'=>'头像','align'=>'center','class'=>'col-md-2'),
            array('field'=>'nick_name','title'=>'昵称','align'=>'center','class'=>'col-md-6'),
            array('field'=>'register_time','title'=>User::getAttributeName('register_time'),'align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );

        $this->tableConfig = array('table'=>User::shortTableName(),'url'=>SiteUrl::commissionteam($level),'setFieldUrl'=>$this->createRealUrl(['ucenter/commission/setfield']),'idField'=>User::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>10,'refresh'=>true);

        $count1 = User::find()->where("referer_id = ".$this->userInfo['user_id'])->count();
        if(!empty($level1UserIds))$count2 = User::find()->where("referer_id in(".join(",",$level1UserIds).")")->count();
        return $this->render('team',array('title'=>'我的团队 - '.$this->brand,'count1'=>$count1,'count2'=>$count2 ,'level'=>$level));
    }

    //分销订单
    public function  actionOrders()
    {
        $this->breadcrumbs[] =  ['label' => '分销订单','url' =>SiteUrl::commissionorders()];
        if (Yii::$app->request->isAjax) {
            $query = ShoppingCommissionLog::find();
            $data = [];
            $initParams = ['referer_id'=>$this->userInfo['user_id']];
            $otherParams = [];
            if(Yii::$app->request->get('start_date')&&Yii::$app->request->get('end_date'))
            {
                $otherParams[] = ['between', 'create_time',str_to_time(Yii::$app->request->get('start_date').' 00:00:00'),str_to_time(Yii::$app->request->get('end_date').' 23:59:59') ];
            }
            $params = Yii::$app->request->get('ShoppingCommissionLog',[]);
            $query = mergeParams($query,$params,$initParams,$otherParams);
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

            if(is_array($resultList))foreach($resultList as $result)
            {
                $avatar = Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($result->user->user_id,$result->user->avatar),200,200);
                $data[] = array(
                    'avatar' => '<div class="avatar-xs" style="margin:0 auto;"><img src="'.$avatar.'" class="avatar-title rounded-circle" style="background:#fff;"></div>',
                    'nick_name' => Yii::$app->controller->getOwnername($result->user->user_id,$result->user->nick_name),
                    'referer_level' => $result->referer_level,
                    'commission' => $result->commission.($result->type==2?Yii::$app->controller->module->coinconfig['coin_name']:'元'),
                    'bak' => $result->bak,
                    'title' => $result->title,
                    'total_price'=>$result->orderprice,
                    'user'=>'<div class="avatar-xs" style="margin:0 auto;"><img src="'.$avatar.'" class="avatar-title rounded-circle" style="background:#fff;"></div>'.Yii::$app->controller->getOwnername($result->user->user_id,$result->user->nick_name),
                    'create_time'=>get_date($result->create_time,'Y-m-d H:i'),
                );
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }
        $this->tableTitle = array(
            array('field'=>'','title'=>'ID','formatter'=>'numberFormatter','align'=>'center','sortable'=>false,'class'=>'col-md-1'),
            array('field'=>'user','title'=>'购买用户','align'=>'center','class'=>'col-md-2'),
            array('field'=>'title','title'=>'详情','align'=>'center','class'=>'col-md-2'),
            array('field'=>'referer_level','title'=>'团队层级','align'=>'center','class'=>'col-md-1'),
            array('field'=>'total_price','title'=>'订单金额','align'=>'center','class'=>'col-md-1'),
            array('field'=>'commission','title'=>'佣金','align'=>'center','class'=>'col-md-1'),
            array('field'=>'create_time','title'=>'时间','align'=>'center','sortable'=>true,'class'=>'col-md-2'),
        );

        $this->tableConfig = array('table'=>ShoppingCommissionLog::shortTableName(),'url'=>SiteUrl::commissionorders(),'setFieldUrl'=>$this->createRealUrl(['ucenter/commission/setfield']),'idField'=>ShoppingCommissionLog::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>true,'pagesize'=>10,'refresh'=>true);

        return $this->render('orders',array('title'=>'分销订单 - '.$this->brand));


    }


}
