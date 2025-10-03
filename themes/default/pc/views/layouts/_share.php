<?php
use yii\helpers\Html;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<script>
var shareRootUrl = '<?php echo $pluginsUrl;?>/bdshare/api/';
$(document).ready(function(){
    if(openposter==0)
    {
        $('.doshare').each(function(){
            $(this).parent().addClass('bdsharebuttonbox');
        })
        window._bd_share_config={"common":{"bdSnsKey":{},"bdText":"","bdMini":"2","bdMiniList":false,"bdPic":"","bdStyle":"4","bdSize":"16"},"share":{}};with(document)0[(getElementsByTagName('head')[0]||body).appendChild(createElement('script')).src=shareRootUrl+'js/share.js?v=89860593.js?cdnversion='+~(-new Date()/36e5)];

    }
    else
    {
        //启用海报
    }
})
</script>