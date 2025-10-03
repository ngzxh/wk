<?php
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/multiupload.css" />
<!-- 批量上传 -->
<form id="w0" class="layui-form" action="" method="post">
    <div class="batchupload-floor1 flexbetwen ov-hidden astart">
        <div class="left">
            <ul>
                <li>
                    <span>栏目</span>
                    <div class="batchupload-label">
                        <p id="cat_tit">请选择栏目</p>
                        <i class="iconfont icon-xiala5"></i>
                    </div>
                    <input type="hidden" value="0" id="cat_id">
                </li>
                <div class="layui-form-item price">
                    <label class="layui-form-label" for="price">售价</label>
                    <div class="layui-input-inline" style="width: 156px;">
                        <input type="text" id="doc-coin_price" class="layui-input" lay-verify="required|number" placeholder="请填写售价（<?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>）">
                    </div>
                    <div class="layui-form-mid frex">
                        <input type="checkbox" id="free" lay-skin="primary"  lay-filter="free" title="免费" >
                    </div>
                </div>
            </ul>
        </div>
        <div class="right">
            <?php
                echo manks\FileInput::widget(['clientOptions' => ['pick' => ['multiple' => 1],'buttonTxt'=>'选择文件','uploadType'=>99,'formData'=>['coin_name'=>Yii::$app->params['coin']['coin_name'],'upload_limit_day'=>$upload_limit_day,'manageUrl'=>SiteUrl::myupload(),'init_limit_day'=>$init_limit_day,'folder'=>'doc']],'name'=>'multiuploaddoc']);
            ?>
        </div>
    </div>
</form>
<div class="batchupload-floor2 ov-hidden margintop12px">
    <ul class="batchupload-tab">
        <li class="active">
            <a>待上传(<span id="waitnum">0</span>)</a>
        </li>
        <li>
            <a>上传成功(<span id="sucnum">0</span>)</a>
        </li>
        <li>
            <a>上传失败(<span id="failnum">0</span>)</a>
        </li>
        <li>
            <a>修改后可上传(<span id="editnum">0</span>)</a>
        </li>
        <li>
            <a>不可上传(<span id="errornum">0</span>)</a>
        </li>
        <div class="continueupload" id="continueupload">
            <span><i class="iconfont icon-tianjia1"></i>继续添加</span>
        </div>
    </ul>
    <div class="batchupload-tabcontent" >
        <dl class="empty">
            <dt><i class="iconfont icon-wenjianjia1"></i></dt>
            <dd class="nodec">暂无数据~ 请上传文件！</dd>
        </dl>
        <ul class="filelist waitlist"></ul>
    </div>
    <div class="batchupload-tabcontent"  style="display: none">
        <dl class="empty">
            <dt><i class="iconfont icon-wenjianjia1"></i></dt>
            <dd class="nodec">暂无数据~ 请上传文件！</dd>
        </dl>
        <ul class="filelist suclist"></ul>
    </div>
    <div class="batchupload-tabcontent"  style="display: none">
        <dl class="empty">
            <dt><i class="iconfont icon-wenjianjia1"></i></dt>
            <dd class="nodec">暂无数据~ 请上传文件！</dd>
        </dl>
        <ul class="filelist faillist"></ul>
    </div>
    <div class="batchupload-tabcontent"  style="display: none">
        <dl class="empty">
            <dt><i class="iconfont icon-wenjianjia1"></i></dt>
            <dd class="nodec">暂无数据~ 请上传文件！</dd>
        </dl>
        <ul class="filelist editlist"></ul>
    </div>
    <div class="batchupload-tabcontent"  style="display: none">
        <dl class="empty">
            <dt><i class="iconfont icon-wenjianjia1"></i></dt>
            <dd class="nodec">暂无数据~ 请上传文件！</dd>
        </dl>
        <ul class="filelist errorlist"></ul>
    </div>
</div>
<?php echo \app\modules\ucenter\widget\UploadtipWidget::widget(['fileTypeList'=>$fileTypeList,'init_limit_day'=>$init_limit_day,'upload_limit_day'=>$upload_limit_day]); ?>

<div class="popup-base-bg" style="display: none" id="popchoose_cat" >
    <!-- 选择分类 -->
    <div class="lanmutc">
        <div class="popchoose-cat">
            <h2>
                选择栏目
                <div class="iconfont icon-close-line-c close-popcat"></div>
            </h2>
            <div class="popchoose-cat-cont">
                <div class="search" style="display: none">
                    <label>搜索栏目:</label>
                    <input type="text" placeholder="请输入关键词搜索">
                    <button>搜索</button>
                </div>
                <dl class="popchoose-cat-history" style="display: none">
                    <dt>上传过的分类</dt>
                    <dd>
                        <a>文学/历史/军事/艺术 > 诗歌散文</a>
                        <a>办公文档 > 招标投标</a>
                        <a>计算机 > 图形图像</a>
                        <a>外语学习 > 英语写作</a>
                        <a>办公文档 > PPT模板</a>
                        <a>高等教育 > 大学课件/教案</a>
                    </dd>
                </dl>
                <h3 id="cat_tit1">当前选择：暂未选择</h3>
                <div class="categorybox">
                    <div class="categorybox-left" id="categorybox_left">

                        <?php if(Yii::$app->controller->module->docconfig['catlevel']==1){?>
                            <dl>
                                <dd>
                                    <?php if(is_array($categoryList))foreach($categoryList as $bigDocCat){
                                        if($bigDocCat['parent_id']>0)continue;
                                        ?>
                                        <a   href="javascript:;" data-id="<?php echo $bigDocCat['cat_id'];?>" class="catitem"><?php echo $bigDocCat['cat_name'];?></a>
                                    <?php }?>
                                </dd>
                            </dl>
                        <?php }else if(Yii::$app->controller->module->docconfig['catlevel']==2){?>

                            <?php if(is_array($categoryList))foreach($categoryList as $bigDocCat){
                                if($bigDocCat['parent_id']>0)continue;
                                ?>
                                <dl>
                                    <dt <?php if($bigDocCat['has_child']==0){?> data-id="<?php echo $bigDocCat['cat_id'];?>" class="catitem" style="cursor:pointer" <?php }?> ><?php echo $bigDocCat['cat_name'];?></dt>
                                    <dd <?php if($bigDocCat['has_child']==0){?> style="display:none" <?php }?>>
                                        <?php
                                        $childIds = explode(",",$categoryList[$bigDocCat['cat_id']]['arr_child_ids']);
                                        if(is_array($childIds))foreach($childIds as $childId){
                                            if($bigDocCat['cat_id']==$childId)continue;
                                            ?>
                                            <a href="javascript:;" data-id="<?php echo $categoryList[$childId]['cat_id'];?>" class="catitem">
                                                <?php echo $categoryList[$childId]['cat_name'];?>
                                            </a>
                                        <?php }?>
                                    </dd>
                                </dl>
                            <?php }?>
                        <?php }else if(Yii::$app->controller->module->docconfig['catlevel']==3){?>

                            <?php if(is_array($categoryList))foreach($categoryList as $bigDocCat){
                                if($bigDocCat['parent_id']>0)continue;
                                ?>
                                <div class="category-titbox">
                                    <span <?php if($bigDocCat['has_child']==0){?> data-id="<?php echo $bigDocCat['cat_id'];?>" class="catitem category-tit" style="cursor:pointer" <?php }else{ ?> class="category-tit"  <?php } ?>><?php echo $bigDocCat['cat_name'];?></span>
                                </div>
                                <?php
                                $childIds = explode(",",$categoryList[$bigDocCat['cat_id']]['arr_child_ids']);
                                if(is_array($childIds))foreach($childIds as $childId){
                                    if($bigDocCat['cat_id']==$childId||$bigDocCat['has_child']==0)continue;
                                    ?>
                                    <dl>
                                        <?php if($categoryList[$childId]['has_child']){?>
                                            <dt><?php echo $categoryList[$childId]['cat_name'];?></dt>
                                        <?php }else{ ?>
                                            <dt>
                                                <a href="javascript:;" data-id="<?php echo $categoryList[$childId]['cat_id'];?>" class="catitem"><?php echo $categoryList[$childId]['cat_name'];?></a>
                                            </dt>
                                        <?php }?>
                                        <dd>
                                            <?php
                                            $thirdChildIds = explode(",",$categoryList[$childId]['arr_child_ids']);
                                            if(is_array($thirdChildIds))foreach($thirdChildIds as $thirdChildId){
                                                if($childId==$thirdChildId)continue;
                                                ?>
                                                <a href="javascript:;" data-id="<?php echo $categoryList[$thirdChildId]['cat_id'];?>" class="catitem"><?php echo $categoryList[$thirdChildId]['cat_name'];?></a>
                                            <?php }?>
                                        </dd>
                                    </dl>
                                <?php }}?>

                        <?php }?>
                    </div>
                    <div class="extendbox" id="extendbox">
                        <h1>扩展属性（有利于用户精准搜索）<a href="javascript:;" style="float: right;display:inline-block;margin-right: 10px;margin-bottom:10px;" id="backtocat"><<返回栏目选择</a></h1>
                        <div id="ext_type_box"></div>
                    </div>
                </div>
            </div>
            <button class="pop-confirm" id="pop_confirm_cat">确认选择</button>
        </div>
    </div>
</div>
<div class="popup-base-bg" id="pop_setting" style="display: none">
    <div class="lanmutc">
        <div class="popup-container">
            <h2>
                编辑文件
                <div class="iconfont icon-close-line-c close-pop" title="关闭"></div>
            </h2>
            <ul class="batchsettings-form">
                <input type="hidden" id="fileid" value="">
                <li class="batchsettings-form-item" id="doctit_block" style="padding-left:20px;">
                    <span class="batchsettings-form-label">
                        文件标题
                    </span>
                    <input class="batchsettings-form-input" type="text" id="tmp_file_tit">
                </li>
                <button class="pop-confirm" id="setfiletit">
                    确认更改
                </button>
            </ul>
        </div>
    </div>
</div>
<script>
    var max_price =  <?php echo $max_price;?>;
</script>
<script src="<?php echo $assetsUrl;?>/js/upload.js"></script>