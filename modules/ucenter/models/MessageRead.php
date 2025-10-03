<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%message_read}}".
 *
 * @property int $id ID
 * @property int $user_id 用户ID
 * @property int $m_id 消息ID
 * @property int $read_time 读取时间
 * @property int $is_delete 删除
 */
class MessageRead extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%message_read}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'm_id', 'read_time'], 'required'],
            [['user_id', 'm_id', 'read_time', 'is_delete'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => '用户ID',
            'm_id' => '消息ID',
            'read_time' => '读取时间',
            'is_delete' => '删除',
        ];
    }
}
