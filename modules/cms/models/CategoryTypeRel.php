<?php

namespace app\modules\cms\models;

use Yii;

/**
 * This is the model class for table "{{%category_type_rel}}".
 *
 * @property int $id
 * @property int $type_id
 * @property int $cat_id
 */
class CategoryTypeRel extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%category_type_rel}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type_id', 'cat_id'], 'required'],
            [['type_id', 'cat_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','category_type_rel.id'),
            'type_id' => Yii::t('attr','category_type_rel.type_id'),
            'cat_id' => Yii::t('attr','category_type_rel.cat_id'),
        ];
    }
}
