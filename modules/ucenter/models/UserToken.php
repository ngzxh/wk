<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_token}}".
 *
 * @property int $id ID
 * @property int $user_id 用户ID
 * @property string $token token
 * @property int $request_from 请求来源
 * @property int $status 1：有效 0：无效
 * @property int $create_time 登录时间
 */
class UserToken extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_token}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'token', 'create_time'], 'required'],
            [['user_id', 'request_from', 'status', 'create_time'], 'integer'],
            [['token'], 'string', 'max' => 100],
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
            'token' => 'token',
            'request_from' => '请求来源',
            'status' => '1：有效 0：无效',
            'create_time' => '登录时间',
        ];
    }
}
