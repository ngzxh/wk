<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%doc_col}}".
 *
 * @property int $id
 * @property int $col_id
 * @property int $doc_id
 */
class DocCol extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_col}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['col_id', 'doc_id'], 'required'],
            [['col_id', 'doc_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'col_id' => 'Col ID',
            'doc_id' => 'Doc ID',
        ];
    }
}
