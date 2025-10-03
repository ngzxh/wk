<?php
namespace app\modules\doc\controllers\backend;
use app\common\controllers\BController;
use app\modules\admin\models\Config;
use Yii;
class PrintController extends BController
{
    public $layout = 'main';

    public function actionConfig()
    {
        $configModel = Config::find()->where("name='print'")->limit(1)->one();
        check_record_exists($configModel);
        $config = string2array($configModel->value);
        if(Yii::$app->request->post()){
            $post = Yii::$app->request->post();
            $post['print']['open'] = $post['print']['open']?$post['print']['open']:0;
            $configModel->value = array2string($post['print']);
            if($configModel->save())
            {
                $config = $post['print'];
                Yii::$app->session->setFlash('success','操作成功');
            }
        }
        return $this->render('config',array('config'=>$config));
    }

}

