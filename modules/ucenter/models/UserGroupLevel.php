<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_group_level}}".
 *
 * @property int $id ID
 * @property string $name 名称
 * @property int $user_group_id 用户组
 * @property string $settings 配置
 * @property string $channel 频道
 * @property int $disabled 禁用
 */
class UserGroupLevel extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_group_level}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['user_group_id', 'is_default', 'disabled'], 'integer'],
            [['name', 'channel'], 'string', 'max' => 50],
            [['settings'], 'string', 'max' => 2000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => '名称',
            'user_group_id' => '用户组',
            'settings' => '设置',
            'channel' => '频道',
            'is_default' => '系统默认',
            'disabled' => '禁用',
        ];
    }
}
