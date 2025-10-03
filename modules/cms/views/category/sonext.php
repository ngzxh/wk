<?php
use yii\widgets\ActiveForm;
use app\assets\PluginsAsset;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<link href="<?php echo $pluginsUrl;?>/jstree/themes/proton/style.css" rel="stylesheet"/>
<script src="<?php echo $pluginsUrl;?>/jstree/jstree.js"></script>
<script src="<?php echo $pluginsUrl;?>/jstree/jstree.checkbox.js"></script>
<?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'layui-form form-horizontal'], 'enableClientValidation' => false]); ?>
<input name="innerIds" id="innerIds" value="" style="display:none">
<div class="row">
    <div class="col-12">
        <div id="treeblock"></div>
    </div>
</div>
<div class="mb-3 row" hidden="">
    <button class="btn btn-primary waves-effect waves-light" lay-filter="modal-form-submit" id="modal-form-submit" lay-submit="" >提交</button>
</div>
<?php ActiveForm::end(); ?>
<script>
$(document).ready(function(){
    $('#treeblock').jstree({
        "core": {
            'data': <?php echo json_encode($treeData);?>,
            'check_callback': true,
            'themes': {
                'name': 'proton',
                'responsive': true
            }
        },
        "plugins" : [ "checkbox" ],
        "checkbox" : {
            "keep_selected_style" : false,
            "three_state": false // 取消选择父节点后选中所有子节点
        }
    });

    $('#modal-form-submit').click(function(){
        var ids = [];
        var checkNodes = $('#treeblock').jstree(true).get_checked(true);
        for(var i=0;i<checkNodes.length;i++)
        {
            ids[ids.length] = checkNodes[i].id;
        }
        $('#innerIds').val(ids.join(","));
        return true;
    })
})
</script>
