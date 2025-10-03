<?php
use app\assets\CoreAsset;
use app\assets\PluginsAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<link href="<?php echo $pluginsUrl;?>/viewdoc/css/base.min.css"  rel="stylesheet" >
<link href="<?php echo $pluginsUrl;?>/viewdoc/css/fancy.min.css"  rel="stylesheet" >
<link href="<?php echo $pluginsUrl;?>/jstree/themes/default/style.css" rel="stylesheet"/>
<link href="<?php echo $assetsUrl;?>/iconfont/iconfont.css"  rel="stylesheet" />
<script src="<?php echo $pluginsUrl;?>/jstree/jstree.js"></script>
<div class="row previewdocbox">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">
                <div class="pt-3">
                    <div class="row justify-content-center">
                        <div class="col-xl-8">
                            <div>
                                <div class="text-center">
                                    <h4 style="font-weight: bold"><?php echo $model->title;?></h4>
                                </div>
                                <hr>
                                <div class="text-center">
                                    <div class="row">
                                        <?php if($model->doc_type==3||$model->doc_type==4){?>
                                            <div class="col-sm-4">
                                                <div>
                                                    <p class="text-muted mb-2">类型</p>
                                                    <h5 class="font-size-15"><?php echo $model->typeOptions($model->doc_type);?></h5>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="mt-4 mt-sm-0">
                                                    <p class="text-muted mb-2">上传时间</p>
                                                    <h5 class="font-size-15"><?php echo get_date($model->create_time);?></h5>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="mt-4 mt-sm-0">
                                                    <p class="text-muted mb-2">作者昵称</p>
                                                    <h5 class="font-size-15"><?php echo $model->user->nick_name;?></h5>
                                                </div>
                                            </div>
                                        <?php }else if($model->doc_type==2){?>
                                        <div class="col-sm-3">
                                            <div>
                                                <p class="text-muted mb-2">类型</p>
                                                <h5 class="font-size-15"><?php echo $model->typeOptions($model->doc_type);?></h5>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="mt-4 mt-sm-0">
                                                <p class="text-muted mb-2">文件数量</p>
                                                <h5 class="font-size-15"><?php echo $model->doc_num;?></h5>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="mt-4 mt-sm-0">
                                                <p class="text-muted mb-2">上传时间</p>
                                                <h5 class="font-size-15"><?php echo get_date($model->create_time);?></h5>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="mt-4 mt-sm-0">
                                                <p class="text-muted mb-2">作者昵称</p>
                                                <h5 class="font-size-15"><?php echo $model->user->nick_name;?></h5>
                                            </div>
                                        </div>
                                        <?php }else{ ?>
                                        <div class="col-sm-3">
                                            <div>
                                                <p class="text-muted mb-2">格式</p>
                                                <h5 class="font-size-15"><?php echo $model->ext;?></h5>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="mt-4 mt-sm-0">
                                                <p class="text-muted mb-2">大小</p>
                                                <h5 class="font-size-15"><?php echo sizecount($model->filesize);?></h5>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="mt-4 mt-sm-0">
                                                <p class="text-muted mb-2">上传时间</p>
                                                <h5 class="font-size-15"><?php echo get_date($model->create_time);?></h5>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="mt-4 mt-sm-0">
                                                <p class="text-muted mb-2">作者昵称</p>
                                                <h5 class="font-size-15"><?php echo $model->user->nick_name;?></h5>
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>
                                </div>
                                <hr>
                                <?php if($auditLogList){?>
                                <blockquote class="blockquote font-size-14 mb-4">
                                    <div class="d-flex">
                                        <div class="me-3">
                                        </div>
                                        <div>
                                            <div class="title" style="font-weight: bold">审核提示：</div>
                                            <ul >
                                                <?php if(is_array($auditLogList))foreach($auditLogList as $k=>$auditLog){?>
                                                <li class="py-1"><?php echo ($k+1).'.'.$auditLog['log'];?></li>
                                                <?php }?>
                                            </ul>
                                        </div>
                                    </div>
                                </blockquote>
                                <?php }?>
                                <div class="my-5">
                                <?php if($model->doc_type==2){?>
                                    <?php if($model->description){?>
                                    <blockquote class="p-4 border-light border rounded mb-4">
                                        <?php echo $model->description;?>
                                    </blockquote>
                                    <?php }?>
                                    <?php if($model->thumb){?>
                                        <div class="my-5">
                                            <img src="<?php echo getFileUrl($model->thumb);?>" class="img-thumbnail mx-auto d-block">
                                            <p style="text-align: center">封面图</p>
                                        </div>
                                    <?php }?>
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#colfiles" >
                                                <span class="d-none d-sm-block">包含文档</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="tab-content p-3 text-muted">
                                        <div class="tab-pane  active " id="colfiles" >
                                            <?php echo Yii::$app->controller->beautifulTree($colfiles);?>
                                        </div>
                                    </div>
                                <?php }else if($model->doc_type==3||$model->doc_type==4){?>
                                     <div class="row justify-content-center">
                                         <?php if($model->description||$model->pan_url||$model->pan_pwd){?>
                                         <blockquote class="p-4 border-light border rounded mb-4">
                                             <?php echo $model->description;?>
                                             <?php if($model->pan_url){?>
                                                 <p>
                                                     下载地址：
                                                     <a href="<?php echo $model->pan_url;?>" target="_blank">
                                                         <?php echo $model->pan_url;?>
                                                     </a>
                                                 </p>
                                             <?php }?>
                                             <?php if($model->pan_pwd){?><p>下载密码：<?php echo $model->pan_pwd;?></p><?php }?>
                                         </blockquote>
                                         <?php }?>
                                         <?php if($model->thumb){?>
                                         <div class="my-5">
                                             <img src="<?php echo getFileUrl($model->thumb);?>" class="img-thumbnail mx-auto d-block">
                                             <p style="text-align: center">封面图</p>
                                         </div>
                                         <?php }?>
                                         <div class="text-muted font-size-14 previewcontent">
                                             <?php echo $content;?>
                                         </div>
                                     </div>
                                <?php
                                }else if($model->ext=='zip'||$model->ext=='rar'){?>
                                    <?php if($model->description){?>
                                    <blockquote class="p-4 border-light border rounded mb-4" >
                                        <?php echo $model->description;?>
                                    </blockquote>
                                    <?php }?>
                                    <?php if($model->thumb){?>
                                    <div class="my-5">
                                        <img src="<?php echo getFileUrl($model->thumb);?>" class="img-thumbnail mx-auto d-block">
                                        <p style="text-align: center">封面图</p>
                                    </div>
                                    <?php }?>
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#packtree" >
                                                <span class="d-none d-sm-block">文件结构</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#desc" >
                                                <span class="d-none d-sm-block">描述</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="tab-content p-3 text-muted">
                                        <div class="tab-pane  active " id="packtree" >
                                            <?php echo Yii::$app->controller->beautifulTree($packfiles);?>
                                        </div>
                                        <div class="tab-pane" id="desc" ><?php echo $content;?></div>
                                    </div>
                                <?php }else if($model->ext=='mp3'){?>
                                    <?php if($model->description){?>
                                    <blockquote class="p-4 border-light border rounded mb-4">
                                      <?php echo $model->description;?>
                                    </blockquote>
                                    <?php }?>
                                    <?php if($model->thumb){?>
                                    <div class="my-5">
                                        <img src="<?php echo getFileUrl($model->thumb);?>" class="img-thumbnail mx-auto d-block">
                                        <p style="text-align: center">封面图</p>
                                    </div>
                                    <?php }?>
                                    <div style="text-align: center">
                                        <audio  src="<?php echo getFileUrl(sys_auth($modelData->file,'DECODE',$modelData->hash));?>" controls="controls"  >
                                            您的浏览器不支持 audio 标签。
                                        </audio>
                                    </div>
                                <?php }else if(in_array($model->ext,['mp4','wmv','flv'])){?>
                                    <?php if($model->description){?>
                                    <blockquote class="p-4 border-light border rounded mb-4">
                                        <?php echo $model->description;?>
                                    </blockquote>
                                    <?php }?>
                                    <!-- 16:9 aspect ratio -->
                                    <div class="ratio ratio-16x9">
                                        <video  src="<?php echo getFileUrl(sys_auth($modelData->file,'DECODE',$modelData->hash));?>" controls="controls"  poster="<?php echo getFileUrl($model->thumb);?>">
                                            您的浏览器不支持 vedio 标签。
                                        </video >
                                    </div>
                                <?php }else{ ?>
                                <?php if($model->description){?>
                                    <blockquote class="p-4 border-light border rounded mb-4" >
                                        <?php echo $model->description;?>
                                    </blockquote>
                                <?php }?>
                                <?php if(!empty($h5code)&&count($h5code)>count($imgcode)){
                                    echo "<div id='h5box'>";
                                    foreach($h5code as $h5){?>
                                    <?php if(fileext($h5)=='css'){?>
                                    <link href="<?php echo getFileUrl($h5);?>"  rel="stylesheet" >
                                    <?php }else{ ?>
                                    <div class="h5unit"  data-url="<?php echo getFileUrl($h5);?>" style="text-align:center;">
                                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>
                                    </div>
                                    <?php }
                                    }
                                    echo "</div>";
                                }else if(!empty($imgcode)){
                                    echo "<div id='imgbox'>";
                                    foreach($imgcode as $img){?>
                                    <div class="imgunit" data-url="<?php echo getFileUrl($img);?>" style="text-align:center;">
                                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>
                                    </div>
                                    <?php }
                                    echo "</div>";
                                }}?>
                                </div>
                                <hr>
                            </div>
                         </div>
                    </div>
                </div>

            </div>
            <!-- end card body -->
        </div>
    </div>
</div>
<script>
function loadh5()
{
    if($('.h5unit').not('.loaded').length>0)
    {
        var unitObj =  $('.h5unit').not('.loaded').eq(0);
        $.get($(unitObj).data('url'),{},function(res){
            $(unitObj).html(res);
            $(unitObj).addClass('loaded');
            loadh5();
        })
    }

}
function loadimg()
{
    if($('.imgunit').not('.loaded').length>0)
    {
        var unitObj =  $('.imgunit').not('.loaded').eq(0);
        $.get($(unitObj).data('url'),{},function(res){
            $(unitObj).html("<img src='"+$(unitObj).data('url')+"' style='margin-top:5px;'>");
            $(unitObj).addClass('loaded');
            loadimg();
        })
    }

}
loadimg();
loadh5();
//美化压缩包结构
$('#packtree').jstree();
$('#colfiles').jstree();
$("ul.jstree-children").each(function(){
    var num = $(this).children("li").length;
    var ulobj  = $(this);
    $(ulobj).children("li").each(function(){
        if($(this).index()==num-1)
        {
            $(this).children("i").attr("style"," background-position: -131px -77px!important;background-repeat: no-repeat !important;")
        }
    })
})

$(document).on("click", ".previewpackfile1", function(){
    var md5  = $(this).data('md5');
    $.get("<?php echo Yii::$app->controller->createRealUrl('doc/packtransfer/preview');?>",{md5:md5},function(result){
        var data = result.data;
        if(data.ext=='jpg'||data.ext=='jpeg'||data.ext=='png'||data.ext=='gif'||data.ext=='bmp')
        {
            var html = "<div style='width:100%;text-align:center;'><img src='"+data.file+"' style='max-width:100%;display:inline-block;margin:0 auto;'></div>";
            layer.open({
                type: 1,
                area: ['80%', '600px'],
                title: data.name,
                content: html
            })
        }
        else if(data.ext=='pdf')
        {
            layer.open({
                type: 2,
                area: ['80%', '600px'], //宽高
                title: data.name,
                scrollbar: false,
                content: ['<?php echo Yii::$app->controller->createRealUrl('doc/packtransfer/preview');?>&file='+data.file,'no'],
            })

        }
        else
        {
            layer.msg('暂无预览内容',{time: 2000});
        }
    })

})
</script>
