<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >允许类型</label>
    <div class="col-md-10">
        <input type="text" name="setting[file_type]" value="<?php echo isset($setting['file_type'])?$setting['file_type']:'';?>" autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >允许同时上传数</label>
    <div class="col-md-10">
        <input type="text" name="setting[max_num]" value="<?php echo $setting['max_num'];?>" autocomplete="off" class="form-control" >
    </div>
</div>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >允许单文件大小（MB）</label>
    <div class="col-md-10">
        <input type="text" name="setting[max_size]" value="<?php echo isset($setting['max_size'])?$setting['max_size']:'';?>" autocomplete="off" class="form-control" >
        <div class="text-muted input-word-aux">提示：1KB=1024Byte，1MB=1024KB</div>
    </div>
</div>
<div class="mb-3 row" >
    <label class="col-md-2 col-form-label" >文件下载方式</label>
    <div class=" col-md-10">
        <ul class="list-group">
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[download_type]' value='0' class='form-check-input' <?php if(!$setting['download_type']) echo 'checked';?> >
                    <label class='form-check-label'>文件地址获取</label>
                </div>
            </li>
            <li class='list-group-item'>
                <div class='form-check'>
                    <input type='radio' name='setting[download_type]' value='1' class='form-check-input' <?php if($setting['download_type']) echo 'checked';?>>
                    <label class='form-check-label'>通过脚本读取</label>
                </div>
            </li>
        </ul>
    </div>
</div>

