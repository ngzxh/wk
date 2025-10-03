<?php
use yii\widgets\ActiveForm;
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<link href="<?php echo $assetsUrl;?>/libs/magnific-popup/magnific-popup.css" rel="stylesheet" type="text/css" />
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">认证信息</h4>
                <p class="text-muted mb-4"></p>
                <div class="table-responsive">
                    <?php if($model->cert_type==getSysconfigValue('user_cert_type_id')){?>
                    <table class="table table-nowrap mb-0">
                        <tbody>
                            <tr>
                                <th scope="row" class="col-md-2">姓名 :</th>
                                <td><?php echo $certInfo['real_name'];?></td>
                            </tr>
                            <tr>
                                <th scope="row" >身份证号 :</th>
                                <td><?php echo $certInfo['idcard_no'];?></td>
                            </tr>
                            <tr>
                                <th scope="row" >身份证正面照片 :</th>
                                <td >
                                    <a class="image-popup" href="<?php echo getFileUrl($certInfo['idcard_img']);?>">
                                        <img class="img-fluid"  src="<?php echo getFileUrl($certInfo['idcard_img']);?>" width="175">
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" >身份证反面照片 :</th>
                                <td >
                                    <a class="image-popup" href="<?php echo getFileUrl($certInfo['idcard_img_v']);?>">
                                        <img class="img-fluid"  src="<?php echo getFileUrl($certInfo['idcard_img_v']);?>" width="175">
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <?php }?>
                    <?php if($model->cert_type==getSysconfigValue('com_cert_type_id')){?>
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
                    <?php }?>
                </div>
            </div>
        </div>
        <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'layui-form form-horizontal'], 'enableClientValidation' => false]); ?>

        <?php
            echo $form->field($model, 'process_result', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','lay-verify'=>'required','lay-verType'=>'tips','autocomplete'=>'off','onchange'=>'switchDes(this)'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->dropDownList(getSysconfigValue('cert_process_result'), ['prompt'=>'请选择']);
        ?>
        <?php
            echo $form->field($model, 'reason', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row ','style'=>'display:none;','id'=>'reasonbox'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->textarea(['style'=>'height:70px;']);
        ?>
        <div class="mb-3 row" hidden="">
            <button class="btn btn-primary waves-effect waves-light" lay-filter="modal-form-submit" id="modal-form-submit" lay-submit="" >提交</button>
        </div>
       <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>
<script src="<?php echo $assetsUrl;?>/libs/magnific-popup/jquery.magnific-popup.min.js"></script>
<script>
    $(document).ready(function(){
        $('.image-popup').magnificPopup({type:"image",closeOnContentClick:!0,closeBtnInside:!1,fixedContentPos:!0,mainClass:"mfp-no-margins mfp-with-zoom",image:{verticalFit:!0},zoom:{enabled:!0,duration:300}})

    })
    function switchDes(obj)
    {
        if($(obj).val()==2)
        {
            $('#reasonbox').show();
        }
        else
        {
            $('#reasonbox').hide();
        }
    }
</script>