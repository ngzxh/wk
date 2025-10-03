<?php

namespace app\modules\cms\models;

use Yii;

/**
 * This is the model class for table "{{%copy_from}}".
 *
 * @property int $id ID
 * @property string $name 来源名称
 * @property string $url 来源地址
 * @property string $logo 来源logo
 * @property int $list_order 排序
 */
class CopyFrom extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%copy_from}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'url'], 'required'],
            [['list_order'], 'integer'],
            [['name'], 'string', 'max' => 30],
            [['url'], 'string', 'max' => 100],
            [['logo'], 'string', 'max' => 1000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','copy_from.id'),
            'name' => Yii::t('attr','copy_from.name'),
            'url' => Yii::t('attr','copy_from.url'),
            'logo' => Yii::t('attr','copy_from.logo'),
            'list_order' => Yii::t('attr','copy_from.list_order'),
        ];
    }
}
