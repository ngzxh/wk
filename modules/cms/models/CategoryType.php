<?php

namespace app\modules\cms\models;

use Yii;

/**
 * This is the model class for table "{{%category_type}}".
 *
 * @property int $type_id ID
 * @property int $content_model_id 所属模型
 * @property string $type_name 类别名称
 * @property string $description 描述
 * @property int $list_order 排序
 * @property int $disabled 禁用
 */
class CategoryType extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%category_type}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['content_model_id', 'list_order', 'disabled'], 'integer'],
            [['type_name'], 'required'],
            [['type_name'], 'string', 'max' => 30],
            [['description'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'type_id' => Yii::t('attr','category_type.type_id'),
            'content_model_id' => Yii::t('attr','category_type.content_model_id'),
            'type_name' => Yii::t('attr','category_type.type_name'),
            'description' => Yii::t('attr','category_type.description'),
            'list_order' =>Yii::t('attr','category_type.list_order'),
            'disabled' =>Yii::t('attr','category_type.disabled'),
        ];
    }
}
