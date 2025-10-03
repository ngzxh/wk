<?php

namespace api\controllers;
use app\common\controllers\AController;
use app\modules\shopping\models\ShoppingOrder;
use app\models\Tag;
use app\modules\ucenter\models\UserVipOrder;
use Yii;
class DefaultController  extends AController
{

    public function init()
    {
        parent::init();

    }

    //获取标签(根据标题和摘要)
    public function actionGettag()
    {
        $title = Yii::$app->request->get('title');
        $description = Yii::$app->request->get('description');
        if(!empty($title)||!empty($description))
        {
            $tags = [];
            $tagResultList = Tag::find()->where("disabled=0")->all();
            if(is_array($tagResultList))foreach($tagResultList as $tagResult)
            {
                if(!empty($title)&&strpos($title,$tagResult->tag)!==false) $tags[] = $tagResult->tag;
                if(!empty($description)&&strpos($description,$tagResult->tag)!==false) $tags[] = $tagResult->tag;
            }

            $msgdata = [
                'error' => 0,
                'msg' => '请求成功',
                'data'=>['tags'=>join(",",array_unique($tags))],
                'code'=>'200',
            ];
        }
        else
        {
            $msgdata = [
                'error' => 1,
                'msg' => '请求出错了',
                'data'=>[],
                'code'=>'200',
            ];
        }
        return $msgdata;
    }

    //输出销售数据统计
    public function actionSelldata()
    {
        $timeList = getTimeList(1);
        //今日数据
        $todaySales = ShoppingOrder::find()->where("(create_time>=".$timeList['dayStart']." and create_time<=".$timeList['dayEnd'].") and status>0")->sum('total_price');
        $todayOrderNum = ShoppingOrder::find()->where("(create_time>=".$timeList['dayStart']." and create_time<=".$timeList['dayEnd'].") and status>0")->count();
        $todayVipOrderNum = UserVipOrder::find()->where("(create_time>=".$timeList['dayStart']." and create_time<=".$timeList['dayEnd'].") and status>0")->count();
        //昨日数据
        $predaySales = ShoppingOrder::find()->where("(create_time>=".$timeList['predayStart']." and create_time<=".$timeList['predayEnd'].") and status>0")->sum('total_price');
        $predayOrderNum = ShoppingOrder::find()->where("(create_time>=".$timeList['predayStart']." and create_time<=".$timeList['predayEnd'].") and status>0")->count();
        $predayVipOrderNum = UserVipOrder::find()->where("(create_time>=".$timeList['predayStart']." and create_time<=".$timeList['predayEnd'].") and status>0")->count();
        //本月数据
        $monthSales = ShoppingOrder::find()->where("(create_time>=".$timeList['monthStart']." and create_time<=".$timeList['monthEnd'].") and status>0")->sum('total_price');
        $monthOrderNum = ShoppingOrder::find()->where("(create_time>=".$timeList['monthStart']." and create_time<=".$timeList['monthEnd'].") and status>0")->count();
        $monthVipOrderNum = UserVipOrder::find()->where("(create_time>=".$timeList['monthStart']." and create_time<=".$timeList['monthEnd'].") and status>0")->count();
        //上月数据
        $premonthSales = ShoppingOrder::find()->where("(create_time>=".$timeList['premonthStart']." and create_time<=".$timeList['premonthEnd'].") and status>0")->sum('total_price');
        $premonthOrderNum = ShoppingOrder::find()->where("(create_time>=".$timeList['premonthStart']." and create_time<=".$timeList['premonthEnd'].") and status>0")->count();
        $premonthVipOrderNum = UserVipOrder::find()->where("(create_time>=".$timeList['premonthStart']." and create_time<=".$timeList['premonthEnd'].") and status>0")->count();
        //本年数据
        $yearSales = ShoppingOrder::find()->where("(create_time>=".$timeList['yearStart']." and create_time<=".$timeList['yearEnd'].") and status>0")->sum('total_price');
        $yearOrderNum = ShoppingOrder::find()->where("(create_time>=".$timeList['yearStart']." and create_time<=".$timeList['yearEnd'].") and status>0")->count();
        $yearVipOrderNum = UserVipOrder::find()->where("(create_time>=".$timeList['yearStart']." and create_time<=".$timeList['yearEnd'].") and status>0")->count();
        //上年数据
        $preyearSales = ShoppingOrder::find()->where("(create_time>=".$timeList['preyearStart']." and create_time<=".$timeList['preyearEnd'].") and status>0")->sum('total_price');
        $preyearOrderNum = ShoppingOrder::find()->where("(create_time>=".$timeList['preyearStart']." and create_time<=".$timeList['preyearEnd'].") and status>0")->count();
        $preyearVipOrderNum = UserVipOrder::find()->where("(create_time>=".$timeList['preyearStart']." and create_time<=".$timeList['preyearEnd'].") and status>0")->count();
        $msgdata = [
            'error' => 0,
            'msg' => '请求成功',
            'data'=>['todaySales'=>$todaySales,'todayOrderNum'=>intval($todayOrderNum),'todayVipOrderNum'=>intval($todayVipOrderNum),'predaySales'=>$predaySales,'predayOrderNum'=>intval($predayOrderNum),'predayVipOrderNum'=>intval($predayVipOrderNum),'monthSales'=>$monthSales,'monthOrderNum'=>intval($monthOrderNum),'monthVipOrderNum'=>intval($monthVipOrderNum),'premonthSales'=>$premonthSales,'premonthOrderNum'=>intval($premonthOrderNum),'premonthVipOrderNum'=>intval($premonthVipOrderNum),'yearSales'=>$yearSales,'yearOrderNum'=>intval($yearOrderNum),'yearVipOrderNum'=>intval($yearVipOrderNum),'preyearSales'=>$preyearSales,'preyearOrderNum'=>intval($preyearOrderNum),'preyearVipOrderNum'=>intval($preyearVipOrderNum)],
            'code'=>'200',
        ];
        return $msgdata;
    }



}