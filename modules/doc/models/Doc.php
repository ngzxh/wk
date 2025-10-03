<?php

namespace app\modules\doc\models;

use app\common\components\SiteUrl;
use app\common\helpers\Identify;
use app\models\Tag;
use app\modules\cms\models\Category;
use Yii;

/**
 * This is the model class for table "{{%doc}}".
 *
 * @property int $id
 * @property int $parent_cat_id
 * @property int $root_cat_id
 * @property int $cat_id
 * @property int $type_id
 * @property int $doc_type
 * @property string $title
 * @property string $keywords
 * @property string $description
 * @property string $tags
 * @property string $thumb
 * @property int $is_link
 * @property string $url
 * @property int $is_position
 * @property string $ext_type_1
 * @property string $ext_type_2
 * @property string $ext_type_3
 * @property string $ext_type_4
 * @property string $ext_type_5
 * @property string $md5
 * @property string $ext
 * @property int $filesize
 * @property int $preview_num
 * @property int $page_num
 * @property int $trans_status
 * @property int|null $transfer_start_time
 * @property int|null $transfer_end_time
 * @property int $vip_free
 * @property int $is_vip
 * @property string $pan_url
 * @property string $pan_pwd
 * @property float $coin_price
 * @property int $doc_num
 * @property int $point_price
 * @property string $audit_bak
 * @property float $fixed_index
 * @property string $user_name
 * @property int $status
 * @property int $is_new
 * @property int $is_hot
 * @property int $is_original
 * @property int $is_recommend
 * @property int $views
 * @property int $favors
 * @property int $digs
 * @property int $comments
 * @property int $downs
 * @property int $sales
 * @property float $stars
 * @property int $is_ad
 * @property int $shares
 * @property int $is_delete
 * @property int $create_time
 * @property int $update_time
 * @property int $view_ad
 * @property int $list_order
 * @property int $sys_add
 * @property string $theme
 * @property string $cat_ids
 * @property int $user_id
 */
class Doc extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%doc}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parent_cat_id', 'root_cat_id', 'cat_id', 'type_id', 'doc_type', 'is_link', 'is_position', 'filesize', 'preview_num', 'page_num', 'trans_status', 'transfer_start_time', 'transfer_end_time', 'vip_free', 'is_vip', 'doc_num', 'point_price', 'status', 'is_new', 'is_hot', 'is_original', 'is_recommend', 'is_template', 'is_elected', 'is_free', 'is_badcom','is_badlogin','is_badvip','is_print', 'chapter_id','views', 'favors', 'digs', 'comments', 'downs', 'sales', 'is_ad', 'shares', 'is_delete', 'create_time', 'update_time', 'view_ad', 'list_order', 'sys_add', 'user_id'], 'integer'],
            [['coin_price', 'fixed_index', 'stars'], 'number'],
            [['user_name'], 'required'],
            [['title', 'tags', 'ext_type_1', 'ext_type_2', 'ext_type_3', 'ext_type_4', 'ext_type_5', 'md5', 'ext', 'pan_url', 'pan_pwd', 'audit_bak', 'cat_ids'], 'string', 'max' => 255],
            [['keywords', 'description', 'thumb', 'url'], 'string', 'max' => 500],
            [['user_name', 'theme'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('attr','doc.id'),
            'parent_cat_id' => Yii::t('attr','doc.parent_cat_id'),
            'root_cat_id' =>  Yii::t('attr','doc.root_cat_id'),
            'cat_id' => Yii::t('attr','doc.cat_id'),
            'type_id' =>  Yii::t('attr','doc.type_id'),
            'doc_type' =>  Yii::t('attr','doc.doc_type'),
            'title' =>  Yii::t('attr','doc.title'),
            'keywords' =>  Yii::t('attr','doc.keywords'),
            'description' => Yii::t('attr','doc.description'),
            'tags' =>  Yii::t('attr','doc.tags'),
            'thumb' =>  Yii::t('attr','doc.thumb'),
            'is_link' => Yii::t('attr','doc.is_link'),
            'url' =>  Yii::t('attr','doc.url'),
            'is_position' =>  Yii::t('attr','doc.is_position'),
            'ext_type_1' =>  Yii::t('attr','doc.ext_type_1'),
            'ext_type_2' =>  Yii::t('attr','doc.ext_type_2'),
            'ext_type_3' =>  Yii::t('attr','doc.ext_type_3'),
            'ext_type_4' =>  Yii::t('attr','doc.ext_type_4'),
            'ext_type_5' =>  Yii::t('attr','doc.ext_type_5'),
            'md5' =>  Yii::t('attr','doc.md5'),
            'ext' =>  Yii::t('attr','doc.ext'),
            'filesize' => Yii::t('attr','doc.filesize'),
            'preview_num' => Yii::t('attr','doc.preview_num'),
            'page_num' =>  Yii::t('attr','doc.page_num'),
            'trans_status' => Yii::t('attr','doc.trans_status'),
            'transfer_start_time' =>  Yii::t('attr','doc.transfer_start_time'),
            'transfer_end_time' => Yii::t('attr','doc.transfer_end_time'),
            'vip_free' => Yii::t('attr','doc.vip_free'),
            'is_vip' => Yii::t('attr','doc.is_vip'),
            'pan_url' => Yii::t('attr','doc.pan_url'),
            'pan_pwd' => Yii::t('attr','doc.pan_pwd'),
            'coin_price' => Yii::t('attr','doc.coin_price'),
            'doc_num' => Yii::t('attr','doc.doc_num'),
            'point_price' =>  Yii::t('attr','doc.point_price'),
            'audit_bak' => Yii::t('attr','doc.audit_bak'),
            'fixed_index' => Yii::t('attr','doc.fixed_index'),
            'user_name' =>  Yii::t('attr','doc.user_name'),
            'status' => Yii::t('attr','doc.status'),
            'is_new' =>  Yii::t('attr','doc.is_new'),
            'is_hot' =>  Yii::t('attr','doc.is_hot'),
            'is_original' =>  Yii::t('attr','doc.is_original'),
            'is_template' =>  Yii::t('attr','doc.is_template'),
            'is_recommend' => Yii::t('attr','doc.is_recommend'),
            'is_elected' => Yii::t('attr','doc.is_elected'),
            'is_free' => Yii::t('attr','doc.is_free'),
            'is_badcom' => Yii::t('attr','doc.is_badcom'),
            'is_badlogin' => Yii::t('attr','doc.is_badlogin'),
            'is_badvip' => Yii::t('attr','doc.is_badvip'),
            'is_print' => Yii::t('attr','doc.is_print'),
            'chapter_id' => Yii::t('attr','doc.chapter_id'),
            'views' => Yii::t('attr','doc.views'),
            'favors' =>  Yii::t('attr','doc.favors'),
            'digs' =>  Yii::t('attr','doc.digs'),
            'comments' => Yii::t('attr','doc.comments'),
            'downs' =>  Yii::t('attr','doc.downs'),
            'sales' => Yii::t('attr','doc.sales'),
            'stars' =>  Yii::t('attr','doc.stars'),
            'is_ad' =>  Yii::t('attr','doc.is_ad'),
            'shares' =>  Yii::t('attr','doc.shares'),
            'is_delete' => Yii::t('attr','doc.is_delete'),
            'create_time' => Yii::t('attr','doc.create_time'),
            'update_time' =>  Yii::t('attr','doc.update_time'),
            'view_ad' =>  Yii::t('attr','doc.view_ad'),
            'list_order' =>  Yii::t('attr','doc.list_order'),
            'sys_add' =>  Yii::t('attr','doc.sys_add'),
            'theme' =>  Yii::t('attr','doc.theme'),
            'cat_ids' =>  Yii::t('attr','doc.cat_ids'),
            'user_id' =>  Yii::t('attr','doc.user_id'),
        ];
    }
    public function getData()
    {
        return $this->id?DocData::findOne($this->id):null;
    }

    public function getUser()
    {
        return $this->user_id?\app\modules\ucenter\models\User::findOne($this->user_id):null;
    }

    public static function typeOptions($k=null)
    {
        $docconfigResult = \app\modules\admin\models\Config::find()->where("name='doc'")->one();
        $docconfig = string2array($docconfigResult->value);
        $options = array('1'=>$docconfig['docname']?$docconfig['docname']:'文档','2'=>$docconfig['colname']?$docconfig['colname']:'合辑','3'=>'网盘资源','4'=>'纸质资料');
        if(is_numeric($k))return $options[$k];
        return $options;
    }

    public static function typeShowOptions($k=null)
    {
        $docconfigResult = \app\modules\admin\models\Config::find()->where("name='doc'")->one();
        $docconfig = string2array($docconfigResult->value);
        $options = array('1'=>$docconfig['docname']?$docconfig['docname']:'文档','2'=>$docconfig['colname']?$docconfig['colname']:'合辑','3'=>'资源','4'=>'资料');
        if(is_numeric($k))return $options[$k];
        return $options;
    }

    public static function sourceTypeOptions($k=null)
    {

        $docConfigResult = \app\modules\admin\models\Config::find()->where("name='doc'")->one();
        $docConfig = string2array($docConfigResult['value']);
        if($docConfig['paperdoc'])
        {
            $options = array('3'=>'网盘资源','4'=>'纸质资料');
        }
        else
        {
            $options = array('3'=>'网盘资源');
        }
        if(is_numeric($k))return $options[$k];
        return $options;
    }

    //状态
    public static function statusOptions($k=null)
    {
        $options = array('0'=>'待审核','1'=>'已上架','2'=>'已下架','3'=>'疑似非法','4'=>'必删资源','5'=>'待自审','6'=>'页数超限','7'=>'PDF二审','8'=>'非法资源','9'=>'申请非法恢复','10'=>'非法拒绝');
        if(is_numeric($k))return $options[$k];
        return $options;
    }


    //转码状态
    public static function transOptions($k=null)
    {

        $options = array('0'=>'待转码','1'=>'已转码','88'=>'转码失败','99'=>'转码中');
        if(is_numeric($k))return $options[$k];
        return $options;
    }



    //返回栏目名称
    public static function getTopCatName($cat_id)
    {
        $topCat =  Category::findOne($cat_id);
        return $topCat->cat_name;
    }


    //根据文件后缀设置图标名称
    public static function getExtImgName($ext)
    {
        return $ext==''?'file':$ext;
    }

    //统一显示文档格式
    public static function getExt($ext)
    {
        return $ext==''?'FILE':strtoupper($ext);
    }

    public static  function getExtIconName($ext)
    {
        $attConfig = Yii::$app->controller->module->attconfig;
        $fileTypeList = explode("|",$attConfig['file_type']);
        $ext = in_array($ext,$fileTypeList)?$ext:'file';
        return $ext;
    }

    //文档的VIP标记
    public static function getVipTit($is_vip,$vip_free,$is_free=0,$coin_price)
    {
        if($is_free)
        {
            return '免费';
        }
        if($is_vip&&$vip_free)
        {
            return  'VIP专免';
        }
        if($is_vip&&!$vip_free)
        {
            return  'VIP专享';
        }
        if(!$is_vip&&$vip_free)
        {
            return  'VIP免费';
        }
        if($coin_price==0)
        {
            return '免费';
        }
    }

    //文档的VIP标记
    public static function getVipRights($is_vip,$vip_free,$is_free=0,$coin_price)
    {
        if($is_free)
        {
            return 0;
        }
        if($is_vip&&$vip_free)
        {
            return  3;
        }
        if($is_vip&&!$vip_free)
        {
            return  2;
        }
        if(!$is_vip&&$vip_free)
        {
            return  1;
        }
        if($coin_price==0)
        {
            return 0;
        }
    }

    //返回文档浏览数
    public static function getDocView($views)
    {
        $virtualViews = $views+intval(Yii::$app->controller->module->docconfig['virtualviews']);
        return $virtualViews>=999?'999+':$virtualViews;
    }

    //返回文档下载数
    public static function getDocDowns($downs)
    {
        $virtualDowns = $downs+intval(Yii::$app->controller->module->docconfig['virtualdowns']);
        return $virtualDowns>=99?'99+':$virtualDowns;
    }



    //返回文档标签链接
    public static function getTagLinks($tags,$num=0)
    {
        if(empty($tags))return[];
        $tags = explode(",",$tags);
        if(is_array($tags))foreach($tags as $tag)
        {
            $tagModel = Tag::find()->where("tag='".$tag."'")->one();
            if(!empty($tagModel))
            {
                $links[] = ['title'=>$tagModel->tag,'link'=>SiteUrl::tagLink($tagModel->pinyin)];
            }
        }
        if($num&&!empty($links))
        {
            return array_slice($links,0,$num);
        }
        else
        {
            return $links;
        }

    }
    //返回文档显示价格
    public static function getShowPrice($coin_price)
    {
        if($coin_price==0)
        {
            return '免费';
        }
        else
        {
            return floatval($coin_price).Yii::$app->controller->module->coinconfig['coin_name'];
        }
    }
    //返回文档显示价格带颜色
    public static function getColorShowPrice($coin_price)
    {
        if($coin_price==0)
        {
            return '<b style="color:red">免费</b>';
        }
        else
        {
            return '<b style="color:red">'.floatval($coin_price).'</b>&nbsp;'.Yii::$app->controller->module->coinconfig['coin_name'];
        }
    }
    //返回文档显示价格(WAP)
    public static function getShowPriceForWap($coin_price)
    {
        if($coin_price==0)
        {
            return '<b>免费</b>';
        }
        else
        {
            return '<b>'.floatval($coin_price).'</b>'.Yii::$app->controller->module->coinconfig['coin_name'];
        }
    }
    //返回文档显示价格带颜色
    public static function getColorShowPriceI($coin_price)
    {
        if($coin_price==0)
        {
            return '<i class="red">免费</i>';
        }
        else
        {
            return '<i class="red">'.floatval($coin_price).'</i>'.Yii::$app->controller->module->coinconfig['coin_name'];
        }
    }
    //返回文档显示页数
    public static function getShowPageNum($page_num,$ext,$packfiles=[],$fix='')
    {

        if(!in_array($ext,['mp3','mp4','zip','rar'])){
            return $page_num.' 页';
        }
        else
        {
            if(in_array($ext,['mp3','mp4']))
            {
                return secondTime($page_num);
            }
            if(in_array($ext,['zip','rar']))
            {
                if(defined('IN_WAP')&&IN_WAP==TRUE)
                {
                    return Yii::$app->controller->packFileNum($packfiles).' 个'.$fix;
                }
                else
                {
                    return Yii::$app->controller->packFileNum($packfiles).' 个文件';
                }
            }

        }
    }

    //判断文档是否免费
    public  function getRealFree()
    {
        if(!$this->is_vip)
        {
            if($this->coin_price==0||$this->is_free==1)
            {
                return 1;
            }
            else
            {
                return 0;
            }
        }
        else
        {
            return 0;
        }

    }

    //判断当前用户是否具备使用权(仅限网页端使用)
    public static function checkUserRights($doc,$user_id=null)
    {
        if(empty($user_id))
        {
            if(Identify::hasLogined())
            {
                $user_id = Identify::getUserInfo(null,'user_id');
            }
            else
            {
                return false;
            }
        }

        if($doc['user_id']==$user_id)
        {
            return true;
        }
        else
        {
            $payLog = DocPaylog::find()->where("doc_id=".$doc['id']." and user_id=$user_id")->exists();
            if($payLog)
            {
                return true;
            }
            else
            {
                return false;
            }

        }

    }

}
