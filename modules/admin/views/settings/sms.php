<?php
use yii\widgets\ActiveForm;
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="card main-wrapper">
    <div class="card-body">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#config" >
                    <span class="d-none d-sm-block">短信配置</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#template" >
                    <span class="d-none d-sm-block">模板管理</span>
                </a>
            </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content p-3 text-muted">
            <div class="tab-pane  active " id="config" >
                <blockquote class="blockquote font-size-14 mb-4">
                    <h4> <strong class="text-dark">提示信息</strong></h4>
                    <p>启用腾讯云需填写区域和应用ID（可用区域：ap-guangzhou）</p>
                    <p>腾讯云短信控制台：https://console.cloud.tencent.com/smsv2</p>
                    <p>腾讯云API秘钥获取入口：https://console.cloud.tencent.com/cam/capi</p>
                    <p>阿里云短信控制台：https://dysms.console.aliyun.com/overview</p>
                    <p>阿里云获取秘钥参考：https://help.aliyun.com/document_detail/53045.htm?spm=a2c4g.11186623.0.0.34374198QpShtv</p>
                </blockquote>
                <?php  ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">短信签名</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="sms[sign]" autocomplete="off" value="<?php echo $config['sign'];?>" >
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">Access Key ID</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="sms[accesskeyid]" autocomplete="off" value="<?php echo $config['accesskeyid'];?>" >
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">Access Key Secret</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="sms[accesskeysecret]" autocomplete="off" value="<?php echo $config['accesskeysecret'];?>" >
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">区域</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="sms[region]" autocomplete="off" value="<?php echo $config['region'];?>" >
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：该项目仅在使用腾讯云时候需要填写</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">应用ID</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="sms[appid]" autocomplete="off" value="<?php echo $config['appid'];?>" >
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：该项目仅在使用腾讯云时候需要填写</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">验证码发送间隔</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="sms[certTimeOut]" autocomplete="off" value="<?php echo $config['certTimeOut'];?>" >
                            <span class="input-group-text" >秒</span>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">验证码有效时间</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="sms[certValidTime]" autocomplete="off" value="<?php echo $config['certValidTime'];?>" >
                            <span class="input-group-text" >分</span>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">短信接口类型</label>
                    <div class="col-sm-auto">
                        <div class="form-check">
                            <input class="form-check-input " type="radio" name="sms[sms_type]"  value="ali" <?php if($config['sms_type']=='ali'){?> checked <?php }?>>
                            <label class="form-check-label ">
                                阿里云
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-auto">
                        <div class="form-check">
                            <input class="form-check-input " type="radio" name="sms[sms_type]" value="tencent" <?php if($config['sms_type']=='tencent'){?> checked <?php }?>>
                            <label class="form-check-label " >
                                腾讯云
                            </label>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">启用图形验证码</label>
                    <div class="col-sm-auto  ">
                        <input  value="1"  id="switch-open_imgvalid" type="checkbox" switch="success" class="row-switch" name="sms[open_imgvalid]" <?php if($config['open_imgvalid']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-open_imgvalid" data-on-label="是" data-off-label="否"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后请求验证码会要求进行图形验证码校验</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">启用验证码</label>
                    <div class="col-sm-auto  ">
                        <input  value="1"  id="switch-open_sms" type="checkbox" switch="success" class="row-switch" name="sms[open_sms]" <?php if($config['open_sms']){?> checked <?php }?>>
                        <label class="switch-check-label " for="switch-open_sms" data-on-label="是" data-off-label="否"></label>
                    </div>
                </div>
                <div class="row justify-content-end">
                    <div class="col-md-10">
                        <div>
                            <button type="submit" class="btn btn-primary w-md">提交</button>
                        </div>
                    </div>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
            <div class="tab-pane" id="template" >
                <?php $this->beginContent('@app/modules/admin/views/layouts/_datatable_start.php'); ?><?php $this->endContent(); ?>
                <div class="searchbox"  >
                    <?php $form = ActiveForm::begin(['options' => ['id'=>'searchform','class' => 'row gy-2 gx-3 align-items-center'], 'enableClientValidation' => false]); ?>
                    <?php
                    echo $form->field($model, 'name', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入名称','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                    ?>
                    <div class="col-sm-auto">
                        <button type="button" class="btn btn-light" id="searchform-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
                <?php $this->beginContent('@app/modules/admin/views/layouts/_table.php'); ?><?php $this->endContent(); ?>
                <?php $this->beginContent('@app/modules/admin/views/layouts/_datatable_end.php'); ?><?php $this->endContent(); ?>
                <?php $this->beginContent('@app/modules/admin/views/layouts/_tablejs.php'); ?><?php $this->endContent(); ?>
            </div>
        </div>
    </div>
    <!-- end card body -->
</div>
