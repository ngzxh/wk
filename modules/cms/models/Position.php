<?php

namespace app\modules\cms\models;

use Yii;

/**
 * This is the model class for table "{{%position}}".
 *
 * @property int $position_id 推荐位id
 * @property int $content_model_id 模型id
 * @property int $cat_id 栏目id
 * @property string $name 名称
 * @property int $max_num 最大保存条数
 * @property int $list_order 排序
 * @property string $thumb 缩略图
 * @property int $fee 付费
 */
class Position extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%position}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['content_model_id', 'cat_id', 'max_num', 'list_order', 'fee'], 'integer'],
            [['name'], 'string', 'max' => 30],
            [['thumb'], 'string', 'max' => 200],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'position_id' => Yii::t('attr','position.position_id'),
            'content_model_id' => Yii::t('attr','position.content_model_id'),
            'cat_id' => Yii::t('attr','position.cat_id'),
            'name' => Yii::t('attr','position.name'),
            'max_num' => Yii::t('attr','position.max_num'),
            'list_order' => Yii::t('attr','position.list_order'),
            'thumb' => Yii::t('attr','position.thumb'),
            'fee' =>Yii::t('attr','position.fee'),
        ];
    }

    public function getCat()
    {
        return $this->cat_id?\app\modules\cms\models\Category::findOne($this->cat_id):null;
    }
}
