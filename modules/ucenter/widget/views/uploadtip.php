<?php
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="bdtip">
    <div class="bttip-title" >温馨提示</div>
    <div class="bttip-text"  >
        <p>1、单个文件不超过<span class="red"><?php echo Yii::$app->controller->module->attconfig['file_single_size_limit'];?>MB</span></p>
        <div class="flexstart">2、支持多种文件类型：
            <span class="uploadext"><img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/s-doc.png">doc,docx</span>
            <span class="uploadext"><img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/s-ppt.png">ppt,pptx</span>
            <span class="uploadext"><img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/s-xls.png">xls,xlsx</span>
            <span class="uploadext"><img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/s-pdf.png">pdf</span>
            <?php if(in_array('jpg',$fileTypeList)||in_array('png',$fileTypeList)||in_array('jpeg',$fileTypeList)||in_array('gif',$fileTypeList)){?>
            <span class="uploadext"><img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/s-jpg.png">jpg,png,jpeg,gif</span>
            <?php }?>
            <?php if(in_array('zip',$fileTypeList)||in_array('rar',$fileTypeList)){?>
            <span class="uploadext"><img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/s-zip.png">zip,rar</span>
            <?php }?>
            <?php if(in_array('wps',$fileTypeList)||in_array('dps',$fileTypeList)||in_array('et',$fileTypeList)){?>
            <span class="uploadext"><img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/s-wps.png">wps,dps,et</span>
            <?php }?>
            <?php
            foreach($fileTypeList as $fileext){
                if(in_array($fileext,array('doc','docx','ppt','pptx','xls','xlsx','pdf','ico','jpg','png','jpeg','gif','zip','rar','wps','dps','et')))continue;
                echo ' <span class="uploadext"><img class="doc1"  src="'.$assetsUrl.'/images/icon/s-'.$fileext.'.png">'.$fileext.'</span>';
            }?>
        </div>
        <p>3、上传涉及侵权内容的文件我们有权利在不通知用户的情况下进行删除</p>
        <?php if($init_limit_day>0){?>
        <p>4、您今天还可以发布<span class="red" id="bottomnum"><?php echo $upload_limit_day;?></span>份内容</p>
        <p class="rule_tips">
            5、严禁上传任何违反法律法规及在未经授权情况下涉嫌侵权的文件。详见
            <a class="rulecolor" href="<?php echo SiteUrl::page(getSysconfigValue('user_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>用户协议》</a>
        </p>
        <?php }else{?>
        <p class="rule_tips">
            4、严禁上传任何违反法律法规及在未经授权情况下涉嫌侵权的文件。详见
            <a class="rulecolor" href="<?php echo SiteUrl::page(getSysconfigValue('user_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>用户协议》</a>
        </p>
        <?php }?>
    </div>
</div>
