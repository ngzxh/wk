<?php

namespace app\modules\cms\models;

use Yii;

/**
 * This is the model class for table "{{%page}}".
 *
 * @property int $cat_id 栏目ID
 * @property string $title 标题
 * @property string $style 风格
 * @property string $keywords 关键词
 * @property string $description 摘要
 * @property string|null $content 内容
 * @property string $template 模板
 * @property string $thumb 封面图
 * @property int $update_time 更新时间
 */
class Page extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%page}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cat_id', 'title'], 'required'],
            [['cat_id', 'update_time'], 'integer'],
            [['content'], 'string'],
            [['title'], 'string', 'max' => 300],
            [['style'], 'string', 'max' => 24],
            [['keywords'], 'string', 'max' => 40],
            [['description'], 'string', 'max' => 500],
            [['template'], 'string', 'max' => 50],
            [['thumb'], 'string', 'max' => 1000],
            [['cat_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'cat_id' =>Yii::t('attr','page.cat_id'),
            'title' =>Yii::t('attr','page.title'),
            'style' =>Yii::t('attr','page.style'),
            'keywords' =>Yii::t('attr','page.keywords'),
            'description' =>Yii::t('attr','page.description'),
            'content' =>Yii::t('attr','page.content'),
            'template' =>Yii::t('attr','page.template'),
            'thumb' => Yii::t('attr','page.thumb'),
            'update_time' =>Yii::t('attr','page.update_time'),
        ];
    }
}
