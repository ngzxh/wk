	function text($field, $value, $fieldinfo) {
		extract($fieldinfo);
        if(!$value) $value = isset($default_value)?$default_value:'';
        $type = isset($is_password)&&$is_password ? 'password' : 'text';
        $require = $fieldinfo['min_length']  ? 'required' : '';
        $pattern = $fieldinfo['pattern'] ?$fieldinfo['pattern']:'';
        $errortips = $fieldinfo['error_tips'] ?$fieldinfo['error_tips']:'';
        $string =  '<div class="mb-3 row '.$require.'">';
        $string .= '<label class="col-md-2 col-form-label">'.$fieldinfo['name'].'</label>';
        $string .= '<div class="col-md-10">';
        $string .= '<input type="'.$type.'" name="info['.$field.']" value="'.$value.'" '.$require.' data-pattern = "'.$pattern.'" data-errtips = "'.$errortips.'" autocomplete="off" class="form-control '.$require.'" '.$form_attribute.'   style="'.$css.'">';
        $string .= $fieldinfo['tips']?'<div class="text-muted  input-word-aux">提示：'.$fieldinfo['tips'].'</div>':'';
        $string .= '</div>';
        $string .= '</div>';
        return $string;
	}
