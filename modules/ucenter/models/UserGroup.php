<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_group}}".
 *
 * @property int $group_id
 * @property string $group_name
 * @property string $icon
 * @property string $description
 * @property int $content_model_id
 * @property string $settings_config 设置参数
 * @property string|null $settings 设置
 * @property int $disabled
 * @property int $is_default
 * @property int $list_order
 */
class UserGroup extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_group}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['group_name', 'content_model_id'], 'required'],
            [['content_model_id', 'disabled', 'is_default', 'list_order'], 'integer'],
            [['settings'], 'string'],
            [['group_name'], 'string', 'max' => 15],
            [['icon'], 'string', 'max' => 30],
            [['description'], 'string', 'max' => 100],
            [['settings_config'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'group_id' => Yii::t('attr','user_group.group_id'),
            'group_name' => Yii::t('attr','user_group.group_name'),
            'icon' => Yii::t('attr','user_group.icon'),
            'description' => Yii::t('attr','user_group.description'),
            'content_model_id' => Yii::t('attr','user_group.content_model_id'),
            'settings_config' => Yii::t('attr','user_group.settings_config'),
            'settings' => Yii::t('attr','user_group.settings'),
            'disabled' => Yii::t('attr','user_group.disabled'),
            'is_default' =>  Yii::t('attr','user_group.is_default'),
            'list_order' =>  Yii::t('attr','user_group.list_order'),
        ];
    }
}
