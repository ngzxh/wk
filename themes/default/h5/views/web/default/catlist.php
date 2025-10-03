<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\assets\PluginsAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
Yii::$app->controller->keywords = $keywords;
Yii::$app->controller->description = $description;
?>

<?php if(Yii::$app->controller->module->docconfig['catlevel']==1){?>
<div class="container flexbetwen astart" style="min-height: 90vh;">
    <div class="wrapper"  style="width:100%;padding-left:0;">
        <div class="section">
            <?php if(is_array($menuList))foreach($menuList as $k=>$menu){?>
             <div class="menu-item"><a href="<?php echo $menu['url'];?>" style="width:85%;"><?php echo $menu['title'];?></a></div>
            <?php }?>
        </div>
    </div>
</div>
<?php }?>

<?php if(Yii::$app->controller->module->docconfig['catlevel']==2){?>
<div class="container flexbetwen astart" style="min-height: 90vh;">
    <nav>
        <?php if(is_array($menuList))foreach($menuList as $k=>$menu){?>
        <a href="#section<?php echo $menu['cat_id'];?>" class="<?php if($k==0){?> current <?php }?>"><?php echo $menu['title'];?></a>
        <?php }?>
    </nav>
    <div class="wrapper">
        <?php if(is_array($menuList))foreach($menuList as $k=>$menu){?>
        <div class="section"  id="section<?php echo $menu['cat_id'];?>">
            <h1><a href="<?php echo $menu['url'];?>"><?php echo $menu['title'];?></a></h1>
            <?php if(!empty($menu['childs'])){?>
            <div class="rightblock">
                <?php foreach($menu['childs']  as $submenu){?>
                <div class="menu-item"><a href="<?php echo $submenu['url'];?>"><?php echo $submenu['title'];?></a></div>
                <?php }?>
            </div>
            <?php }?>
        </div>
        <?php }?>
    </div>
</div>
<?php }?>
<?php if(Yii::$app->controller->module->docconfig['catlevel']==3){?>
<div class="container flexbetwen astart">
    <nav>
        <?php if(is_array($menuList))foreach($menuList as $k=>$menu){?>
        <a href="#section<?php echo $menu['cat_id'];?>" class="<?php if($k==0){?> current <?php }?>"><?php echo $menu['title'];?></a>
        <?php }?>
    </nav>
    <div class="wrapper lanm" style="min-height: 90vh;">
        <?php if(is_array($menuList))foreach($menuList as $k=>$menu){?>
        <div class="section"  id="section<?php echo $menu['cat_id'];?>">
            <?php if(!empty($menu['childs'])&&is_array($menu['childs'])){ foreach($menu['childs']  as $submenu){?>
            <h1><a href="<?php echo $submenu['url'];?>"><?php echo $submenu['title'];?></a></h1>
            <div class="rightblock">
                <?php if(!empty($submenu['childs'])){ ?>
                <?php if(is_array($submenu['childs']))foreach($submenu['childs']  as $thirdmenu){?>
                     <div class="menu-item"><a href="<?php echo $thirdmenu['url'];?>"><?php echo $thirdmenu['title'];?></a></div>
                <?php }}else{ ?>
                    <div class="menu-item"><a href="<?php echo $submenu['url'];?>"><?php echo $submenu['title'];?></a></div>
                <?php }?>
            </div>
            <?php }}else{ ?>
            <h1><a href="<?php echo $menu['url'];?>"><?php echo $menu['title'];?></a></h1>
            <?php } ?>
        </div>
        <?php }?>
    </div>
</div>
<?php }?>
<?php
$this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/h5/views/layouts/_nav.php');$this->endContent();
?>
<script src="<?php echo $assetsUrl;?>/js/cagreate.js"></script>
