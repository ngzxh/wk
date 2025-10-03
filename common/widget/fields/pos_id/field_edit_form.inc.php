<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >默认选中项</label>
    <div class="col-md-10">
        <input type="text" name="setting[default_value]"  value="<?php echo isset($setting['default_value'])?$setting['default_value']:'';?>" autocomplete="off" class="form-control" >
        <div class="text-muted input-word-aux"  >多个之间用半角逗号隔开</div>
    </div>
</div>