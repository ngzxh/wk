<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_group_menu}}".
 *
 * @property int $group_menu_id ID
 * @property int $group_level_id 用户等级ID
 * @property string $hash 菜单HASH
 */
class UserGroupMenu extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_group_menu}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['group_level_id'], 'required'],
            [['group_level_id'], 'integer'],
            [['hash'], 'string', 'max' => 32],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'group_menu_id' => 'ID',
            'group_level_id' => '用户等级ID',
            'hash' => '菜单HASH',
        ];
    }
}
