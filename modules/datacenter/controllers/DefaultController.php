<?php
namespace app\modules\datacenter\controllers;
use app\common\controllers\BController;
use app\modules\doc\models\Doc;
use app\modules\doc\models\DocPaylog;
use app\modules\doc\models\DocReal;
use app\modules\shopping\models\ShoppingOrder;
use app\modules\ucenter\models\User;
use app\modules\ucenter\models\UserDetail;
use app\modules\ucenter\models\UserNum;
use app\modules\ucenter\models\UserLoginLog;
use app\modules\ucenter\models\UserVipOrder;
use app\models\VisitStatisticsByDay;
use Yii;

class DefaultController extends BController
{
    public $layout = 'main';

    public function actionUser()
    {
        $monthList = getLastAllMonthByNumber(6,get_date(TIMESTAMP,'Y-m'));
        //获取当月详细用户注册登录数据
        $currentMonth = get_date(TIMESTAMP,'m');
        $firstDate = get_date(TIMESTAMP,'Y-m-01');
        $days = get_days($firstDate,2);
        if(is_array($days))foreach($days as $day)
        {
            $unitdayStart =  str_to_time($day.' 00:00:00');
            $unitdayEnd =  str_to_time($day.' 23:59:59');
            $dayRegisterNum = User::find()->where("(register_time>=".$unitdayStart." and register_time<=".$unitdayEnd.")")->count();
            $dayLoginNum = UserLoginLog::find()->where("(login_time>=".$unitdayStart." and login_time<=".$unitdayEnd.")")->distinct('user_id')->count();
            $currentMonthUserData[] = array('date'=>$day,'registernum'=>$dayRegisterNum,'loginnum'=>$dayLoginNum);
        }

        //获取上月详细用户注册登录数据
        $lastMonth = get_date(str_to_time('-1 month'),'m');
        $firstDate = get_date(str_to_time('-1 month'),'Y-m-01');
        $days = get_days($firstDate,2);
        if(is_array($days))foreach($days as $day)
        {
            $unitdayStart =  str_to_time($day.' 00:00:00');
            $unitdayEnd =  str_to_time($day.' 23:59:59');
            $dayRegisterNum = User::find()->where("(register_time>=".$unitdayStart." and register_time<=".$unitdayEnd.")")->count();
            $dayLoginNum = UserLoginLog::find()->where("(login_time>=".$unitdayStart." and login_time<=".$unitdayEnd.")")->distinct('user_id')->count();
            $lastMonthUserData[] = array('date'=>$day,'registernum'=>$dayRegisterNum,'loginnum'=>$dayLoginNum);
        }

        //分时注册和登录数据
        $today = get_date(TIMESTAMP,'Y-m-d');
        for($i=0;$i<24;$i++)
        {
            if($i<10) $hour = '0'.$i;
            else $hour = $i;
            $hourStart  = str_to_time($today.' '.$hour.':00:00');
            $hourEnd  = str_to_time($today.' '.$hour.':59:59');
            $registerNum = User::find()->where("(register_time>=".$hourStart." and register_time<=".$hourEnd.")")->count();
            $loginNum = UserLoginLog::find()->where("(login_time>=".$hourStart." and login_time<=".$hourEnd.")")->distinct('user_id')->count();
            $label = $hour;
            $hourUserData[] = array('label'=>$label,'registernum'=>$registerNum,'loginnum'=>$loginNum);

        }

        //按月统计上传下载数量
        $firstDate = get_date(TIMESTAMP,'Y-m-01');
        $days = get_days($firstDate,2);
        if(is_array($days))foreach($days as $day)
        {
            $unitdayStart =  str_to_time($day.' 00:00:00');
            $unitdayEnd =  str_to_time($day.' 23:59:59');
            $downNum = DocPaylog::find()->where("(create_time>=".$unitdayStart." and create_time<=".$unitdayEnd.")")->count();
            $uploadNum = UserNum::find()->where("date ='".$day."'")->sum('doc_uploadnum');
            $updownData[] = array('date'=>$day,'uploadNum'=>$uploadNum,'downNum'=>$downNum);
        }


        //按月统计访问
        $firstDate = get_date(TIMESTAMP,'Y-m-01');
        $days = get_days($firstDate,2);
        if(is_array($days))foreach($days as $day)
        {
            $unitdayStart =  str_to_time($day.' 00:00:00');
            $unitdayEnd =  str_to_time($day.' 23:59:59');
            $uv = VisitStatisticsByDay::find()->where("(date>=".$unitdayStart." and date<=".$unitdayEnd.")")->sum('uv');
            $pv = VisitStatisticsByDay::find()->where("(date>=".$unitdayStart." and date<=".$unitdayEnd.")")->sum('pv');
            $visitData[] = array('date'=>$day,'pv'=>$pv,'uv'=>$uv);
        }




        //用户来源统计
        $request_froms = getSysconfigValue('request_from');
        if(is_array($request_froms))foreach($request_froms as $k=>$v)
        {
            $count = User::find()->where("request_from=".$k)->count();
            $requestfromData[] = array('label'=>$v,'count'=>$count);
        }



        return $this->render('user',array('currentMonth'=>$currentMonth,'lastMonth'=>$lastMonth,'currentMonthUserData'=>$currentMonthUserData,'lastMonthUserData'=>$lastMonthUserData,'hourUserData'=>$hourUserData,'updownData'=>$updownData,'visitData'=>$visitData,'requestfromData'=>$requestfromData));
    }

    public function actionSales()
    {
        $timeList = getTimeList(1);
        //本月销售额
        //$monthList = getLastAllMonthByNumber(6,get_date(TIMESTAMP,'Y-m'));
        //获取当月详细销售数据
        $currentMonth = get_date(TIMESTAMP,'m');
        $firstDate = get_date(TIMESTAMP,'Y-m-01');
        $days = get_days($firstDate,2);
        if(is_array($days))foreach($days as $day)
        {
            $unitdayStart =  str_to_time($day.' 00:00:00');
            $unitdayEnd =  str_to_time($day.' 23:59:59');
            $sales = ShoppingOrder::find()->where("(create_time>=".$unitdayStart." and create_time<=".$unitdayEnd.") and status>0")->sum('total_price');
            $monthSales[] = array('date'=>$day,'sales'=>$sales);
        }

        //获取上月详细销售数据
        $lastMonth = get_date(str_to_time('-1 month'),'m');
        $firstDate = get_date(str_to_time('-1 month'),'Y-m-01');
        $days = get_days($firstDate,2);
        if(is_array($days))foreach($days as $day)
        {
            $unitdayStart =  str_to_time($day.' 00:00:00');
            $unitdayEnd =  str_to_time($day.' 23:59:59');
            $sales = ShoppingOrder::find()->where("(create_time>=".$unitdayStart." and create_time<=".$unitdayEnd.") and status>0")->sum('total_price');
            $lastMonthSales[] = array('date'=>$day,'sales'=>$sales);
        }

        //当月销售饼图
        $monthCoinSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['monthStart']." and create_time<=".$timeList['monthEnd'].") and status>0  and pay_credit like 'coinrecharge%'")->sum('total_price');
        $monthVipSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['monthStart']." and create_time<=".$timeList['monthEnd'].") and status>0  and pay_credit like 'buyvip%'")->sum('total_price');
        $monthDocSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['monthStart']." and create_time<=".$timeList['monthEnd'].") and status>0  and pay_credit like 'buydoc%'")->sum('total_price');
        $monthCouponSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['monthStart']." and create_time<=".$timeList['monthEnd'].") and status>0  and pay_credit like 'uservipcoupon%'")->sum('total_price');

        $monthPie = [$monthVipSales,$monthCoinSales,$monthDocSales,$monthCouponSales];

        //上月销售饼图
        $premonthCoinSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['premonthStart']." and create_time<=".$timeList['premonthEnd'].") and status>0  and pay_credit like 'coinrecharge%'")->sum('total_price');
        $premonthVipSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['premonthStart']." and create_time<=".$timeList['premonthEnd'].") and status>0  and pay_credit like 'buyvip%'")->sum('total_price');
        $premonthDocSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['premonthStart']." and create_time<=".$timeList['premonthEnd'].") and status>0  and pay_credit like 'buydoc%'")->sum('total_price');
        $premonthCouponSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['premonthStart']." and create_time<=".$timeList['premonthEnd'].") and status>0  and pay_credit like 'uservipcoupon%'")->sum('total_price');
        $premonthPie = [$premonthVipSales,$premonthCoinSales,$premonthDocSales,$premonthCouponSales];
        //本年按月统计销售额
        $monthList = getLastAllMonthByNumber(12,get_date(TIMESTAMP,'Y-m'));
        if(is_array($monthList))foreach($monthList as $month)
        {
            $monthStart =  str_to_time($month.'-01 00:00:00');
            $monthEnd =  str_to_time($month.'-31 23:59:59');
            $sales = ShoppingOrder::find()->where("(create_time>=".$monthStart." and create_time<=".$monthEnd.") and status>0")->sum('total_price');
            $yearSales[] = array('month'=>$month,'sales'=>$sales);
        }

        //当年销售饼图
        $yearCoinSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['yearStart']." and create_time<=".$timeList['yearEnd'].") and status>0  and pay_credit like 'coinrecharge%'")->sum('total_price');
        $yearVipSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['yearStart']." and create_time<=".$timeList['yearEnd'].") and status>0  and pay_credit like 'buyvip%'")->sum('total_price');
        $yearDocSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['yearStart']." and create_time<=".$timeList['yearEnd'].") and status>0  and pay_credit like 'buydoc%'")->sum('total_price');
        $yearCouponSales =  ShoppingOrder::find()->where("(create_time>=".$timeList['yearStart']." and create_time<=".$timeList['yearEnd'].") and status>0  and pay_credit like 'uservipcoupon%'")->sum('total_price');
        $yearPie = [$yearVipSales,$yearCoinSales,$yearDocSales,$yearCouponSales];


        return $this->render('sales',array('monthSales'=>$monthSales,'currentMonth'=>$currentMonth,'lastMonthSales'=>$lastMonthSales,'lastMonth'=>$lastMonth,'monthPie'=>$monthPie,'premonthPie'=>$premonthPie,'yearSales'=>$yearSales,'yearPie'=>$yearPie));
    }
}

