<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >表单</label>
    <div class="col-md-10">
        <input type="text" name="setting[form_text]" value="" autocomplete="off" class="form-control" >
        <div class="text-muted input-word-aux">例如：&lt;input type='text' name='info[vote_id]' id='vote_id' value='{FIELD_VALUE}'  &gt;<br>或者自定义方法调用 {FUNC(my_cal_type~~{FIELD_VALUE})} </div>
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
