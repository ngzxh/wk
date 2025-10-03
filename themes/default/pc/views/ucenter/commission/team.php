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
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link <?php if($level==1){?> active <?php }?>" href="<?php echo SiteUrl::commissionteam(1);?>"  aria-selected="true">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                <span class="d-none d-sm-block">一级团队 ( <?php echo intval($count1);?> )</span>
                            </a>
                        </li>
                        <?php if(Yii::$app->controller->module->commissionconfig['level']>1){ ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if($level==2){?> active <?php }?>"  href="<?php echo SiteUrl::commissionteam(2);?>" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">二级团队 ( <?php echo intval($count2);?> )</span>
                            </a>
                        </li>
                        <?php }?>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content fenteam mt20 text-muted">
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_start.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_end.php'); ?><?php $this->endContent(); ?>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
<!-- end main content-->
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctablejs.php'); ?><?php $this->endContent(); ?>