<?php
use app\common\components\SiteUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row fenxiao">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">分销中心</h4>
                    <div class="layui-tab-content myfen_con myfen_con1">
                        <form class="layui-form" method="post">
                            <div class="layui-form-item flexstart">
                                <label class="layui-form-label" style="color:#fff;">推广链接</label>
                                <div class="btniput">
                                    <input class="layui-input" id="link" readonly="" value="<?php echo $shareUrl;?>" type="text">
                                </div>
                                <button class="userInvite-linkCopy layui-btn febtn1" type="button" title="复制链接" data-clipboard-target="#link">复制链接</button> <span class="userInvite-linktips" style="color:#5FB878;display:none">复制成功√</span>
                                <?php if(Yii::$app->controller->module->posterconfig['on']){ ?>
                                <button class="layui-btn posterBtn febtn2 doshare"  type="button" data-type="common" data-url="<?php echo $shareUrl;?>">分享海报</button>
                                <?php } ?>
                            </div>
                        </form>
                        <img class="febgt" src="<?php echo $assetsUrl;?>/images/fenbg.png">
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
                                        <span class="iconfont icon-wenxintishi tishi1" ></span>
                                        <span class="assets-tipbox-detail tt2"  style="display: none;">
                                             <span>兑换比例：1<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>=<?php echo Yii::$app->controller->userInfo['group_rights']['income_rate'];?>元</span>
                                        </span>
                                     </span>
                                    <div class="ttpdsc">累计收益：<?php echo number_format($allCoinIncome,2);?><span>余额：<?php echo number_format($coinIncome,2);?></span></div>
                                    <div class="assets-btn-box">
                                        <a href="<?php echo SiteUrl::coinlog(2);?>" class="assets-btn1">明细</a>
                                        <a href="javascript:;" class="assets-btn"  id="trans_btn">兑换</a>
                                    </div>
                                </div>
                                <div class="assets-item itme2">
                                    <div class="ttp">今日现金收益</div>
                                    <div class="assets-item-middle">
                                        <span>￥</span>
                                        <span class="assets-coin-num"><?php echo number_format($todayMoneyIncome,2);?></span>
                                    </div>
                                    <div class="ttpdsc">累计收益：<?php echo number_format($allMoneyIncome,2);?>元<span>余额（未提现）：<?php echo number_format($moneyIncome,2);?>元</span></div>
                                    <div class="assets-btn-box">
                                        <a href="<?php echo SiteUrl::moneylog();?>" title="明细" class="assets-btn1">明细</a>
                                        <a href="<?php echo SiteUrl::withdraw();?>" title="提现" class="assets-btn">提现</a>
                                    </div>
                                </div>
                                <div class="assets-item itme3">
                                    <div class="ttp">今日邀请</div>
                                    <div class="assets-item-middle">
                                        <span class="assets-coin-num"><?php echo $todayRegister;?></span>
                                        <span>人</span>
                                    </div>
                                    <div class="ttpdsc">累计邀请：<?php echo $allRegister;?> 人</div>
                                    <div class="assets-btn-box">
                                        <a href="<?php echo SiteUrl::commissionteam();?>" title="明细" class="assets-btn1">明细</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="share-main share-rule fr" style="padding-top:0;">
                        <div>
                            <strong>分销规则</strong>
                        </div>
                        <div>
                            <p>
                                1.&nbsp;通过转发推广链接或海报邀请好友进入平台，好友购买<?php echo Yii::$app->controller->module->docconfig['docname'];?>或开通<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>后，您将获得成交价格相应比例的收益分成；<br>
                                2.&nbsp;<?php echo Yii::$app->controller->module->docconfig['docname'];?>订单分成比例：一级返佣<b class="red"><?php echo $commissionConfig['doc_commission_level1_rate'];?>%</b>，二级返佣<b class="red"><?php echo $commissionConfig['doc_commission_level2_rate'];?>%</b>；<a href="<?php echo SiteUrl::vip(); ?>">加入<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>，提升比例 ></a><br>
                                3.&nbsp;<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>订单分成比例：一级返佣<b class="red"><?php echo $commissionConfig['docvip_commission_level1_rate'];?>%</b>，二级返佣<b class="red"><?php echo $commissionConfig['docvip_commission_level2_rate'];?>%</b>；<a href="<?php echo SiteUrl::vip(); ?>">加入<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>，提升比例 ></a><br>
                                4.&nbsp;<?php echo Yii::$app->controller->module->baseconfig['brand'];?>拥有对此规则一切解释权。
                            </p>
                        </div>
                        <div>
                            <strong>推广海报：</strong>
                            <span class="posterBtn doshare" data-type="common" data-url="<?php echo $shareUrl;?>">获取海报</span>
                        </div>
                        <div>
                            <strong>推广链接：</strong>
                            <span class="invite" data-clipboard-text="<?php echo $shareUrl;?>"><?php echo $shareUrl;?></span>
                        </div>
                        <?php if(Yii::$app->controller->module->posterconfig['text1']){?>
                            <div>
                                <strong>示例文案：</strong>
                                <span class="invite" data-clipboard-text="<?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text1']);?>"><?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text1']);?></span>
                            </div>
                        <?php }?>
                        <?php if(Yii::$app->controller->module->posterconfig['text2']){?>
                            <div>
                                <strong>示例文案：</strong>
                                <span class="invite" data-clipboard-text="<?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text2']);?>"><?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text2']);?></span>
                            </div>
                        <?php }?>
                        <?php if(Yii::$app->controller->module->posterconfig['text3']){?>
                            <div>
                                <strong>示例文案：</strong>
                                <span class="invite" data-clipboard-text="<?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text3']);?>"><?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text3']);?></span>
                            </div>
                        <?php }?>
                    </div>
                    <h4 class="card-title" style="margin-top:20px;">我的团队</h4>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_start.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_end.php'); ?><?php $this->endContent(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if((Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on'])){  echo \app\common\widget\ShareWidget::widget(); } ?>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctablejs.php'); ?><?php $this->endContent(); ?>
<script src="<?php echo $pluginsUrl;?>/clipboard/clipboard.min.js"></script>
<script>
$(function(){
    //复制链接
    var clip = new ClipboardJS('.userInvite-linkCopy');
    clip.on('success', function(e) {
        message("复制成功√");
        //$('.userInvite-linktips').show();
        e.clearSelection();
    });
    // 邀请好友注册
    $('.invite').on('click', function () {
        var invite = $(this).attr('data-clipboard-text').replace('\\n', '\n');
        $(this).attr('data-clipboard-text', invite);
        var clipboard = new ClipboardJS(".invite");
        clipboard.on('success', function(e) {
            message('已复制成功啦，赶快分享给好朋友吧~~ ')
        });
        clipboard.on('error', function(e) {
            message('您的浏览器可能不支持，请手动复制~~ ')
        });
    });
    //金币兑换
    $('.tt1').mouseenter(function(){
        $('.tt2').show();
    })
    $('.tt1').mouseleave(function(){
        $('.tt2').hide();
    })
    $('#trans_btn').click(function(){
        layer.prompt({
            title: coin_name+'兑换成现金',
            formType: 0,
            placeholder: '请输入'+coin_name+'数量'
        }, function(value, index, elem){
            if (isNaN(value)) {
                message("请输入数字！");
                return;
            } else {
                if(value<min_trans_coin){
                    message("单次兑换不低于"+min_trans_coin+coin_name);
                    return;
                }
                else
                {
                    layer.close(index);
                    loading = commonLoading();
                    //提交
                    $.ajax({
                        type: "POST",
                        url:api_url+"user/coinswitch",
                        data:{request_from:request_from,coin_num:value},
                        headers: {'Authorization': 'Bearer '+access_token},
                        success: function (res) {
                            layer.close(loading);
                            if (res.error == 0) {
                                timeMsg(res.msg);
                                window.location.reload();
                            } else {
                                message(res.msg);
                            }
                        }
                    });
                }
            }

        });
    })


})
</script>