<div class="mb-3 row">
    <label class="col-md-2 col-form-label">取值范围</label>
    <div class="row col-md-10">
        <div class="col-sm-auto ">
            <label class="visually-hidden" >最小长度</label>
            <input type="text"  class="form-control" name="setting[min_number]" placeholder="最小长度" autocomplete="off" value="<?php echo isset($setting['min_number'])?$setting['min_number']:'';?>"  >
        </div>
        <div class="col-sm-auto">
            <label class="visually-hidden" >最大长度</label>
            <input type="text"  class="form-control" name="setting[max_number]" placeholder="最大长度" autocomplete="off" value="<?php echo isset($setting['max_number'])?$setting['max_number']:'';?>"  >
        </div>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >小数位数</label>
    <div class="col-md-10">
        <select class="form-select " name="setting[decimal_digits]" >
            <option value="-1"  <?php if(isset($setting['decimal_digits'])&&$setting['decimal_digits']==-1) echo 'selected';?>>自动</option>
            <option value="0"  <?php if(isset($setting['decimal_digits'])&&$setting['decimal_digits']==0) echo 'selected';?>>0</option>
            <option value="1"  <?php if(isset($setting['decimal_digits'])&&$setting['decimal_digits']==1) echo 'selected';?>>1</option>
            <option value="2"  <?php if(isset($setting['decimal_digits'])&&$setting['decimal_digits']==2) echo 'selected';?>>2</option>
            <option value="3"  <?php if(isset($setting['decimal_digits'])&&$setting['decimal_digits']==3) echo 'selected';?>>3</option>
            <option value="4"  <?php if(isset($setting['decimal_digits'])&&$setting['decimal_digits']==4) echo 'selected';?>>4</option>
            <option value="5"  <?php if(isset($setting['decimal_digits'])&&$setting['decimal_digits']==5) echo 'selected';?> >5</option>
        </select>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >默认值</label>
    <div class="col-md-10">
        <input type="text" name="setting[default_value]"  value="<?php echo isset($setting['default_value'])?$setting['default_value']:'';?>"  autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row">
    <label  class="col-md-2 col-form-label">区间字段</label>
    <div class="col-md-10">
        <input  value="1"  id="switch-range_type" type="checkbox" switch="success" class="row-switch" name="setting[range_type]"  <?php if(isset($setting['range_type'])&&$setting['range_type']==1) echo 'checked';?>>
        <label class="switch-check-label " for="switch-range_type" data-on-label="是" data-off-label="否"></label>
    </div>
</div>
