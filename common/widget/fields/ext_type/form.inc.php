	function ext_type($field, $value, $fieldinfo) {
        $require = $fieldinfo['min_length']  ? 'required' : '';
        $pattern = $fieldinfo['pattern'] ?$fieldinfo['pattern']:'';
        $errortips = $fieldinfo['error_tips'] ?$fieldinfo['error_tips']:'';
		if(!$value) $value = $fieldinfo['default_value'];
        $ext_type = $this->extTypeList[$field];
        if($ext_type['type']==1)
        {
            $optionList = string2array($ext_type['value']);
            $string =  '<div class="mb-3 row '.$require.'">';
            $string .= '<label class="col-md-2 col-form-label">'.$fieldinfo['name'].'</label>';
            $string .= '<div class="col-md-10">';
            $string .= FormElements::select($optionList,$value,Yii::t('admin','please select'),"name='info[$field]' id='$field' $fieldinfo[form_attribute]  data-pattern = '$pattern' data-errtips = '$errortips' data-dselect-clearable='true' class='form-select $require'");
            $string .= '</div>';
            $string .= $fieldinfo['tips']?'<div class="text-muted  input-word-aux">提示：'.$fieldinfo['tips'].'</div>':'';
            $string .= '</div>';
        }
        else if($ext_type['type']==2)
        {
            $options = string2array($ext_type['value']);
            foreach($options as $v)
            {
                $optionList[$v] = $v;
            }
            $string =  '<div class="mb-3 row '.$require.'">';
            $string .= '<label class="col-md-2 col-form-label">'.$fieldinfo['name'].'</label>';
            $string .= '<div class="col-md-10">';
            $string .= FormElements::select($optionList,$value,Yii::t('admin','please select'),"name='info[$field]' id='$field' $fieldinfo[form_attribute]  data-pattern = '$pattern' data-errtips = '$errortips' data-dselect-clearable='true' class='form-select $require'");
            $string .= $fieldinfo['tips']?'<div class="text-muted  input-word-aux">提示：'.$fieldinfo['tips'].'</div>':'';
            $string .= '</div>';
            $string .= '</div>';
        }
        else if($ext_type['type']==3)
        {
             $sysconfig = Sysconfig::find()->where("name='".$ext_type['value']."'")->one();
             if($sysconfig->type==1)  $optionList = json_decode($sysconfig->value,true);
             if($sysconfig->type==2)
             {
                $options = json_decode($sysconfig->value,true);
                foreach($options as $v)
                {
                    $optionList[$v] = $v;
                }
             }
            $string =  '<div class="mb-3 row '.$require.'">';
            $string .= '<label class="col-md-2 col-form-label">'.$fieldinfo['name'].'</label>';
            $string .= '<div class="col-md-10">';
            $string .= FormElements::select($optionList,$value,Yii::t('admin','please select'),"name='info[$field]' id='$field' $fieldinfo[form_attribute] data-pattern = '$pattern' data-errtips = '$errortips' data-dselect-clearable='true' class='form-select $require'");
            $string .= $fieldinfo['tips']?'<div class="text-muted  input-word-aux">提示：'.$fieldinfo['tips'].'</div>':'';
            $string .= '</div>';
            $string .= '</div>';
        }
        else if($ext_type['type']==4)
        {
            $array = array();
            $array['key_id']= $ext_type['value'];
            $array['id']= "info_".$field;
            $array['name']= "info[$field]";
            $array['level']= $ext_type['level']?$ext_type['level']:2;
            $array['emptyTxts']= ['请选择','请选择','请选择'];
            if(isset($value))$array['value']= $value;
            $array['selectClass']= 'form-select original ';
            $array['blockClass']= 'row col-md-10';
            $array['unitClass']=  'col-sm-auto';
            $array['required']= $require;
            if(isset($show_type))$array['style']= $style;
            if(isset($space))$array['space']= $space;
            if(isset($is_open))$array['is_open']= $is_open;
            if(isset($select_default))$array['select_default']= $select_default;
            $string  =  '<div class="mb-3 row '.$require.'">';
            $string .= '<label class="col-md-2 col-form-label">'.$fieldinfo['name'].'</label>';
            $string .= LinkmenuWidget::widget($array);
            $string .= $fieldinfo['tips']?'<div class="text-muted  input-word-aux offset-l-2">提示：'.$fieldinfo['tips'].'</div>':'';
            $string .= '</div>';
        }
        return $string;
	}
