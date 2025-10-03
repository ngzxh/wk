	function read_price($field, $value, $fieldinfo) {
        $require = $fieldinfo['min_length']  ? 'required' : '';
        $pattern = $fieldinfo['pattern'] ?$fieldinfo['pattern']:'';
        $errortips = $fieldinfo['error_tips'] ?$fieldinfo['error_tips']:'';
        $string =  '<div class="mb-3 row '.$require.'">';
        $string .= '<label class="col-md-2 col-form-label">'.$fieldinfo['name'].'</label>';
        $string .= '<div class="col-md-10">';
        $string .= '<input type="text" name="info['.$field.']" value="'.$value.'"  data-pattern = "'.$pattern.'" data-errtips = "'.$errortips.'" autocomplete="off" class="form-control '.$require.'" '.$form_attribute.'   style="'.$css.'">';
        $string .= '</div>';
        $string .= '</div>';
        return $string;
	}
