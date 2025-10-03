<?php
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">购买记录</h4>
                    <div class="searchbox"  >
                        <?php $form = ActiveForm::begin(['options' => ['id'=>'tsearchform','class' => 'row gy-2 gx-3 align-items-center','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                        <?php
                            echo $form->field($model, 'order_sn', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入订单号','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                        ?>
                        <div class="col-sm-auto">
                            <button type="button" class="btn btn-light" id="tsearchform-btn"><i class="fas fa-search"></i></button>
                        </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                    <!-- Nav tabs -->
                    <!--
                    <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link <?php if(empty($status)){?> active <?php }?>" data-bs-toggle="tab" href="<?php echo SiteUrl::myorder();?>" role="tab" aria-selected="true">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                <span class="d-none d-sm-block">购买记录</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#home2" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">待发货</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#home3" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="far fa-envelope"></i></span>
                                <span class="d-none d-sm-block">待收货</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#home4" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                                <span class="d-none d-sm-block">已收货</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#home5" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">已评论</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#home6" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="far fa-envelope"></i></span>
                                <span class="d-none d-sm-block">已完成</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#home7" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                                <span class="d-none d-sm-block">售后服务</span>
                            </a>
                        </li>
                    </ul>
                    -->
                    <div class="tab-content danlist text-muted" style="margin-top:5px;">
                        <div class="tab-pane active"  role="tabpanel">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body myorderbox">
                                            <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_start.php'); ?><?php $this->endContent(); ?>
                                            <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable.php'); ?><?php $this->endContent(); ?>
                                            <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_end.php'); ?><?php $this->endContent(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctablejs.php'); ?><?php $this->endContent(); ?>
