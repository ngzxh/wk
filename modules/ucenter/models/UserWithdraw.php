<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_withdraw}}".
 *
 * @property int $id ID
 * @property int $user_id 用户ID
 * @property string $title 账户类型
 * @property string $real_name 户名
 * @property string $account 账户
 * @property float $money 金额
 * @property int $process 处理状态
 * @property int $process_result 处理结果
 * @property string $process_reason 拒绝原因
 * @property string $bak 备注
 * @property int $create_time 申请时间
 * @property int $process_time 处理时间
 */
class UserWithdraw extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_withdraw}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['user_id', 'process', 'process_result', 'create_time', 'process_time'], 'integer'],
            [['money','fee','real_money'], 'number'],
            [['title', 'real_name'], 'string', 'max' => 50],
            [['account', 'process_reason'], 'string', 'max' => 255],
            [['bak'], 'string', 'max' => 200],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','user_withdraw.id'),
            'user_id' => Yii::t('attr','user_withdraw.user_id'),
            'title' => Yii::t('attr','user_withdraw.title'),
            'real_name' => Yii::t('attr','user_withdraw.real_name'),
            'account' => Yii::t('attr','user_withdraw.account'),
            'money' =>Yii::t('attr','user_withdraw.money'),
            'fee' => Yii::t('attr','user_withdraw.fee'),
            'real_money' => Yii::t('attr','user_withdraw.real_money'),
            'process' => Yii::t('attr','user_withdraw.process'),
            'process_result' => Yii::t('attr','user_withdraw.process_result'),
            'process_reason' => Yii::t('attr','user_withdraw.process_reason'),
            'bak' => Yii::t('attr','user_withdraw.bak'),
            'create_time' => Yii::t('attr','user_withdraw.create_time'),
            'process_time' => Yii::t('attr','user_withdraw.process_time'),
        ];
    }
    public function getUser()
    {
        return $this->user_id?\app\modules\ucenter\models\User::findOne($this->user_id):null;
    }

}
