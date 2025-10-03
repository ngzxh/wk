<?php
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
                    <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link <?php if($type==1){?> active <?php }?>" href="<?php echo SiteUrl::setbank(1);?>" role="tab" aria-selected="<?php echo $type==1?'true':'false';?>">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                <span class="d-none d-sm-block">支付宝账户</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if($type==2){?> active <?php }?>" href="<?php echo SiteUrl::setbank(2);?>" role="tab" aria-selected="<?php echo $type==2?'true':'false';?>">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">银行账户</span>
                            </a>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content fenteam mt20 text-muted">
                        <div class="tab-pane gerenz <?php if($type==1){?> active <?php }?>" id="home1" role="tabpanel">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="alert alert-warning">
                                        <h4> <strong class="text-dark">提示信息</strong></h4>
                                        <p>请填写与实名信息一致的支付宝账号信息</p>
                                    </div>
                                    <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                                        <div class="layui-form-item required ">
                                            <label class="layui-form-label inline-form-label">户名</label>
                                            <div class="layui-input-inline">
                                                <input type="text" class="layui-input" name="alipay_name" lay-verify="required" placeholder="请输入支付宝户名" autocomplete="off" value="<?php echo $real_name;?>" readonly></div>
                                        </div>
                                        <div class="layui-form-item required ">
                                            <label class="layui-form-label inline-form-label">账号</label>
                                            <div class="layui-input-inline">
                                                <input type="text" class="layui-input" name="alipay_account" lay-verify="required" placeholder="请输入支付宝账号" autocomplete="off" value="<?php echo $userInfo['alipay_account'];?>"></div>
                                        </div>

                                        <div class="layui-form-item">
                                            <button class="layui-btn blue-btn" lay-submit lay-filter="setbank1">确认提交</button>
                                        </div>

                                    <?php ActiveForm::end(); ?>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane  gerenz <?php if($type==2){?> active <?php }?>"  id="home2"  role="tabpanel">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="alert alert-warning">
                                        <h4> <strong class="text-dark">提示信息</strong></h4>
                                        <p>请填写与实名信息一致的银行账号信息</p>
                                    </div>
                                    <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','id'=>'changepwdform','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                                    <div class="layui-form-item required ">
                                        <label class="layui-form-label inline-form-label">户名</label>
                                        <div class="layui-input-inline">
                                            <input type="text" class="layui-input" name="bank_real_name" lay-verify="required" placeholder="请输入户名" autocomplete="off" value="<?php echo $real_name;?>" readonly>
                                        </div>
                                    </div>
                                    <div class="layui-form-item required ">
                                        <label class="layui-form-label inline-form-label">银行</label>
                                        <div class="layui-input-inline">
                                            <select  name="bank_name" lay-verify="required" >
                                                <option value="">请选择</option>
                                                 <?php foreach($bankTypes as $bankType){?>
                                                 <option value="<?php echo $bankType;?>" <?php if($userInfo['bank_name']==$bankType){ ?> selected <?php }?>><?php echo $bankType;?></option>
                                                 <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="layui-form-item required ">
                                        <label class="layui-form-label inline-form-label">分行</label>
                                        <div class="layui-input-inline">
                                            <input type="text" class="layui-input" name="bank_branch" lay-verify="required" placeholder="请输入分行名称" autocomplete="off" value="<?php echo $userInfo['bank_branch'];?>" >
                                        </div>
                                    </div>
                                    <div class="layui-form-item required ">
                                        <label class="layui-form-label inline-form-label">账号</label>
                                        <div class="layui-input-inline">
                                            <input type="text" class="layui-input" name="bank_no" lay-verify="required" placeholder="请输入银行账号" autocomplete="off" value="<?php echo $userInfo['bank_no'];?>" >
                                        </div>
                                    </div>
                                    <div class="layui-form-item">
                                        <button class="layui-btn blue-btn" lay-submit lay-filter="setbank2">确认提交</button>
                                    </div>
                                    <?php ActiveForm::end(); ?>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        var layer = layui.layer
            ,form = layui.form;


        form.on('submit(setbank1)',
            function(data) {
                var loading = commonLoading();
                //提交
                $.ajax({
                    type: "POST",
                    url:api_url+"user/setbank",
                    data:$.extend(data.field, {request_from:request_from}),
                    headers: {'Authorization': 'Bearer '+access_token},
                    success: function (res) {
                        layer.close(loading);
                        if (res.error == 0) {
                            timeMsg(res.msg);
                        } else {
                            message(res.msg);
                        }
                    }
                });
                return false;
            }
        );
        form.on('submit(setbank2)',
            function(data) {
                var loading = commonLoading();
                //提交
                $.ajax({
                    type: "POST",
                    url:api_url+"user/setbank",
                    data:$.extend(data.field, {request_from:request_from}),
                    headers: {'Authorization': 'Bearer '+access_token},
                    success: function (res) {
                        layer.close(loading);
                        if (res.error == 0) {
                            timeMsg(res.msg);
                        } else {
                            message(res.msg);
                        }
                    }
                });
                return false;
            }
        );
    })
</script>

