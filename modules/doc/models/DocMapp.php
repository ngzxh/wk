<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%doc_mapp}}".
 *
 * @property int $id
 * @property int $preview_num
 * @property int $page_num
 * @property string|null $imgcode
 * @property int $status
 */
class DocMapp extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_mapp}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'required'],
            [['id', 'preview_num', 'page_num', 'status'], 'integer'],
            [['imgcode'], 'string'],
            [['id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'preview_num' => 'Preview Num',
            'page_num' => 'Page Num',
            'imgcode' => 'Imgcode',
            'status' => 'Status',
        ];
    }
}
