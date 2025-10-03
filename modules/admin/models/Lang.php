<?php

namespace app\modules\admin\models;

use Yii;

/**
 * This is the model class for table "{{%lang}}".
 *
 * @property int $id ID
 * @property string $lang 语言
 * @property string $lang_file 文件
 * @property string $lang_key 键
 * @property string $lang_value 值
 */
class Lang extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%lang}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lang', 'lang_file', 'lang_key', 'lang_value'], 'required'],
            [['lang_value'], 'string'],
            [['lang', 'lang_file'], 'string', 'max' => 15],
            [['lang_key'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'lang' => 'Lang',
            'lang_file' => 'Lang File',
            'lang_key' => 'Lang Key',
            'lang_value' => 'Lang Value',
        ];
    }
}
