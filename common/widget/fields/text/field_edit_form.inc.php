<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >默认值</label>
    <div class="col-md-10">
        <input type="text" name="setting[default_value]" value="<?php echo isset($setting['default_value'])?$setting['default_value']:'';?>" autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row">
    <label  class="col-md-2 col-form-label">密码框</label>
    <div class="col-md-10">
        <input  value="1"  id="switch-is_pws" type="checkbox" switch="success" class="row-switch" name="setting[is_password]" <?php if(isset($setting['is_password'])&&$setting['is_password']==1){?> checked <?php }?>>
        <label class="switch-check-label " for="switch-is_pws" data-on-label="是" data-off-label="否"></label>
    </div>
</div>

