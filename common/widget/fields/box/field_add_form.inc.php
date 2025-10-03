<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >选项值(px)</label>
    <div class="col-md-10">
        <textarea name="setting[options]"  id="options" class="form-control" style="height:100px;">选项名称1|选项值1</textarea>
        <div class="text-muted input-word-aux">提示：名称在前，值在后，"|"分割, 多个选项换行输入</div>
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >选项类型</label>
    <div class=" col-md-10">
        <ul class="list-group">
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[box_type]' value='radio' class='form-check-input' checked>
                    <label class='form-check-label'>单选框</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[box_type]' value='checkbox' class='form-check-input'>
                    <label class='form-check-label'>复选框</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[box_type]' value='select' class='form-check-input'>
                    <label class='form-check-label'>下拉单选</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[box_type]' value='multiple' class='form-check-input'>
                    <label class='form-check-label'>下拉多选</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[box_type]' value='switch' class='form-check-input'>
                    <label class='form-check-label'>开关（适用于输出值为1,0的组合，且1在前面）</label>
                </div>
            </li>
        </ul>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >字段类型</label>
    <div class="col-md-10">
        <select class="form-select " name="setting[field_type]" id="setting_field_type" data-dselect-clearable="true">
            <option value="varchar">字符 VARCHAR</option>
            <option value="tinyint">整数 TINYINT(3)</option>
            <option value="smallint">整数 SMALLINT(5)</option>
            <option value="mediumint">整数 MEDIUMINT(8)</option>
            <option value="int">整数 INT(10)</option>
        </select>
    </div>
</div>

<div class="mb-3 row" id="min_number" style="display:none">
    <label class="col-md-2 col-form-label" >整数类型</label>
    <div class=" col-md-10">
        <ul class="list-group">
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[min_number]' value='1' class='form-check-input'>
                    <label class='form-check-label'>正整数</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[min_number]' value='-1' class='form-check-input'>
                    <label class='form-check-label'>整数</label>
                </div>
            </li>
        </ul>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >默认值</label>
    <div class="col-md-10">
        <input type="text" name="setting[default_value]" value="" autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row" >
    <label class="col-md-2 col-form-label" >输出方式</label>
    <div class=" col-md-10">
        <ul class="list-group">
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[output_type]' value='1' class='form-check-input' checked>
                    <label class='form-check-label'>输出选项值</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[output_type]' value='0' class='form-check-input'>
                    <label class='form-check-label'>输出选项名称</label>
                </div>
            </li>
        </ul>
    </div>
</div>

<div class="mb-3 row" >
    <label class="col-md-2 col-form-label" >筛选字段</label>
    <div class=" col-md-10">
        <input  value="1"  id="switch-filter_type" type="checkbox" switch="success" class="row-switch" name="setting[filter_type]">
        <label class="switch-check-label " for="switch-filter_type" data-on-label="是" data-off-label="否"></label>
    </div>
</div>

