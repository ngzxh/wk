<?php
use app\assets\CoreAsset;
use app\assets\PluginsAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<script src="<?php echo $assetsUrl;?>/libs/jquery/jquery-3.4.1.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/pdfh5/js/pdf.js" type="text/javascript" charset="utf-8"></script>
<script src="<?php echo $pluginsUrl;?>/pdfh5/js/pdf.worker.js" type="text/javascript" charset="utf-8"></script>
<script src="<?php echo $pluginsUrl;?>/pdfh5/js/pdfh5.js" type="text/javascript" charset="utf-8"></script>
<style>
#showpdf .viewerContainer{overflow-x:hidden !important;max-height:500px;}
#showpdf .viewerContainer img{max-width:100%;}
#showpdf .viewerContainer .pageContainer{margin:0 auto;}
</style>
<div class="row previewdocbox">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">
                <div class="pt-3">
                    <div class="row justify-content-center">
                        <div class="col-xl-8">
                            <div>
                                <?php if(!empty($name)){?>
                                <div class="text-center">
                                    <h4 style="font-weight: bold"><?php echo $name;?></h4>
                                </div>
                                <?php }?>
                                <hr>
                                <div class="my-5">
                                    <?php if(in_array(fileext($file),['jpg','jpeg','png','bmp','gif'])){ ?>
                                    <div style="width:100%;text-align:center;"><img src="<?php echo $file;?>" class="mx-auto d-block" style="max-width:100%;"></div>
                                    <?php }else if(fileext($file)=='pdf'){ ?>
                                    <div id="showpdf" style="overflow-x:hidden;"></div>
                                    <?php }else{ ?>
                                    <p class="text-center">暂未生成预览</p>
                                    <?php }?>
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
if($('#showpdf').length>0)
{
    var pdfh5 = new Pdfh5('#showpdf', {
        pdfurl: "<?php echo $file;?>"
    });
}
</script>
