<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%chapter}}".
 *
 * @property int $chapter_id
 * @property int $cat_id
 * @property string $name
 * @property int $parent_id
 * @property int $has_child
 * @property string|null $arr_child_ids
 * @property int $list_order
 * @property int $disabled
 */
class Chapter extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%chapter}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cat_id', 'parent_id', 'has_child', 'list_order', 'disabled'], 'integer'],
            [['name'], 'required'],
            [['arr_child_ids'], 'string'],
            [['name'], 'string', 'max' => 30],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'chapter_id' => Yii::t('attr','chapter.chapter_id'),
            'cat_id' => Yii::t('attr','chapter.cat_id'),
            'name' => Yii::t('attr','chapter.name'),
            'parent_id' => Yii::t('attr','chapter.parent_id'),
            'has_child' => Yii::t('attr','chapter.has_child'),
            'arr_child_ids' => Yii::t('attr','chapter.arr_child_ids'),
            'list_order' => Yii::t('attr','chapter.list_order'),
            'disabled' => Yii::t('attr','chapter.disabled'),
        ];
    }
}
