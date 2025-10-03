<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_open_auth}}".
 *
 * @property int $id ID
 * @property int $user_id 本地用户ID
 * @property string $app 第三方应用
 * @property string $app_uid 第三方应用的标识符
 * @property string $app_unionid 联合ID
 * @property string $app_unionname 联合平台名称
 * @property string|null $user_info
 * @property string $hash
 * @property string $scene_id 场景ID
 * @property int $bind_time 绑定时间
 */
class UserOpenAuth extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_open_auth}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'bind_time'], 'integer'],
            [['app_uid', 'bind_time'], 'required'],
            [['user_info'], 'string'],
            [['app'], 'string', 'max' => 15],
            [['app_uid', 'app_unionid'], 'string', 'max' => 64],
            [['app_unionname','share_no'], 'string', 'max' => 50],
            [['hash', 'scene_id'], 'string', 'max' => 32],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => '本地用户ID',
            'app' => '第三方应用',
            'app_uid' => '第三方应用的标识符',
            'app_unionid' => '联合ID',
            'app_unionname' => '联合平台名称',
            'user_info' => 'User Info',
            'hash' => 'Hash',
            'scene_id' => '场景ID',
            'share_no' => '分销代码',
            'bind_time' => '绑定时间',
        ];
    }
}
