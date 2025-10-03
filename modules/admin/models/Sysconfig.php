<?php

namespace app\modules\admin\models;

use Yii;

/**
 * This is the model class for table "{{%sysconfig}}".
 *
 * @property int $id ID
 * @property string $name 配置标识符
 * @property string|null $value 配置
 * @property string $bak 备注
 * @property int $type 1:key-value 键值对
 * @property int $is_system 1:系统自带
 * @property int $list_order 排序
 * @property int $disabled 1:禁用
 */
class Sysconfig extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%sysconfig}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name','type','bak'], 'required'],
            [['value'], 'string'],
            [['type', 'is_system', 'is_form', 'list_order', 'disabled'], 'integer'],
            [['name', 'bak'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','sysconfig.id'),
            'name' => Yii::t('attr','sysconfig.name'),
            'value' => Yii::t('attr','sysconfig.value'),
            'bak' => Yii::t('attr','sysconfig.bak'),
            'type' => Yii::t('attr','sysconfig.type'),
            'is_system' => Yii::t('attr','sysconfig.is_system'),
            'is_form' => Yii::t('attr','sysconfig.is_form'),
            'list_order' => Yii::t('attr','sysconfig.list_order'),
            'disabled' => Yii::t('attr','sysconfig.disabled'),
        ];
    }


    //配置类型
    public static function typeOptions($k=null)
    {
        $options = array('1'=>'键值对','2'=>'普通选项组','3'=>'普通值');
        if(is_numeric($k))return $options[$k];
        return $options;
    }

    //表单类型
    public static function formtypeOptions($k=null)
    {
        $options = array('1'=>'普通输入','2'=>'普通输入+无限制复选框','3'=>'普通输入+（无限制+禁止）下拉框选项','5'=>'普通开关');
        if(is_numeric($k))return $options[$k];
        return $options;
    }

    public static function returnInputHtml($k,$value,$bak,$type=1)
    {
        if($type==5)
        {
             $checkedStr = $value==1?'checked':'';
             $html = '<input  '.$checkedStr.' type="checkbox" switch="success" class="row-switch"   name="settings['.$k.']"  id="settings_'.$k.'"    value="1">';
             $html .='<label class="switch-check-label mt10" for="settings_'.$k.'" data-on-label="开启" data-off-label="关闭"></label>';
        }
        else
        {
            $html = '<input type="text"  class="form-control " name="settings['.$k.']" id="settings_'.$k.'" autocomplete="off" value="'.$value.'" >';
            $html .='<div class="text-muted input-word-aux">'.$bak.'</div>';
        }

        return $html;

    }

    public static function returnOptionsHtml($k,$v,$type)
    {
        if($type==2)
        {
            $checkedStr = $v==0?'checked':'';
            $html = '<div class="form-check">';
            $html .='<input class="form-check-input nolimit" type="checkbox" data-inputid="settings_'.$k.'"  '.$checkedStr.'><span>无限制</span>';
            $html .='</div>';
        }

        if($type==3)
        {
            $selectedStr1 = $v!=0&&$v!=-1?'selected':'';
            $selectedStr2 = $v==0&&is_numeric($v)?'selected':'';
            $selectedStr3 = $v==-1?'selected':'';
            $html  = '<select class="form-select seltype" data-inputid="settings_'.$k.'">';
            $html .= ' <option value=" " '.$selectedStr1.' >默认</option>';
            $html .= ' <option value="0"  '.$selectedStr2.' >无限制</option>';
            $html .= ' <option value="-1" '.$selectedStr3.'>禁止操作</option>';
            $html .= '</select>';
        }
        return $html;

    }


}
