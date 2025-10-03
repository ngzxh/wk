
<div class="mb-3 row" >
    <label class="col-md-2 col-form-label" >存储格式</label>
    <div class=" col-md-10">
        <ul class="list-group">
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[save_format]' value='date' class='form-check-input' >
                    <label class='form-check-label'>日期（<?php echo date('Y-m-d');?>）</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[save_format]' value='datetime' class='form-check-input'>
                    <label class='form-check-label'>日期+24小时制时间（<?php echo date('Y-m-d H:i:s');?>）</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[save_format]' value='int' class='form-check-input' checked>
                    <label class='form-check-label'>整数时间戳</label>
                </div>
            </li>
        </ul>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >显示格式</label>
    <div class="col-md-10">
        <select class="form-select " name="setting[show_format]" >
            <option value="Y-m-d H:i:s">24小时制:<?php echo date('Y-m-d H:i:s');?></option>
            <option value="Y-m-d H:i"><?php echo date('Y-m-d H:i');?></option>
            <option value="Y-m-d"><?php echo date('Y-m-d');?></option>
            <option value="m-d"><?php echo date('m-d');?></option>
        </select>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >动态限制</label>
    <div class="col-md-10">
        <select class="form-select " name="setting[dynamic]" >
            <option value="">请选择</option>
            <option value="1">今天以前的日期(包括今天)</option>
            <option value="2">今天以后的日期(不包括今天)</option>
            <option value="3">本月的日期1号至本月最后一天</option>
        </select>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label">静态限制</label>
    <div class="row col-md-10">
        <div class="col-sm-auto ">
            <label class="visually-hidden" >请输入</label>
            <input type="date"  class="form-control" name="setting[min_date]" placeholder="起始日期" autocomplete="off">
        </div>
        <div class="col-sm-auto">
            <label class="visually-hidden" >终止日期</label>
            <input type="date"  class="form-control" name="setting[max_date]" placeholder="终止日期" autocomplete="off">
        </div>
        <div class="text-muted input-word-aux"></div>
    </div>
</div>

<div class="mb-3 row" style="display: none">
    <label class="col-md-2 col-form-label" >控件Id</label>
    <div class="col-md-10">
        <input type="text" name="setting[input_id]" value="" autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row" style="display: none">
    <label class="col-md-2 col-form-label" >控件Name</label>
    <div class="col-md-10">
        <input type="text" name="setting[input_name]" value="" autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row" >
    <label class="col-md-2 col-form-label" >输入框只读</label>
    <div class=" col-md-10">
        <input  value="1"  id="switch-read_only" type="checkbox" switch="success" class="row-switch" name="setting[read_only]">
        <label class="switch-check-label " for="switch-read_only" data-on-label="是" data-off-label="否"></label>
    </div>
</div>
