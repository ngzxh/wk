<?php
use app\common\components\SiteUrl;
use yii\widgets\ActiveForm;
use app\assets\WapAsset;
use app\assets\CoreAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$coreAsset = CoreAsset::register($this);
$coreAssetsUrl = $coreAsset->baseUrl;
$this->title = $title;
?>
<link href="<?php echo $coreAssetsUrl;?>/libs/magnific-popup/magnific-popup.css" rel="stylesheet" type="text/css" />
<div class="login  address auditbox" style="margin-top:0.65rem">
    <div class="comform-box login-box bgf md2">
        <div class="login-item " style="display: block;">
            <h2>企业认证</h2>
            <div class="tis">
                <?php if(empty($certModel)){?>
                    以下信息仅用于保障双方权益，我们不会公开或者泄露此信息
                <?php }else{ ?>
                    <?php if($certModel->process_result==0){?>
                    <span class="daishen"><i class="iconfont icon-shijian1" style="font-size:0.28rem;"></i>待审核</span>
                    <?php }else if($certModel->process_result==1){?>
                    <span class="daishen" style="color:#5FB878"><i class="iconfont icon-tongyi" style="font-size:0.28rem;"></i>已认证</span>
                    <?php }else if($certModel->process_result==2){?>
                     <span class="daishen" style="color:#ff0000"><i class="iconfont icon-guanbi3" style="font-size:0.28rem;"></i>认证失败<?php echo $certModel->reason?'（'.$certModel->reason.'）':'';?></span>
                     <a href="javascript:;"><span class="layui-badge layui-bg-orange" id="delCert">重新认证</span></a>
                    <?php }?>
                <?php }?>
            </div>
            <?php if(empty($certModel)){?>
            <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                <div class="layui-form-item">
                    <div class="iconfont icon-jianzhu2"></div>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  name="cert_info[com_name]" class="layui-input  int1"  placeholder="公司名称" autocomplete="off"  lay-verify="required"  lay-verType="tips">
                    </div>
                </div>
                <div class="layui-form-item ">
                    <div class="iconfont icon-webicon301"></div>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  name="cert_info[com_no]" class="layui-input  int1" placeholder="统一社会信用代码"  autocomplete="off"   lay-verify="required"   lay-verType="tips">

                    </div>
                </div>
                 <div class="layui-form-item">
                    <div class="iconfont icon-user-line"></div>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  name="cert_info[real_name]"   class="layui-input  int1"  placeholder="运营者姓名" autocomplete="off"  lay-verify="required"  lay-verType="tips">
                    </div>
                </div>
                <div class="layui-form-item ">
                    <div class="iconfont icon-webicon301"></div>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  name="cert_info[idcard_no]" class="layui-input  int1" placeholder="运营者身份证号"  autocomplete="off"   lay-verify="required|number"   lay-verType="tips">

                    </div>
                </div>
                <div  class="layui-form-item" style="text-align:center;">
                    <div class="layui-input-block int marginbt20">
                    <?php
                        echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'buttonTxt'=>'选择身份证正面照','uploadType'=>4,'fileNumLimit'=>1,'defaultImage'=>$assetsUrl.'/images/geren1.png'],'name'=>'cert_info[idcard_img]']);
                     ?>
                    </div>
                </div>
                <div  class="layui-form-item " style="text-align:center;">
                    <div class="layui-input-block int marginbt20">
                        <?php
                        echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'buttonTxt'=>'选择身份证反面照','uploadType'=>4,'fileNumLimit'=>1,'defaultImage'=>$assetsUrl.'/images/geren2.png'],'name'=>'cert_info[idcard_img_v]']);
                        ?>
                    </div>
                </div>
                <div  class="layui-form-item " style="text-align:center;">
                    <div class="layui-input-block int marginbt20">
                        <?php
                        echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'buttonTxt'=>'选择企业营业执照','uploadType'=>4,'fileNumLimit'=>1,'defaultImage'=>$assetsUrl.'/images/qyrz1.png'],'name'=>'cert_info[com_idcard_img]']);
                        ?>
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-submit lay-filter="certuser">提交认证</button>
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
            <?php }else{ ?>
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-4"></p>
                        <div class="table-responsive">
                            <table class="table table-nowrap mb-0">
                                <tbody>
                                    <tr>
                                        <th scope="row" class="col-md-2">公司名称</th>
                                        <td><?php echo $certInfo['com_name'];?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="col-md-2">统一社会信用代码</th>
                                        <td><?php echo $certInfo['com_no'];?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="col-md-2">运营者姓名</th>
                                        <td><?php echo $certInfo['real_name'];?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row" >运营者身份证号</th>
                                        <td><?php echo $certInfo['idcard_no'];?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row" >运营者身份证正面照片</th>
                                        <td >
                                            <a class="image-popup" href="<?php echo getFileUrl($certInfo['idcard_img']);?>">
                                                <img class="img-fluid"  src="<?php echo getFileUrl($certInfo['idcard_img']);?>" width="175">
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" >运营者身份证反面照片</th>
                                        <td >
                                            <a class="image-popup" href="<?php echo getFileUrl($certInfo['idcard_img_v']);?>">
                                                <img class="img-fluid"  src="<?php echo getFileUrl($certInfo['idcard_img_v']);?>" width="175">
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" >营业执照</th>
                                        <td >
                                            <a class="image-popup" href="<?php echo getFileUrl($certInfo['com_idcard_img']);?>">
                                                <img class="img-fluid"  src="<?php echo getFileUrl($certInfo['com_idcard_img']);?>" width="175">
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php }?>
        </div>
    </div>
</div>
<div style="height:2rem;"></div>
<script src="<?php echo $coreAssetsUrl;?>/libs/magnific-popup/jquery.magnific-popup.min.js"></script>
<script>
var reloadurl = "<?php echo SiteUrl::certorg();?>";
$(document).ready(function(){
    var form = layui.form;
    form.on('submit(certuser)',
        function(data) {
            if($("input[name='cert_info[idcard_img]']").val()=='')
            {
                message('请上传身份证正面照片');
                return false;
            }
            if($("input[name='cert_info[idcard_img_v]']").val()=='')
            {
                message('请上传身份证反面照片');
                return false;
            }
            if($("input[name='cert_info[com_idcard_img]']").val()=='')
            {
                message('请上传营业执照照片');
                return false;
            }
            var loading = showLoad('正在请求，请稍候...');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/cert",
                data:$.extend(data.field, {cert_type:com_cert_type_id,request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer_mobile.close(loading);
                    if (res.error == 0) {
                        messageLocation(res.msg,reloadurl,3000)
                    } else {
                        message(res.msg);
                    }
                }
            });
            return false;
        }
    );

    $(document).on("click", "#delCert", function(){
        var loading = showLoad('正在请求，请稍候...');
        $.ajax({
            type: "POST",
            url:api_url+"user/delcert",
            data:{cert_type:com_cert_type_id,request_from:request_from},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                layer_mobile.close(loading);
                if (res.error == 0) {
                    messageLocation(res.msg,reloadurl,3000)
                } else {
                    message(res.msg);
                }
            }
        });
    })
    $('.image-popup').magnificPopup({type:"image",closeOnContentClick:!0,closeBtnInside:!1,fixedContentPos:!0,mainClass:"mfp-no-margins mfp-with-zoom",image:{verticalFit:!0},zoom:{enabled:!0,duration:300}})
})
</script>
