<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_login_log}}".
 *
 * @property int $id ID
 * @property int $user_id 用户ID
 * @property int $login_ip 登录IP
 * @property int $login_time 登录时间
 * @property int $request_from 登录来源
 * @property int $create_time 记录生成时间
 * @property int $update_time 记录更新时间
 */
class UserLoginLog extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_login_log}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['user_id', 'login_ip', 'login_time', 'request_from', 'create_time', 'update_time'], 'integer'],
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
            'login_ip' => '登录IP',
            'login_time' => '登录时间',
            'request_from' => '登录来源',
            'create_time' => '记录生成时间',
            'update_time' => '记录更新时间',
        ];
    }
}
