<?php
use app\assets\CoreAsset;
use app\assets\PluginsAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<script>
var app_url = '<?php echo APP_URL;?>';
</script>
<script src="<?php echo $pluginsUrl;?>/pdfh5/js/pdf.js" type="text/javascript" charset="utf-8"></script>
<script src="<?php echo $pluginsUrl;?>/pdfh5/js/pdf.worker.js" type="text/javascript" charset="utf-8"></script>
<script src="<?php echo $assetsUrl;?>/libs/jquery/jquery-3.4.1.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/pdfh5/js/pdfh5.js" type="text/javascript" charset="utf-8"></script>
<style>
#showpdf .viewerContainer{overflow-x:hidden !important;}
#showpdf .viewerContainer img{max-width:100%;}
#showpdf .viewerContainer .pageContainer{margin:0 auto;}
.previewimg{width:100%;text-align:center;}
.previewimg img{max-width:95%;}
.nopreview{text-align:center;width:100%;top:50%;transform:translateY(-50%);position: absolute;}
</style>
<div>
    <?php if(in_array(fileext($file),['jpg','jpeg','png','bmp','gif'])){ ?>
        <div class="previewimg"><img src="<?php echo $file;?>" class="mx-auto d-block" ></div>
    <?php }else if(fileext($file)=='pdf'){ ?>
        <div id="showpdf"></div>
    <?php }else{ ?>
        <p  class="nopreview">暂未生成预览</p>
    <?php }?>
</div>
<script>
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
    $('#showpdf .viewerContainer').css({'max-height':height*0.9})
}
</script>
