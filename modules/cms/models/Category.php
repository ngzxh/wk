<?php

namespace app\modules\cms\models;

use Yii;
use app\models\ContentModel;
use app\common\components\CacheId;
use app\common\components\SiteUrl;
/**
 * This is the model class for table "{{%category}}".
 *
 * @property int $cat_id ID
 * @property int $cat_type 类别 1：普通栏目 2：单网页 3：链接
 * @property int $content_model_id 内容模型ID
 * @property int $parent_id 父ID
 * @property string $arr_parent_ids 所有父id
 * @property int $has_child 是否有子栏目 1：有
 * @property string|null $arr_child_ids 所有子id
 * @property string $cat_name 栏目名称
 * @property string $style 风格
 * @property string $icon 图标
 * @property string|null $description 描述
 * @property string $parent_dirs 所有父级目录
 * @property string $parent_dir 父目录
 * @property string $cat_dir 目录
 * @property string $url 链接地址
 * @property string $content_types 可用类型
 * @property int $items 信息数
 * @property int $hits 点击数量
 * @property string|null $settings 配置信息
 * @property int $set_html 生成静态，1 静态
 * @property int $is_system 系统自带 1：是
 * @property int $disabled 禁用 1  0：启用
 * @property int $is_delete 1:删除
 * @property int $list_order 排序
 */
class Category extends \app\common\models\EActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%category}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cat_name'], 'required'],
            [['cat_type', 'content_model_id', 'parent_id', 'has_child', 'items', 'hits', 'set_html', 'is_system', 'disabled', 'is_delete', 'list_order'], 'integer'],
            [['arr_child_ids', 'description', 'settings'], 'string'],
            [['arr_parent_ids', 'parent_dirs', 'content_types'], 'string', 'max' => 1000],
            [['cat_name', 'style'], 'string', 'max' => 50],
            [['icon'], 'string', 'max' => 300],
            [['parent_dir', 'cat_dir'], 'string', 'max' => 100],
            [['url'], 'string', 'max' => 200],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'cat_id' => Yii::t('attr','category.cat_id'),
            'cat_type' =>  Yii::t('attr','category.cat_type'),
            'content_model_id' => Yii::t('attr','category.content_model_id'),
            'parent_id' => Yii::t('attr','category.parent_id'),
            'arr_parent_ids' =>  Yii::t('attr','category.arr_parent_ids'),
            'has_child' => Yii::t('attr','category.has_child'),
            'arr_child_ids' =>  Yii::t('attr','arr_child_ids.cat_id'),
            'cat_name' => Yii::t('attr','category.cat_name'),
            'style' => Yii::t('attr','category.style'),
            'icon' => Yii::t('attr','category.icon'),
            'description' => Yii::t('attr','category.description'),
            'parent_dirs' => Yii::t('attr','category.parent_dirs'),
            'parent_dir' => Yii::t('attr','category.parent_dir'),
            'cat_dir' => Yii::t('attr','category.cat_dir'),
            'url' => Yii::t('attr','category.url'),
            'content_types' => Yii::t('attr','category.content_types'),
            'items' => Yii::t('attr','category.items'),
            'hits' => Yii::t('attr','category.hits'),
            'settings' => Yii::t('attr','category.settings'),
            'set_html' => Yii::t('attr','category.set_html'),
            'is_system' =>  Yii::t('attr','category.is_system'),
            'disabled' =>  Yii::t('attr','category.disabled'),
            'is_delete' =>  Yii::t('attr','category.is_delete'),
            'list_order' => Yii::t('attr','category.list_order'),
        ];
    }

    //栏目树
    public function getCatTree($parent_id=0,$filter=0)
    {
        $catList = Category::find()->where("parent_id=:parent_id and disabled=0 and (cat_type=1 or cat_type=2)",[':parent_id'=>$parent_id])->orderBy(['list_order' => SORT_ASC])->all();
        $notCmsModelsIds = [];
        $notCmsModels = ContentModel::find()->where("for_cms=0 and type=1")->all();
        if(is_array($notCmsModels))foreach($notCmsModels as $tempModel)
        {
            $notCmsModelsIds[] = $tempModel->model_id;
        }

        $data = array();
        if(is_array($catList))foreach($catList as $cat)
        {
            //权限过滤
            if($filter>0)
            {
                $role_id = defined('IN_ADMIN')?Yii::$app->controller->getIdentityInfo('role_id'):Yii::$app->controller->getIdentityInfo('group_id');
                $in_backend = defined('IN_ADMIN')?1:0;
                if(($role_id!=1&&$in_backend)||!$in_backend)
                {
                    $priv_obj = CategoryPriv::find()->where("cat_id=".$cat->cat_id." and role_id=".$role_id." and is_admin=".$in_backend."")->one();
                    if(empty($priv_obj))  continue;
                }
            }

            if(in_array($cat->content_model_id,$notCmsModelsIds))continue;
            $children = array();
            $r = array(
                'id'=>$cat->cat_id,
                'cat_type'=>$cat->cat_type,
                'text'=>$cat->cat_name,
                'icon'=>'mdi mdi-folder font-size-16 text-warning me-2',

            );
            $r = $this->getChildrenTreeCat($r);
            $data[] = $r;
        }
        return $data;
    }

    //递归子级别资源
    public function getChildrenTreeCat($r)
    {
        $catList = Category::find()->where("parent_id=:parent_id and disabled=0 and (cat_type=1 or cat_type=2)",[':parent_id'=>$r['id']])->orderBy(['list_order' => SORT_ASC])->all();
        if(empty($catList)){
            if($r['cat_type']==1)
            {
                $r['href'] = Yii::$app->controller->createRealUrl(['cms/content/list','cat_id'=>$r['id']]);
            }
            if($r['cat_type']==2)
            {
                $r['href'] = Yii::$app->controller->createRealUrl(['cms/content/page','cat_id'=>$r['id']]);
            }
            $r['icon'] = 'mdi mdi-file-document font-size-16 text-primary me-2';
            return $r;
        }
        if(is_array($catList))foreach($catList as $cat)
        {
            $o = array(
                'id'=>$cat->cat_id,
                'cat_type'=>$cat->cat_type,
                'text'=>$cat->cat_name,
                'icon'=>'mdi mdi-folder font-size-16 text-warning me-2',
            );
            $o = $this->getChildrenTreeCat($o);
            $r['nodes'][] = $o;
        }
        return $r;
    }

    //返回栏目信息
    public static function getTits($cat_id)
    {
        $category = Category::findOne($cat_id);
        if($category)
        {
            if($category->arr_parent_ids){
                $parentCatIds = array_slice(array_reverse(explode(",",$category->arr_parent_ids)),0);
                if($parentCatIds)
                {
                    $catList = Category::findAll($parentCatIds);
                    if(is_array($catList))foreach($catList as $cinfo)
                    {
                        $ctit[] = $cinfo->cat_name;
                    }
                }
                $catTit = join("&nbsp;>&nbsp;",$ctit);
            }
            else
            {
                $catTit =  $category->cat_name;
            }

        }
        return $catTit;
    }

    public static function updateTypes($id)
    {
        $types = \app\modules\cms\models\CategoryTypeRel::find()->select('type_id')->where('cat_id=:cat_id',[':cat_id'=>$id])->column();
        if($types)
        {
            $category = Category::findOne($id);
            $category->content_types = join(',',$types);
            $category->save();
        }

    }

    //更新栏目子级信息
    public static function updateChilds($id)
    {
        if($id==0)return;
        $parentModel = Category::findOne($id);
        if($parentModel)
        {
            $childs = array();
            $childs[]=$id;
            $categoryList = Category::find()->where('parent_id='.$id)->orderBy(['list_order'=>SORT_ASC])->all();
            if(is_array($categoryList))
            {
                foreach($categoryList as $category)
                {
                    $childs[] = $category['cat_id'];
                }
            }
            if(!empty($childs)&&count($childs)>1)
            {
                //asort($childs);
                $parentModel->arr_child_ids =join(',',$childs);
                $parentModel->has_child = 1;
                $parentModel->save();
            }
            else
            {
                $parentModel->arr_child_ids ='';
                $parentModel->has_child = 0;
                $parentModel->save();
            }
        }
    }

    //更新栏目父级信息
    public static function updateParents($id,$parents = array())
    {
        $model = Category::findOne($id);
        if($model)
        {
            if(empty($parents)){
                $parents[] = $id;
                if($model->parent_id>0)$parents[]=$model->parent_id;
            }
            if(count($parents)==1)
            {
                $model->arr_parent_ids = '';
                $model->save();
                return;
            }
            else
            {
                $parentModel = Category::findOne($parents[count($parents)-1]);
                if($parentModel->parent_id==0)
                {
                    $arr_parent_id =','.join(',',$parents).',';
                    $model->arr_parent_ids = trim($arr_parent_id,',');
                    $model->save();
                    return;
                }
                else
                {
                    $parents[] = $parentModel->parent_id;
                    return self::updateParents($id,$parents);
                }
            }
        }
    }

    public static function getParentCatIdRs($cat_id)
    {
        $parentCats = self::getParentCatRs($cat_id);
        $catIds = array();
        if(is_array($parentCats))foreach($parentCats as $cat)
        {
            $catIds[] = $cat['cat_id'];
        }
        return $catIds;
    }

    //递归获取父级名称和Id
    public static function getParentCatRs($cat_id,$info = array())
    {
        $model = self::findOne($cat_id);
        if(empty($model))return null;
        $info[] = array('cat_id'=>$model->cat_id,'cat_name'=>$model->cat_name);
        if(!empty($model)&&$model->parent_id==0)
        {
            $info = array_reverse($info);
            return $info;
        }
        else
        {
            return self::getParentCatRs($model->parent_id,$info);
        }
    }

    public static  function getCatTitTree($cat_id)
    {
        $category = self::findOne($cat_id);
        //栏目面包屑
        $catTitTree  = [];
        $catBreadInfos = self::getParentCatRs($cat_id);
        if(is_array($catBreadInfos))foreach($catBreadInfos as $catBread)
        {
            $catTitTree[] = $catBread['cat_name'];
        }
        $catTitTree = join(" > ",$catTitTree);
        return $catTitTree;
    }

    //获取栏目SEO设置
    public static  function getCatSeoSettings($cat_id,$pre='')
    {
        $model = self::findOne($cat_id);
        $settings = string2array($model->settings);

        if(!empty($settings)&&!empty($settings[$pre.'meta_title']))
        {
            return $settings;
        }
        else
        {
            if($model->parent_id==0)
            {
                return null;
            }
            else
            {
                return self::getCatSeoSettings($model->parent_id,$pre);
            }

        }
    }

    //获取栏目配置(用于前台列表页)
    public function getExtconfig($xConfig)
    {
        if(!empty($this->arr_parent_ids))
        {
            $configList = \app\modules\cms\models\CategoryConfig::find()->where("cat_id =".$this->cat_id." or cat_id in(".trim($this->arr_parent_ids,',').")")->orderBy(['cat_id'=>SORT_ASC,'list_order'=>SORT_ASC])->limit(5)->asArray()->all();
        }
        else
        {
            $configList = \app\modules\cms\models\CategoryConfig::find()->where("cat_id =".$this->cat_id)->orderBy(['cat_id'=>SORT_ASC,'list_order'=>SORT_ASC])->limit(5)->asArray()->all();
        }


        $extConfigList = [];
        if(is_array($configList))foreach($configList as $k=>$ext_type)
        {
            if($ext_type['cat_id']==$this->cat_id)
            {
                $show = true;
            }
            else
            {
                $show = false;
                $sonCatIds = CategorySonconfig::find()->where(['ext_id'=>$ext_type['id']])->select('cat_id')->column();
                if(is_array($sonCatIds)&&in_array($this->cat_id,$sonCatIds))
                {
                    $show = true;
                }
            }


            $field = 'ext_type_'.($k+1);
            if($ext_type['type']==1)
            {
                $optionList = array();
                $optionList = string2array($ext_type['value'],true);
                $extConfigList[$field] = array('title'=>$ext_type['bak'],'options'=>$optionList,'key'=>$xConfig[($k+1)],'show'=>$show,'dropdown'=>$ext_type['dropdown']);
            }
            else if($ext_type['type']==2)
            {
                $optionList = array();
                $options = string2array($ext_type['value'],true);
                foreach($options as $v)
                {
                    $optionList[$v] = $v;
                }
                $extConfigList[$field] = array('title'=>$ext_type['bak'],'options'=>$optionList,'key'=>$xConfig[($k+1)],'show'=>$show,'dropdown'=>$ext_type['dropdown']);
            }
            else if($ext_type['type']==3)
            {
                $optionList = array();
                $sysconfig = \app\modules\admin\models\SysConfig::find()->where("name='".$ext_type['value']."'")->one();
                if($sysconfig->type==1)  $optionList = json_decode($sysconfig->value,true);
                if($sysconfig->type==2)
                {
                    $options = json_decode($sysconfig->value,true);
                    foreach($options as $v)
                    {
                        $optionList[$v] = $v;
                    }
                }
                $extConfigList[$field] = array('title'=>$ext_type['bak'],'options'=>$optionList,'key'=>$xConfig[($k+1)],'show'=>$show,'dropdown'=>$ext_type['dropdown']);
            }
            else if($ext_type['type']==4)
            {
                $array = array();
                $array['key_id']= $ext_type['value'];
                $array['id']= $field;
                $array['name']= $field;
                $array['level']= $ext_type['level']?$ext_type['level']:2;
                $array['emptyTxts']= ['请选择','请选择','请选择'];
                if(isset($value))$array['value']= $value;
                $array['selectClass']= 'form-select ';
                $array['blockClass']= 'mb-3 row';
                $array['unitClass']=  'col-md-'.(12/$ext_type['level']);
                $array['unitStyle'] = 'padding-right:10px;';
                $html = \app\common\widget\LinkmenuWidget::widget($array);
                $extConfigList[$field] = array('title'=>$ext_type['bak'],'html'=>$html,'key'=>$xConfig[($k+1)],'show'=>$show,'dropdown'=>$ext_type['dropdown']);
            }
        }
        return $extConfigList;
    }

    //根据模型获取栏目菜单(用于前台列表页)
    public static function getDocCatMenus($content_model_id)
    {
        $modelList =  json_decode(Yii::$app->cache->get(CacheId::modelListCacheId()),true);
        $functionName = $modelList[$content_model_id]['table_name'].'List';
        $categoryList = json_decode(Yii::$app->cache->get(CacheId::categoryItemsCacheId($content_model_id)),true);
        $childs = [];
        if(is_array($categoryList))foreach($categoryList as $category)
        {
            if(empty($category['parent_id']))
            {
                //二级菜单
                $secChilds = [];
                if(is_array($categoryList))foreach($categoryList as $secCategory)
                {
                    if($secCategory['parent_id']==$category['cat_id'])
                    {
                        //三级菜单
                        $thirdChilds = [];
                        if(is_array($categoryList))foreach($categoryList as $thirdCategory)
                        {
                            if($thirdCategory['parent_id']==$secCategory['cat_id'])
                            {
                                $thirdChilds[] = array('title'=>$thirdCategory['cat_name'],'url'=>SiteUrl::$functionName($thirdCategory['cat_id']),'cat_id'=>$thirdCategory['cat_id']);
                            }
                        }
                        $secChilds[] = array('title'=>$secCategory['cat_name'],'url'=>SiteUrl::$functionName($secCategory['cat_id']),'childs'=>$thirdChilds,'cat_id'=>$secCategory['cat_id']);
                    }
                }
                $childs[] =  array('title'=>$category['cat_name'],'url'=>SiteUrl::$functionName($category['cat_id']),'childs'=>$secChilds,'cat_id'=>$category['cat_id']);

            }

        }
        return $childs;
    }

    //根据模型获取栏目菜单(用于前台列表页)
    public static function getCatMenus($content_model_id)
    {
        $modelList =  json_decode(Yii::$app->cache->get(CacheId::modelListCacheId()),true);
        $categoryList = json_decode(Yii::$app->cache->get(CacheId::categoryItemsCacheId($content_model_id)),true);
        $childs = [];
        if(is_array($categoryList))foreach($categoryList as $category)
        {
            if(empty($category['parent_id']))
            {
                //二级菜单
                $secChilds = [];
                if(is_array($categoryList))foreach($categoryList as $secCategory)
                {
                    if($secCategory['parent_id']==$category['cat_id'])
                    {
                        //三级菜单
                        $thirdChilds = [];
                        if(is_array($categoryList))foreach($categoryList as $thirdCategory)
                        {
                            if($thirdCategory['parent_id']==$secCategory['cat_id'])
                            {
                                $thirdChilds[] = array('title'=>$thirdCategory['cat_name'],'cat_id'=>$thirdCategory['cat_id']);
                            }
                        }
                        $secChilds[] = array('title'=>$secCategory['cat_name'],'childs'=>$thirdChilds,'cat_id'=>$secCategory['cat_id']);
                    }
                }
                $childs[] =  array('title'=>$category['cat_name'],'childs'=>$secChilds,'cat_id'=>$category['cat_id']);

            }

        }
        return $childs;
    }

}
