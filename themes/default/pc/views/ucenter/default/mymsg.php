<?php
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row fenxiao shezi">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom" role="tablist" style="margin-bottom: 20px;">
                        <li class="nav-item">
                            <a class="nav-link <?php if($type==1){?> active <?php }?>" href="<?php echo SiteUrl::mymsg();?>" role="tab" aria-selected="<?php echo $type==0?'true':'false';?>">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                <span class="d-none d-sm-block">系统消息(<?php echo $sysmsgCount;?>)</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if($type==0){?> active <?php }?>" href="<?php echo SiteUrl::mymsg(0);?>" role="tab" aria-selected="<?php echo $type==1?'true':'false';?>">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">站内信(<?php echo $commsgCount;?>)</span>
                            </a>
                        </li>
                    </ul>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_start.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_end.php'); ?><?php $this->endContent(); ?>
                </div>
            </div>
         </div>
    </div>
</div>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctablejs.php'); ?><?php $this->endContent(); ?>