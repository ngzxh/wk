<?php
namespace app\modules\cms\controllers\backend;
use app\common\controllers\BController;
use app\common\widget\LinkmenuWidget;
use app\models\Linkmenu;
use app\modules\admin\models\Attachment;
use app\modules\admin\models\Sysconfig;
use app\modules\cms\models\Category;
use app\modules\cms\models\CategoryConfig;
use app\modules\cms\models\CategoryType;
use app\modules\cms\models\PositionData;
use app\models\ContentModel;
use app\models\ContentModelField;
use app\common\components\CacheId;
use app\modules\cms\models\Page;
use yii\helpers\Html;
use Yii;

class ContentController extends BController
{
    public $layout = 'main';
    public $categorys;
    public $extTypeList;
    public function init()
    {
        parent::init();
        $categorys  = array();
        $sql = "SELECT * FROM {{%category}}  where is_delete=0 and content_model_id not in(SELECT model_id FROM {{%content_model}} WHERE for_cms=0 AND type=2) order by list_order ASC";
        $resultList = Yii::$app->db->createCommand($sql)->queryAll();
        if(is_array($resultList))
        {
            foreach($resultList as $r) {
                $setting = string2array($r['setting']);
                if(is_array($setting))foreach($setting as $kk=>$vv )
                {
                    $r[$kk] = $vv;
                }
                $r['is_url'] = '0';
                $categorys[$r['cat_id']] = $r;
            }
        }
        $this->categorys = $categorys;
        //栏目扩展配置
        $cat_id = Yii::$app->request->get('cat_id',0);
        if($cat_id)
        {
            $arr_parent_ids = $categorys[$cat_id]['arr_parent_ids'];
            if(!empty($arr_parent_ids))
            {
                $extResult = CategoryConfig::find()->where("cat_id=".$cat_id." or cat_id in(".trim($arr_parent_ids,',').")")->orderBy(['cat_id'=>SORT_ASC,'list_order'=>SORT_ASC])->limit(5)->asArray()->all();
            }
            else
            {
                $extResult = CategoryConfig::find()->where("cat_id=".$cat_id)->orderBy(['cat_id'=>SORT_ASC,'list_order'=>SORT_ASC])->limit(5)->asArray()->all();
            }

            if(is_array($extResult))foreach($extResult as $tmpResult)
            {
                $this->extTypeList[$tmpResult['var_name']] = $tmpResult;
            }
        }

    }

    public function actionList()
    {

        $cat_id = Yii::$app->request->get('cat_id',0);
        $category = $cat_id>0?Category::findOne($cat_id):new Category();
        $catTree = $category->getCatTree(0,1);
        if($cat_id)
        {

            $contentModel = ContentModel::findOne($category->content_model_id);
            $initParams = ['cat_id'=>$cat_id];
            //如果有删除状态，不读取删除的数据
            $field_list = json_decode(Yii::$app->cache->get(CacheId::modelFieldCacheId($category->content_model_id)),true);
            //搜索条件
            $searchFieldList = ContentModelField::find()->where(['model_id'=>$category->content_model_id,'is_search'=>1])->andWhere(['in', 'form_type', ['title','box','sysconfig','text','number','author','copy_from','linkmenu','ext_type']])->asArray()->all();
            if(is_array($searchFieldList))foreach($searchFieldList as $i=>$searchField)
            {

                if($searchField['form_type']=='box'||$searchField['form_type']=='sysconfig'||$searchField['form_type']=='copy_from')
                {
                    $searchFieldList[$i]['options'] = $this->_searchFieldProcess($searchField);
                }
                else if($searchField['form_type']=='linkmenu')
                {
                    $searchFieldList[$i]['html'] = $this->_searchFieldProcess($searchField);
                }
                else if($searchField['form_type']=='ext_type')
                {
                    if($this->extTypeList[$searchField['field']]['type']==4)
                    {
                        $searchFieldList[$i]['html'] = $this->_searchFieldProcess($searchField);
                    }
                    else
                    {
                        $searchFieldList[$i]['options'] = $this->_searchFieldProcess($searchField);
                    }
                }
            }

            //列表显示字段
            $showFieldList = ContentModelField::find()->where(['model_id'=>$category->content_model_id,'is_listshow'=>1,'is_system'=>1])->andWhere(['not in', 'field', ['cat_id','title','status','list_order','create_time']])->all();
            //判断状态切换字段
            $showSwitchFields = [];
            if(is_array($showFieldList))foreach($showFieldList as $showField)
            {
                $showFieldSettings = string2array($showField->setting);
                $showFieldSelect = isset($showFieldSettings['options'])?explode("\n",$showFieldSettings['options']):array();
                if(count($showFieldSelect)==2&&strpos($showField->setting,'1')!==false&&strpos($showField->setting,'0')!==false)
                {
                    $showSwitchFields[] = $showField->field;
                }
            }


            $tableName = Yii::$app->db->tablePrefix.$contentModel->table_name;
            $query = new \yii\db\Query();
            $query->from($tableName);
            if (Yii::$app->request->isAjax) {
                $data = [];
                $params = Yii::$app->request->get('contentSearch')?Yii::$app->request->get('contentSearch'):[];
                $query = mergeParams($query,$params,$initParams);
                $countQuery = clone $query;
                //分页
                if(isset($_GET['limit'])){ $query->limit(intval($_GET['limit']));}
                if(isset($_GET['offset'])){ $query->offset(intval($_GET['offset']));}
                //排序
                if(isset($_GET['sort'])&&isset($_GET['sortOrder']))
                {
                    $resultList = $query->orderBy([$_GET['sort']=>($_GET['sortOrder']=='asc'?SORT_ASC:SORT_DESC)])->all();
                }
                else
                {
                    $resultList = $query->orderBy(['id'=>SORT_DESC])->all();
                }

                if(is_array($resultList))foreach($resultList as $result)
                {
                    $cat_tit = Category::getTits($result['cat_id']);
                    $dataUnit = [];
                    $dataUnit['id'] = $result['id'];
                    $dataUnit['title'] = $result['title'];
                    $dataUnit['cat_id'] = $cat_tit;
                    if(is_array($showFieldList))foreach($showFieldList as $showField)
                    {
                        if($showField->field=='is_link')
                        {
                            $fieldVal = $result['url'];
                        }
                        else if(in_array($showField->form_type,['type_id','box','datetime','ext_type','linkmenu','sysconfig','copy_from'])&&!in_array($showField->field,$showSwitchFields))
                        {
                            $fieldVal = $this->_showListValue($showField,$result[$showField->field]);
                        }
                        else
                        {
                            $fieldVal = $result[$showField->field];
                        }
                        $dataUnit[$showField->field] = $fieldVal;
                    }
                    $dataUnit['status'] = $result['status'];
                    $dataUnit['list_order'] = $result['list_order'];
                    $dataUnit['create_time'] =get_date($result['create_time'],'Y-m-d H:i');
                    $dataUnit['update_time'] =get_date($result['update_time'],'Y-m-d H:i');
                    $data[] = $dataUnit;
                }
                $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
                echo_json($result);
            }

            $this->tableTitle = array(
                array('field'=>'id','checkbox'=>false,'formatter'=>'checkboxFormatter','width'=>'70'),
                array('field'=>'title','title'=>'标题','align'=>'center','width'=>'300'),
                array('field'=>'cat_id','title'=>'栏目','align'=>'center','width'=>'200'));
                if(is_array($showFieldList))foreach($showFieldList as $showField)
                {
                    if(in_array($showField->field,$showSwitchFields))
                    {
                        $this->tableTitle[] = array('field'=>$showField->field,'title'=>$showField->name,'align'=>'center','sortable'=>true,'formatter'=>'switchFormatter','width'=>'200');
                    }
                    else
                    {
                        $this->tableTitle[] = array('field'=>$showField->field,'title'=>$showField->name,'align'=>'center','width'=>'200');
                    }

                }
            $this->tableTitle[] = array('field'=>'status','title'=>'状态','align'=>'center','formatter'=>'switchFormatter','width'=>'200');
            $this->tableTitle[] = array('field'=>'list_order','title'=>'排序','align'=>'center','sortable'=>true,'formatter'=>'editFormatter','width'=>'200');
            $this->tableTitle[] = array('field'=>'create_time','title'=>'发布时间','align'=>'center','sortable'=>true,'width'=>'200');
            $this->tableTitle[] = array('field'=>'update_time','title'=>'更新时间','align'=>'center','sortable'=>true,'width'=>'200');
            $this->tableTitle[] = array('field'=>'operate','title'=>'操作','align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','width'=>'200');
            $this->tableConfig = array('table'=>$contentModel->table_name,'url'=>$this->createRealUrl(['cms/content/list','cat_id'=>$cat_id]),'setFieldUrl'=>$this->createRealUrl(['cms/content/setfield']),'idField'=>'id','checkbox'=>1,'dropmenu'=>1,'pagination'=>true,'pagesize'=>20,'refresh'=>true,'fixed'=>count($this->tableTitle)>16?true:false,'fixedNum'=>2,'fixedRightNumber'=>1);


        }
        return $this->render('list',array('catTree'=>$catTree,'cat_id'=>$cat_id,'category'=>$category,'searchFieldList'=>$searchFieldList));
    }


    //发布内容
    public function actionAdd()
    {
        $cat_id = Yii::$app->request->get('cat_id');
        $category = Category::findOne($cat_id);
        check_record_exists($category);
        //判断栏目权限
        $this->_haveCategoryPriv($cat_id,'add');
        $model_list = json_decode(Yii::$app->cache->get(CacheId::modelListCacheId()),true);
        $field_list = json_decode(Yii::$app->cache->get(CacheId::modelFieldCacheId($category->content_model_id)),true);
        $model = $model_list[$category->content_model_id];
        $table_1_name = '%'.$model['table_name'];
        $table_2_name = '%'.$model['table_name'].'_data';
        if($category->cat_type==1)
        {
            if (Yii::$app->request->isAjax&&!empty($_POST['info']['title'])) {
                $post = Yii::$app->request->post();
                $post['info']['user_name'] = $this->getIdentityInfo('user_name');
                $table_1_field = array();
                $table_2_field = array();
                $table_1_upload_field = array();
                $table_2_upload_field = array();
                $table_1_value = array();
                $table_2_value = array();
                $table_1_update = array();
                $table_2_update = array();
                if(is_array($field_list))foreach($field_list as $v)
                {
                    $field_type = $this->_getFieldType($v['form_type']);
                    $setting = string2array($v['setting']);
                    if(isset($setting['decimal_digits'])) $decimal_digits = intval($setting['decimal_digits']);
                    if($v['is_system'])
                    {
                        if(!in_array($v['form_type'],array('image','images','downfiles','downfile')))$table_1_field[] = $v['field'];//排除掉文件上传的数据
                        if(in_array($field_type,array('tinyint','number','smallint','int','mediumint','timestamp')))
                        {

                            if(isset($decimal_digits)&&$decimal_digits!=0&&$field_type=='number')
                            {
                                $table_1_value[] = isset($post['info'][$v['field']])&&!empty($post['info'][$v['field']])?$post['info'][$v['field']]:0;
                            }
                            else
                            {
                                $table_1_value[] = isset($post['info'][$v['field']])&&!empty($post['info'][$v['field']])?intval($post['info'][$v['field']]):0;
                            }
                        }
                        else
                        {
                            //关于时间和日期的处理
                            if($v['form_type']=='datetime')
                            {
                                $table_1_value[] = $this->_timeProcess($setting,isset($post['info'][$v['field']])?$post['info'][$v['field']]:null,$v['field']);
                            }
                            else if($v['form_type']=='group_id'||$v['form_type']=='box'||$v['form_type']=='ext_type'||$v['form_type']=='sysconfig')
                            {
                                $table_1_value[] = isset($post['info'][$v['field']])?(is_array($post['info'][$v['field']])?"'".join(",",$post['info'][$v['field']])."'":"'".$post['info'][$v['field']]."'"):"''";

                            }
                            else
                            {
                                if(in_array($v['form_type'],array('image','images','downfiles','downfile')))//获取文件上传对应的字段信息
                                {
                                    $table_1_upload_field[] = $v;
                                }
                                else
                                {
                                    $table_1_value[] = isset($post['info'][$v['field']])?"'".$post['info'][$v['field']]."'":"''";
                                }
                            }
                        }
                    }
                    else
                    {
                        if(in_array($v['form_type'],array('image','images','downfiles','downfile'))){$table_2_upload_field[] = $v;continue;}
                        if($field_type=='pages'||$field_type=='read_price')
                        {
                            if($field_type=='pages')
                            {
                                if(isset($post['info']['pagination_type'])&&!in_array('pagination_type',$table_2_field)&&!in_array('maxchar_perpage',$table_2_field))
                                {
                                    $table_2_field[] = 'pagination_type';
                                    $table_2_value[] = intval($post['info']['pagination_type']);
                                    $table_2_field[] = 'maxchar_perpage';
                                    $table_2_value[] = intval($post['info']['maxchar_perpage']);

                                }
                            }
                            if($field_type=='read_price'){

                                if(isset($post['info'][$v['field']])&&!in_array($v['field'],$table_2_field))
                                {
                                    $table_2_field[] = $v['field'];
                                    $table_2_value[] = $post['info'][$v['field']]?$post['info'][$v['field']]:0;
                                }
                            }

                        }
                        else
                        {
                            $table_2_field[] = $v['field'];
                            if(in_array($field_type,array('tinyint','number','smallint','int','mediumint','timestamp')))
                            {

                                if(isset($decimal_digits)&&$decimal_digits!=0&&$field_type=='number')
                                {
                                    $table_2_value[] = isset($post['info'][$v['field']])?$post['info'][$v['field']]:"''";
                                }
                                else
                                {
                                    $table_2_value[] = isset($post['info'][$v['field']])?intval($post['info'][$v['field']]):0;
                                }
                            }
                            else
                            {
                                //关于时间和日期的处理
                                if($v['form_type']=='datetime')
                                {
                                    $table_2_value[] = $this->_timeProcess($setting,isset($post['info'][$v['field']])?$post['info'][$v['field']]:null,$v['field']);
                                }
                                else if($v['form_type']=='copy_from'){
                                    $table_2_value[] = isset($post['info'][$v['field']])?$post['info'][$v['field']]:"''";;
                                }
                                else if($v['form_type']=='group_id'||$v['form_type']=='box'||$v['form_type']=='ext_type'||$v['form_type']=='sysconfig')
                                {
                                    $table_2_value[] = isset($post['info'][$v['field']])?(is_array($post['info'][$v['field']])?"'".join(",",$post['info'][$v['field']])."'":"'".$post['info'][$v['field']]."'"):"''";
                                }
                                else
                                {
                                    if(!in_array($v['form_type'],array('image','images','downfiles','downfile')))//排除掉文件上传的数据
                                    {
                                        $table_2_value[] = isset($post['info'][$v['field']])?"'".$post['info'][$v['field']]."'":"''";
                                    }

                                }
                            }
                        }
                    }
                }
                //栏目字段
                $parent_ids = explode(",",$category->arr_parent_ids);
                $table_1_field[] = 'parent_cat_id';
                $table_1_value[] = intval($parent_ids[1]);
                $table_1_field[] = 'root_cat_id';
                $table_1_value[] = intval($parent_ids[count($parent_ids)-1]);
                $table_1_field[] = 'cat_ids';
                if(!empty($category->arr_parent_ids))
                {
                    $table_1_value[] = "',".join(",",array_reverse($parent_ids)).",'";
                }
                else
                {
                    $table_1_value[] = "',".$category->cat_id.",'";
                }


                $connection = Yii::$app->db;
                $sql = "insert into {{".$table_1_name."}}(".join(",",$table_1_field).")values(".join(",",$table_1_value).")";
                $connection->createCommand($sql)->execute();
                $id = Category::getLastInsertId();
                $table_2_field[] = 'id';
                $table_2_value[] = $id;
                $sql = "insert into {{".$table_2_name."}}(".join(",",$table_2_field).")values(".join(",",$table_2_value).")";
                $connection->createCommand($sql)->execute();

                //图片和文件
                if(is_array($table_1_upload_field)&&!empty($table_1_upload_field))foreach($table_1_upload_field as $upload_field)
                {
                    $fileVal = is_array($post[$upload_field['field']])?implode(',', $post[$upload_field['field']]):$post[$upload_field['field']];
                    $table_1_update[] = $upload_field['field'].'='."'".$fileVal."'";
                    $table_1_attachment[$upload_field['field']] = $fileVal;
                }

                if(is_array($table_2_upload_field)&&!empty($table_2_upload_field))foreach($table_2_upload_field as $upload_field)
                {
                    $fileVal = is_array($post[$upload_field['field']])?implode(',', $post[$upload_field['field']]):$post[$upload_field['field']];
                    $table_2_update[] = $upload_field['field'].'='."'".$fileVal."'";
                    $table_2_attachment[$upload_field['field']] = $fileVal;
                }

                //更新附件信息
                if(!empty($table_1_update))
                {
                    $sql = "update {{".$table_1_name."}} set ".join(",",$table_1_update)." where id=".$id." ";
                    $connection->createCommand($sql)->execute();
                    if(is_array($table_1_attachment))foreach($table_1_attachment as $k1=>$v1)
                    {
                        Attachment::relateAttachmentByTable($v1,str_replace('%','',$table_1_name),$k1,$id);
                    }
                }

                if(!empty($table_2_update))
                {
                    $sql = "update {{".$table_2_name."}} set ".join(",",$table_2_update)." where id=".$id." ";
                    $connection->createCommand($sql)->execute();
                    if(is_array($table_2_attachment))foreach($table_2_attachment as $k2=>$v2)
                    {
                        Attachment::relateAttachmentByTable($v2,str_replace('%','',$table_2_name),$k2,$id);
                    }
                }

                //更新其他信息
                $table_1_update = array();
                if(isset($post['info']['is_position']))
                {
                    $sql = "select * from {{".$table_1_name."}} a left join {{".$table_2_name."}} b on a.id=b.id  where a.id = ".$id."";
                    $command=$connection->createCommand($sql);
                    $data=$command->queryOne();
                    $position_ids = array();
                    if(!empty($post['info']['is_position']))foreach($post['info']['is_position'] as $p)
                    {
                        if($p>0){
                            $position_ids[] = $p;
                            $positionDataModel = new PositionData();
                            $positionDataModel->data_id = $id;
                            $positionDataModel->cat_id = $cat_id;
                            $positionDataModel->content_model_id = $category->content_model_id;
                            $positionDataModel->position_id = $p;
                            $positionDataModel->data = array2string($data);
                            $positionDataModel->save();
                        }
                        if(!empty($position_ids))
                        {
                            $table_1_update[] = 'is_position=1';
                        }
                    }
                }
                //转向链接处理
                if(isset($post['info']['url'])&&!empty($post['info']['url']))
                {
                    $table_1_update[] = 'url=\''.$post['info']['url'].'\'';
                }
                //后台用户发布的信息，加入标记
                if(defined('IN_ADMIN'))
                {
                    $table_1_update[] = 'sys_add=1';
                }
                if(!empty($table_1_update))//单独更新推荐位状态和是否后台发布信息
                {
                    $sql = "update {{".$table_1_name."}} set ".join(",",$table_1_update)." where id=".$id." ";
                    $connection->createCommand($sql)->execute();
                }
                $msgdata = ['error' => 0,'msg' => '添加成功'];
                echo_json($msgdata);
            }
            //取模型ID，依模型ID来生成对应的表单
            require_once CACHE_PATH.'content_form.class.php';
            $content_form = new \content_form($category->content_model_id,$cat_id,$this->categorys);
            $formList = $content_form->get();
            return $this->renderAjax('add',array('category'=>$category,'formList'=>$formList));
        }

    }


    //编辑内容
    public function actionEdit()
    {
        $id = $this->getKeyId();
        $cat_id = Yii::$app->request->get('cat_id');
        $category = Category::findOne($cat_id);
        check_record_exists($category);
        //判断栏目权限
        $this->_haveCategoryPriv($cat_id,'edit');
        $model_list = json_decode(Yii::$app->cache->get(CacheId::modelListCacheId()),true);
        $field_list = json_decode(Yii::$app->cache->get(CacheId::modelFieldCacheId($category->content_model_id)),true);
        $model = $model_list[$category->content_model_id];
        $table_1_name = '%'.$model['table_name'];
        $table_2_name = '%'.$model['table_name'].'_data';
        //读取数据值
        $connection = Yii::$app->db;
        $sql = "select * from {{".$table_1_name."}} a left join {{".$table_2_name."}} b on a.id=b.id  where a.id = ".$id."";
        $command=$connection->createCommand($sql);
        $data=$command->queryOne();
        if($category->cat_type==1)
        {
            if (Yii::$app->request->isAjax&&!empty($_POST['info']['title'])) {
                $post = Yii::$app->request->post();
                $table_1_update = array();
                $table_2_update = array();
                $table_1_upload_field = array();
                $table_2_upload_field = array();
                if(is_array($field_list))foreach($field_list as $v)
                {
                    $field_type = $this->_getFieldType($v['form_type']);
                    $setting = string2array($v['setting']);
                    if(isset($setting['decimal_digits'])) $decimal_digits = intval($setting['decimal_digits']);
                    if($v['is_system'])
                    {
                        if(in_array($field_type,array('tinyint','number','smallint','int','mediumint','timestamp')))
                        {
                            if(isset($decimal_digits)&&$decimal_digits!=0&&$field_type=='number')
                            {
                               $table_1_update[] = $v['field'].'='.floatval($post['info'][$v['field']]);
                            }
                            else
                            {
                                $table_1_update[] = $v['field'].'='.intval($post['info'][$v['field']]);
                            }
                        }
                        else
                        {
                            //关于时间和日期的处理
                            if($v['form_type']=='datetime')
                            {

                                $table_1_update[] = $v['field'].'='.$this->_timeProcess($setting,isset($post['info'][$v['field']])?$post['info'][$v['field']]:null,$v['field']);

                            }
                            else if($v['form_type']=='group_id'||$v['form_type']=='box'||$v['form_type']=='ext_type'||$v['form_type']=='sysconfig')
                            {
                                $idsValue = isset($post['info'][$v['field']])?(is_array($post['info'][$v['field']])?"'".join(",",$post['info'][$v['field']])."'":"'".$post['info'][$v['field']]."'"):"''";
                                $table_1_update[] = $v['field'].'='.$idsValue;

                            }
                            else
                            {
                                if(in_array($v['form_type'],array('image','images','downfiles','downfile')))//获取文件上传对应的字段信息
                                {
                                    $table_1_upload_field[] = $v;
                                }
                                else
                                {
                                    if(isset($post['info'][$v['field']])) $table_1_update[] = $v['field'].'='."'".$post['info'][$v['field']]."'";
                                }
                            }
                        }
                    }
                    else
                    {
                        if($field_type=='pages'||$field_type=='read_price')
                        {
                            if($field_type=='pages')
                            {
                                if(isset($post['info']['pagination_type']))
                                {
                                    $table_2_update[] = 'pagination_type='.intval($post['info']['pagination_type']);
                                    $table_2_update[] = 'maxchar_perpage='.intval($post['info']['maxchar_perpage']);
                                }
                            }
                            if($field_type=='read_price'){

                                if(isset($post['info'][$v['field']]))
                                {
                                    $table_2_update[] = $v['field'].'='.floatval($post['info'][$v['field']]);
                                }
                            }

                        }
                        else
                        {
                            if(in_array($field_type,array('tinyint','number','smallint','int','mediumint','timestamp')))
                            {
                                if(isset($decimal_digits)&&$decimal_digits!=0&&$field_type=='number')
                                {
                                    $table_2_update[] = $v['field'].'='.floatval($post['info'][$v['field']]);
                                }
                                else
                                {
                                    $table_2_update[] = $v['field'].'='.intval($post['info'][$v['field']]);
                                }
                            }
                            else
                            {
                                //关于时间和日期的处理
                                if($v['form_type']=='datetime')
                                {
                                    $table_2_update[] = $v['field'].'='.$this->_timeProcess($setting,isset($post['info'][$v['field']])?$post['info'][$v['field']]:null,$v['field']);
                                }
                                else if($v['form_type']=='copy_from'){

                                    $table_2_update[] = $v['field'].'='.(isset($post['info'][$v['field']])?"'".$post['info'][$v['field']]."'":"''");
                                }
                                else if($v['form_type']=='group_id'||$v['form_type']=='box'||$v['form_type']=='ext_type'||$v['form_type']=='sysconfig')
                                {
                                    $idsValue = isset($post['info'][$v['field']])?(is_array($post['info'][$v['field']])?"'".join(",",$post['info'][$v['field']])."'":"'".$post['info'][$v['field']]."'"):"''";
                                    $table_2_update[] = $v['field'].'='.$idsValue;
                                }
                                else
                                {
                                    if(!in_array($v['form_type'],array('image','images','downfiles','downfile')))//排除掉文件上传的数据
                                    {
                                        if(isset($post['info'][$v['field']]))$table_2_update[] = $v['field'].'='.(isset($post['info'][$v['field']])?"'".$post['info'][$v['field']]."'":"''");
                                    }
                                    else
                                    {
                                        $table_2_upload_field[] = $v;
                                    }

                                }
                            }
                        }
                    }
                }
                //栏目字段
                $parent_ids = explode(",",$category->arr_parent_ids);
                $table_1_update[] = 'parent_cat_id ='.intval($parent_ids[1]);
                $table_1_update[] = 'root_cat_id ='.intval($parent_ids[count($parent_ids)-1]);
                if(!empty($category->arr_parent_ids))
                {
                    $table_1_update[] = 'cat_ids ='."',".join(",",array_reverse($parent_ids)).",'";
                }
                else
                {
                    $table_1_update[] = 'cat_ids ='."',".$category->cat_id.",'";
                }

                //转向链接处理
                if(isset($post['info']['url'])&&!empty($post['info']['url']))
                {
                    $table_1_update[] = 'url=\''.$post['info']['url'].'\'';
                }
                if(!isset($post['info']['is_link'])||empty($post['info']['is_link']))
                {
                    $table_1_update[] = 'is_link=0';
                }
                //图片和文件
                if(is_array($table_1_upload_field)&&!empty($table_1_upload_field))foreach($table_1_upload_field as $upload_field)
                {
                    $fileVal = is_array($post[$upload_field['field']])?implode(',', $post[$upload_field['field']]):$post[$upload_field['field']];
                    $table_1_update[] = $upload_field['field'].'='."'".$fileVal."'";
                    $table_1_attachment[$upload_field['field']] = $fileVal;
                }
                if(is_array($table_2_upload_field)&&!empty($table_2_upload_field))foreach($table_2_upload_field as $upload_field)
                {
                    $fileVal = is_array($post[$upload_field['field']])?implode(',', $post[$upload_field['field']]):$post[$upload_field['field']];
                    $table_2_update[] = $upload_field['field'].'='."'".$fileVal."'";
                    $table_2_attachment[$upload_field['field']] = $fileVal;
                }

                //推荐位
                $existIds = array();
                $existData = PositionData::find()->where('data_id=:data_id and content_model_id=:content_model_id',[':data_id'=>$id,':content_model_id'=>$category->content_model_id])->all();
                if(is_array($existData))foreach($existData as $exp)
                {
                    if(empty($post['info']['is_position'])||!in_array($exp->position_id,$post['info']['is_position']))
                    {
                        $exp->delete();
                    }
                    else
                    {
                        $existIds[] = $exp->position_id;
                    }
                }
                if(isset($post['info']['is_position']))
                {
                    if(!empty($post['info']['is_position']))
                    {
                        $table_1_update[] = 'is_position=1';
                    }
                    else
                    {
                        $table_1_update[] = 'is_position=0';
                    }
                }
                //更新信息
                if(!empty($table_1_update))
                {
                    $sql = "update {{".$table_1_name."}} set ".join(",",$table_1_update)." where id=".$id." ";
                    $connection->createCommand($sql)->execute();
                    if(is_array($table_1_attachment))foreach($table_1_attachment as $k1=>$v1)
                    {
                        Attachment::relateAttachmentByTable($v1,str_replace('%','',$table_1_name),$k1,$id);
                    }
                }
                if(!empty($table_2_update))
                {
                    $sql = "update {{".$table_2_name."}} set ".join(",",$table_2_update)." where id=".$id." ";
                    $connection->createCommand($sql)->execute();
                    if(is_array($table_2_attachment))foreach($table_2_attachment as $k2=>$v2)
                    {
                        Attachment::relateAttachmentByTable($v2,str_replace('%','',$table_2_name),$k2,$id);
                    }
                }
                if(isset($post['info']['is_position']))
                {
                    $sql = "select * from {{".$table_1_name."}} a left join {{".$table_2_name."}} b on a.id=b.id  where a.id = ".$id."";
                    $command=$connection->createCommand($sql);
                    $newdata=$command->queryOne();
                    if(!empty($post['info']['is_position']))foreach($post['info']['is_position'] as $p)
                    {
                        if($p>0){
                            if(in_array($p,$existIds)){

                                $positionDataModel = PositionData::find()->where("position_id=$p and cat_id=$cat_id and data_id=$id")->one();
                                $positionDataModel->data = array2string($newdata);
                                $positionDataModel->save();
                            }
                            else
                            {
                                $positionDataModel = new PositionData();
                                $positionDataModel->data_id = $id;
                                $positionDataModel->cat_id = $cat_id;
                                $positionDataModel->content_model_id = $category->content_model_id;
                                $positionDataModel->position_id = $p;
                                //序列化缓存内容
                                $positionDataModel->data = array2string($newdata);
                                $positionDataModel->save();
                            }

                        }
                    }

                }

                $msgdata = ['error' => 0,'msg' => '更新成功'];
                echo_json($msgdata);
            }
            //取模型ID，依模型ID来生成对应的表单
            require_once CACHE_PATH.'content_form.class.php';
            $content_form = new \content_form($category->content_model_id,$cat_id,$this->categorys);
            $formList = $content_form->get($data);
            return $this->renderAjax('add',array('category'=>$category,'formList'=>$formList));
        }

    }

    //删除
    public function actionDel()
    {

        $id = $this->getKeyId();
        $cat_id = Yii::$app->request->get('cat_id');
        $category = Category::findOne($cat_id);
        check_record_exists($category);
        //判断栏目权限
        $this->_haveCategoryPriv($cat_id,'delete');
        $model_list = json_decode(Yii::$app->cache->get(CacheId::modelListCacheId()),true);
        $field_list = json_decode(Yii::$app->cache->get(CacheId::modelFieldCacheId($category->content_model_id)),true);
        $model = $model_list[$category->content_model_id];
        $table_1_name = '%'.$model['table_name'];
        $table_2_name = '%'.$model['table_name'].'_data';
        $connection = Yii::$app->db;
        //判断是否有is_delete 字段
        $is_delete = false;
        if(is_array($field_list))foreach($field_list as $k=>$field)
        {
            if(in_array($field['form_type'],array('image','images','downfiles','downfile'))&&$field['is_system']==1)$table_1_field[] = $field['field'];
            if(in_array($field['form_type'],array('image','images','downfiles','downfile'))&&$field['is_system']==0)$table_2_field[] = $field['field'];
            if($k=='is_delete')$is_delete = true;
        }
        if($is_delete)
        {
            $sql = "update {{".$table_1_name."}} set is_delete=1 where id=".$id." ";
            $connection->createCommand($sql)->execute();
        }
        else
        {
            $sql = "delete from {{".$table_1_name."}} where id=".$id." ";
            $connection->createCommand($sql)->execute();
            $sql = "delete from {{".$table_2_name."}} where id=".$id." ";
            $connection->createCommand($sql)->execute();
            if(is_array($table_1_field))foreach($table_1_field as $k1)
            {
               Attachment::releaseAttachmentByTable($id,str_replace('%','',$table_1_name),$k1);
            }

            if(is_array($table_2_field))foreach($table_2_field as $k2)
            {
                Attachment::releaseAttachmentByTable($id,str_replace('%','',$table_2_name),$k2);
            }
        }
        $msgdata = ['error' => 0,'msg' => '成功'];
        echo_json($msgdata);
    }


    //编辑单页
    public function actionPage()
    {
        $cat_id = $this->getKeyId('cat_id');
        //判断栏目权限
        $this->_haveCategoryPriv($cat_id,'edit');
        $category = Category::findOne($cat_id);
        $catTree = $category->getCatTree(0,1);
        $model = Page::findOne($cat_id);
        check_record_exists($model);
        if($model->load(Yii::$app->request->post())){
            if(!$model->validate())
            {
                Yii::$app->session->setFlash('error',$model->returnFirstError());
            }
            else
            {
                if($model->save())
                {
                    Yii::$app->session->setFlash('success','操作成功');
                }
            }
        }
        //编辑器配置
        //echo Html::getInputName($model, 'content');
        $editorConfig = array();
        $editorConfig['toolBar'] = isset($tool_bar) ? $tool_bar : 'basic';
        $editorConfig['defaultValue'] = $model->content;
        $editorConfig['id'] = nameToId(Html::getInputName($model, 'content'));
        $editorConfig['name'] = Html::getInputName($model, 'content');
        $editorConfig['height'] = isset($height)?$height:300;
        $editorConfig['allowUploadAttachment'] = 1;
        return $this->render('list',array('model'=>$model,'category'=>$category,'editorConfig'=>$editorConfig,'catTree'=>$catTree,'cat_id'=>$cat_id));
    }



    //栏目权限判断
    private function _haveCategoryPriv($cat_id,$action)
    {
        $obj = new \stdClass();
        $obj->is_admin = defined('IN_ADMIN')?1:0;
        $obj->role_id = defined('IN_ADMIN')?$this->getIdentityInfo('role_id'):$this->getIdentityInfo('group_id');
        $obj->cat_id = $cat_id;
        $obj->action=$action;
        $have_priv = $this->hasCategoryPirv($obj);
        if(!$have_priv)
        {
            $this->showAlertInModal('您被禁止进行此项操作！');
        }
    }

    //根据表单类型获取字段数据类型
    private function _getFieldType($form_type)
    {
        require BASE_PATH.'common'.DIRECTORY_SEPARATOR.'widget'.DIRECTORY_SEPARATOR.'fields'.DIRECTORY_SEPARATOR.$form_type.DIRECTORY_SEPARATOR.'config.inc.php';
        return $field_type;
    }

    //时间日期处理
    
    private function _timeProcess($setting,$value,$field)
    {

        if(empty($value))
        {
            if(in_array($field,array('create_time','update_time')))
            {
                if($setting['save_format']=='datetime')$table_value = "'".get_date(TIMESTAMP,'Y-m-d H:i:s')."'";
                if($setting['save_format']=='date')$table_value = "'".get_date(TIMESTAMP,'Y-m-d')."'";
                if($setting['save_format']=='int')$table_value = TIMESTAMP;
            }
            else
            {
                if($setting['save_format']=='datetime')$table_value = '0';
                if($setting['save_format']=='date')$table_value = '0';
                if($setting['save_format']=='int')$table_value = '0';
            }
        }
        else
        {
            if($setting['save_format']=='int')
            {
                $table_value = isset($value)?str_to_time($value):"0";
            }
            else
            {
                $table_value = isset($value)?"'".$value."'":"''";
            }
        }
        return $table_value;
    }

    //处理作为搜索条件的字段数据

    private function _searchFieldProcess($searchField)
    {

        $selectOptions = [];
        $fieldSettings = string2array($searchField['setting']);
        if($searchField['form_type']=='box')
        {
            $fieldSelect = isset($fieldSettings['options'])?explode("\n",$fieldSettings['options']):array();
            if(!empty($fieldSelect))foreach($fieldSelect as $_k) {
                $v = explode("|",$_k);
                if(!empty($v[0])){
                    $k = trim($v[1]);
                    $selectOptions[$k] = $v[0];
                }
            }
            return $selectOptions;
        }
        else  if($searchField['form_type']=='sysconfig')
        {
            $configName = $fieldSettings['sysconfig'];
            $sysconfig = Sysconfig::find()->where("name='".$configName."'")->one();
            if($sysconfig->type==1)  $selectOptions = json_decode($sysconfig->value,true);
            if($sysconfig->type==2)
            {
                $options = json_decode($sysconfig->value,true);
                foreach($options as $v)
                {
                    $selectOptions[$v] = $v;
                }
            }
            return $selectOptions;
        }
        else  if($searchField['form_type']=='copy_from')
        {
            $copy_from_array = json_decode(Yii::$app->cache->get(CacheId::copyFromCacheId()),true);
            if(!empty($copy_from_array)) {
                foreach($copy_from_array as $_k=>$_v) {
                    $selectOptions[$_k] = $_v['name'];
                }
            }
            return $selectOptions;
        }
        else  if($searchField['form_type']=='linkmenu')
        {
            $array = array();
            $array['key_id'] = $fieldSettings['key_id'];
            $linkMenu  = Linkmenu::findOne($fieldSettings['key_id']);
            $array['id']= "contentSearch_".$searchField['field'];
            $array['name']= "contentSearch[".$searchField['field']."]";
            $array['level']= $fieldSettings['level']?$fieldSettings['level']:2;
            $array['emptyTxts']= $linkMenu['flagtext']?explode(",",$linkMenu['flagtext']):['请选择','请选择','请选择'];
            if(!empty($fieldSettings['value'])) $array['value']= $fieldSettings['value'];
            $array['selectClass']= 'form-select original ';
            $array['blockClass']= '';
            $array['unitClass']=  '';
            $array['blockStyle']=  'display:flex;';
            $array['unitStyle']= 'margin-right:10px;';
            return LinkmenuWidget::widget($array);

        }
        else  if($searchField['form_type']=='ext_type')
        {
            $fieldSettings = $this->extTypeList[$searchField['field']];
            if($this->extTypeList[$searchField['field']]['type']==4)
            {
                $array = array();
                $array['key_id'] = $fieldSettings['value'];
                $linkMenu  = Linkmenu::findOne($fieldSettings['value']);
                $array['id']= "contentSearch_".$searchField['field'];
                $array['name']= "contentSearch[".$searchField['field']."]";
                $array['level']= $fieldSettings['level']?$fieldSettings['level']:2;
                $array['emptyTxts']= $linkMenu['flagtext']?explode(",",$linkMenu['flagtext']):['请选择','请选择','请选择'];
                $array['selectClass']= 'form-select original ';
                $array['blockClass']= '';
                $array['unitClass']=  '';
                $array['blockStyle']=  'display:flex;';
                $array['unitStyle']= 'margin-right:10px;';
                return LinkmenuWidget::widget($array);
            }
            else if($this->extTypeList[$searchField['field']]['type']==3)
            {
                $sysconfig = Sysconfig::find()->where("name='".$fieldSettings['value']."'")->one();
                if($sysconfig->type==1)  $optionList = json_decode($sysconfig->value,true);
                if($sysconfig->type==2)
                {
                    $options = json_decode($sysconfig->value,true);
                    if(is_array($options))foreach($options as $v)
                    {
                        $optionList[$v] = $v;
                    }
                }
                return $optionList;
            }
            else if($this->extTypeList[$searchField['field']]['type']==1)
            {
                $optionList = string2array($fieldSettings['value']);
                return $optionList;
            }
            else if($this->extTypeList[$searchField['field']]['type']==2)
            {
                $options = string2array($fieldSettings['value']);
                if(is_array($options))foreach($options as $v)
                {
                    $optionList[$v] = $v;
                }
                return $optionList;
            }


        }

    }

    //处理列表显示数据

    private function _showListValue($showField,$value)
    {

        $fieldSettings = string2array($showField['setting']);
        if($showField->form_type=='type_id')
        {
            $typeList = json_decode(Yii::$app->cache->get(CacheId::typeCacheId()),true);
            return $value>0?$typeList[$value]['type_name']:'';
        }
        else if($showField->form_type=='box')
        {
            $fieldSelect = isset($fieldSettings['options'])?explode("\n",$fieldSettings['options']):array();
            if(!empty($fieldSelect))foreach($fieldSelect as $_k) {
                $v = explode("|",$_k);
                if(!empty($v[0])){
                    $k = trim($v[1]);
                    $optionList[$k] = $v[0];
                }
            }
            return $optionList[$value];
        }
        else  if($showField->form_type=='sysconfig')
        {
            $configName = $fieldSettings['sysconfig'];
            $sysconfig = Sysconfig::find()->where("name='".$configName."'")->one();
            if($sysconfig->type==1)  $optionList = json_decode($sysconfig->value,true);
            if($sysconfig->type==2)
            {
                $options = json_decode($sysconfig->value,true);
                foreach($options as $v)
                {
                    $optionList[$v] = $v;
                }
            }
            return $optionList[$value];
        }
        else  if($showField->form_type=='copy_from')
        {
            $copy_from_array = json_decode(Yii::$app->cache->get(CacheId::copyFromCacheId()),true);
            if(!empty($copy_from_array)) {
                foreach($copy_from_array as $_k=>$_v) {
                    $optionList[$_k] = $_v['name'];
                }
            }
            return $optionList[$value];
        }
        else if($showField->form_type=='datetime')
        {
            if($fieldSettings['save_format']=='int')
            {
                if($fieldSettings['save_format']=='datetime')$show_value = get_date($value,'Y-m-d H:i:s');
                if($fieldSettings['save_format']=='date')$table_value = "'".get_date(TIMESTAMP,'Y-m-d')."'";
                if($fieldSettings['save_format']=='int')$table_value = TIMESTAMP;
                return get_date($value,$fieldSettings['show_format']);
            }
            else
            {
                return $value;
            }

        }
        else  if($showField->form_type=='linkmenu')
        {
            if($value>0)
            {
                $regions  = Linkmenu::getMenuNameRs($value);
                return join("&gt;",$regions);
            }
        }
        else  if($showField->form_type=='ext_type')
        {
            $fieldSettings = $this->extTypeList[$showField->field];
            if($value>0)
            {
                if($this->extTypeList[$showField->field]['type']==4)
                {

                    $regions  = Linkmenu::getMenuNameRs($value);
                    return join("&gt;",$regions);

                }
                else if($this->extTypeList[$showField->field]['type']==3)
                {

                    $sysconfig = Sysconfig::find()->where("name='".$fieldSettings['value']."'")->one();
                    if($sysconfig->type==1)  $optionList = json_decode($sysconfig->value,true);
                    if($sysconfig->type==2)
                    {
                        $options = json_decode($sysconfig->value,true);
                        if(is_array($options))foreach($options as $v)
                        {
                            $optionList[$v] = $v;
                        }
                    }
                    return $optionList[$value];

                }
                else if($this->extTypeList[$showField->field]['type']==2)
                {
                    $options = string2array($fieldSettings['value']);
                    if(is_array($options))foreach($options as $v)
                    {
                        $optionList[$v] = $v;
                    }
                    return $optionList[$value];
                }
                else if($this->extTypeList[$showField->field]['type']==1)
                {
                    $optionList = string2array($fieldSettings['value']);
                    return $optionList[$value];
                }
            }

        }

    }

}

