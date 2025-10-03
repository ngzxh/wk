<div class="mb-3 row">
    <label class="col-md-2 col-form-label">取值范围</label>
    <div class="row col-md-10">
        <div class="col-sm-auto ">
            <label class="visually-hidden" >最小长度</label>
            <input type="text"  class="form-control" name="setting[min_number]" placeholder="最小长度" autocomplete="off">
        </div>
        <div class="col-sm-auto">
            <label class="visually-hidden" >最大长度</label>
            <input type="text"  class="form-control" name="setting[max_number]" placeholder="最大长度" autocomplete="off">
        </div>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >小数位数</label>
    <div class="col-md-10">
        <select class="form-select " name="setting[decimal_digits]" >
            <option value="-1">自动</option>
            <option value="0" selected>0</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >默认值</label>
    <div class="col-md-10">
        <input type="text" name="setting[default_value]" value="" autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row">
    <label  class="col-md-2 col-form-label">区间字段</label>
    <div class="col-md-10">
        <input  value="1"  id="switch-range_type" type="checkbox" switch="success" class="row-switch" name="setting[range_type]">
        <label class="switch-check-label " for="switch-range_type" data-on-label="是" data-off-label="否"></label>
    </div>
</div>
