<?php

namespace app\modules\cms\models;

use Yii;

/**
 * This is the model class for table "{{%category_sonconfig}}".
 *
 * @property int $id
 * @property int $cat_id
 * @property int $ext_id
 */
class CategorySonconfig extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%category_sonconfig}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cat_id', 'ext_id'], 'required'],
            [['cat_id', 'ext_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'cat_id' => 'Cat ID',
            'ext_id' => 'Ext ID',
        ];
    }
}
