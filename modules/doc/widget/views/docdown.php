<?php
use app\assets\PcAsset;
use yii\helpers\Url;
use app\common\components\SiteUrl;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<!--免费文档下载弹框-->
<?php if($docConfig['realfree']==1){?>
<div class="danlist radius"  id="freedown_box" style="display: none;">
    <div class="doc">
        <?php if($docConfig['freebyaccount']&&$docConfig['freebyscan']){?>
            <ul class="sort flexbetwen">
                <a href="javascript:;"  class="active" id="freebyscan">扫码立即下载</a>
                <a href="javascript:;" >用户账号下载</a>
            </ul>
        <?php }else if($docConfig['freebyscan']&&!$docConfig['freebyaccount']){ ?>
            <ul class="sort singlesort flexbetwen">
                <a href="javascript:;"  class="active" id="freebyscan">扫码立即下载</a>
            </ul>
        <?php }else if($docConfig['freebyaccount']&&!$docConfig['freebyscan']){ ?>
            <ul class="sort singlesort flexbetwen">
                <a href="javascript:;"  class="active" >用户账号下载</a>
            </ul>
        <?php }?>
        </ul>
        <div class="hover_content">
            <?php if($docConfig['freebyscan']){?>
                <ul class="hover_pane paylist1 row mt10" style="display: block;">
                    <div class="title2">请使用微信扫码下载此文件</div>
                    <div class="wxmain" style="display: block;">
                        <div class="zfuma flexaround">
                            <div class="scanarea">
                                <div class="vip-qrcodebox">
                                    <div class="ifr_cont">
                                        <img class="vip-qrcode" id="freedown_code" src="" style="display:none">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="zibotm flexbetwen">
                            <div class="lef" style="width: 100%;text-align: center;">
                                查看详细使用及保护条例 <a href="<?php echo SiteUrl::page(getSysconfigValue('user_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>用户协议》</a>
                            </div>
                        </div>
                    </div>
                </ul>
            <?php }?>
            <?php if($docConfig['freebyaccount']){?>
                <ul class="hover_pane downlis column mt10" style="<?php if(($docConfig['freebyaccount']&&$docConfig['freebyscan'])){?>display: none;<?php }?>">
                    <div class="texc">
                        <p><em>标题:</em><span><?php echo $docConfig['title'];?></span></p>
                        <?php if($docConfig['real_pagenum']){ ?>
                        <p><em>页数:</em><span><?php echo $docConfig['pagenum'];?></span></p>
                        <?php }?>
                        <p><em>格式:</em><span><?php echo $docConfig['ext'];?></span></p>
                        <?php if($docConfig['real_filesize']){ ?>
                        <p><em>大小:</em><span><?php echo $docConfig['filesize'];?></span></p>
                        <?php }?>
                        <?php if($docConfig['vipTit']){?> <p><em>权限:</em><span><?php echo $docConfig['vipTit'];?></span></p><?php }?>
                    </div>
                    <div class="texcbtn">
                        <a href="javascript:;" class="mobtn freedownload"><i class="iconfont icon-gangbigongju"></i>立即下载</a>
                        <?php if($docConfig['freebyscan']){?>
                        <a href="javascript:;" class="mobtn1" onclick="$('#freebyscan').trigger('click');"><i class="iconfont icon-saoma3"></i>扫码下载</a>
                        <?php }?>
                    </div>
                    <div class="zibotm flexaround">
                        <div class="lef" style="width: 100%;text-align: center;">
                            查看详细使用及保护条例 <a href="<?php echo SiteUrl::page(getSysconfigValue('user_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>用户协议》</a>
                        </div>
                    </div>
                </ul>
            <?php }?>
        </div>
    </div>
</div>
<?php }else{ ?>
<!--付费下载弹框-->
<div class="danlist radius" id="fee_downbox" style="display: none;overflow:hidden;height:565px;">
    <div class="doc">
        <?php if(!($docConfig['vipfreeDown']||$docConfig['hasRights'])){ ?>
            <ul class="sort flexbetwen">
                <a href="javascript:;" class="active" id="paybyscan">扫码立即下载</a>
                <a href="javascript:;" >用户账号下载</a>
            </ul>
        <?php }else{ ?>
            <ul class="sort singlesort flexbetwen">
                <a href="javascript:;"  class="active" >用户账号下载</a>
            </ul>
        <?php }?>
        <div class="hover_content">
            <?php if(!($docConfig['vipfreeDown']||$docConfig['hasRights'])){ ?>
                <ul class="hover_pane paylist1 row mt10" style="display: block;">
                    <div class="title2">下载此文件<b>需支付<i><?php echo $docConfig['pay_price'];?></i>元</b>
                        <?php if(!empty($docConfig['discountTip'])){?>
                            <!--<a href="<?php echo SiteUrl::vip(get_url());?>"><p style="font-size: 12px;margin-top:10px;color:#ff0000;" class="discount-tip"><span style="color:#666">优惠信息：</span><?php echo $docConfig['discountTip'];?></p></a>-->
                        <p style="font-size: 12px;display: block;margin: 10px auto 0 auto;" class="discount-tip">
                            <span style="background: linear-gradient(90deg,#fff1f1 0%,#fff1f1 50%);border-radius: 30px;padding: 7px;"><i class="iconfont icon-vipkehu" style="color:#ff0000;"></i><a href="<?php echo SiteUrl::vip(get_url());?>" style="color:#ff0000;"> <?php echo $docConfig['discountTip'];?></a></span>
                        </p>

                        <?php }?>
                    </div>
                    <?= \app\common\widget\PayWidget::widget(['act'=>'buydoc','docConfig'=>$docConfig,'return_url'=>get_url()]) ?>
                    <div class="zibotm flexaround">
                        <div class="lef">
                            查看详细使用及保护条例 <a href="<?php echo SiteUrl::page(getSysconfigValue('user_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>用户协议》</a>
                        </div>
                    </div>
                </ul>
            <?php }?>
            <ul class="hover_pane downlis column mt10" style="<?php if(!($docConfig['vipfreeDown']||$docConfig['hasRights'])){ ?>display: none;<?php }?>">
                <div class="texc">
                    <p><em>标题:</em><span><?php echo $docConfig['title'];?></span></p>
                    <?php if($docConfig['real_pagenum']){?>
                    <p><em>页数:</em><span><?php echo $docConfig['pagenum'];?></span></p>
                    <?php }?>
                    <p><em>格式:</em><span><?php echo $docConfig['ext'];?></span></p>
                    <?php if($docConfig['real_filesize']>0){?>
                    <p><em>大小:</em><span><?php echo $docConfig['filesize'];?></span></p>
                    <?php }?>
                    <?php if($docConfig['vipTit']){?>
                    <p><em>权限:</em><span><?php echo $docConfig['vipTit'];?></span></p>
                    <?php }?>
                    <p><em>价格:</em><span><?php echo $docConfig['old_coin_price'].'&nbsp;'.Yii::$app->controller->module->coinconfig['coin_name'];?></span></p>
                    <p><em>可用<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>:</em><span><?php echo number_format($docConfig['coin'],2);?></span></p>
                    <?php if($docConfig['discountAd']){?>
                    <p><em>优惠信息:</em><a href="<?php echo SiteUrl::vip(get_url());?>" target="_blank"><span class="red"><i class="iconfont icon-vipkehu"></i><?php echo $docConfig['discountAd'];?></span></a></p>
                    <?php }?>
                </div>
                <div class="texcbtn">
                    <?php if($docConfig['vipfreeDown']||$docConfig['hasRights']){?>
                        <a href="javascript:;" class="mobtn directdown"><i class="iconfont icon-gangbigongju"></i>立即下载</a>
                    <?php }else{ ?>
                        <a href="javascript:;" class="mobtn coindown"><i class="iconfont icon-gangbigongju"></i><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>支付下载</a>
                    <?php }?>
                    <?php if(!($docConfig['vipfreeDown']||$docConfig['hasRights'])){ ?>
                    <a href="javascript:;" class="mobtn1" onclick="$('#paybyscan').trigger('click');"><i class="iconfont icon-saoma3"></i>扫码支付下载</a>
                    <?php }?>
                </div>
                <div class="zibotm flexaround" >
                    <div class="lef">
                        查看详细使用及保护条例 <a href="<?php echo SiteUrl::page(getSysconfigValue('user_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>用户协议》</a>
                    </div>
                </div>
            </ul>

        </div>
    </div>
</div>
<?php }?>
<iframe id="downiframe" src="" style="display: none"   ></iframe>
