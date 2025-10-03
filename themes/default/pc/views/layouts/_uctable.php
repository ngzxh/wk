<style>
.uctablebox{overflow-x:hidden;}
.uctablebox a.doctitle{
    text-align: left;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    box-sizing: border-box;
    -webkit-line-clamp: 2;
}
</style>
<div class="table-rep-plugin row"  <?php if(empty(Yii::$app->controller->topLeftTableMenu)&&empty(Yii::$app->controller->topRightTableMenu)){?>  style="display:none"  <?php } ?> >
    <div class="table-wrapper">
        <div class="btn-toolbar  mb-2" >
            <?php if(!empty(Yii::$app->controller->topLeftTableMenu)){?>
                <div class="btn-group me-2 mb-2 mb-sm-0">
                    <?php
                    foreach(Yii::$app->controller->topLeftTableMenu as $menu){
                        if(empty($menu['url']))
                        {
                            $params = [];
                            $url = $menu['action']?Yii::$app->controller->createRealUrl($menu['module'].'/'.$menu['controller'].'/'.$menu['action']):'';
                            if(!empty($menu['data']))
                            {
                                $data = $menu['data'];
                                if(@eval("$data;")==false)
                                {
                                    $evalResult = $data;
                                }
                                else
                                {
                                    $evalResult = @eval("$data;");
                                }
                                $params = explode("&",$evalResult);
                            }
                            $params[] = '1=1';
                            if(!empty($params))
                            {
                                $url = $url.'?'. join('&',$params);
                            }
                        }
                        else
                        {
                            $url = $menu['url'];
                            $params = [];
                            $url = explode("?",$url);
                            if(!empty($url[1]))$params = explode("&",$url[1]);
                            $params[] = '1=1';
                            $url = $url[0]."?".join('&',$params);
                        }
                        ?>
                        <button data-title="<?php echo $menu['name'];?>"  data-type="<?php echo $menu['menu_type'];?>" data-url="<?php echo $url;?>" data-large="<?php echo $menu['pop_large'];?>" data-api="<?php echo $menu['api'];?>" type="button" class="tablebtn multioper btn btn-<?php echo $menu['btn_class'];?> waves-light waves-effect"><i class="<?php echo $menu['icon_class'];?>"></i> <?php echo $menu['name'];?></button>
                    <?php }?>
                </div>
            <?php }?>
            <?php if(!empty(Yii::$app->controller->topRightTableMenu)){?>
            <div class="btn-group  mb-2 mb-sm-0 pull-right">
                <?php
                foreach(Yii::$app->controller->topRightTableMenu as $menu){
                    if(empty($menu['url']))
                    {
                        $params = [];
                        $url = $menu['action']?Yii::$app->controller->createRealUrl($menu['module'].'/'.$menu['controller'].'/'.$menu['action']):'';
                        if(!empty($menu['data']))
                        {
                            $data = $menu['data'];
                            if(@eval("$data;")==false)
                            {
                                $evalResult = $data;
                            }
                            else
                            {
                                $evalResult = @eval("$data;");
                            }
                            $params = explode("&",$evalResult);
                        }
                        $params[] = '1=1';
                        if(!empty($params))
                        {
                            $url = $url.'?'. join('&',$params);
                        }
                    }
                    else
                    {
                        $url = $menu['url'];
                        $params = [];
                        $url = explode("?",$url);
                        if(!empty($url[1]))$params = explode("&",$url[1]);
                        $params[] = '1=1';
                        $url = $url[0]."?".join('&',$params);
                    }
                    ?>
                    <button data-title="<?php echo $menu['name'];?>"  data-type="<?php echo $menu['menu_type'];?>" data-url="<?php echo $url;?>" data-large="<?php echo $menu['pop_large'];?>" data-api="<?php echo $menu['api'];?>"  type="button" class="tablebtn btn btn-<?php echo $menu['btn_class'];?>">
                        <i class="<?php echo $menu['icon_class'];?> me-1"></i> <?php echo $menu['name'];?>
                    </button>
                <?php }?>
            </div>
            <?php }?>
        </div>
    </div>
</div>
<div class="table-responsive uctablebox" id="fixed_table_box">
    <table id="table"   class="uctable <?php if(Yii::$app->controller->tableConfig['tableClass']){ echo Yii::$app->controller->tableConfig['tableClass'];}else{?>uctable table table-bordered dt-responsive nowrap w-100 dataTable no-footer <?php } ?>" data-loading-template="loadingTemplate" >
        <?php if(Yii::$app->controller->tableConfig['checkbox']==1){?>
            <thead>
                <tr>
                    <th>
                        <div class="form-check table-checkbox">
                            <input class="form-check-input" name="btSelectAll" type="checkbox" >
                        </div>
                    </th>
                </tr>
            </thead>
        <?php }?>
    </table>
</div>