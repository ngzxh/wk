<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_point_log}}".
 *
 * @property int $id ID
 * @property int $user_id 用户id
 * @property int $before_num 变化前数量
 * @property int $after_num 变化后数量
 * @property int $change_num 变化数量
 * @property string $table_name 信息类型
 * @property int $data_id 关联信息ID
 * @property int $change_type 1:增加 2：减少
 * @property int $create_time 时间
 * @property string $bak 备注
 */
class UserPointLog extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_point_log}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'before_num', 'after_num', 'change_num', 'change_type', 'create_time'], 'required'],
            [['user_id', 'before_num', 'after_num', 'change_num', 'data_id', 'change_type', 'create_time'], 'integer'],
            [['table_name', 'bak'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','user_point_log.id'),
            'user_id' => Yii::t('attr','user_point_log.user_id'),
            'before_num' => Yii::t('attr','user_point_log.before_num'),
            'after_num' => Yii::t('attr','user_point_log.after_num'),
            'change_num' =>Yii::t('attr','user_point_log.change_num'),
            'table_name' => Yii::t('attr','user_point_log.table_name'),
            'data_id' => Yii::t('attr','user_point_log.data_id'),
            'change_type' => Yii::t('attr','user_point_log.change_type'),
            'create_time' => Yii::t('attr','user_point_log.create_time'),
            'bak' => Yii::t('attr','user_point_log.bak'),
        ];
    }
}
