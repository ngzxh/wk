<?php
/**
 * Author: Jack.Chen
 * Create time: 20-5-30 下午1:38
 * Description: 操作内容模型关联的字段操作
 */
namespace app\common\widget;

use yii\base\Widget;
use Yii;
class SlideloadWidget extends Widget
{

    public $pageCount;//总页数
    public $currentPage;//当前页
    public $count;//记录总数
    public $ajaxUrl;//数据读取接口
    public $searchConditions;//搜索序列化条件
    public $keyword;//搜索关键词
    public $modelId;//内容模型
    public $listContentId = 'content_list';//列表页内容容器Id
    public $marginHeight=100;//距离底部高度临界值
    public $loadBtnTitle='加载更多';
    public function init()
    {

    }
    public function run()
    {
        $view = defined('IN_WAP')&&IN_WAP==TRUE?'slideload/wap':'slideload/pc';
        return $this->render($view,array(
                'pageCount'=>$this->pageCount,
                'currentPage'=>$this->currentPage,
                'count'=>$this->count,
                'ajaxUrl'=>$this->ajaxUrl,
                'searchConditions'=>$this->searchConditions,
                'keyword'=>$this->keyword,
                'modelId'=>$this->modelId,
                'listContentId'=>$this->listContentId,
                'loadBtnTitle'=>$this->loadBtnTitle,
                'marginHeight'=>$this->marginHeight
            )
        );

    }


}