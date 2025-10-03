<?php

namespace app\modules\ucenter\models;

use Yii;

/**
 * This is the model class for table "{{%user_detail}}".
 *
 * @property int $user_id
 * @property string $alipay_name
 * @property string $alipay_account
 * @property string $bank_real_name
 * @property string $bank_name
 * @property int $bank_region
 * @property string $bank_branch
 * @property string $bank_no
 * @property int $cert_1
 * @property int $cert_2
 * @property int $cert_3
 * @property int $cert_4
 * @property int $cert_5
 * @property int $cert_6
 * @property int $goods_num
 * @property int $article_num
 * @property int $doc_num
 * @property int $collection_num
 * @property int $answer_num
 * @property int $quesion_num
 * @property int $course_num
 * @property int $fans_num
 */
class UserDetail extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_detail}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['user_id', 'bank_region', 'cert_1', 'cert_2', 'cert_3', 'cert_4', 'cert_5', 'cert_6', 'goods_num', 'article_num', 'doc_num', 'collection_num', 'answer_num', 'quesion_num', 'course_num', 'fans_num'], 'integer'],
            [['alipay_name', 'alipay_account', 'bank_real_name', 'bank_name', 'bank_branch', 'bank_no'], 'string', 'max' => 255],
            [['user_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'User ID',
            'alipay_name' => 'Alipay Name',
            'alipay_account' => 'Alipay Account',
            'bank_real_name' => 'Bank Real Name',
            'bank_name' => 'Bank Name',
            'bank_region' => 'Bank Region',
            'bank_branch' => 'Bank Branch',
            'bank_no' => 'Bank No',
            'cert_1' => 'Cert 1',
            'cert_2' => 'Cert 2',
            'cert_3' => 'Cert 3',
            'cert_4' => 'Cert 4',
            'cert_5' => 'Cert 5',
            'cert_6' => 'Cert 6',
            'goods_num' => 'Goods Num',
            'article_num' => 'Article Num',
            'doc_num' => 'Doc Num',
            'collection_num' => 'Collection Num',
            'answer_num' => 'Answer Num',
            'quesion_num' => 'Quesion Num',
            'course_num' => 'Course Num',
            'fans_num' => 'Fans Num',
        ];
    }
}
