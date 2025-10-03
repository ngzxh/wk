<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >默认用户组</label>
    <div class="col-md-10">
        <input type="text" name="setting[group_ids]" value="<?php echo isset($setting['group_ids'])?$setting['group_ids']:'';?>" autocomplete="off" class="form-control" >
        <div class="text-muted input-word-aux">提示：填写用户组ID，多个用 “|” 分开</div>
    </div>
</div>