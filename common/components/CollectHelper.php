<?php
namespace app\common\components;
use Yii;
class CollectHelper
{
    static function getInstCls(){
        static $m_instCls = null;
        if (!isset($m_instCls)){$m_instCls = new CollectHelper();}
        return $m_instCls;
    }
    //序列化列表页网址
    public static function getListUrls($node,$task=null)
    {
        set_time_limit(0);
        if($node->url_type==1)//序列化网页
        {
            if(!empty($task)&&$task->max_page>0)//任务改成增量后
            {
                $num = $task->max_page;
                for ($i = 1; $i <= $num; $i = $i +1) {
                    $urls[$i] = str_replace('(*)', $i, $node->url);
                }
            }
            else
            {
                $num = empty($num) ? $node->end_page_num : $num;
                for ($i = $node->start_page_num; $i <= $num; $i = $i + $node->per_num) {
                    $urls[$i] = str_replace('(*)', $i, $node->url);
                }
            }

        }
        if($node->url_type==2)//多网页
        {
            $urls = explode("\r\n", $node->url);
        }
        if($node->url_type==3)//单网页
        {
            $urls[] = $node->url;
        }

        return $urls;
    }


    /**获取内容页网址
     * @param $site 源站
     * @param $node 节点
     * @param $listUrl  列表页地址
     */
    public static function getContentUrls($site,$node,$listUrl,$cookie=null)
    {
        if(!empty($cookie))
        {
            $header = array(
                'Cookie'=>$cookie
            );
        }
        else
        {
            if(!empty($node->cookie))
            {
                $header = array(
                    'Cookie'=>$node->cookie
                );
            }
            else
            {
                $header = null;
            }
        }

        $listUrl = urldecode($listUrl);

        $html = https_request($listUrl,null,null,$header);


        //转码成utf-8
        if ($site->charset != 'utf-8') {
            $html = array_iconv($html,$site->charset,'utf-8');
        }



        if(!empty($node->ajax_pro_function))
        {
            $html = str_replace("'","&#39;",$html);
            $ajaxFuncRecord = CollectFunctions::find()->where('function_name = :function_name', [':function_name' => $node->ajax_pro_function])->limit(1)->one();
            $function_code = $ajaxFuncRecord->function_code;
            $function_name = $ajaxFuncRecord->function_name;
            if(!function_exists($function_name))
            {
                $ajaxFunc = "$function_code;";
                eval($ajaxFunc);
            }

            $ajaxResult = "return $function_name('$html');";
            $links = eval($ajaxResult);
            return $links;
        }

        $html = self::cut_html($html,$node->url_start,$node->url_end);
        $html = self::filterHtml($html);
        $md5List = array();
        $links = array();
        preg_match_all('/(.*?)<\/a>/i', $html, $out);

        if(is_array($out[0]))foreach($out[0] as $key=>$fullLink)
        {
            $pat = '/<a(.*?)href=[\'"](.*?)[\'"](.*?)>(.*?)<\/a>/i';
            $trueLink = true;
            if (preg_match($pat, $fullLink, $match_out)) {

                $url_contains = explode("|",$node->url_contain);
                if(is_array($url_contains))foreach($url_contains as $url_contain)
                {
                    if($url_contain&&stripos($match_out[2],$url_contain)===false){
                        $trueLink = false;
                    }
                }

                $url_excepts = explode("|",$node->url_except);
                if(is_array($url_excepts))foreach($url_excepts as $url_except)
                {
                    if($url_except&&stripos($match_out[2],$url_except)!==false){
                        $trueLink = false;
                    }
                }
                if($node->link_type==2&&stripos($match_out[4],'<img')===false)continue;//如果是文字链接
                if($node->link_type==1&&stripos($match_out[4],'<img')!==false)continue;//如果是图片链接
                $tmpurl = $node->url_base.ltrim(str_replace($node->url_base,'',$match_out[2]),'/');
                if(@in_array(md5($tmpurl),$md5List))continue;
                if($trueLink)
                {
                    $links[] = array('url'=>$tmpurl,'title'=>$match_out[4],'md5'=>md5($tmpurl));
                    $md5List[] = md5($tmpurl);
                }

            }
        }
        return $links;
    }

    /**
     * @param $site
     * @param $node
     * @param $linkObj  Array ( [url] => http://www.lunwenstudy.com/gllilun/157408.html [title] => 企业人力资源薪酬管理不足与改进措施 [md5] => b520a02247beba1e01e0778071a4b23c )
     */

    public static function getContent($site,$node,$ruleList,$linkObj)
    {

        if(!empty($node->cookie))
        {
            $header = array(
                'Cookie'=>$node->cookie
            );
        }
        else
        {
            $header = null;
        }

        $url = $linkObj['url'];
        $md5  = $linkObj['md5'];
        $html = https_request($url,null,null,$header);
        //转码成utf-8
        if ($site->charset != 'utf-8') {
            $html = array_iconv($html,$site->charset,'utf-8');
        }
        $html = self::compressHtml($html);
        $html = self::filterHtml($html);
        $html = str_replace(array("\r", "\n"), '', $html);

        $data = array();
        $resolveUrl = str_replace(array('http://','https://','.html','.htm'),array('','','',''),$url);
        $resolveUrl = explode("/",$resolveUrl);
        $id = intval($resolveUrl[count($resolveUrl)-1]);
        if(is_array($ruleList))foreach($ruleList as $k=>$v)
        {

            if(strpos($v['match_rule'],'[id]')!==false&&$id>0) $v['match_rule'] = str_replace('[id]',$id,$v['match_rule']);
            $matchRule =  self::resolveRule($v['match_rule']);
            $matchContent =  self::cut_html($html, $matchRule[0], $matchRule[1]);




            if(stripos($matchContent,'<!DOCTYPE')!==false)$matchContent='';
            $functions = string2array($v['process_functions']);
            if(is_array($functions))foreach($functions as $functionObj)
            {
                $functionName = $functionObj['name'];
                $functionModel = CollectFunctions::find()->where('function_name = :function_name', [':function_name' => $functionName])->limit(1)->one();
                if(!empty($functionModel))
                {
                    $function_code = $functionModel->function_code;
                    if(!function_exists($functionName))
                    {
                        $definePageInfoFunc = "$function_code;";
                        eval($definePageInfoFunc);
                    }
                    if(function_exists($functionName))
                    {
                        //echo $matchContent;
                        $matchContent = $functionName($matchContent);
                    }
                }

            }

            $data[$v['en_name']] = $matchContent;

        }
        return $data;
        //echo $html;
    }



    /**
     * @param $html
     * @param $start
     * @param $end
     * @return bool
     */


    public static function cut_html($html, $start, $end) {
        //if(strpos($html,$start)===false) return false;
        if (empty($html)||empty($start)||empty($end)) return false;
        $html = str_replace(array("\r", "\n"), "", $html);
        $start = str_replace(array("\r", "\n"), "", $start);
        $end = str_replace(array("\r", "\n"), "", $end);
        $html = explode(trim($start), $html);
        if(is_array($html)&&isset($html[1])) $html = explode(trim($end), $html[1]);
        return $html[0];
    }
    public  static  function filterHtml($html)
    {
        //对一些烂字符的替换处理

        $html = str_replace(array("\r", "\n"), '', $html);
        $html = str_replace(array("javascript:top.location.href='", "';"), '', $html);
        $html = str_replace(array("\\\\"), '\\', $html);
        $html = str_replace(array("</a>", "</A>"), "</a>\n", $html);
        $html = str_replace("&amp;", "&" , $html);
        return $html;
    }
    //拆解内容规则
    public static function resolveRule($rule) {
        $list = explode('[内容]', $rule);
        if (is_array($list)) foreach ($list as $k=>$v) {
            $list[$k] = str_replace(array("\r", "\n"), '', trim($v));
        }
        return $list;
    }


    //压缩html
    public static function compressHtml($str){
        $str = trim($str);
        $str = str_replace("\t","",$str);
        $str = str_replace("\r\n","",$str);
        $str = str_replace("\r","",$str);
        $str = str_replace("\n","",$str);
        $str=preg_replace("/>[ ]+/si",">",$str); //过滤>(">"号后面带空格)
        $str=preg_replace("/[ ]+</si","<",$str); //过滤<("<"号前面带空格)
        return trim($str);
    }


}