
    function type_id($field, $value, $fieldinfo) {
        $require = $fieldinfo['min_length']  ? 'required required_box' : '';
        $pattern = $fieldinfo['pattern'] ? $fieldinfo['pattern']:'';
        $errortips = $fieldinfo['error_tips'] ?$fieldinfo['error_tips']:'';
        if(!$value) $value = isset($fieldinfo['default_value'])?$fieldinfo['default_value']:'';
        $content_types = $this->categorys[$this->cat_id]['content_types'];
        $usable_array = array();
        if($content_types) $usable_array = explode(',',$content_types);

        $data = array();
        $type_data = json_decode(Yii::$app->cache->get(CacheId::typeCacheId()),true);
        if(is_array($type_data)) {
            foreach($type_data as $_key=>$_value) {
                if(in_array($_key,$usable_array)) $data[$_key] = $_value['type_name'];
            }
        }
        $string =  '<div class="mb-3 row '.$require.'" data-pattern = "'.$pattern.'" data-errtips = "'.$errortips.'" data-boxtype="select" data-name="info['.$field.']">';
        $string .= '<label class="col-md-2 col-form-label">'.$fieldinfo['name'].'</label>';
        $string .= '<div class="col-md-10">';
        $string .= FormElements::select($data,$value,Yii::t('admin','please select'),"name='info[$field]' id='$field'  $fieldinfo[form_attribute] data-dselect-clearable='true' class='form-select $require'");
        $string .= $fieldinfo['tips']?'<div class="text-muted  input-word-aux">提示：'.$fieldinfo['tips'].'</div>':'';
        $string .= '</div>';
        $string  .= '</div>';
        return $data?$string:'';
    }
