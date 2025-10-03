<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%doc_downcode}}".
 *
 * @property int $id ID
 * @property int $doc_id 文档ID
 * @property string $openid 用户标识
 * @property string $downcode 下载码
 * @property int $user_id
 * @property int $doc_user_id 文档用户
 * @property int $is_ad 推广文档
 * @property int $type 类型（1：下载码 2：订单号）
 * @property int $create_time 创建时间
 */
class DocDowncode extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_downcode}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['doc_id', 'downcode', 'create_time'], 'required'],
            [['doc_id', 'user_id', 'doc_user_id', 'is_ad', 'type', 'used', 'create_time'], 'integer'],
            [['openid', 'downcode'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'doc_id' => '文档ID',
            'openid' => '用户标识',
            'downcode' => '下载码',
            'user_id' => 'User ID',
            'doc_user_id' => '文档用户',
            'is_ad' => '推广文档',
            'type' => '类型（1：下载码 2：订单号）',
            'used' => '类型（1：下载码 2：订单号）',
            'create_time' => '创建时间',
        ];
    }
}
