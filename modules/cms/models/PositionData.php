<?php

namespace app\modules\cms\models;

use Yii;

/**
 * This is the model class for table "{{%position_data}}".
 *
 * @property int $id ID
 * @property int $data_id 关联记录ID
 * @property int $cat_id 栏目id
 * @property int $position_id 推荐位id
 * @property int $content_model_id 内容模型ID
 * @property string $thumb 缩略图
 * @property string $data 数据信息
 * @property int $expiration 过期时间
 * @property int $syn_edit 是否同步编辑
 * @property int $status 1:审核通过
 * @property int $list_order 排序
 */
class PositionData extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%position_data}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['data_id', 'data'], 'required'],
            [['data_id', 'cat_id', 'position_id', 'content_model_id', 'expiration', 'syn_edit', 'status', 'list_order'], 'integer'],
            [['data'], 'string'],
            [['thumb'], 'string', 'max' => 500],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','position_data.id'),
            'data_id' => Yii::t('attr','position_data.data_id'),
            'cat_id' => Yii::t('attr','position_data.cat_id'),
            'position_id' => Yii::t('attr','position_data.position_id'),
            'content_model_id' =>Yii::t('attr','position_data.content_model_id'),
            'thumb' => Yii::t('attr','position_data.thumb'),
            'data' => Yii::t('attr','position_data.data'),
            'expiration' => Yii::t('attr','position_data.expiration'),
            'syn_edit' => Yii::t('attr','position_data.syn_edit'),
            'status' => Yii::t('attr','position_data.status'),
            'list_order' => Yii::t('attr','position_data.list_order'),
        ];
    }
}
