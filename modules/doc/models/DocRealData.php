<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%doc_real_data}}".
 *
 * @property int $id
 * @property int|null $pagination_type
 * @property int|null $maxchar_perpage
 * @property string|null $file
 * @property string $content
 * @property string $relation
 * @property string $group_ids_view
 * @property string|null $packfiles
 * @property string|null $imgcode
 * @property string|null $h5code
 * @property float $read_price
 * @property string $template
 * @property int $pay_type
 * @property int $allow_comment
 * @property string|null $docs
 * @property string|null $commission_rules
 */
class DocRealData extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_real_data}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'required'],
            [['id', 'pagination_type', 'maxchar_perpage', 'pay_type', 'allow_comment'], 'integer'],
            [['file', 'content', 'packfiles', 'imgcode', 'h5code', 'docs', 'commission_rules'], 'string'],
            [['read_price'], 'number'],
            [['relation'], 'string', 'max' => 1000],
            [['group_ids_view'], 'string', 'max' => 500],
            [['template'], 'string', 'max' => 100],
            [['id'], 'unique'],
            [['hash'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pagination_type' => 'Pagination Type',
            'maxchar_perpage' => 'Maxchar Perpage',
            'file' => 'File',
            'content' => 'Content',
            'relation' => 'Relation',
            'group_ids_view' => 'Group Ids View',
            'packfiles' => 'Packfiles',
            'imgcode' => 'Imgcode',
            'h5code' => 'H5code',
            'read_price' => 'Read Price',
            'template' => 'Template',
            'pay_type' => 'Pay Type',
            'allow_comment' => 'Allow Comment',
            'docs' => 'Docs',
            'commission_rules' => 'Commission Rules',
            'hash' => '文件地址加密HASH',
        ];
    }
}
