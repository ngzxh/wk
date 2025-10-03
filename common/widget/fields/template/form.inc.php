	function template($field, $value, $fieldinfo) {
		$default_theme = Yii::$app->params['theme'];
        $string =  '<div class="mb-3 row" >';
        $string .= '<label class="col-md-2 col-form-label">'.$fieldinfo['name'].'</label>';
        $string .= '<div class="col-md-10">';
        $string .= FormElements::select_template($default_theme,'pc','cms',$value,'name="info['.$field.']" id="'.$field.'"  data-dselect-clearable="true" class="form-select "','show');
        $string .= $fieldinfo['tips']?'<div class="text-muted  input-word-aux">提示：'.$fieldinfo['tips'].'</div>':'';
        $string .= '</div>';
        $string  .= '</div>';
        return $string;
	}
