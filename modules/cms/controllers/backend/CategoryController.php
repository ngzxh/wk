<?php
namespace app\modules\cms\controllers\backend;
use app\common\controllers\BController;
use app\common\components\PinYin;
use app\modules\cms\models\Category;
use app\modules\cms\models\CategoryPriv;
use app\modules\cms\models\CategoryConfig;
use app\modules\cms\models\CategorySonconfig;
use app\modules\cms\models\Page;
use app\models\ContentModel;
use app\common\components\FormElements;
use Yii;

class CategoryController extends BController
{
    public $layout = 'main';
    protected static  $content_model_id ;

    public static function setContentModelId($id){
        static::$content_model_id = $id;
    }

    public function actionList()
    {

        $query = Category::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('Category')?Yii::$app->request->get('Category'):[];
            $otherParams = [];
            if(!empty(static::$content_model_id))
            {
                $params['content_model_id'] = static::$content_model_id;
            }
            else
            {
                $notCmsModelList = ContentModel::find()->where("type=1 and for_cms=0")->all();
                if(is_array($notCmsModelList))foreach($notCmsModelList as $notCmsModel)
                {
                    $notCmsModelIds[] = $notCmsModel->model_id;
                }
                if(!empty($notCmsModelIds))$otherParams[] = ['not in','content_model_id',$notCmsModelIds];
            }
            $query = mergeParams($query,$params,[],$otherParams);
            $resultList = $query->orderBy(['list_order'=>SORT_ASC])->all();
            foreach($resultList as $category)
            {
                $data[] = array('cat_id'=>$category->cat_id,'parent_id'=>$category->parent_id,'cat_name'=>$category->cat_name,'cat_type'=>$category->cat_type,'cat_type_txt'=>Category::sysconfigOptions('cat_type',$category->cat_type),'content_model_id'=>$category->content_model_id?ContentModel::modelOptions($category->content_model_id):'','url'=>$category->url,'cat_dir'=>$category->cat_dir, 'items'=>$category->items, 'set_html'=>$category->set_html,'is_system'=>$category->is_system,'disabled'=>$category->disabled,'list_order'=>$category->list_order);
            }
            echo_json($data);
        }

        $this->tableTitle = array(
            array('field'=>'cat_id','checkbox'=>false,'formatter'=>'checkboxFormatter'),
            array('field'=>'cat_name','title'=>Category::getAttributeName('cat_name'),'align'=>'left'),
            array('field'=>'cat_id','title'=>Category::getAttributeName('cat_id'),'align'=>'center'),
            array('field'=>'cat_type_txt','title'=>Category::getAttributeName('cat_type'),'align'=>'center'),
            array('field'=>'content_model_id','title'=>Category::getAttributeName('content_model_id'),'align'=>'center'),
            array('field'=>'cat_dir','title'=>Category::getAttributeName('cat_dir'),'align'=>'center'),
            array('field'=>'items','title'=>Category::getAttributeName('items'),'align'=>'center'),
            array('field'=>'set_html','title'=>Category::getAttributeName('set_html'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'is_system','title'=>Category::getAttributeName('is_system'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'disabled','title'=>Category::getAttributeName('disabled'),'align'=>'center','formatter'=>'switchFormatter'),
            array('field'=>'list_order','title'=>Category::getAttributeName('list_order'),'align'=>'center','formatter'=>'editFormatter'),
            array('field'=>'operate','title'=>Category::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter'),
        );
        $this->tableConfig = array('table'=>Category::shortTableName(),'url'=>$this->createRealUrl([$this->moduleName.'/category/list']),'setFieldUrl'=>$this->createRealUrl(['cms/category/setfield']),'idField'=>Category::modelPrimaryKey(),'checkbox'=>1,'dropmenu'=>1,'tree'=>1,'parentIdField'=>'parent_id','treeShowField'=>'cat_id','expand'=>true,'refresh'=>true);
        $selectedContentModelId = static::$content_model_id;
        return $this->render('list',array('model'=>new Category(),'selectedContentModelId'=>$selectedContentModelId));
    }

    //添加栏目
    public function actionAdd()
    {
        $cat_type = Yii::$app->request->get('cat_type',1);
        $model = new Category();
        //生成父级栏目选择器
        if(!empty(static::$content_model_id))
        {
            $selectedContentModelId = static::$content_model_id;
            $categoryList = Category::find()->where("disabled=0 and content_model_id=".static::$content_model_id)->All();
        }
        else
        {
            $categoryList = Category::find()->where("disabled=0")->All();
        }

        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $parentStr = FormElements::getInstCls()->tree_select($datas,'',$model->parent_id,'Category[parent_id]',Yii::t('admin','as first level resource'),'',' class=\'form-select \' data-dselect-clearable=\'true\'');
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->cat_type = $cat_type;
            //数据处理
            $settings = isset($_POST['settings'])?$_POST['settings']:'';
            $model->set_html = isset($settings['category_sethtml'])?$settings['category_sethtml']:0;
            //继承父级部分设置
            if($model->parent_id)
            {
                $parentCat = Category::findOne($model->parent_id);
                $parentSettings = string2array($parentCat->settings);
                $keys = array (
                    'meta_title',
                    'meta_keywords',
                    'meta_description',
                    'wap_meta_title',
                    'wap_meta_keywords',
                    'wap_meta_description',
                    'pccontent_meta_title',
                    'pccontent_meta_keywords',
                    'pccontent_meta_description',
                    'wapcontent_meta_title',
                    'wapcontent_meta_keywords',
                    'wapcontent_meta_description',
                );
                foreach($keys as $key)
                {
                    if(empty($settings[$key]))$settings[$key] = $parentSettings[$key];
                }
            }
            if(!empty($settings))$model->settings = array2string($settings);
            $pinyin = new PinYin();
            $model->cat_dir = $pinyin->encode($model->cat_name);
            $model->parent_id = intval($model->parent_id);
            $model->list_order = intval($model->list_order);
            //如果从其它模块进入管理
            if($selectedContentModelId)$model->content_model_id = $selectedContentModelId;
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {

                    $cat_id = Category::getLastInsertId();
                    Category::updateChilds($model->parent_id);
                    Category::updateChilds($model->cat_id);
                    Category::updateParents($model->cat_id);
                    //更新栏目权限表
                    $priv_role = Yii::$app->request->post('priv_role',null);
                    if(!empty($priv_role))//后台角色权限
                    {
                        foreach($priv_role as $key=>$value)
                        {
                            $act = explode(",",$value);
                            $priv = new CategoryPriv;
                            $priv->cat_id = $cat_id;
                            $priv->role_id = $act[1];
                            $priv->is_admin = 1;
                            $priv->action = $act[0];
                            $priv->save();
                        }
                    }
                    $priv_group = Yii::$app->request->post('priv_group',null);
                    if(!empty($priv_group))//前台用户组权限
                    {
                        foreach($priv_group as $key=>$value)
                        {
                            $act = explode(",",$value);
                            $priv = new CategoryPriv;
                            $priv->cat_id = $cat_id;
                            $priv->role_id = $act[1];
                            $priv->is_admin = 0;
                            $priv->action = $act[0];
                            $priv->save();
                        }
                    }
                    if($cat_type==2)//单网页
                    {
                        $page = new Page();
                        $page->cat_id  = $cat_id;
                        $page->title= $model->cat_name;
                        $page->style='';
                        $page->keywords='';
                        $page->description='';
                        $page->template='';
                        $page->update_time=TIMESTAMP;
                        $page->save();
                    }
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }

            }
            echo_json($msgdata);
        }
        return $this->renderAjax('add_'.$cat_type,array('model'=>$model,'parentStr'=>$parentStr,'selectedContentModelId'=>$selectedContentModelId));
    }

    //添加子栏目
    public function actionAddchild()
    {
        $parentId = Yii::$app->request->get('cat_id');
        $parentCat = Category::findOne($parentId);
        $cat_type = $parentCat->cat_type;
        $model = new Category();
        //生成父级栏目选择器
        if(!empty(static::$content_model_id))
        {
            $selectedContentModelId = static::$content_model_id;
            $categoryList = Category::find()->where("disabled=0 and content_model_id=".static::$content_model_id)->All();
        }
        else
        {
            $categoryList = Category::find()->where("disabled=0")->All();
        }
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $parentStr = FormElements::getInstCls()->tree_select($datas,'',$parentId,'Category[parent_id]',Yii::t('admin','as first level resource'),'',' class=\'form-select \' data-dselect-clearable=\'true\'');
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $model->cat_type = $cat_type;
            //数据处理
            $settings = isset($_POST['settings'])?$_POST['settings']:'';
            $model->set_html = isset($settings['category_sethtml'])?$settings['category_sethtml']:0;
            //继承父级部分设置
            if($parentCat)
            {
                $parentSettings = string2array($parentCat->settings);
                $keys = array (
                    'meta_title',
                    'meta_keywords',
                    'meta_description',
                    'wap_meta_title',
                    'wap_meta_keywords',
                    'wap_meta_description',
                    'pccontent_meta_title',
                    'pccontent_meta_keywords',
                    'pccontent_meta_description',
                    'wapcontent_meta_title',
                    'wapcontent_meta_keywords',
                    'wapcontent_meta_description',
                );
                foreach($keys as $key)
                {
                    if(empty($settings[$key]))$settings[$key] = $parentSettings[$key];
                }
            }
            if(!empty($settings))$model->settings = array2string($settings);
            $pinyin = new PinYin();
            $model->cat_dir = $pinyin->encode($model->cat_name);
            $model->parent_id = intval($model->parent_id);
            $model->list_order = intval($model->list_order);
            $model->content_model_id =  $parentCat->content_model_id;
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {

                    $cat_id = Category::getLastInsertId();
                    Category::updateChilds($model->parent_id);
                    Category::updateChilds($model->cat_id);
                    Category::updateParents($model->cat_id);
                    //更新栏目权限表
                    $priv_role = Yii::$app->request->post('priv_role',null);
                    if(!empty($priv_role))//后台角色权限
                    {
                        foreach($priv_role as $key=>$value)
                        {
                            $act = explode(",",$value);
                            $priv = new CategoryPriv;
                            $priv->cat_id = $cat_id;
                            $priv->role_id = $act[1];
                            $priv->is_admin = 1;
                            $priv->action = $act[0];
                            $priv->save();
                        }
                    }
                    $priv_group = Yii::$app->request->post('priv_group',null);
                    if(!empty($priv_group))//前台用户组权限
                    {
                        foreach($priv_group as $key=>$value)
                        {
                            $act = explode(",",$value);
                            $priv = new CategoryPriv;
                            $priv->cat_id = $cat_id;
                            $priv->role_id = $act[1];
                            $priv->is_admin = 0;
                            $priv->action = $act[0];
                            $priv->save();
                        }
                    }
                    if($cat_type==2)//单网页
                    {
                        $page = new Page();
                        $page->cat_id  = $cat_id;
                        $page->title= $model->cat_name;
                        $page->style='';
                        $page->keywords='';
                        $page->description='';
                        $page->template='';
                        $page->update_time=TIMESTAMP;
                        $page->save();
                    }
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }

            }
            echo_json($msgdata);
        }
        //角色权限
        $role_priv = CategoryPriv::find()->where('cat_id='.$parentId.'  and is_admin=1')->all();
        $role_priv_list = array();
        if(is_array($role_priv))foreach($role_priv as $o)
        {
            $role_priv_list[]=$o->action.','.$o->role_id;
        }
        //会员组权限
        $group_priv = CategoryPriv::find()->where('cat_id='.$parentId.'  and is_admin=0')->all();
        $group_priv_list = array();
        if(is_array($group_priv))foreach($group_priv as $o)
        {
            $group_priv_list[]=$o->action.','.$o->role_id;
        }
        return $this->renderAjax('add_'.$cat_type,array('model'=>$model,'parentStr'=>$parentStr,'settings'=>string2array($parentCat->settings),'role_priv_list'=>$role_priv_list,'group_priv_list'=>$group_priv_list,'parentId'=>$parentId,'selectedContentModelId'=>$selectedContentModelId));
    }

    //编辑栏目
    public function actionEdit()
    {
        $cat_id = $this->getKeyId('cat_id');
        $model = Category::findOne($cat_id);
        check_record_exists($model);
        $cat_type = $model->cat_type;
        $old_parent_id = $model->parent_id;
        //父级栏目
        $categoryList = Category::find()->where("disabled=0")->All();
        $datas = $this->serializeTreeData($categoryList,'cat_id','parent_id','cat_name');
        $parentStr = FormElements::getInstCls()->tree_select($datas,'',$model->parent_id,'Category[parent_id]',Yii::t('admin','as first level resource'),'',' class=\'form-select \' data-dselect-clearable=\'true\'');
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $post = Yii::$app->request->post();
            $settings = isset($_POST['settings'])?$_POST['settings']:'';
            if(!empty($settings))$model->settings = array2string($settings);
            $model->set_html = isset($settings['category_sethtml'])?$settings['category_sethtml']:0;
            $model->disabled = $post['Category']['disabled']?$post['Category']['disabled']:0;
            $model->parent_id = intval($model->parent_id);
            $model->list_order = intval($model->list_order);
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    Category::updateChilds($model->parent_id);
                    Category::updateChilds($model->cat_id);
                    Category::updateParents($model->cat_id);
                    //更新栏目权限表
                    CategoryPriv::deleteAll('cat_id='.$cat_id);
                    $priv_role = Yii::$app->request->post('priv_role',null);
                    if(!empty($priv_role))//后台角色权限
                    {
                        foreach($priv_role as $key=>$value)
                        {
                            $act = explode(",",$value);
                            $priv = new CategoryPriv;
                            $priv->cat_id = $cat_id;
                            $priv->role_id = $act[1];
                            $priv->is_admin = 1;
                            $priv->action = $act[0];
                            $priv->save();
                        }
                    }
                    $priv_group = Yii::$app->request->post('priv_group',null);
                    if(!empty($priv_group))//前台用户组权限
                    {
                        foreach($priv_group as $key=>$value)
                        {
                            $act = explode(",",$value);
                            $priv = new CategoryPriv;
                            $priv->cat_id = $cat_id;
                            $priv->role_id = $act[1];
                            $priv->is_admin = 0;
                            $priv->action = $act[0];
                            $priv->save();
                        }
                    }
                    //如果新旧父栏目不一致(考虑更新栏目关联的内容)
                    if($old_parent_id!=$model->parent_id)
                    {

                    }
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }

            }
            echo_json($msgdata);
        }
        //角色权限
        $role_priv = CategoryPriv::find()->where('cat_id='.$cat_id.'  and is_admin=1')->all();
        $role_priv_list = array();
        if(is_array($role_priv))foreach($role_priv as $o)
        {
            $role_priv_list[]=$o->action.','.$o->role_id;
        }
        //会员组权限
        $group_priv = CategoryPriv::find()->where('cat_id='.$cat_id.'  and is_admin=0')->all();
        $group_priv_list = array();
        if(is_array($group_priv))foreach($group_priv as $o)
        {
            $group_priv_list[]=$o->action.','.$o->role_id;
        }
        return $this->renderAjax('edit_'.$cat_type,array('model'=>$model,'parentStr'=>$parentStr,'role_priv_list'=>$role_priv_list,'group_priv_list'=>$group_priv_list,'settings'=>string2array($model->settings)));

    }

    //删除
    public function actionDel()
    {
        $id = $this->getKeyId('cat_id');
        $model = Category::findOne($id);
        check_record_exists($model);
        $hasSon = Category::find()->where("parent_id=$id")->all();
        if($hasSon)
        {
            $msgdata = ['error' => 1,'msg' => '请先删除子栏目'];
        }
        else
        {
            if($model->delete())
            {
                if($model->parent_id){
                    Category::updateParents($model->parent_id);
                    Category::updateChilds($model->parent_id);
                }
                CategoryPriv::deleteAll(['cat_id' =>$id]);
                CategoryConfig::deleteAll(['cat_id' =>$id]);
                Page::deleteAll(['cat_id' =>$id]);
                $msgdata = ['error' => 0,'msg' => '操作成功！'];
            }
            else
            {
                $msgdata = ['error' => 1,'msg' => '操作失败！'];
            }
        }

        echo_json($msgdata);

    }



    //扩展配置管理
    public function actionExtlist()
    {
        $cat_id = $this->getKeyId('cat_id');
        $category = Category::findOne($cat_id);
        check_record_exists($category);
        $query = CategoryConfig::find();
        if (Yii::$app->request->isAjax) {
            $data = [];
            $params = Yii::$app->request->get('CategoryConfig');
            $query = mergeParams($query,$params,['cat_id'=>$cat_id]);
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
                $resultList = $query->orderBy(['id'=>SORT_ASC])->all();
            }
            foreach($resultList as $result)
            {
                $data[] = array('id'=>$result->id,'name'=>$result->name,'var_name'=>$result->var_name,'bak'=>$result->bak,'type'=>$result->type,'typetxt'=>$result->typeOptions($result->type),'list_order'=>$result->list_order,'disabled'=>$result->disabled,'dropdown'=>$result->dropdown);
            }
            $result = ["total"=>$countQuery->count(),"totalNotFiltered"=>$countQuery->count(),"rows"=>$data];
            echo_json($result);
        }

        $this->tableTitle = array(
            array('field'=>'id','title'=>CategoryConfig::getAttributeName('id'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'name','title'=>CategoryConfig::getAttributeName('name'),'align'=>'center','class'=>'col-md-2'),
            //array('field'=>'var_name','title'=>CategoryConfig::getAttributeName('var_name'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'bak','title'=>CategoryConfig::getAttributeName('bak'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'typetxt','title'=>CategoryConfig::getAttributeName('type'),'align'=>'center','class'=>'col-md-1'),
            array('field'=>'dropdown','title'=>CategoryConfig::getAttributeName('dropdown'),'align'=>'center','class'=>'col-md-2','formatter'=>'switchFormatter'),
            array('field'=>'disabled','title'=>CategoryConfig::getAttributeName('disabled'),'align'=>'center','class'=>'col-md-2','formatter'=>'switchFormatter'),
            array('field'=>'list_order','title'=>CategoryConfig::getAttributeName('list_order'),'align'=>'center','class'=>'col-md-2','sortable'=>true,'formatter'=>'editFormatter'),
            array('field'=>'operate','title'=>CategoryConfig::getAttributeName('operate'),'align'=>'center','events'=>'window.operateEvents','formatter'=>'operateFormatter','class'=>'col-md-2'),
        );
        $this->tableConfig = array('table'=>CategoryConfig::shortTableName(),'url'=>$this->createRealUrl(['cms/category/extlist','cat_id'=>$cat_id]),'setFieldUrl'=>$this->createRealUrl(['cms/category/setfield']),'idField'=>CategoryConfig::modelPrimaryKey(),'checkbox'=>0,'dropmenu'=>1,'pagination'=>false,'refresh'=>true);
        return $this->render('extlist',array('model'=>new CategoryConfig(),'category'=>$category));

    }


    //添加扩展配置
    public function actionAddext()
    {
        $cat_id = $this->getKeyId('cat_id');
        $category = Category::findOne($cat_id);
        check_record_exists($category);
        $model = new CategoryConfig();
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            if(!empty($model->var_name))
            {
                $exist = CategoryConfig::find()->where("(name='".$model->name."' or var_name='".$model->var_name."') and cat_id=".$cat_id)->exists();
            }
            else
            {
                $exist = CategoryConfig::find()->where("(name='".$model->name."') and cat_id=".$cat_id)->exists();
            }
            if($exist)
            {
                $msgdata = ['error' => 1,'msg' => '已存在该配置，添加失败'];
                echo_json($msgdata);
            }
            $model->cat_id=$cat_id;
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($model->save())
                {
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }

            }
            echo_json($msgdata);
        }
        return $this->renderAjax('addext',array('model'=>$model));
    }
    //添加扩展配置
    public function actionEditext()
    {
        $id = $this->getKeyId();
        $model = CategoryConfig::findOne($id);
        $oldType = $model->type;
        check_record_exists($model);
        $cat_id = $model->cat_id;
        $category = Category::findOne($cat_id);
        check_record_exists($category);
        if(Yii::$app->request->isAjax&&$model->load(Yii::$app->request->post())){
            $post = Yii::$app->request->post();
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                if($oldType!=$model->type)$model->value = '';
                $model->dropdown =  $post['CategoryConfig']['dropdown']?$post['CategoryConfig']['dropdown']:0;
                $model->disabled = $post['CategoryConfig']['disabled']?$post['CategoryConfig']['disabled']:0;
                if($model->save())
                {
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }

            }
            echo_json($msgdata);
        }
        return $this->renderAjax('editext',array('model'=>$model));
    }

    //添加扩展配置
    public function actionExtsettings()
    {
        $id = $this->getKeyId();
        $model = CategoryConfig::findOne($id);
        check_record_exists($model);
        if(Yii::$app->request->isAjax&&Yii::$app->request->post()){
            if(!$model->validate())
            {
                $msgdata = ['error' => 1,'msg' => $model->returnFirstError()];
            }
            else
            {
                $data = Yii::$app->request->post();
                if($model->type==1)
                {
                    foreach($data['group-a'] as $uintData)
                    {
                        $value[$uintData['k']] = $uintData['v'];
                    }
                    if(!empty($value))$model->value = array2string($value);
                }
                else if($model->type==2)
                {
                    foreach($data['group-a'] as $uintData)
                    {
                        $value[] = $uintData['v'];
                    }
                    if(!empty($value))$model->value = array2string($value);
                }
                else if($model->type==3)
                {
                    $model->value = $data['value'];
                }
                else if($model->type==4)
                {
                    $model->load(Yii::$app->request->post());
                }
                if($model->save())
                {
                    $msgdata = ['error' => 0,'msg' => '操作成功'];
                }
                else
                {
                    $msgdata = ['error' => 1,'msg' => '操作失败'];
                }

            }
            echo_json($msgdata);
        }
        if(!empty($model->value))
        {
            if($model->type==1||$model->type==2)
            {
                $args = string2array($model->value);
            }
            else
            {
                $args = $model->value;
            }
        }
        else
        {
            if($model->type==1||$model->type==2)
            {
                $args = [];
            }
            else
            {
                $args ='';
            }

        }
        return $this->renderAjax('extsettings_'.$model->type,array('model'=>$model,'args'=>$args));
    }

    //删除扩展
    public function actionDelext()
    {
        $id = $this->getKeyId();
        $model = CategoryConfig::findOne($id);
        check_record_exists($model);
        if($model->delete())
        {
            $msgdata = ['error' => 0,'msg' => '操作成功！'];
        }
        else
        {
            $msgdata = ['error' => 1,'msg' => '操作失败！'];
        }
        echo_json($msgdata);
    }

    //子类扩展授权
    public function actionSonext()
    {
        $id = $this->getKeyId();
        $model = CategoryConfig::findOne($id);
        check_record_exists($model);
        if(Yii::$app->request->isAjax&&Yii::$app->request->post())
        {
            CategorySonconfig::deleteAll(['ext_id'=>$id]);
            if(Yii::$app->request->post('innerIds'))
            {
                $innerIds = explode(",",Yii::$app->request->post('innerIds'));
                $rows = [];
                if(is_array($innerIds))foreach($innerIds as $innerId)
                {
                    $rows[] = array('ext_id'=>$id,'cat_id'=>$innerId);
                }
                if(!empty($rows))
                {
                    Yii::$app->db->createCommand()->batchInsert(CategorySonconfig::tableName(), ['ext_id','cat_id'], $rows)->execute();
                }

            }
            $msgdata = ['error' => 0,'msg' => '操作成功'];
            echo_json($msgdata);
        }
        $rootCat = Category::findOne($model->cat_id);
        $seedStr = ",".$model->cat_id.",";
        $catList = Category::find()->where("content_model_id=".static::$content_model_id." and is_delete=0")->asArray()->all();
        $resultList = [];
        if(is_array($catList))foreach($catList as $cat)
        {
            $parentStr = ",".$cat['arr_parent_ids'].",";
            if(strpos($parentStr,$seedStr)!==false)
            {
                $resultList[] = $cat;
            }
        }
        //获取选中值
        $catIds = CategorySonconfig::find()->where(['ext_id'=>$id])->select('cat_id')->column();
        $treeData = $this->getTreeData('cat_id','cat_name','parent_id',$resultList,$catIds,$model->cat_id,$rootCat->cat_name);
        return $this->renderAjax('sonext',array('model'=>$model,'treeData'=>$treeData));

    }


}

