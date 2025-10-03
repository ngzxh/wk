<?php
use app\assets\PcAsset;
use app\common\components\SiteUrl;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="authtop">
    <div class="enjoy">
        <h3>开通<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>享超值会员特权</h3>
        <ul class="flexcenter">
            <li>
                <i class="iconfont icon-yonghutongbu"></i>
                <span>多端同步记录</span>
            </li>
            <li>
                <i class="iconfont icon-yunxiazai"></i>
                <span>高速下载文档</span>
            </li>
            <li>
                <i class="iconfont icon-bianjiwenjian"></i>
                <span>免费文档工具</span>
            </li>
            <li>
                <i class="iconfont  icon-zhuanqian"></i>
                <span>分享文档赚钱</span>
            </li>
            <li>
                <i class="iconfont  icon-choujiang1"></i>
                <span>每日登录抽奖</span>
            </li>
            <li>
                <i class="iconfont  icon-youzhi"></i>
                <span>优质衍生服务</span>
            </li>
        </ul>
        <div class="btns">
            <?php if(Yii::$app->controller->hasLogined()){?>
            <a class="btn btn-upload" href="<?php echo SiteUrl::vip(get_url());?>"  ><?php echo Yii::$app->controller->userInfo['vip_name']?Yii::$app->controller->userInfo['vip_name']:'马上开通'.Yii::$app->controller->module->baseconfig['viptit'];?></a>
            <?php }else{?>
            <a class="btn btn-login poplogin" href="javascript:;" >马上开通<?php echo Yii::$app->controller->module->baseconfig['viptit'];?></a>
            <?php }?>
        </div>
    </div>

</div>