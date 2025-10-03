
<div class="table-rep-plugin row" >
    <div class="table-wrapper">
        <div class="btn-toolbar  mb-2" >
            <?php if(!empty(Yii::$app->controller->topLeftTableMenu)){?>
                <div class="btn-group me-2 mb-2 mb-sm-0">
                    <?php
                    foreach(Yii::$app->controller->topLeftTableMenu as $menu){
                        $url = $menu['action']?Yii::$app->controller->createRealUrl($menu['module'].'/'.$menu['controller'].'/'.$menu['action']):'';
                        $params = [];
                        $url = explode("?",$url);
                        if(!empty($url[1]))$params = explode("&",$url[1]);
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
                            $params = array_merge($params,explode('&',$evalResult));
                        }
                        $url = $url[0]."?".join('&',$params);

                    ?>
                        <button data-title="<?php echo Yii::t('resource',$menu['name']);?>"  data-type="<?php echo $menu['menu_type'];?>" data-url="<?php echo $url;?>" data-large="<?php echo $menu['pop_large'];?>" type="button" class="tablebtn multioper btn btn-<?php echo $menu['btn_class'];?> waves-light waves-effect"><i class="<?php echo $menu['icon_class'];?>"></i> <?php echo Yii::t('resource',$menu['name']);?></button>
                    <?php }?>
                </div>
            <?php }?>
            <?php if(!empty(Yii::$app->controller->topRightTableMenu)){?>
            <div class="btn-group  mb-2 mb-sm-0 pull-right">
                <?php
                foreach(Yii::$app->controller->topRightTableMenu as $menu){
                    $url = $menu['action']?Yii::$app->controller->createRealUrl($menu['module'].'/'.$menu['controller'].'/'.$menu['action']):'';
                    $params = [];
                    $url = explode("?",$url);
                    if(!empty($url[1]))$params = explode("&",$url[1]);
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
                        $params = array_merge($params,explode('&',$evalResult));
                    }
                    $url = $url[0]."?".join('&',$params);
                ?>
                    <button data-title="<?php echo Yii::t('resource',$menu['name']);?>"  data-type="<?php echo $menu['menu_type'];?>" data-url="<?php echo $url;?>" data-large="<?php echo $menu['pop_large'];?>"  type="button" class="tablebtn btn btn-<?php echo $menu['btn_class'];?>">
                        <i class="<?php echo $menu['icon_class'];?> me-1"></i> <?php echo Yii::t('resource',$menu['name']);?>
                    </button>
                <?php }?>
            </div>
            <?php }?>
        </div>
    </div>
</div>
<!-- 如果指定了固定高度，有些样式的排除 -->
<div class="table-responsive " id="fixed_table_box">
    <table   id="table"   class="<?php if(!Yii::$app->controller->tableConfig['height']){ ?> admin-table dataTable <?php }?> table dt-responsive nowrap  no-footer dtr-inline" data-loading-template="loadingTemplate" >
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
