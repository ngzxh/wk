<?php

namespace app\modules\cms\models;

use Yii;

/**
 * This is the model class for table "{{%category_config}}".
 *
 * @property int $id ID
 * @property string $name 配置标识符
 * @property string $var_name 变量名
 * @property string|null $value 配置
 * @property string $bak 备注
 * @property int $type 1:key-value 键值对
 * @property int $cat_id 栏目ID
 * @property int $level 联动菜单层级
 * @property int $list_order 排序
 * @property int $disabled 1:禁用
 */
class CategoryConfig extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%category_config}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['value', 'var_name'], 'string'],
            [['type', 'cat_id', 'level', 'dropdown', 'list_order', 'disabled'], 'integer'],
            [['name', 'var_name', 'bak'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','category_config.id'),
            'name' =>Yii::t('attr','category_config.name'),
            'var_name' => Yii::t('attr','category_config.var_name'),
            'value' => Yii::t('attr','category_config.value'),
            'bak' => Yii::t('attr','category_config.bak'),
            'type' => Yii::t('attr','category_config.type'),
            'cat_id' => Yii::t('attr','category_config.cat_id'),
            'level' => Yii::t('attr','category_config.level'),
            'dropdown' => Yii::t('attr','category_config.dropdown'),
            'list_order' => Yii::t('attr','category_config.list_order'),
            'disabled' => Yii::t('attr','category_config.disabled'),
        ];
    }
    //配置类型
    public static function typeOptions($k=null)
    {
        $options = array('1'=>'键值对','2'=>'普通选项组','3'=>'系统参数','4'=>'联动菜单');
        if(is_numeric($k))return $options[$k];
        return $options;
    }


}
