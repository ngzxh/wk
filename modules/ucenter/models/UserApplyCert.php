<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_apply_cert}}".
 *
 * @property int $id ID
 * @property int $user_id 用户ID
 * @property int|null $cert_type 认证类型
 * @property string|null $cert_info 用户提交的认证资料
 * @property int $process 1:已处理 0：待处理
 * @property int $process_result 1:通过 2：拒绝 
 * @property int $process_time 处理时间
 * @property string $reason 处理原因
 * @property int $admin_id 处理人：后台管理员userid
 * @property int $create_time 生成时间
 * @property int $update_time 更新时间
 */
class UserApplyCert extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_apply_cert}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'cert_type'], 'required'],
            [['user_id', 'cert_type', 'process', 'process_result', 'process_time', 'admin_id', 'create_time', 'update_time'], 'integer'],
            [['cert_info'], 'string'],
            [['reason'], 'string', 'max' => 500],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','user_apply_cert.id'),
            'user_id' => Yii::t('attr','user_apply_cert.user_id'),
            'cert_type' => Yii::t('attr','user_apply_cert.cert_type'),
            'cert_info' => Yii::t('attr','user_apply_cert.cert_info'),
            'process' => Yii::t('attr','user_apply_cert.process'),
            'process_result' => Yii::t('attr','user_apply_cert.process_result'),
            'process_time' => Yii::t('attr','user_apply_cert.process_time'),
            'reason' => Yii::t('attr','user_apply_cert.reason'),
            'admin_id' => Yii::t('attr','user_apply_cert.admin_id'),
            'create_time' => Yii::t('attr','user_apply_cert.create_time'),
            'update_time' => Yii::t('attr','user_apply_cert.update_time'),
        ];
    }

    public function getUser()
    {
        return User::findOne($this->user_id);
    }


}
