<div class="mb-3 row"  >
    <label class="col-md-2 col-form-label" >显示模式</label>
    <div class=" col-md-10">
        <ul class="list-group">
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[type]' value='thumb' class='form-check-input'  <?php if(isset($setting['type'])&&$setting['type']=='thumb') echo 'checked';?>>
                    <label class='form-check-label'>缩略图</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[type]' value='avatar' class='form-check-input'  <?php if(isset($setting['type'])&&$setting['type']=='avatar') echo 'checked';?>>
                    <label class='form-check-label'>头像</label>
                </div>
            </li>
        </ul>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >允许大小（MB）</label>
    <div class="col-md-10">
        <input type="text" name="setting[max_size]" value="<?php echo isset($setting['max_size'])?$setting['max_size']:'';?>" autocomplete="off" class="form-control" >
        <div class="text-muted input-word-aux">提示：1KB=1024Byte，1MB=1024KB</div>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >允许类型</label>
    <div class="col-md-10">
        <input type="text" name="setting[file_type]" value="<?php echo isset($setting['file_type'])?$setting['file_type']:'';?>" autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row">
    <label  class="col-md-2 col-form-label">添加水印</label>
    <div class="col-md-10">
        <input  value="1"  id="switch-water_mark" type="checkbox" switch="success" class="row-switch" name="setting[water_mark]" <?php if(isset($setting['water_mark'])&&$setting['water_mark']==1){?> checked <?php }?>>
        <label class="switch-check-label " for="switch-water_mark" data-on-label="是" data-off-label="否"></label>
    </div>
</div>

