<?php
use yii\widgets\ActiveForm;
?>
<?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
<div class="row" style="overflow-x:hidden">
    <div class="col-lg-8">
    <?php
    if(is_array($formList['base'])) foreach($formList['base'] as $field=>$info) {
        if(empty($info['form']))continue;
        if($info['is_omnipotent']) continue;
        if(!$info['is_add_admin']) continue;
        echo $info['form'];
     }
     ?>
    </div>
    <div class="col-lg-4">
    <?php
    if(is_array($formList['senior'])) foreach($formList['senior'] as $field=>$info) {
        if(empty($info['form']))continue;
        if($info['is_omnipotent']) continue;
        if(!$info['is_add_admin']) continue;
        echo $info['form'];
    }
    ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
<script>
    layui.config({
        base: '<?php echo $assetsUrl;?>/' //静态资源所在路径
    }).use(['form', 'laydate'],function(){
        var $ = layui.$
            ,element = layui.element
            ,layer = layui.layer
            ,laydate = layui.laydate
            ,form = layui.form;
        form.render();
        $('.chooseDate').each(function(){
            laydate.render({
                elem: '#'+$(this).attr('id')
                ,type: 'datetime'
                ,format: $(this).data('format')
            });

        })

        $('#info_pagination_type').change(function(){
            if($(this).val()==1){
                $('#pagination_type1').css('display','');
                $('#pagination_type1_tip').css('display','');
            }else{
                $('#pagination_type1').css('display','none');
                $('#pagination_type1_tip').css('display','none');
            }
        })
        $('#info_is_link').change(function(){
            if($('#info_is_link').prop('checked')==true)
            {
                $('#info_url').prop('readonly',false);
            }
            else if($('#info_is_link').is(':checked')==false)
            {
                $('#info_url').val('').prop('readonly',true);
            }
        })
    });
</script>