<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_num}}".
 *
 * @property int $id
 * @property int $user_id
 * @property string $date
 * @property int $doc_uploadnum 上传的文档数量
 * @property int $pub_articlenum 发布的文章数量
 * @property int $pub_questionnum 提问数量
 * @property int $pub_answernum 回答数量
 */
class UserNum extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_num}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'date'], 'required'],
            [['user_id', 'doc_uploadnum', 'pub_articlenum', 'pub_questionnum', 'pub_answernum'], 'integer'],
            [['date'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'date' => 'Date',
            'doc_uploadnum' => '上传的文档数量',
            'pub_articlenum' => '发布的文章数量',
            'pub_questionnum' => '提问数量',
            'pub_answernum' => '回答数量',
        ];
    }
}
