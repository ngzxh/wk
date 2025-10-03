<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_money_log}}".
 *
 * @property int $id Id
 * @property int $user_id 用户Id
 * @property int $change_type 1:收 2：支
 * @property float $change_num
 * @property float $before_num
 * @property float $after_num
 * @property string $bak 备注
 * @property string $field 关联用户字段
 * @property int $status 状态
 * @property int $create_time 时间
 */
class UserMoneyLog extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_money_log}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'change_type', 'status', 'create_time'], 'integer'],
            [['change_num', 'before_num', 'after_num'], 'number'],
            [['create_time'], 'required'],
            [['bak'], 'string', 'max' => 300],
            [['field'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Id',
            'user_id' => Yii::t('attr','user_money_log.user_id'),
            'change_type' => Yii::t('attr','user_money_log.change_type'),
            'change_num' => Yii::t('attr','user_money_log.change_num'),
            'before_num' => Yii::t('attr','user_money_log.before_num'),
            'after_num' => Yii::t('attr','user_money_log.after_num'),
            'bak' => Yii::t('attr','user_money_log.bak'),
            'field' => Yii::t('attr','user_money_log.field'),
            'status' => Yii::t('attr','user_money_log.status'),
            'create_time' => Yii::t('attr','user_money_log.create_time'),
        ];
    }
}
