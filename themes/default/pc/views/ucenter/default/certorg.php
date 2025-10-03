<?php
use app\common\components\SiteUrl;
use app\assets\PcAsset;
use app\assets\CoreAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$coreAsset = CoreAsset::register($this);
$coreAssetsUrl = $coreAsset->baseUrl;
$this->title = $title;
?>
<link href="<?php echo $coreAssetsUrl;?>/libs/magnific-popup/magnific-popup.css" rel="stylesheet" type="text/css" />
<div class="main-con shezi w1060">
    <div class="row fenxiao m-20">
        <div class="col-xl-12">
            <h4 class="card-title">企业认证</h4>
            <!-- 认证 -->
            <div class="layui-tab-item gerenz gerr qyrz layui-show" >
                    <?php if(empty($certModel)){?>
                    <blockquote class="layui-elem-quote">
                        以下信息仅用于保障双方权益，我们不会公开或者泄露此信息
                    </blockquote>
                    <?php }else{ ?>
                    <blockquote class="layui-elem-quote">
                        <?php if($certModel->process_result==0){?>
                        <span class="daishen"><i class="fas fa-clock" style="font-size:14px;"></i>待审核</span>
                        <?php }else if($certModel->process_result==1){?>
                         <span class="daishen" style="color:#5FB878"><i class="fas fa-check-circle" style="font-size:14px;"></i>已认证</span>
                        <?php }else if($certModel->process_result==2){?>
                        <span class="daishen" style="color:#ff0000"><i class="fas fa-exclamation-circle" style="font-size:14px;"></i>认证失败<?php echo $certModel->reason?'（'.$certModel->reason.'）':'';?></span>
                        <a href="javascript:;"><span class="layui-badge layui-bg-orange" id="delCert">重新认证</span></a>
                        <?php }?>
                    </blockquote>
                    <?php }?>
                    <?php if(empty($certModel)){?>
                    <form id="w0" class="layui-form"  method="post" onsubmit="return false;">
                        <div class="layui-form-item  required flexstart">
                            <label class="layui-form-label inline-form-label" >公司名称</label>
                            <div class="layui-input-inline">
                                <input type="text"  class="layui-input" name="cert_info[com_name]"  lay-verify="required" placeholder="公司名称" autocomplete="off" aria-invalid="false" value="">
                            </div>
                        </div>
                        <div class="layui-form-item  required flexstart">
                            <label class="layui-form-label inline-form-label" >统一社会信用代码</label>
                            <div class="layui-input-inline">
                                <input type="text" class="layui-input" name="cert_info[com_no]"  lay-verify="required" placeholder="统一社会信用代码" autocomplete="off" aria-invalid="false" value="">
                            </div>
                        </div>
                        <div class="layui-form-item  required flexstart">
                            <label class="layui-form-label inline-form-label" >运营者姓名</label>
                            <div class="layui-input-inline">
                                <input type="text"  class="layui-input" name="cert_info[real_name]"  lay-verify="required" placeholder="真实姓名" autocomplete="off" aria-invalid="false" value="">
                            </div>
                        </div>
                        <div class="layui-form-item required flexstart">
                            <label class="layui-form-label inline-form-label" >运营者身份证号</label>
                            <div class="layui-input-inline">
                                <input type="text"  class="layui-input" name="cert_info[idcard_no]"  lay-verify="required" placeholder="身份证号" autocomplete="off" aria-invalid="false" value="">
                            </div>
                        </div>
                        <div class="form-group layui-form-item  required flexstart">
                            <label class="layui-form-label" >运营者身份证正面照</label>
                            <div>
                                <?php  echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>6,'buttonDivClass'=>'upimgbtn','defaultImage'=>'','fileSingleSizeLimit'=>1024*1024],'containerClass'=>'renupload','imageBlockClass'=>' ','fixStyle'=>'width: 178px;height:120px;top: 20px !important;left: 20px !important;','imageClass'=>'img-responsive img-thumbnail cus-img','delIconClass'=>'iconfont icon-jianshao1','chooseButtonClass'=>['class'=>'layui-btn layui-btn-primary'],'name'=>'cert_info[idcard_img]','id'=>'idcard_img']);?>
                            </div>
                            <ol class="tips1">
                                <li>1.请提供最新的身份证正面照</li>
                                <li>2.上传文件需完整、清晰、无涂抹</li>
                                <li>3.支持jpg、jpeg、png格式，大小不超过1MB</li>
                                <li>注:您的证件信息仅供资质审核使用，我们将严格保密，请放心上传</li>
                            </ol>
                        </div>
                        <div class="form-group layui-form-item  required flexstart">
                            <label class="layui-form-label" >运营者身份证反面照</label>
                            <div>
                                <?php  echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>6,'buttonDivClass'=>'upimgbtn','defaultImage'=>'','fileSingleSizeLimit'=>1024*1024],'containerClass'=>'renupload','imageBlockClass'=>' ','fixStyle'=>'width: 178px;height:120px;top: 20px !important;left: 20px !important;','imageClass'=>'img-responsive img-thumbnail cus-img','delIconClass'=>'iconfont icon-jianshao1','chooseButtonClass'=>['class'=>'layui-btn layui-btn-primary'],'name'=>'cert_info[idcard_img_v]','id'=>'idcard_img_v']);?>
                            </div>
                            <ol class="tips1">
                                <li>1.请提供最新的身份证反面照</li>
                                <li>2.上传文件需完整、清晰、无涂抹</li>
                                <li>3.支持jpg、jpeg、png格式，大小不超过1MB</li>
                                <li>注:您的证件信息仅供资质审核使用，我们将严格保密，请放心上传</li>
                            </ol>
                        </div>
                        <div class="form-group layui-form-item  required flexstart">
                            <label class="layui-form-label" >营业执照</label>
                            <div>
                                <?php  echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>6,'buttonDivClass'=>'upimgbtn qye','defaultImage'=>'','fileSingleSizeLimit'=>1024*1024],'containerClass'=>'renupload','imageBlockClass'=>' ','fixStyle'=>'width: 178px;height:120px;top: 20px !important;left: 20px !important;','imageClass'=>'img-responsive img-thumbnail cus-img','delIconClass'=>'iconfont icon-jianshao1','chooseButtonClass'=>['class'=>'layui-btn layui-btn-primary'],'name'=>'cert_info[com_idcard_img]','id'=>'com_idcard_img']);?>
                            </div>
                            <ol class="tips1">
                                <li>1.请提供最新的营业执照</li>
                                <li>2.上传文件需完整、清晰、无涂抹</li>
                                <li>3.支持jpg、jpeg、png格式，大小不超过1MB</li>
                                <li>注:您的证件信息仅供资质审核使用，我们将严格保密，请放心上传</li>
                            </ol>
                        </div>
                        <div class="layui-form-item">
                            <button class="layui-btn blue-btn" lay-submit lay-filter="certuser">提交认证</button>
                        </div>
                    </form>
                    <?php }else{ ?>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">认证信息</h4>
                                <p class="text-muted mb-4"></p>
                                <div class="table-responsive">
                                    <table class="table table-nowrap mb-0">
                                        <tbody>
                                            <tr>
                                                <th scope="row" class="col-md-2">公司名称 :</th>
                                                <td><?php echo $certInfo['com_name'];?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row" class="col-md-2">统一社会信用代码 :</th>
                                                <td><?php echo $certInfo['com_no'];?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row" class="col-md-2">运营者姓名 :</th>
                                                <td><?php echo $certInfo['real_name'];?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row" >运营者身份证号 :</th>
                                                <td><?php echo $certInfo['idcard_no'];?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row" >运营者身份证正面照片 :</th>
                                                <td >
                                                    <a class="image-popup" href="<?php echo getFileUrl($certInfo['idcard_img']);?>">
                                                        <img class="img-fluid"  src="<?php echo getFileUrl($certInfo['idcard_img']);?>" width="175">
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row" >运营者身份证反面照片 :</th>
                                                <td >
                                                    <a class="image-popup" href="<?php echo getFileUrl($certInfo['idcard_img_v']);?>">
                                                        <img class="img-fluid"  src="<?php echo getFileUrl($certInfo['idcard_img_v']);?>" width="175">
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row" >营业执照 :</th>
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
</div>
<!-- end main content-->
<script src="<?php echo $coreAssetsUrl;?>/libs/magnific-popup/jquery.magnific-popup.min.js"></script>
<script>
$(document).ready(function(){
    var layer = layui.layer
        ,form = layui.form;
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
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/cert",
                data:$.extend(data.field, {cert_type:com_cert_type_id,request_from:request_from}),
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
            return false;
        }
    );

    $(document).on("click", "#delCert", function(){
        var loading = commonLoading();
        $.ajax({
            type: "POST",
            url:api_url+"user/delcert",
            data:{cert_type:com_cert_type_id,request_from:request_from},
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
    })
    $('.image-popup').magnificPopup({type:"image",closeOnContentClick:!0,closeBtnInside:!1,fixedContentPos:!0,mainClass:"mfp-no-margins mfp-with-zoom",image:{verticalFit:!0},zoom:{enabled:!0,duration:300}})
})
</script>
