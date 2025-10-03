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
                    <div class="ur-floor2">
                        <div class="ur-floor2-item ur-floor2-itembg1">
                            <div><span class="ur-floor2-font"><?php echo number_format(Yii::$app->controller->userInfo['coin'],2);?></span><span class="floating"><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?></span></div>
                            <div class="urf-lower">
                                <span class="iconfont icon-jifen"></span>
                                <span><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>账户</span>
                            </div>
                            <div class="btnmy flexstart">
                                <a href="<?php echo SiteUrl::coincharge();?>"  class="withdraw">充值</a>
                                <a href="<?php echo SiteUrl::coinlog();?>"  class="obtain" >明细</a>
                            </div>
                            <img src="<?php echo $assetsUrl;?>/images/yanbibg.png">
                        </div>
                        <div class="ur-floor2-item ur-floor2-itembg1">
                            <div><span class="ur-floor2-font"><?php echo number_format(Yii::$app->controller->userInfo['money'],2);?></span><span class="floating">元</span></div>
                            <div class="urf-lower">
                                <span class="iconfont icon-xianjin"></span>
                                <span>现金账户</span>
                            </div>
                            <div class="btnmy flexstart">
                                <a href="<?php echo SiteUrl::withdraw();?>"  class="withdraw">提现</a>
                                <a href="<?php echo SiteUrl::moneylog();?>"  class="obtain">明细</a>
                            </div>
                            <img src="<?php echo $assetsUrl;?>/images/cashbg.png">
                        </div>

                        <div class="ur-floor2-item ur-floor2-itembg1 pointbg"  >
                            <div><span class="ur-floor2-font"><?php echo intval(Yii::$app->controller->userInfo['point']);?></span><span class="floating point-name"><?php echo Yii::$app->controller->module->pointconfig['point_name'];?></span></div>
                            <div class="urf-lower">
                                <span class="iconfont icon-bonus-line"></span><span><?php echo Yii::$app->controller->module->pointconfig['point_name'];?>中心</span>
                            </div>
                            <div class="btnmy flexstart">
                                <a href="<?php echo SiteUrl::pointlog();?>" class="withdraw" >明细</a>
                                <a href="javascript:;"  class="obtain"  id="pointswitch">兑换</a>
                            </div>
                            <img src="<?php echo $assetsUrl;?>/images/jf.png">
                        </div>

                        <a href="<?php echo SiteUrl::vip();?>"  class="mybgg" >
                            <?php if(Yii::$app->controller->userInfo['vip_name']){?>
                            <div class="ur-floor2-item" >
                                <div class="apply-link"><?php echo Yii::$app->controller->userInfo['vip_name'];?></div>
                                <div class="a-lower">有效期至：<?php echo Yii::$app->controller->userInfo['vip_info']['expire_time']==0?'永久':get_date(Yii::$app->controller->userInfo['vip_info']['expire_time'],'Y-m-d');?>
                                </div>
                            </div>
                            <?php }else{ ?>
                            <div class="ur-floor2-item" >
                                <div class="apply-link">开通<?php echo Yii::$app->controller->module->baseconfig['viptit'];?></div>
                                <div class="a-lower">海量优质<?php echo Yii::$app->controller->module->docconfig['docname']; ?>免费下载</div>
                            </div>
                            <img src="<?php echo $assetsUrl;?>/images/xs.png">
                            <?php }?>
                        </a>
                    </div>
                    <div  class="renwubox">
                        <div class="task-box">
                            <h4 class="card-title">任务大厅<span class="task-box-title-s" >做任务，赚<?php echo Yii::$app->controller->module->pointconfig['point_name'];?></span></h4>
                            <div style="display: none">
                                <span>所有任务</span><span class="iconfont icon-arrowRight"></span>
                            </div>
                        </div>
                        <div class="site-demo-button flexbetwen">
                            <div class="task-item">
                                <div class="task-item-left">
                                    <span class="iconfont icon-shangchuan"></span>
                                    <span>上传<?php echo Yii::$app->controller->module->docconfig['docname']; ?></span>
                                </div>
                                <div class="task-item-right">
                                    <span><?php echo Yii::$app->controller->module->pointconfig['upload_prize']>0?'+'.Yii::$app->controller->module->pointconfig['upload_prize'].Yii::$app->controller->module->pointconfig['point_name'].'/篇，':'';?>赚钱(文档出售分成)</span>
                                    <a href="<?php echo SiteUrl::upload();?>"><span>去上传</span></a>
                                </div>
                            </div>
                            <div class="task-item">
                                <div class="task-item-left">
                                    <span class="iconfont icon-xiaoxitongzhi"></span>
                                    <span>绑定邮箱</span>
                                </div>
                                <div class="task-item-right">
                                    <span>+<?php echo Yii::$app->controller->module->pointconfig['bindemail_prize'].Yii::$app->controller->module->pointconfig['point_name'];?></span>
                                    <?php if(Yii::$app->controller->userInfo['email']){?>
                                    <a href="<?php echo SiteUrl::myaccount(3);?>"><span class="task-complete-tip">已完成</span></a>
                                    <?php }else{ ?>
                                    <a href="<?php echo SiteUrl::myaccount(3);?>"><span>去完成</span></a>
                                    <?php }?>
                                </div>
                            </div>
                            <div class="task-item">
                                <div class="task-item-left">
                                    <span class="iconfont icon-weixin4"></span>
                                    <span>绑定微信消息</span>
                                </div>
                                <div class="task-item-right">
                                    <span>+<?php echo Yii::$app->controller->module->pointconfig['bindmpmsg_prize'].Yii::$app->controller->module->pointconfig['point_name'];?></span>
                                    <?php if($bindMpmsg){?>
                                        <a href="<?php echo SiteUrl::myaccount(3);?>"><span class="task-complete-tip">已完成</span></a>
                                    <?php }else{ ?>
                                        <a href="<?php echo SiteUrl::myaccount(3);?>"><span>去完成</span></a>
                                    <?php }?>
                                </div>
                            </div>
                            <div class="task-item">
                                <div class="task-item-left">
                                    <span class="iconfont icon-renzheng1"></span>
                                    <span>实名认证</span>
                                </div>
                                <div class="task-item-right">
                                    <span>+<?php echo Yii::$app->controller->module->pointconfig['user_certification'].Yii::$app->controller->module->pointconfig['point_name'];?></span>
                                    <?php if($cert3||$cert4){?>
                                    <a href="<?php echo SiteUrl::certindex();?>"><span class="task-complete-tip">已完成</span></a>
                                    <?php }else{ ?>
                                    <a href="<?php echo SiteUrl::certindex();?>"><span>去完成</span></a>
                                    <?php }?>
                                 </div>
                            </div>
                            <div class="task-item">
                                <div class="task-item-left">
                                    <span class="iconfont icon-zhuce"></span>
                                    <span>邀请注册</span>
                                </div>
                                <div class="task-item-right">
                                    <span>+<?php echo Yii::$app->controller->module->pointconfig['invite_register_prize'].Yii::$app->controller->module->pointconfig['point_name'];?></span>
                                    <a href="<?php echo SiteUrl::myinvite();?>"><span>去邀请</span></a>
                                </div>
                            </div>
                            <div class="task-item">
                                <div class="task-item-left">
                                    <span class="iconfont icon-fenxiang1"></span>
                                    <span>分享内容</span>
                                </div>
                                <div class="task-item-right">
                                    <span>奖励不限</span>
                                    <a href="<?php echo SiteUrl::home();?>"><span>去分享</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h4 class="card-title">我的下载</h4>
                    <!-- Tab panes -->
                    <div class="tab-content fenteam mt20 text-muted">
                        <div class="tab-pane active" id="home1" role="tabpanel">
                            <div class="row">
                                <div class="col-xl-12">
                                    <?php if(!empty($payLogList)){?>
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="urf4content">
                                                <div class="urf4-tabcontent">
                                                    <?php if(is_array($payLogList))foreach($payLogList as $payLog){?>
                                                    <div class="urf4-tabcontent-item">
                                                        <div class="urf4-tabcontent-imgbox">
                                                            <!-- <div class="vipzx">VIP专享</div> -->
                                                            <a href="<?php echo $payLog->doc->doc_type==2?SiteUrl::colDetail($payLog->doc->id):SiteUrl::docDetail($payLog->doc->id);?>" target="_blank"><img src="<?php echo Yii::$app->controller->makeThumb($payLog->doc->thumb,494,278,2);?>">
                                                                <img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($payLog->doc->ext);?>.png"/>
                                                            </a>
                                                        </div>
                                                        <a href="<?php echo $payLog->doc->doc_type==2?SiteUrl::colDetail($payLog->doc->id):SiteUrl::docDetail($payLog->doc->id);?>" target="_blank"><div class="urf4-tabcontent-title"><?php echo $payLog->doc->title;?></div></a>
                                                        <div class="urf4-tabcontent-detail flexbetwen">
                                                            <div>
                                                                <div class="iconfont icon-alreadystar star-color dis-inb light-font"></div>
                                                                <div class="dis-inb light-font"><?php echo number_format($payLog->doc->stars,1);?></div>
                                                            </div>
                                                            <div class="light-font"><?php echo DocReal::getDocDowns($payLog->doc->downs);?>次下载</div>
                                                        </div>
                                                        <div class="urf4-tabcontent-time flexbetwen">
                                                            <span><?php echo get_date($payLog->doc->create_time,'Y-m-d');?></span>
                                                            <span><i class="iconfont icon-liulan3"></i><?php echo DocReal::getDocView($payLog->doc->views);?></span>
                                                        </div>
                                                    </div>
                                                    <?php }?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php }else{?>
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
    </div>
</div>

<!--积分兑换-->
<div class="common-popover" id="switch_box" style="display:none" >
    <form class="layui-form" method="post" id="switchform">
        <div class="column">
            <div>
                <h3>兑换说明：<?php echo Yii::$app->controller->module->pointconfig['point2coin_rate'].Yii::$app->controller->module->pointconfig['point_name'];?>可以兑换1<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?></h3>
                <div class="layui-form-item">
                    <!-- <label class="layui-form-block" for="user-signature">兑换:</label>-->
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
//积分兑换
$('#pointswitch').click(function (){
    switchlayer = layer.open({
        type: 1,
        closeBtn: 1,
        title: '<?php echo Yii::$app->controller->module->pointconfig['point_name'];?>兑换',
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
            url:api_url+"user/pointswitch",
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
</script>