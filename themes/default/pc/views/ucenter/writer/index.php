<?php
use app\common\components\SiteUrl;
use app\modules\doc\models\DocReal;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row fenxiao">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">创作首页</h4>
                    <div class="layui-tab-content myfen_con guanli">
                        <img class="febgt1" src="<?php echo $assetsUrl;?>/images/mybg.png">
                        <div class="guanli_top flexbetwen jend">
                            <h2>开放主页</h2>
                            <div class="pkldec">
                                <span>让更多人看到我的<?php echo Yii::$app->controller->module->docconfig['docname']; ?>与商品</span>
                                <span>链接：<?php echo $upage;?></span>
                            </div>
                            <a href="javascript:;" class="pklbtn" id="switchhome"><?php echo $userInfo['open_home']?'关闭':'开启'; ?></a>
                        </div>
                    </div>
                    <div class="layui-tab-content" style="padding:0">
                        <div class="layui-tab-item" style="display: block">
                            <div class="assets-box">
                                <div class="assets-item itme1">
                                    <div class="ttp">今日<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>收益</div>
                                    <div class="assets-item-middle">
                                        <span class="assets-coin-num"><?php echo number_format($todayCoinIncome,2);?></span>
                                    </div>
                                    <span class="assets-tipbox tt1">
                                        <span class="iconfont icon-wenxintishi tishi1" id="cointranstip_trigger"></span>
                                        <span class="assets-tipbox-detail tt2" id="cointranstip" style="display: none;">
                                             <span>兑换比例：1<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>=<?php echo $userInfo['group_rights']['income_rate'];?>元</span>
                                        </span>
                                     </span>
                                    <div class="ttpdsc">累计收益：<?php echo number_format($userInfo['amount_coin_income'],2);?><span>余额：<?php echo number_format($userInfo['coin_income'],2);?></span></div>
                                    <div class="assets-btn-box">
                                        <a href="<?php echo SiteUrl::coinlog(2);?>" title="明细" class="assets-btn1">明细</a>
                                        <a href="javascript:;" class="assets-btn"   title="兑换" id="trans_btn">兑换</a>
                                    </div>
                                </div>
                                <div class="assets-item itme2">
                                    <div class="ttp">今日现金收益</div>
                                    <div class="assets-item-middle">
                                        <span>￥</span>
                                        <span class="assets-coin-num"><?php echo number_format($todayMoneyIncome,2);?></span>
                                    </div>
                                    <div class="ttpdsc">累计收益：<?php echo number_format($userInfo['amount_money_income'],2);?>元<span>余额：<?php echo number_format($userInfo['money'],2);?>元</span></div>
                                    <div class="assets-btn-box">
                                        <a href="<?php echo SiteUrl::moneylog();?>" title="明细" class="assets-btn1">明细</a>
                                        <a href="<?php echo SiteUrl::withdraw();?>" title="提现" class="assets-btn">提现</a>
                                    </div>
                                </div>
                                <div class="assets-item itme3">
                                    <div class="ttp">今日邀请</div>
                                    <div class="assets-item-middle">
                                        <span class="assets-coin-num"><?php echo intval($todayInviteNum);?></span>
                                        <span>人</span>
                                    </div>
                                    <div class="ttpdsc">累计邀请：<?php echo intval($inviteNum);?> 人</div>
                                    <div class="assets-btn-box">
                                        <a href="<?php echo SiteUrl::myinvite();?>" title="明细" class="assets-btn1">明细</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row rank_box write_rankbox">
                        <div class="col-xl-6">
                            <h4 class="card-title">最新上架</h4>
                            <?php if(!empty($newDocList)){?>
                            <ul class="column boderr mt10">
                                <?php if(is_array($newDocList))foreach($newDocList as $k=>$result){?>
                                <li>
                                    <a href="<?php echo getDocLink($result);?>" target="_blank" class="list_txt flexstart acenter" title="<?php echo $result->title;?>">
                                        <span class="num num<?php echo $k+1;?>"><?php echo $k+1;?></span>
                                        <p class="ml5"><?php echo $result->title;?></p>
                                        <img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($result->ext);?>.png"/>
                                        <?php if($result->is_elected){?><div class="good-label ml5 shrink">精品</div><?php }?>
                                    </a>
                                </li>
                                <?php }?>
                            </ul>
                            <?php }else{ ?>
                            <div class="noneicon">
                                <span class="icon zwnr">暂无内容</span>
                            </div>
                            <?php }?>
                        </div>
                        <div class="col-xl-6">
                            <h4 class="card-title">最新出售</h4>
                            <?php if(!empty($newPayList)){?>
                            <ul class="column boderr mt10">
                                <?php if(is_array($newPayList))foreach($newPayList as $k=>$newPay){
                                           $result = $newPay->doc;
                                 ?>
                                <li>
                                    <a href="<?php echo getDocLink($result);?>" target="_blank" class="list_txt flexstart acenter" title="<?php echo $result->title;?>">
                                        <span class="num num<?php echo $k+1;?>"><?php echo $k+1;?></span>
                                        <p class="ml5"><?php echo $result->title;?></p>
                                        <img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($result->ext);?>.png"/>
                                        <?php if($result->is_elected){?>
                                        <div class="good-label ml5 shrink">精品</div>
                                        <?php }?>
                                    </a>
                                </li>
                                <?php }?>
                            </ul>
                            <?php }else{ ?>
                            <div class="noneicon">
                                <span class="icon zwnr">暂无内容</span>
                            </div>
                            <?php }?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--积分兑换-->
<div class="common-popover" id="switch_box" style="display:none" >
    <form class="layui-form" method="post" id="switchform">
        <div class="column">
            <div>
                <h3>兑换说明：1<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>=<?php echo $userInfo['group_rights']['income_rate'];?>元</h3>
                <div class="layui-form-item">
                    <div class="layui-form-item">
                        <input type="text" id="coin_num" class="layui-input" name="coin_num" value="" lay-verify="required|number" placeholder="请输入<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>数量" autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="btnrow jcenter mt15">
                <a class="garyup layui-btn cancel cancelswitch" href="javascript:;">取消</a>
                <a class="blueup layui-btn blue-btn" lay-submit lay-filter="switchform">提交</a>
            </div>
        </div>
    </form>
</div>
<script>
var switchlayer;
$(document).ready(function(){
    var layer = layui.layer
        ,form = layui.form;

    $(document).on("click", "#switchhome", function(){
        var loading = commonLoading();
        //提交
        $.ajax({
            type: "POST",
            url:api_url+"user/switchhome",
            data:{request_from:request_from},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                layer.close(loading);
                if (res.error == 0) {
                    $('#switchhome').text(res.data.text);
                } else {
                    message(res.msg);
                }
            }
        });
    })

    $(document).on("mouseover", "#cointranstip_trigger", function(){
        $('#cointranstip').show();
    })

    $(document).on("mouseout", "#cointranstip_trigger", function(){
        $('#cointranstip').hide();
    })

    $(document).on("click", "#trans_btn", function(){
        switchlayer = layer.open({
            type: 1,
            closeBtn: 1,
            title: coin_name+'兑换',
            content: $('#switch_box'),
            area: ['500px', '230px']
        });
    })
    $('.cancelswitch').click(function (){layer.close(switchlayer);})
    //提交兑换
    layui.form.on('submit(switchform)',
        function(data) {
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/coinswitch",
                data: data.field,
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(switchlayer);
                    message(res.msg);
                    if(res.error==0)
                    {
                        window.location.reload();
                    }
                }
            });
            return false;
        }
    );
})
</script>