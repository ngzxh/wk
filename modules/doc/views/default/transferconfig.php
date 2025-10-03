<?php
use app\models\ContentModel;
use app\common\components\FormElements;
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">

        <div class="card main-wrapper">
            <div class="card-body">
                <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">音视频文件预览时间</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="transfer[mediatime]" autocomplete="off" value="<?php echo $config['mediatime'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：设置文件预览时长</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">音视频文件预览时间类型</label>
                    <div class="col-md-5">
                        <select class="form-select" data-dselect-clearable="true" name="transfer[mediatime_type]">
                            <option value="">请选择</option>
                            <?php if(is_array(Yii::$app->controller->mediaTimeTypes))foreach(Yii::$app->controller->mediaTimeTypes as $k=>$v){?>
                                <option value="<?php echo $k;?>" <?php if($config['mediatime_type']==$k){?> selected <?php }?>><?php echo $v;?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">启用全媒体预览</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-previewfullmedia" type="checkbox" switch="success" class="row-switch" name="transfer[previewfullmedia]" <?php if($config['previewfullmedia']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-previewfullmedia" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后前台可预览完整音视频文件</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">最多转换页数</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="transfer[transfermaxpage]" autocomplete="off" value="<?php echo $config['transfermaxpage'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档最多转换这么多页，启用全页转码时，该项应留空或设为0</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">转换页数数量</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="transfer[transferpage]" autocomplete="off" value="<?php echo $config['transferpage'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：开启后文档转换这么多页</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">转换页数类型</label>
                    <div class="col-md-5">
                        <select class="form-select" data-dselect-clearable="true" name="transfer[transferpage_type]">
                            <option value="">请选择</option>
                            <?php if(is_array(Yii::$app->controller->transferPageTypes))foreach(Yii::$app->controller->transferPageTypes as $k=>$v){?>
                                <option value="<?php echo $k;?>" <?php if($config['transferpage_type']==$k){?> selected <?php }?>><?php echo $v;?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">启用全页转码</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-fullpage" type="checkbox" switch="success" class="row-switch" name="transfer[fullpage]" <?php if($config['fullpage']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-fullpage" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后转换器将转换文件所有页面</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">转码超时时间</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="transfer[timeout]" autocomplete="off" value="<?php echo $config['timeout'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：设置单个文档转码超时时间(秒)</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">预览页数</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="transfer[previewmaxpage]" autocomplete="off" value="<?php echo $config['previewmaxpage'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：设置文档未被购买时预览页数，该值不应大于转换页数</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">预览页数类型</label>
                    <div class="col-md-5">
                        <select class="form-select" data-dselect-clearable="true" name="transfer[previewmaxpage_type]">
                            <option value="">请选择</option>
                            <?php if(is_array(Yii::$app->controller->transferPageTypes))foreach(Yii::$app->controller->transferPageTypes as $k=>$v){?>
                                <option value="<?php echo $k;?>" <?php if($config['previewmaxpage_type']==$k){?> selected <?php }?>><?php echo $v;?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">启用全页预览</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-previewfullpage" type="checkbox" switch="success" class="row-switch" name="transfer[previewfullpage]" <?php if($config['previewfullpage']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-previewfullpage" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后前台用户可以预览所有内容</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">获取文档文字内容</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-gettext" type="checkbox" switch="success" class="row-switch" name="transfer[gettext]" <?php if($config['gettext']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-gettext" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后转换过程中获取文档文字内容</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">获取文字内容长度</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="transfer[textlength]" autocomplete="off" value="<?php echo $config['textlength'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：设置后获取该长度文字内容，留空将会完全获取</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">摘要内容文字长度</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="transfer[desclength]" autocomplete="off" value="<?php echo $config['desclength'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：设置后截取该长度文字作为网页摘要内容</div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">启用压缩包预览</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-previewpack" type="checkbox" switch="success" class="row-switch" name="transfer[previewpack]" <?php if($config['previewpack']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-previewpack" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后前台用户可以预览压缩包中的内容</div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">压缩包预览格式</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="transfer[packexts]" autocomplete="off" value="<?php echo $config['packexts'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：设置压缩包内部文件支持预览的文件格式，多种格式请用'|'分隔</div>
                    </div>
                </div>





                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">转换服务</label>
                    <?php echo FormElements::radio($transTypes,$config['trans_type'],"name='transfer[trans_type]'  class='form-check-input' ",0);?>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：腾讯云/阿里云仅能转成图片</div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">转换目标格式</label>
                    <?php echo FormElements::radio($distTypes,$config['dist_type'],"name='transfer[dist_type]'  class='form-check-input' ",0);?>
                    <div class="text-muted col-sm-auto input-word-aux" ></div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">PPT转图片</label>
                    <div class="col-sm-auto">
                        <input  value="1"  id="switch-pptimage" type="checkbox" switch="success" class="row-switch" name="transfer[pptimage]" <?php if($config['pptimage']){?> checked <?php }?>>
                        <label class="switch-check-label mt10" for="switch-pptimage" data-on-label="开启" data-off-label="关闭"></label>
                    </div>
                    <div class="text-muted col-sm-auto input-word-aux" >提示：开启后PPT会转成图片，转换服务“腾讯云”需要配齐参数，可以不勾选</div>
                </div>

                <div id="remotebox" style="<?php echo $config['trans_type']=='local'||$config['trans_type']==''?'display:none;':'';?>">
                    <div class="mb-3 row">
                        <div class="col-xl-12">
                            <div>
                                <div class="card-body" style="padding:1.25rem 0;">
                                    <h4 class="card-title">云转换设置</h4>
                                    <p class="card-title-desc">
                                        <!-- 1.知沃云是本地转换器的助推器，用于提升转换成功率<br>-->
                                        1.阿里云需开通OSS<br>
                                        2.腾讯云需开通COS<br>
                                        3.云转换仅能转成图片，支持主流的文档格式，不依赖本地转换，会产生转换费用<br>
                                        4.云转换使用的bucket不能与存储文档的bucket相同<br>
                                        5.腾讯云需开通数据万象服务，阿里云需开通智能媒体管理IMM
                                    </p>
                                    <!-- Nav tabs -->
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li class="nav-item" style="display:none;">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#kiivo" role="tab"  id="kiivo_tab">
                                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                                <span class="d-none d-sm-block">知沃云</span>
                                            </a>
                                        </li>
                                        <li class="nav-item" >
                                            <a class="nav-link" data-bs-toggle="tab" href="#tencent" role="tab" id="tencent_tab">
                                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                                <span class="d-none d-sm-block">云转换</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <!-- Tab panes -->
                                    <div class="tab-content p-3 text-muted">
                                        <div class="tab-pane active" id="kiivo" role="tabpanel" >
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">知沃云转换URL</label>
                                                <div class="col-md-5">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" name="transfer[cloudurl]" autocomplete="off" value="<?php echo $config['cloudurl'];?>" >
                                                    </div>
                                                    <div class="text-muted col-sm-auto input-word-aux" ></div>
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">知沃云转换密码</label>
                                                <div class="col-md-5">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" name="transfer[cloudpwd]" autocomplete="off" value="<?php echo $config['cloudpwd'];?>" >
                                                    </div>
                                                    <div class="text-muted col-sm-auto input-word-aux" ></div>
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">知沃云PPT转图片</label>
                                                <div class="col-sm-auto">
                                                    <input  value="1"  id="switch-pptimg" type="checkbox" switch="success" class="row-switch" name="transfer[pptimg]" <?php if($config['pptimg']){?> checked <?php }?>>
                                                    <label class="switch-check-label mt10" for="switch-pptimg" data-on-label="开启" data-off-label="关闭"></label>
                                                </div>
                                                <div class="text-muted col-sm-auto input-word-aux" >提示：开启后PPT会转成图片</div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="tencent" role="tabpanel">
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">Access Key ID</label>
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="transfer[OSS_ACCESS_KEY]" autocomplete="off" value="<?php echo $config['OSS_ACCESS_KEY'];?>" >
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">Access Key Secret</label>
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="transfer[OSS_ACCESS_SECRET]" autocomplete="off" value="<?php echo $config['OSS_ACCESS_SECRET'];?>" >
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">EndPoint</label>
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="transfer[OSS_ENDPOINT]" autocomplete="off" value="<?php echo $config['OSS_ENDPOINT'];?>">
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">Internal EndPoint</label>
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="transfer[OSS_INTERNAL_ENDPOINT]" autocomplete="off" value="<?php echo $config['OSS_INTERNAL_ENDPOINT'];?>">
                                                </div>
                                                <div class="text-muted  col-md-5 input-word-aux" >提示：如果OSS服务器和网站服务器属于同一区，可以填写此项，否则请保留和EndPoint一致</div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">BUCKET</label>
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="transfer[OSS_BUCKET]" autocomplete="off" value="<?php echo $config['OSS_BUCKET'];?>">
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">区域</label>
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="transfer[OSS_REGION]" autocomplete="off" value="<?php echo $config['OSS_REGION'];?>">
                                                </div>
                                                <div class="text-muted  col-md-5 input-word-aux" >提示：用于腾讯云COS（例如：ap-nanjing）</div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label  class="col-md-2 col-form-label">启用内网通信</label>
                                                <div class="col-sm-auto">
                                                    <input  value="1"  id="switch-internal" type="checkbox" switch="success" class="row-switch" name="transfer[OPEN_INTERNAL]"  <?php if($config['OPEN_INTERNAL']){?> checked <?php }?>>
                                                    <label class="switch-check-label mt10" for="switch-internal" data-on-label="是" data-off-label="否"></label>
                                                </div>
                                                <div class="text-muted col-sm-auto input-word-aux" >提示：如果云服务器与OSS处于一个地区，可以开启此项来减少OSS流量消耗</div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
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
            <!-- end card body -->
        </div>
    </div>
</div>
<script>
var trans_type = '<?php echo $config['trans_type'];?>';
$(document).ready(function() {

    if(trans_type=='localkiivo')
    {
        $('#kiivo_tab').removeClass('active');
        $('#tencent_tab').removeClass('active');
        $('#kiivo').removeClass('active');
        $('#tencent').removeClass('active');
        $('#kiivo_tab').addClass('active');
        $('#kiivo').addClass('active');
    }
    else if(trans_type=='tencent'||trans_type=='ali')
    {
        $('#kiivo_tab').removeClass('active');
        $('#tencent_tab').removeClass('active');
        $('#kiivo').removeClass('active');
        $('#tencent').removeClass('active');
        $('#tencent_tab').addClass('active');
        $('#tencent').addClass('active');
    }

    $("input[type='radio'][name='transfer[trans_type]']").change(function() {
        if($(this).val()!='local')
        {
            $('#remotebox').show();
            if($(this).val()=='localkiivo')
            {
                $('#kiivo_tab').removeClass('active');
                $('#tencent_tab').removeClass('active');
                $('#kiivo').removeClass('active');
                $('#tencent').removeClass('active');
                $('#kiivo_tab').addClass('active');
                $('#kiivo').addClass('active');
            }
            else if($(this).val()=='tencent'||$(this).val()=='ali')
            {
                $('#kiivo_tab').removeClass('active');
                $('#tencent_tab').removeClass('active');
                $('#kiivo').removeClass('active');
                $('#tencent').removeClass('active');
                $('#tencent_tab').addClass('active');
                $('#tencent').addClass('active');
            }
        }
        else
        {
            $('#remotebox').hide();
        }
    });
});
</script>

