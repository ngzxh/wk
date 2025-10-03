<?php
use app\common\widget\UeditorWidget;
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
/*弹框中使用上传，需要把上传组件的资源优先注册*/
use manks\FileInputAsset ;
$asset = FileInputAsset::register($this);
use yii\widgets\ActiveForm;
?>
<link href="<?php echo $assetsUrl;?>/libs/treeview/css/bstreeview.min.css" rel="stylesheet" type="text/css" />
<style>
     table { table-layout: <?php echo Yii::$app->controller->tableConfig['fixed']?'fixed':'';?>; }
    .bstreeview{border:none;background:none}
    .bstreeview .list-group-item{color:#999;padding-top: 0.8rem;padding-bottom: 0.8rem;}
    .bstreeview .list-group-item:hover{background: #f8f9fa;}
</style>
<?php $this->beginContent('@app/modules/admin/views/layouts/_datatable_start.php'); ?><?php $this->endContent(); ?>
<div class="d-xl-flex">
    <div class="w-100 ">
        <div class="d-md-flex">
            <div class="card filemanager-sidebar me-md-2 main-wrapper" id="treeblock">
                <div class="card-body" >
                    <div class="mb-3">
                        <button class="btn btn-light w-100" type="button" onclick="expandAll();" id="expandBtn">
                            <i class="mdi mdi-plus me-1"></i> 展开全部
                        </button>
                        <button class="btn btn-light w-100" type="button" onclick="collapseAll();" id="collapseBtn" style="display: none;">
                            <i class="mdi mdi-minus me-1"></i> 收起全部
                        </button>
                    </div>
                    <div id="tree">

                    </div>
                </div>
            </div>
            <div class="w-100">
                <div class="card main-wrapper">
                    <div class="card-body" >
                        <?php if(!empty($cat_id)){?>
                            <?php if($category->cat_type==1){?>
                            <!-- 搜索表单 -->
                            <div class="searchbox"  >
                                <?php $form = ActiveForm::begin(['options' => ['id'=>'searchform','class' => 'row gy-2 gx-3 align-items-center'], 'enableClientValidation' => false]); ?>
                                <div class="col-sm-auto field-role-role_name required">
                                    <label class="visually-hidden" for="role-role_name">ID</label>
                                    <input type="text"  class="form-control" name="contentSearch[id]" placeholder="请输入ID" autocomplete="off" >
                                </div>
                                <?php if(is_array($searchFieldList))foreach($searchFieldList as $searchField){
                                        if($searchField['form_type']=='box'||$searchField['form_type']=='sysconfig'||$searchField['form_type']=='copy_from'){
                                ?>
                                <div class="col-sm-auto field-role-role_name required">
                                    <label class="visually-hidden" ><?php echo $searchField['name'];?></label>
                                    <select class="form-select" data-dselect-clearable="true" name="contentSearch[<?php echo $searchField['field'];?>]">
                                        <option value=""><?php echo $searchField['name'];?></option>
                                        <?php if(is_array($searchField['options']))foreach($searchField['options'] as $kk=>$vv){?>
                                            <option value="<?php echo $kk;?>"><?php echo $vv;?></option>
                                        <?php }?>
                                    </select>
                                </div>
                                <?php }else if($searchField['form_type']=='linkmenu'){?>
                                <div class="col-sm-auto  required">
                                    <label class="visually-hidden" ><?php echo $searchField['name'];?></label>
                                    <?php echo $searchField['html'];?>
                                </div>
                                <?php }else if($searchField['form_type']=='ext_type'&&!empty($searchField['html'])){?>
                                <div class="col-sm-auto  required">
                                    <label class="visually-hidden" ><?php echo $searchField['name'];?></label>
                                    <?php echo $searchField['html'];?>
                                </div>
                                <?php }else if($searchField['form_type']=='ext_type'&&!empty($searchField['options'])){?>
                                <div class="col-sm-auto  required">
                                    <label class="visually-hidden" ><?php echo $searchField['name'];?></label>
                                    <select class="form-select" data-dselect-clearable="true" name="contentSearch[<?php echo $searchField['field'];?>]">
                                        <option value=""><?php echo $searchField['name'];?></option>
                                        <?php if(is_array($searchField['options']))foreach($searchField['options'] as $kk=>$vv){?>
                                            <option value="<?php echo $kk;?>"><?php echo $vv;?></option>
                                        <?php }?>
                                    </select>
                                </div>
                                <?php }else{?>
                                <div class="col-sm-auto field-role-role_name required">
                                    <label class="visually-hidden" for="role-role_name"><?php echo $searchField['name'];?></label>
                                    <input type="text"  class="form-control" name="contentSearch[<?php echo $searchField['field'];?>]" placeholder="请输入<?php echo $searchField['name'];?>" autocomplete="off" >
                                </div>
                                <?php }}?>
                                <div class="col-sm-auto">
                                    <button type="button" class="btn btn-light" id="searchform-btn"><i class="fas fa-search"></i></button>
                                </div>
                                <?php ActiveForm::end(); ?>
                            </div>
                            <?php $this->beginContent('@app/modules/admin/views/layouts/_table.php'); ?><?php $this->endContent(); ?>

                            <?php }else{?>

                                <div class="row">
                                    <div class="col-12">
                                        <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                                        <?php
                                            echo $form->field($model, 'title', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
                                        ?>

                                        <?php
                                            echo $form->field($model, 'keywords', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
                                        ?>

                                        <?php
                                         echo $form->field($model, 'description', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->textarea(['style'=>'height:70px']);
                                        ?>
                                        <div class="mb-3 row">
                                            <label class="col-md-2 col-form-label" for="page-description">内容</label>
                                            <div class="col-md-10">
                                                <?php echo UeditorWidget::widget($editorConfig);?>
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        <div class="row justify-content-end">
                                            <div class="col-md-10">
                                                <div>
                                                    <button type="submit" class="btn btn-primary w-md">提交</button>
                                                </div>
                                            </div>
                                        </div>
                                        <?php ActiveForm::end(); ?>
                                    </div> <!-- end col -->
                                </div>
                            <?php }?>
                        <?php }else{ ?>
                        <p style="text-align: center;font-size:14px;" id="chooseTip"><i class="bx bx-error-circle text-info"  style="font-size:16px;margin-right:2px;"></i>请选择栏目</p>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->beginContent('@app/modules/admin/views/layouts/_datatable_end.php'); ?><?php $this->endContent(); ?>
<?php $this->beginContent('@app/modules/admin/views/layouts/_tablejs.php'); ?><?php $this->endContent(); ?>
<script src="<?php echo $assetsUrl;?>/libs/treeview/js/bstreeview.min.js"></script>
<script>
$(document).ready(function(){
    $('.layoutbody',window.parent.document).addClass('sidebar-enable').addClass('vertical-collpsed');
    var treeData = <?php echo json_encode($catTree);?>;
    $('#tree').bstreeview({
        data: treeData,
        expandIcon: 'fa fa-angle-down fa-fw',
        collapseIcon: 'fa fa-angle-right fa-fw',
        indent: 1.25,
        parentsMarginLeft: '1.25rem',
        openNodeLinkOnNewTab: false,
        expanded:true
    });
    $("#tree").css({"height":($(window).height()-255)+'px','overflow-y':'auto'});
    if($('#chooseTip').length>0)
    {
        $("#chooseTip").css({"height":($(window).height()-215)+'px',"line-height":($(window).height()-215)+'px'});
    }
    expandAll();

})
function expandAll()
{
    $("#tree .list-group-item").removeClass('collapsed').attr('aria-expanded','true');
    $("#tree .list-group").addClass('show');
    $('#tree .fa-angle-right').removeClass('fa-angle-right').addClass('fa-angle-down');
    $('#expandBtn').hide();
    $('#collapseBtn').show();
}
function collapseAll()
{
    $("#tree .list-group-item").addClass('collapsed').attr('aria-expanded','false');
    $("#tree .list-group").removeClass('show');
    $('#tree .fa-angle-right').addClass('fa-angle-right').removeClass('fa-angle-down');
    $('#expandBtn').show();
    $('#collapseBtn').hide();
}
</script>