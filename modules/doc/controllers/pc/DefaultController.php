<?php
namespace app\modules\doc\controllers\pc;
use app\common\components\MultiSearchUrl;
use app\common\components\SiteUrl;
use app\common\controllers\FController;
use app\common\helpers\Identify;
use app\modules\doc\models\Doc;
use app\modules\doc\models\DocCol;
use app\modules\doc\models\DocPackfile;
use app\modules\doc\models\DocReal;
use app\modules\cms\models\Category;
use app\modules\doc\models\Chapter;
use app\common\components\CacheId;
use app\modules\doc\models\DocRealData;
use app\modules\ucenter\models\UserVipType;
use yii\data\Pagination;
use app\models\Tag;
use Yii;
/**
 * 前台默认类
 */
class DefaultController extends FController
{

    public $layout = 'main';
    public $docFilterConfig;
    public function behaviors()
    {
        parent::behaviors();

        return [];
    }

    //初始化
    public function init()
    {
        parent::init();
        $this->docFilterConfig = $this->filterConfig['doc'];

    }

    //文档列表
    public function actionList()
    {

        if(!empty(Yii::$app->controller->module->docconfig['breadname']))
        {
            $this->breadcrumbs[] =  ['label' => Yii::$app->controller->module->docconfig['breadname'],'url' =>SiteUrl::docList()];
        }
        //筛选条件解析
        $multiSearch = MultiSearchUrl::getSelfInstance(array('fieldConfig'=> $this->docFilterConfig['fieldConfig'],'sortConfig'=>$this->docFilterConfig['sortConfig'],'prConfig'=>$this->docFilterConfig['prConfig'],'trConfig'=>$this->docFilterConfig['trConfig']));
        $searchConditions = $multiSearch->getSearchConditions();
        $conditionsTypes = $multiSearch->getConditionsTypes();
        $kw = $multiSearch->getKeyword($searchConditions);
        //序列化多维度筛选
        $sqlInfo  = $multiSearch->sqllizeConditions();
        $catId = $multiSearch->getConditionValueByType($searchConditions,'c');
        $st = $multiSearch->getConditionValueByType($searchConditions,'st');
        if($catId)
        {
            $category = Category::findOne($catId);
            //面包屑
            $catBreads = Category::getParentCatRs($catId);
            if(is_array($catBreads))foreach($catBreads as $k=>$catBread)
            {
                if(($k+1)==count($catBreads))
                {
                    $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>'javascript:;'];
                }
                else
                {
                    $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catBread['cat_id']),'filterAll'=>true))->createSearchCondition()];
                }
            }

            //栏目扩展配置(加入SEO)
            $extConfigList = $category->getExtconfig($this->docFilterConfig['xConfig']);
            if(is_array($extConfigList))foreach($extConfigList as $extname=>$extConfig){
                if(is_array($extConfig['options']))foreach($extConfig['options'] as $k=>$v){
                    if(in_array($extConfig['key'].$k,$searchConditions)){
                        $$extname = $v;
                    }
                }
            }

            //章节读取
            $chapterList = Chapter::find()->where("disabled=0 and cat_id=".$catId)->asArray()->All();
            if(!empty($chapterList))
            {
                foreach($chapterList as $k=>$chapter)
                {
                    $chapterList[$k]['url'] = MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'cp'=>$chapter['chapter_id'])))->createSearchCondition();
                }
                $cp = $multiSearch->getConditionValueByType($searchConditions,'cp');
                $chapterTreeData = $this->getTreeData('chapter_id','name','parent_id',$chapterList,[$cp],0,'全部');
            }



            //栏目SEO设置
            $cat_name = $category->cat_name;
            $categorySeoSettings = Category::getCatSeoSettings($catId);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}','{ext_type_1}','{ext_type_2}','{ext_type_3}','{ext_type_4}','{ext_type_5}'],
                'values'=>[Yii::$app->controller->module->baseconfig['brand'],$cat_name,$ext_type_1,$ext_type_2,$ext_type_3,$ext_type_4,$ext_type_5],
                'pre'=>''
            );
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);
        }
        else
        {
            $metaInfo = [Yii::$app->controller->module->docconfig['meta_title'],Yii::$app->controller->module->docconfig['meta_keywords'],Yii::$app->controller->module->docconfig['meta_description']];
        }



        //初始化查询语句
        $query = DocReal::find()->asArray();
        $sql = " 1=1 ";
        if(!empty($kw)) $sql .= " and title like '%".$kw."%'";
        if($sqlInfo['where']) $sql.= $sqlInfo['where'];
        $sql .= " and doc_type!=2 and status=1 and is_delete=0";
        $sql .= check_doclist_badwords();
        $return = $this->doList($query,$sql,$sqlInfo,'doc',20);
        $count = $return['count'];
        $pages = $return['pages'];
        $pageSize = $return['pageSize'];
        $resultList = $return['resultList'];

        //摘要部分作替换
        if(is_array($resultList))foreach($resultList as $k=>$result)
        {
            $sesResult = sensitive($result['description']);
            if(!empty($sesResult['after']))
            {
                $resultList[$k]['description'] = $sesResult['after'];
            }

        }

        //echo $query->createCommand()->getRawSql();
        $menuList = Category::getDocCatMenus(Yii::$app->controller->module->docconfig['content_model_id']);
        //推荐文档
        $recDocList = $this->_getRecommendDocs($catId);
        //热门标签
        $hotTags = $this->_getHotTags();
        return $this->render('list',array('metaInfo'=>$metaInfo,'resultList'=>$resultList,'menuList'=>$menuList,'catId'=>$catId,'cat_name'=>$cat_name,'parentCatIds'=>explode(",",$category->arr_parent_ids),'extConfigList'=>$extConfigList,'conditionsTypes'=>$conditionsTypes,'searchConditions'=>$searchConditions,'st'=>$st,'count'=>!empty($catId)?$count:($count+Yii::$app->controller->module->docconfig['virtualnum']),'pages'=>$pages,'pageCount'=>ceil($count/$pageSize),'recDocList'=>$recDocList,'hotTags'=>$hotTags,'kw'=>$kw,'chapterTreeData'=>$chapterTreeData));

    }

    //合辑列表
    public function actionCollist()
    {
        $this->breadcrumbs[] =  ['label' => Yii::$app->controller->module->docconfig['colname'],'url' =>SiteUrl::colList()];
        $multiSearch = MultiSearchUrl::getSelfInstance(array('fieldConfig'=> $this->docFilterConfig['fieldConfig'],'sortConfig'=>$this->docFilterConfig['sortConfig']));
        $searchConditions = $multiSearch->getSearchConditions();
        $conditionsTypes = $multiSearch->getConditionsTypes();
        $kw = $multiSearch->getKeyword($searchConditions);
        //序列化多维度筛选
        $sqlInfo  = $multiSearch->sqllizeConditions();
        $catId = $multiSearch->getConditionValueByType($searchConditions,'c');
        $st = $multiSearch->getConditionValueByType($searchConditions,'st');
        if($catId)
        {
            $category = Category::findOne($catId);
            //面包屑
            $catBreads = Category::getParentCatRs($catId);
            if(is_array($catBreads))foreach($catBreads as $k=>$catBread)
            {
                if(($k+1)==count($catBreads))
                {
                    $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>'javascript:;'];
                }
                else
                {
                    $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catBread['cat_id']),'filterAll'=>true))->createSearchCondition()];
                }
            }

            //栏目扩展配置(加入SEO)
            $extConfigList = $category->getExtconfig($this->docFilterConfig['xConfig']);
            if(is_array($extConfigList))foreach($extConfigList as $extname=>$extConfig){
                if(is_array($extConfig['options']))foreach($extConfig['options'] as $k=>$v){
                    if(in_array($extConfig['key'].$k,$searchConditions)){
                        $$extname = $v;
                    }
                }
            }

            //栏目SEO设置
            $cat_name = $category->cat_name;
            $categorySeoSettings = Category::getCatSeoSettings($catId);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}','{ext_type_1}','{ext_type_2}','{ext_type_3}','{ext_type_4}','{ext_type_5}'],
                'values'=>[Yii::$app->controller->module->baseconfig['brand'],$cat_name,$ext_type_1,$ext_type_2,$ext_type_3,$ext_type_4,$ext_type_5],
                'pre'=>''
            );
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);
        }
        else
        {
            $metaInfo = [Yii::$app->controller->module->docconfig['col_meta_title'],Yii::$app->controller->module->docconfig['col_meta_keywords'],Yii::$app->controller->module->docconfig['col_meta_description']];
        }
        //初始化查询语句
        $query = DocReal::find()->asArray();
        $sql = " 1=1 ";
        if(!empty($kw)) $sql .= " and title like '%".$kw."%'";
        if($sqlInfo['where']) $sql.= $sqlInfo['where'];
        $sql .= " and doc_type=2 and status=1 and is_delete=0";
        $sql .= check_doclist_badwords();
        $query->where($sql);
        //没有排序条件，默认按最新上传时间
        if(empty($sqlInfo['order']))$sqlInfo['order']="order by create_time desc";
        $query->orderBy(str_replace('order by ','',$sqlInfo['order']));

        //分页
        $countQuery = clone $query;
        $pageSize = 20;//每页显示数量
        $pages = new Pagination([
            'totalCount' => $countQuery->count(),
            'pageSize'   => $pageSize,
            'defaultPageSize' => $pageSize //添加默认
        ]);

        $resultList =  $query->offset($pages->offset)->limit($pages->limit)->all();
        $parentCatIds = explode(",",$category->arr_parent_ids);
        $categoryList = json_decode(Yii::$app->cache->get(CacheId::categoryItemsCacheId(Yii::$app->controller->module->docconfig['content_model_id'])),true);


        $topCatList = [];
        if(is_array($categoryList))foreach($categoryList as $catInfo)
        {
            if(Yii::$app->controller->module->docconfig['catlevel']>2&&count($parentCatIds)>1){
                if($catInfo['parent_id']==$parentCatIds[count($parentCatIds)-1])
                {
                    $topCatList[] = $catInfo;
                }
            }
            else
            {
                if($catInfo['parent_id']==0)
                {
                    $topCatList[] = $catInfo;
                }
            }

        }

        return $this->render('collist',array('metaInfo'=>$metaInfo,'resultList'=>$resultList,'categoryList'=>$categoryList,'topCatList'=>$topCatList,'catId'=>$catId,'category'=>$category,'parentCatIds'=>$parentCatIds,'extConfigList'=>$extConfigList,'conditionsTypes'=>$conditionsTypes,'searchConditions'=>$searchConditions,'st'=>$st,'count'=>$countQuery->count(),'pages'=>$pages,'pageCount'=>ceil($countQuery->count()/$pageSize),'kw'=>$kw));
    }

    //文档详情
    public  function actionDetail()
    {
        $id = Yii::$app->request->get('id');
        if(!empty($id))
        {
            $doc = DocReal::findOne($id);
            check_record_exists($doc);
            check_record_delete($doc);
            check_record_badwords($doc);
            $docData = DocRealData::findOne($id);
            check_record_exists($docData);
            //摘要部分作替换
            $sesResult = sensitive($doc->description);
            if(!empty($sesResult['after']))
            {
                $doc->description = $sesResult['after'];
            }
            //面包屑
            $catBreads = Category::getParentCatRs($doc->cat_id);
            if(is_array($catBreads))foreach($catBreads as $k=>$catBread)
            {
                $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catBread['cat_id']),'filterAll'=>true))->createSearchCondition()];
            }
            $this->breadcrumbs[] =  ['label' => $doc->title,'url' =>'javascript:;'];
            //SEO信息设置
            $seosettingsPre = 'pccontent_';
            $category = Category::findOne($doc->cat_id);
            $categorySeoSettings = Category::getCatSeoSettings($doc->cat_id,$seosettingsPre);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}','{title}','{keywords}','{tags}','{description}'],
                'values'=>[Yii::$app->controller->module->baseconfig['brand'],$category->cat_name,$doc->title,$doc->keywords,$doc->tags,$doc->description],
                'pre'=>$seosettingsPre
            );
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);

            //文档内容
            $imgcode = string2array($docData->imgcode);
            $h5code = string2array($docData->h5code);
            //标签
            $tagLinks  = DocReal::getTagLinks($doc->tags,3);
            //判断当前用户是否已购买或者是文档主人
            $hasRights = DocReal::checkUserRights($doc);
            //获取广告
            $adList = $this->getAdData(4);
            //根据类型显示不同视图
            if($doc->doc_type==1)
            {

                if(in_array($doc->ext,['zip','rar'])){
                    $view='detail_yasuo';
                }else  if(in_array($doc->ext,['mp3','mp4'])){
                    $view = 'detail_media';
                    $media_thumb = getFileUrl($doc->thumb);
                    $preview_time = secondTime($doc->preview_num);
                    $previewConfig = [
                        'id'=> $doc->id,
                        'media_thumb'=>$media_thumb,
                        'preview_time'=>$preview_time,
                        'ext'=>$doc->ext
                    ];
                }
                else
                {
                    $view = 'detail';
                    //预览配置
                    $load_type =  count($h5code)>0?'h5':'img';
                    $page_num =  intval($doc->page_num);
                    $preview_num =  $hasRights?(count($h5code)>0?count($h5code)-1:count($imgcode)):intval($doc->preview_num);
                    $left_preview_num = $preview_num;
                    $init_preview_num = Yii::$app->controller->module->docconfig['init_preview_num']?Yii::$app->controller->module->docconfig['init_preview_num']:3;
                    if($init_preview_num>=$preview_num){
                        $init_preview_num = $preview_num;
                    }
                    $left_page_num = $page_num;
                    $step_preview_num = Yii::$app->controller->module->docconfig['step_preview_num']?Yii::$app->controller->module->docconfig['step_preview_num']:3;
                    $previewConfig = [
                        'load_type'=>$load_type,
                        'page_num'=>$page_num,
                        'preview_num'=>$preview_num,
                        'left_preview_num'=>$left_preview_num,
                        'init_preview_num'=>$init_preview_num,
                        'left_page_num'=>$left_page_num,
                        'step_preview_num'=>$step_preview_num,
                        'start_page'=>0,
                    ];
                }
            }
            else if($doc->doc_type==3)
            {
                $view = 'detail_pan';
            }
            else if($doc->doc_type==4)
            {
                $view = 'detail_paper';
            }

            $vipfreeDown = 0;
            //金币转成人民币价格
            $old_price = number_format($doc->coin_price/Yii::$app->controller->module->coinconfig['coin_recharge_rate'],2);
            $old_pay_price = floatval($doc->coin_price/Yii::$app->controller->module->coinconfig['coin_recharge_rate']);
            $old_coin_price = $doc->coin_price;
            if(!empty($this->userInfo['vip_settings']))
            {
                $discount = ($this->userInfo['vip_settings']['buy_doc_discount']/100);
                $discountTxt = ($this->userInfo['vip_settings']['buy_doc_discount']/10);
                $pay_price = number_format($old_pay_price*$discount,2);
                $discountTip = '原价<i>'.$old_price.'</i>元，'.$this->userInfo['vip_name'].'享受<i>'.$discountTxt.'</i>折优惠';
                //VIP免费文档且当前用户是VIP
                if($doc->vip_free==1)
                {
                    $vipfreeDown = 1;
                    $pay_coin_price = 0;
                    $discountAd = '尊敬的'.$this->userInfo['vip_name'].'，您可以免费下载此'.DocReal::typeShowOptions($doc->doc_type);
                }
                else
                {
                    if($discount==0||$pay_price==0)$vipfreeDown = 1;
                    $pay_coin_price = number_format($old_coin_price*$discount,2);
                    $discountAd = '尊敬的'.$this->userInfo['vip_name'].'，您可以享受'.$discountTxt.'折优惠下载此'.DocReal::typeShowOptions($doc->doc_type).'（仅需'.$pay_coin_price.Yii::$app->controller->module->coinconfig['coin_name'].'）';
                }
            }
            else
            {
                $recVipType = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and is_recommend=1")->orderBy(['list_order'=>SORT_ASC])->one();
                $recVipSettings = string2array($recVipType->settings);
                $discount = ($recVipSettings['buy_doc_discount']/100);
                $discountTxt = ($recVipSettings['buy_doc_discount']/10);
                $pay_price = number_format($old_pay_price,2);
                $if_pay_price = number_format($old_pay_price*$discount,2);
                $pay_coin_price = number_format($old_coin_price,2);
                $if_coin_price = number_format($old_coin_price*$discount,2);
                //VIP免费文档
                if($doc->vip_free==1)
                {
                    $discountTip = '开通会员享免费下载';
                    $discountAd = '开通会员享免费下载';
                }
                else
                {
                    $discountTip = '开通会员享'.$discountTxt.'折优惠下载（仅需'.$if_pay_price.'元）';
                    $discountAd = '开通会员享'.$discountTxt.'折优惠下载（仅需'.$if_coin_price.Yii::$app->controller->module->coinconfig['coin_name'].'）';
                }
            }
            //对于免费折扣表述做处理
            if($discount==1)
            {
                $discountTip = '';
                $discountAd = '';
            }
            else
            {
                $discountTip = str_replace('0折优惠','免费',$discountTip);
                $discountAd = str_replace('0折优惠','免费',$discountAd);
                $discountTip = str_replace('（仅需0.00元）','',$discountTip);
                $discountAd = str_replace('（仅需0.00'.Yii::$app->controller->module->coinconfig['coin_name'].'）','',$discountAd);
                $discountTip = str_replace('（仅需0元）','',$discountTip);
                $discountAd = str_replace('（仅需0'.Yii::$app->controller->module->coinconfig['coin_name'].'）','',$discountAd);
            }

            $docConfig = [
                'id' =>$doc->id,
                'doc_type'=>$doc->doc_type,
                'realfree'=>$doc->realfree,
                'vip_free'=>$doc->vip_free,
                'is_vip'=>$doc->is_vip,
                'freebyaccount'=>Yii::$app->controller->module->docconfig['freebyaccount'],
                'freebyscan'=>Yii::$app->controller->module->docconfig['freebyscan'],
                'title'=>addslashes($doc->title),
                'vipTit'=>DocReal::getVipTit($doc->is_vip,$doc->vip_free,$doc->is_free,$doc->coin_price),
                'ext'=>$doc->ext?$doc->ext:DocReal::typeOptions($doc->doc_type),
                'filesize'=>sizecount($doc->filesize),
                'real_filesize'=>intval($doc->filesize),
                'pagenum'=>DocReal::getShowPageNum($doc->page_num,$doc->ext,string2array($doc->data->packfiles)),
                'real_pagenum'=>$doc->page_num,
                'coin_price'=>$doc->coin_price,
                'old_price'=>$old_price,
                'pay_price'=>$pay_price,
                'discount_price'=>(parseNumber($old_price)-parseNumber($pay_price)),
                'old_coin_price'=>$old_coin_price,
                'pay_coin_price'=>$pay_coin_price,
                'coin_name'=>Yii::$app->controller->module->coinconfig['coin_name'],
                'coin'=>$this->userInfo['coin'],
                'discountTip'=>$discountTip,
                'discountAd'=>$discountAd,
                'vipfreeDown'=>$vipfreeDown,
                'hasRights'=>$hasRights,
                'iamvip'=>!empty($this->userInfo['vip_settings'])?1:0
            ];
            //如果文档没有摘要
            if(empty($doc->description))
            {
                if(Yii::$app->controller->module->docconfig['default_description'])
                {
                    $description = Yii::$app->controller->module->docconfig['default_description'];
                    $description = str_replace('{title}',$doc->title,$description);
                    if($doc->page_num>0){
                        $description = str_replace('{page_num}','（共'.$doc->page_num.'页）',$description);
                    }
                    $description = str_replace('{ext}',$doc->ext,$description);
                    $description = str_replace('{filesize}',sizecount($doc->filesize),$description);
                    $description = str_replace('{link}',SiteUrl::docDetail($doc->id),$description);
                    $description = str_replace('{split}','<br>',$description);
                }

            }
            if($vipfreeDown&&!$hasRights)
            {
                $previewConfig['preview_num'] =  count($h5code)>0?count($h5code)-1:count($imgcode);
                $previewConfig['left_preview_num'] = $previewConfig['preview_num'];
            }
            return $this->render($view,['doc'=>$doc,'docData'=>$docData,'h5code'=>$h5code,'imgcode'=>$imgcode,'hasRights'=>$hasRights,'previewConfig'=>$previewConfig,'fullPreviewConfig'=>$previewConfig,'tagLinks'=>$tagLinks,'adList'=>$adList,'docConfig'=>$docConfig,'metaInfo'=>$metaInfo,'description'=>$description]);
        }


    }

    //合辑详情
    public function actionColdetail()
    {

        $id = Yii::$app->request->get('id');
        if(!empty($id))
        {
            $doc = DocReal::findOne($id);
            check_record_exists($doc);
            check_record_delete($doc);
            check_record_badwords($doc);
            $docData = DocRealData::findOne($id);
            check_record_exists($docData);
            //面包屑
            $this->breadcrumbs[] =  ['label' => Yii::$app->controller->module->docconfig['colname'],'url' =>SiteUrl::colList()];
            $catBreads = Category::getParentCatRs($doc->cat_id);
            if(is_array($catBreads))foreach($catBreads as $k=>$catBread)
            {
                $this->breadcrumbs[] =  ['label' => $catBread['cat_name'],'url' =>MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catBread['cat_id']),'filterAll'=>true))->createSearchCondition()];
            }
            $this->breadcrumbs[] =  ['label' => $doc->title,'url' =>'javascript:;'];
            //SEO信息设置
            $seosettingsPre = 'pccontent_';
            $category = Category::findOne($doc->cat_id);
            $categorySeoSettings = Category::getCatSeoSettings($doc->cat_id,$seosettingsPre);
            $_replaceconfig = array(
                'targets'=>['{brand}','{cat_name}','{title}','{keywords}','{tags}','{description}'],
                'values'=>[Yii::$app->controller->module->baseconfig['brand'],$category->cat_name,$doc->title,$doc->keywords,$doc->tags,$doc->description],
                'pre'=>$seosettingsPre
            );
            $metaInfo = seoSettings($categorySeoSettings,$_replaceconfig);
            //查询合辑关联的文档
            $multiSearch = MultiSearchUrl::getSelfInstance(array('fieldConfig'=> $this->docFilterConfig['fieldConfig'],'sortConfig'=>$this->docFilterConfig['sortConfig']));
            $searchConditions = $multiSearch->getSearchConditions();
            $conditionsTypes = $multiSearch->getConditionsTypes();
            $kw = $multiSearch->getKeyword($searchConditions);
            //序列化多维度筛选
            $sqlInfo  = $multiSearch->sqllizeConditions();
            $st = $multiSearch->getConditionValueByType($searchConditions,'st');

            $docIds = Yii::$app->db->createCommand("SELECT doc_id FROM {{%doc_col}} where col_id=$id")->queryColumn();
            if(empty($docIds))
            {
                $this->showMessage(array('class'=>'error','message'=>Yii::$app->controller->module->docconfig['colname'].'下没有内容','time'=>2000),1);
            }
            else
            {
                //初始化查询语句
                $query = DocReal::find()->asArray();
                $sql = " 1=1 ";
                if(!empty($docIds)) $sql .= " and id in (".join(',',$docIds).") ";
                if(!empty($kw)) $sql .= " and title like '%".$kw."%'";
                if($sqlInfo['where']) $sql.= $sqlInfo['where'];
                $query->where($sql);
                //没有排序条件，默认按最新上传时间
                if(empty($sqlInfo['order']))$sqlInfo['order']="order by create_time desc";
                $query->orderBy(str_replace('order by ','',$sqlInfo['order']));
                //分页
                $countQuery = clone $query;
                $pageSize = 60;//每页显示数量
                $pages = new Pagination([
                    'totalCount' => $countQuery->count(),
                    'pageSize'   => $pageSize,
                    'defaultPageSize' => $pageSize //添加默认
                ]);
                $resultList =  $query->offset($pages->offset)->limit($pages->limit)->all();
            }
            //判断当前用户是否已购买或者是文档主人
            $hasRights = DocReal::checkUserRights($doc);
            $vipfreeDown = 0;
            //金币转成人民币价格
            $old_price = number_format($doc->coin_price/Yii::$app->controller->module->coinconfig['coin_recharge_rate'],2);
            $old_pay_price = floatval($doc->coin_price/Yii::$app->controller->module->coinconfig['coin_recharge_rate']);
            $old_coin_price = $doc->coin_price;
            if(!empty($this->userInfo['vip_settings']))
            {
                $discount = ($this->userInfo['vip_settings']['buy_doc_discount']/100);
                $discountTxt = ($this->userInfo['vip_settings']['buy_doc_discount']/10);
                $pay_price = number_format($old_pay_price*$discount,2);
                $discountTip = '原价<i>'.$old_price.'</i>元，'.$this->userInfo['vip_name'].'享受<i>'.$discountTxt.'</i>折优惠';
                //VIP免费文档且当前用户是VIP
                if($doc->vip_free==1)
                {
                    $vipfreeDown = 1;
                    $pay_coin_price = 0;
                    $discountAd = '尊敬的'.$this->userInfo['vip_name'].'，您可以免费下载此'.DocReal::typeShowOptions($doc->doc_type);
                }
                else
                {
                    if($discount==0||$pay_price==0)$vipfreeDown = 1;
                    $pay_coin_price = number_format($old_coin_price*$discount,2);
                    $discountAd = '尊敬的'.$this->userInfo['vip_name'].'，您可以享受'.$discountTxt.'折优惠下载此'.DocReal::typeShowOptions($doc->doc_type).'（仅需'.$pay_coin_price.Yii::$app->controller->module->coinconfig['coin_name'].'）';
                }
            }
            else
            {
                $recVipType = UserVipType::find()->where("vip_cat='doc_vip_settings' and status=1 and is_recommend=1")->orderBy(['list_order'=>SORT_ASC])->one();
                $recVipSettings = string2array($recVipType->settings);
                $discount = ($recVipSettings['buy_doc_discount']/100);
                $discountTxt = ($recVipSettings['buy_doc_discount']/10);
                $pay_price = number_format($old_pay_price,2);
                $if_pay_price = number_format($old_pay_price*$discount,2);
                $pay_coin_price = number_format($old_coin_price,2);
                $if_coin_price = number_format($old_coin_price*$discount,2);
                //VIP免费文档
                if($doc->vip_free==1)
                {
                    $discountTip = '开通会员免费下载';
                    $discountAd = '开通会员免费下载';
                }
                else
                {
                    $discountTip = '开通会员享'.$discountTxt.'折优惠下载（仅需'.$if_pay_price.'元）';
                    $discountAd = '开通会员享'.$discountTxt.'折优惠下载（仅需'.$if_coin_price.Yii::$app->controller->module->coinconfig['coin_name'].'）';
                }
            }
            //对于免费折扣表述做处理
            if($discount==1)
            {
                $discountTip = '';
                $discountAd = '';
            }
            else
            {
                $discountTip = str_replace('0折优惠','免费',$discountTip);
                $discountAd = str_replace('0折优惠','免费',$discountAd);
                $discountTip = str_replace('（仅需0.00元）','',$discountTip);
                $discountAd = str_replace('（仅需0.00'.Yii::$app->controller->module->coinconfig['coin_name'].'）','',$discountAd);
                $discountTip = str_replace('（仅需0元）','',$discountTip);
                $discountAd = str_replace('（仅需0'.Yii::$app->controller->module->coinconfig['coin_name'].'）','',$discountAd);
            }

            $docConfig = [
                'id' =>$doc->id,
                'doc_type'=>$doc->doc_type,
                'realfree'=>$doc->realfree,
                'vip_free'=>$doc->vip_free,
                'is_vip'=>$doc->is_vip,
                'freebyaccount'=>Yii::$app->controller->module->docconfig['freebyaccount'],
                'freebyscan'=>Yii::$app->controller->module->docconfig['freebyscan'],
                'title'=>addslashes($doc->title),
                'vipTit'=>DocReal::getVipTit($doc->is_vip,$doc->vip_free,$doc->is_free,$doc->coin_price),
                'ext'=>$doc->ext?$doc->ext:DocReal::typeOptions($doc->doc_type),
                'real_filesize'=>intval($doc->filesize),
                'filesize'=>sizecount($doc->filesize),
                'pagenum'=>DocReal::getShowPageNum($doc->page_num,$doc->ext,string2array($doc->data->packfiles)),
                'real_pagenum'=>$doc->page_num,
                'coin_price'=>$doc->coin_price,
                'old_price'=>$old_price,
                'pay_price'=>$pay_price,
                'discount_price'=>(parseNumber($old_price)-parseNumber($pay_price)),
                'old_coin_price'=>$old_coin_price,
                'pay_coin_price'=>$pay_coin_price,
                'coin_name'=>Yii::$app->controller->module->coinconfig['coin_name'],
                'coin'=>$this->userInfo['coin'],
                'discountTip'=>$discountTip,
                'discountAd'=>$discountAd,
                'vipfreeDown'=>$vipfreeDown,
                'hasRights'=>$hasRights,
                'iamvip'=>!empty($this->userInfo['vip_settings'])?1:0
            ];
            return $this->render('coldetail',['doc'=>$doc,'docData'=>$docData,'metaInfo'=>$metaInfo,'resultList'=>$resultList,'count'=>$countQuery->count(),'pages'=>$pages,'pageCount'=>ceil($countQuery->count()/$pageSize),'docConfig'=>$docConfig,'conditionsTypes'=>$conditionsTypes,'searchConditions'=>$searchConditions,'kw'=>$kw,'st'=>$st]);
        }

    }

    //压缩包预览
    public function actionPreviewpackfile()
    {

        $watermark = $this->locateWatermark();
        $md5 = Yii::$app->request->get('md5');
        if($md5)
        {
            $model = DocPackfile::find()->where("path_md5='".$md5."'")->one();
            if($model->h5code)
            {
                $h5code = json_decode($model->h5code,true);
                $file = getFileUrl($h5code[0]);
            }
            if(Yii::$app->request->isAjax) {
                $result = array('error'=>0,'data'=>['file'=>$file,'name'=>$model->name,'ext'=>fileext($file),'watermark'=>$watermark]);
                echo_json($result);
            }
            else
            {
                //树状结构
                $doc = DocRealData::findOne($model->doc_real_id);
                $tree = $this->beautifulTree(string2array($doc->packfiles),2);
                return $this->renderPartial('previewpackfile',array('file'=>$file,'name'=>$model->name,'ext'=>fileext($file),'tree'=>$tree,'watermark'=>$watermark));
            }
        }
    }


    //返回推荐文档
    private function _getRecommendDocs($catId=null)
    {
        if($catId)
        {
            $recDocList = DocReal::find()->where("is_recommend=1 and status=1 and is_delete=0 and doc_type!=2 and cat_ids like '%,".$catId.",%'")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
            if(count($recDocList)<10)
            {
                $addRecDocList =  DocReal::find()->where("status=1 and is_delete=0 and doc_type!=2 and cat_ids like '%,".$catId.",%'")->orderBy(['create_time'=>SORT_DESC])->limit(10-count($recDocList))->all();
                $recDocList = array_merge($recDocList,$addRecDocList);
            }

        }
        else
        {
            $recDocList = DocReal::find()->where("is_recommend=1 and status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->limit(10)->all();
            if(count($recDocList)<10)
            {
                $addRecDocList =  DocReal::find()->where("status=1 and is_delete=0 and doc_type!=2")->orderBy(['create_time'=>SORT_DESC])->limit(10-count($recDocList))->all();
                $recDocList = array_merge($recDocList,$addRecDocList);
            }

        }

        return $recDocList;

    }

    //返回热门标签
    private function _getHotTags()
    {
        $tagList = Tag::find()->where("recommend=1 and disabled=0")->orderBy(['quote_num'=>SORT_DESC])->limit(10)->all();
        return $tagList;

    }

}
