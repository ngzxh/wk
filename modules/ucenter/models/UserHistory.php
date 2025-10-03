<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_history}}".
 *
 * @property int $id ID
 * @property string $table_name 信息类型
 * @property int $data_id 信息ID
 * @property int $user_id 访问人
 * @property int $create_time 添加时间
 */
class UserHistory extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_history}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['table_name', 'data_id', 'user_id', 'create_time'], 'required'],
            [['data_id', 'user_id', 'create_time'], 'integer'],
            [['table_name'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','user_history.id'),
            'table_name' => Yii::t('attr','user_history.table_name'),
            'data_id' => Yii::t('attr','user_history.data_id'),
            'user_id' => Yii::t('attr','user_history.user_id'),
            'create_time' => Yii::t('attr','user_history.create_time'),
        ];
    }
}
