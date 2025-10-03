<div class="bottomnav">
    <div class="botm">
        <?php if(is_array(Yii::$app->controller->wapNavList))foreach(Yii::$app->controller->wapNavList as $nav){
            $activeClass = '';
            $url = strpos($nav['url'],'http')===false?rtrim(WAP_URL,'/').$nav['url']:$nav['url'];
            if(get_url()==$url)$activeClass = 'bt-nav-active';
          ?>
            <a href="<?php echo $nav['url']?$nav['url']:'javascript:;';?>">
                <div class="bt_nav_item" >
                    <span class="<?php echo $nav['iconfont'].' '.$activeClass;?>"></span>
                    <span><?php echo $nav['title'];?></span>
                </div>
            </a>
        <?php }?>
    </div>
</div>