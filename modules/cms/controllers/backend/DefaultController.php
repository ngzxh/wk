<?php
namespace app\modules\cms\controllers\backend;
use app\common\controllers\BController;
use app\modules\admin\models\Config;
use Yii;

class DefaultController extends BController
{
    public $layout = 'main';
    public function actionConfig()
    {
        $configModel = Config::find()->where("name='cms'")->limit(1)->one();
        check_record_exists($configModel);
        $config = string2array($configModel->value);
        if(Yii::$app->request->post()){
            $post = Yii::$app->request->post();
            $configModel->value = array2string($post['cms']);
            if($configModel->save())
            {
                $config = $post['cms'];
                Yii::$app->session->setFlash('success','操作成功');
            }
        }
        return $this->render('config',array('config'=>$config));
    }


}

