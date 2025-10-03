<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_stars}}".
 *
 * @property int $id ID
 * @property string $table_name 信息表
 * @property int $data_id 信息ID
 * @property int $user_id 收藏人
 * @property float $score 评分
 * @property int $create_time 添加时间
 */
class UserStars extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_stars}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['table_name', 'data_id', 'user_id', 'create_time'], 'required'],
            [['data_id', 'user_id', 'create_time'], 'integer'],
            [['score'], 'number'],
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
            'table_name' => '信息表',
            'data_id' => '信息ID',
            'user_id' => '收藏人',
            'score' => '评分',
            'create_time' => '添加时间',
        ];
    }
}
