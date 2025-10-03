<?php
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row fenxiao">
        <div class="col-xl-12">
            <!-- 认证选择 -->
            <div class="auditoptions">
                <h4 class="card-title">认证中心</h4>
                <ul class="flexaround">
                    <li>
                        <p class="gerenrenzheng"><img src="<?php echo $assetsUrl;?>/images/grrz.png" /></p>
                        <h1>个人认证</h1>
                        <p class="intr">适用于独立的个人用户，拥有独立生产内容的能力</p>
                        <dl>
                            <dt>需提供以下资料：</dt>
                            <dd>• 个人姓名</dd>
                            <dd>• 个人身份证</dd>
                            <dd>• 手机号码</dd>
                        </dl>
                        <a href="<?php echo SiteUrl::certuser();?>">立即开通</a>
                        <div class="title">认证权益</div>
                        <ul class="privilege flexbetwen">
                            <li>
                                <i class="iconfont icon-gongzhonghao"></i>
                                可上传<?php echo Yii::$app->controller->module->docconfig['docname']; ?>
                            </li>
                            <li>
                                <i class="iconfont icon-gongzhonghao"></i>
                                可申请收益提现
                            </li>
                        </ul>
                    </li>
                    <li>
                        <p class="qiyerenzheng"><img src="<?php echo $assetsUrl;?>/images/qyrz.png" /></p>
                        <h1>企业认证</h1>
                        <p class="intr">适用于独立的机构，拥有独立生产内容的能力</p>
                        <dl>
                            <dt>需提供以下资料：</dt>
                            <dd>• 企业营业执照</dd>
                            <dd>• 企业名称</dd>
                            <dd>• 运营者姓名</dd>
                            <dd>• 运营者身份证</dd>
                            <dd>• 手机号码</dd>
                        </dl>
                        <a href="<?php echo SiteUrl::certorg();?>">立即开通</a>
                        <div class="title">认证权益</div>
                        <ul class="privilege flexbetwen fwrap">
                            <li>
                                <i class="iconfont icon-gongzhonghao"></i>
                                可上传<?php echo Yii::$app->controller->module->docconfig['docname']; ?>
                            </li>
                            <li>
                                <i class="iconfont icon-gongzhonghao"></i>
                                可申请收益提现
                            </li>
                            <li>
                                <i class="iconfont icon-gongzhonghao"></i>
                                可申请开通<?php echo Yii::$app->controller->module->baseconfig['orgtit'];?>
                            </li>
                            <li>
                                <i class="iconfont icon-gongzhonghao"></i>
                                可开通知识服务
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>