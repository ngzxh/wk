<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_favorite}}".
 *
 * @property int $id ID
 * @property int $cat_id 栏目ID
 * @property string $table_name 信息类型
 * @property int $data_id 信息ID
 * @property int $user_id 收藏人
 * @property int $create_time 添加时间
 */
class UserFavorite extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_favorite}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cat_id', 'data_id', 'user_id', 'create_time'], 'integer'],
            [['table_name', 'data_id', 'user_id', 'create_time'], 'required'],
            [['table_name'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','user_favorite.id'),
            'cat_id' => Yii::t('attr','user_favorite.cat_id'),
            'table_name' => Yii::t('attr','user_favorite.table_name'),
            'data_id' => Yii::t('attr','user_favorite.data_id'),
            'user_id' => Yii::t('attr','user_favorite.user_id'),
            'create_time' =>Yii::t('attr','user_favorite.create_time'),
        ];
    }
}
