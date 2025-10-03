<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%share_log}}".
 *
 * @property int $id ID
 * @property string $share_no 分销单号
 * @property string $table_name 信息类型
 * @property int $data_id 关联信息ID
 * @property int $agent_id 分销人
 * @property int $status 成交状态
 * @property int $create_time 创建时间
 */
class ShareLog extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%share_log}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['share_no', 'agent_id', 'create_time'], 'required'],
            [['data_id', 'agent_id', 'status', 'create_time'], 'integer'],
            [['share_no'], 'string', 'max' => 32],
            [['table_name'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'share_no' => '分销单号',
            'table_name' => '信息类型',
            'data_id' => '关联信息ID',
            'agent_id' => '分销人',
            'status' => '成交状态',
            'create_time' => '创建时间',
        ];
    }
}
