<?php
namespace app\modules\ucenter\controllers\h5;
use app\common\controllers\UController;
use app\common\components\SiteUrl;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserCoinLog;
use app\modules\ucenter\models\UserMoneyLog;
use app\modules\shopping\models\ShoppingCommissionLog;
use yii\data\Pagination;
use Yii;

class CommissionController extends UController
{
    public $layout = 'main';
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

        $table_name = User::shortTableName();
        $data_id = $this->userInfo['user_id'];
        $shareLog = createShareNo($table_name,$data_id,$data_id);
        $shareUrl = SiteUrl::home($shareLog->share_no);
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
        $coinIncomeInfo = explode(".",$coinIncome);
        $moneyIncomeInfo = explode(".",$moneyIncome);

        return $this->render('index',array('title'=>'分销中心 - '.$this->brand,'shareUrl'=>$shareUrl,'todayCoinIncome'=>$todayCoinIncome,'allCoinIncome'=>$allCoinIncome,'coinIncome'=>$coinIncome,'todayMoneyIncome'=>$todayMoneyIncome,'allMoneyIncome'=>$allMoneyIncome,'moneyIncome'=>$moneyIncome,'todayRegister'=>$todayRegister,'allRegister'=>$allRegister,'coinIncomeInfo'=>$coinIncomeInfo,'moneyIncomeInfo'=>$moneyIncomeInfo,'commissionConfig'=>$commissionConfig));


    }
    //分销规则
    public function actionRule()
    {
        $table_name = User::shortTableName();
        $data_id = $this->userInfo['user_id'];
        $shareLog = createShareNo($table_name,$data_id,$data_id);
        $shareUrl = SiteUrl::home($shareLog->share_no);
        //分销配置
        $commissionconfigResult = Yii::$app->db->createCommand("select * from {{%config}} where name='commission'")->queryOne();
        $commissionConfig = string2array($commissionconfigResult['value']);
        $tempUser = User::findOne($this->userInfo['user_id']);
        if($tempUser&&$tempUser->vipInfo())
        {
            $vipSettings = $tempUser->vipSettings();
            $commissionConfig = array_merge($commissionConfig,$vipSettings);
        }
        $inviteNum = User::find()->where("referer_id = ".$this->userInfo['user_id'])->count();
        return $this->render('rule',array('title'=>'分销规则 - '.$this->brand,'commissionConfig'=>$commissionConfig,'shareUrl'=>$shareUrl,'inviteNum'=>$inviteNum));
    }
    //我的团队
    public function actionTeam()
    {
        $level = Yii::$app->request->get('level',1);
        //1级团队
        $level1UserList = User::find()->where("referer_id = ".$this->userInfo['user_id'])->all();
        if(is_array($level1UserList))foreach($level1UserList as $level1User)
        {
            $level1UserIds[] = $level1User->user_id;
        }
        $query = User::find();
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
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $resultList =  $query->orderBy(['register_time' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();

        foreach($resultList as $result)
        {
            $avatar = Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($result->user_id,$result->avatar),200,200);
            $dataList[] =array(
                'user_id'=>$result->user_id,
                'avatar'=>$avatar,
                'nick_name'=>Yii::$app->controller->getOwnername($result->user_id,$result->nick_name),
                'register_time'=>get_date($result->register_time,'Y-m-d H:i'),
            );
        }


        $count1 = User::find()->where("referer_id = ".$this->userInfo['user_id'])->count();
        if(!empty($level1UserIds))$count2 = User::find()->where("referer_id in(".join(",",$level1UserIds).")")->count();
        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_team',array('title'=>'我的团队 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
        else
        {
            return $this->render('team',array('title'=>'我的团队 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize,'count1'=>$count1,'count2'=>$count2 ,'level'=>$level));
        }

    }

    //分销订单
    public function  actionOrders()
    {

        $query = ShoppingCommissionLog::find();
        $initParams = ['referer_id'=>$this->userInfo['user_id']];
        $otherParams = [];
        $params = Yii::$app->request->get('ShoppingCommissionLog',[]);
        $query = mergeParams($query,$params,$initParams,$otherParams);
        $countQuery = clone $query;
        //分页
        $currentPage = Yii::$app->request->get('page',1);
        $pageSize = 10;//每页显示数量
        $pages = new Pagination(['totalCount' => $countQuery->count(),'pageSize'=> $pageSize]);
        //获取当前页内容
        $resultList =  $query->orderBy(['create_time' => SORT_DESC])
            ->offset($pages->offset)
            ->limit($pages->limit)
            ->all();

        foreach($resultList as $result)
        {
            $avatar = Yii::$app->controller->makeAvatar(Yii::$app->controller->getOwneravatar($result->user->user_id,$result->user->avatar),200,200);
            $dataList[] = array(
                'avatar' => $avatar,
                'nick_name' => Yii::$app->controller->getOwnername($result->user->user_id,$result->user->nick_name),
                'referer_level' => $result->referer_level,
                'total_price'=>$result->orderprice,
                'commission' => $result->commission.($result->type==2?Yii::$app->controller->module->coinconfig['coin_name']:'元'),
                'bak' => $result->bak,
                'title' => $result->title,
                'create_time'=>get_date($result->create_time,'Y-m-d H:i'),
            );
        }
        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('ajax_orders',array('title'=>'分销订单 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }
        else
        {
            return $this->render('orders',array('title'=>'分销订单 - '.Yii::$app->controller->module->baseconfig['brand'],'dataList'=>$dataList,'count'=>$pages->totalCount,'pageCount'=>$pages->getPageCount(),'currentPage'=>$currentPage,'pageSize'=>$pages->pageSize));
        }

    }


}
