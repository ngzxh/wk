<?php

namespace app\modules\doc\models;

use Yii;

/**
 * This is the model class for table "{{%doc_data}}".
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
class DocData extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc_data}}';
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
            [['hash'], 'string', 'max' => 255],
            [['id'], 'unique'],
            [['content'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pagination_type' => '分页类型',
            'maxchar_perpage' => '每页最大字符数',
            'file' => '文件',
            'content' => '详情',
            'relation' => '相关文档',
            'group_ids_view' => 'Group Ids View',
            'packfiles' => '压缩包文档结构',
            'imgcode' => '转码图片',
            'h5code' => '转码h5',
            'read_price' => '阅读价格',
            'template' => '模板',
            'pay_type' => '购买方式',
            'allow_comment' => '允许评论',
            'docs' => '合辑文档信息',
            'commission_rules' => '分销规则',
            'hash' => '文件地址加密HASH',
        ];
    }
}
