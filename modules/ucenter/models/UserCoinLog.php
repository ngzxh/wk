<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_coin_log}}".
 *
 * @property int $id ID
 * @property int $user_id 用户id
 * @property float $before_num 变化前数量
 * @property float $after_num 变化后数量
 * @property float $change_num 变化数量
 * @property string $table_name 关联信息表
 * @property int $data_id 关联信息ID
 * @property int $change_type 1:增加 2：减少
 * @property int $create_time 时间
 * @property string $bak 备注
 * @property string $field 关联用户字段
 */
class UserCoinLog extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_coin_log}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'before_num', 'after_num', 'change_num', 'change_type', 'create_time'], 'required'],
            [['user_id', 'data_id', 'change_type', 'create_time'], 'integer'],
            [['before_num', 'after_num', 'change_num'], 'number'],
            [['table_name', 'bak', 'field'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => '用户id',
            'before_num' => '变化前数量',
            'after_num' => '变化后数量',
            'change_num' => '变化数量',
            'table_name' => '关联信息表',
            'data_id' => '关联信息ID',
            'change_type' => '1:增加 2：减少',
            'create_time' => '时间',
            'bak' => '备注',
            'field' => '关联用户字段',
        ];
    }
}
