<?php
use app\assets\CoreAsset;
use app\assets\PluginsAsset;
use app\assets\PcAsset;
$pcasset = PcAsset::register($this);
$pcassetsUrl = $pcasset->baseUrl;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<script>
var app_url = '<?php echo APP_URL;?>';
</script>
<link rel="stylesheet" type="text/css" href="<?php echo $pcassetsUrl;?>/css/iconfont.css" />
<link rel="stylesheet" type="text/css" href="<?php echo $pcassetsUrl;?>/css/cus.css" />
<script src="<?php echo $assetsUrl;?>/libs/jquery/jquery-3.4.1.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/pdfh5/js/pdf.js" type="text/javascript" charset="utf-8"></script>
<script src="<?php echo $pluginsUrl;?>/pdfh5/js/pdf.worker.js" type="text/javascript" charset="utf-8"></script>
<script src="<?php echo $pluginsUrl;?>/pdfh5/js/pdfh5.js" type="text/javascript" charset="utf-8"></script>
<script src="<?php echo $pluginsUrl;?>/jstree/jstree.js"></script>
<link href="<?php  echo $pluginsUrl;?>/jstree/themes/default/style.css" rel="stylesheet"/>
<style>
#packtree{font-size:12px;}
#showpdf .viewerContainer{overflow-x:hidden !important;max-height:500px;}
#showpdf .viewerContainer img{max-width:100%;}
#showpdf .viewerContainer .pageContainer{margin:0 auto;}
.previewimg{width:100%;text-align:center;}
.previewimg img{max-width:95%;}
.nopreview{text-align:center;width:70%;top:50%;transform:translateY(-50%);position: absolute;}
</style>
<div class="row previewdocbox">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">
                <div class="pt-3">
                    <div class="row">
                        <div style="width:30%;height:100%;background:#eeeeee;float:left;overflow-y:auto;" id="packtree">
                            <?php echo $tree;?>
                        </div>
                        <div  style="width:70%;float:left;">
                            <div class="my-5" id="perviewbox">
                                <?php if(in_array(fileext($file),['jpg','jpeg','png','bmp','gif'])){ ?>
                                    <div class="previewimg"><img src="<?php echo $file;?>" class="mx-auto d-block" ></div>
                                <?php }else if(fileext($file)=='pdf'){ ?>
                                    <div id="showpdf"></div>
                                <?php }else{ ?>
                                    <p  class="nopreview">暂未生成预览</p>
                                <?php }?>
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
//美化压缩包结构
$('#packtree').jstree();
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

if($('#showpdf').length>0)
{
    <?php if(!empty($watermark)){?>
    var pdfh5 = new Pdfh5('#showpdf', {
        pdfurl: "<?php echo $file;?>",
        logo:{src:"<?php echo $watermark;?>",x:200,y:300,width:150,height:50},
    });
    <?php }else{ ?>
    var pdfh5 = new Pdfh5('#showpdf', {
        pdfurl: "<?php echo $file;?>"
    });
    <?php } ?>
    var height = $(window).height();
    $('#showpdf .viewerContainer').css({'max-height':height-50})
}

//预览压缩包内容
$(document).on("click", ".previewpackfile2", function(){
    var md5 = $(this).data('md5');
    $.get(app_url+'previewpackfile/',{md5:md5},function(result) {
        var data = result.data;
        if(data.ext=='jpg'||data.ext=='jpeg'||data.ext=='png'||data.ext=='gif'||data.ext=='bmp')
        {
            var html = '<div class="previewimg"><img src="'+data.file+'" class="mx-auto d-block" ></div>';
        }
        else if(data.ext=='pdf')
        {
            var html = ' <div id="showpdf"></div>';
        }
        else
        {
            var html = '<p  class="nopreview">暂未生成预览</p>';
        }
        $('#perviewbox').html(html);
        //渲染PDF
        if($('#showpdf').length>0)
        {
            if(data.watermark!=''&&data.watermark!=null)
            {
                var pdfh5 = new Pdfh5('#showpdf', {
                    pdfurl: data.file,
                    logo:{src:data.watermark,x:200,y:300,width:150,height:50},
                });
            }
            else
            {
                var pdfh5 = new Pdfh5('#showpdf', {
                    pdfurl: data.file
                });
            }

            var height = $(window).height();
            $('#showpdf .viewerContainer').css({'max-height':height-50})
        }
    })
})


</script>
