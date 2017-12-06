<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoProduct');
Yii::import('frontend.extensions.eurowine.EurowineApi');
Yii::import('frontend.extensions.YiiMailer.YiiMailer');
Yii::import('frontend.models.Settings');
Yii::import('frontend.share.SNotification');
Yii::import('frontend.share.helpers.Utils');

class CheckEurowineProduct extends CConsoleCommand
{
  protected $defaultQuery = "SELECT w.id_assortment, w.id_dealer AS s_storage, w.count_assortment AS res_count FROM dbo.get_assortmentDiallers_quantity (0,0) AS w WHERE id_assortment NOT IN
      (SELECT id_assortment FROM dbo.get_assortmentDiallers_quantity (0,0) WHERE id_dealer > 1) AND id_assortment NOT IN (11879,11895,11899,11902,11903) AND id_assortment NOT BETWEEN 11915 and 11925";

  public function actionIndex()
  {
    $this->startChecking();
  }

  protected function startChecking()
  {
    Utils::longLife(10);
    try
    {
      list($csv, $newAssortmentData) = $this->getData();
      if( count($newAssortmentData) > 0  )
      {
        $message = 'Новые товары';
      }
      else
      {
        $message = 'На текущий момоет новых товаров нет';
      }
      $this->sendEmail($csv, $message);
    }
    catch(CException $e)
    {
      $message = $e->getMessage();

      $this->sendEmail('', $message);
    }
  }

  protected function getData()
  {
    $daoProduct = new DaoProduct();
    $eurowineApi = new EurowineApi();
    $settings = Settings::model()->findByAttributes(['param' => 'botQuery']);
    $remainders = $eurowineApi->executeSqlQuery(!empty($settings->value) ? $settings->value : $this->defaultQuery);
    //$remainders = $eurowineApi->getRemainders();

    $assortmentIdList = [];
    foreach($remainders as $item)
    {
      if( $item['s_storage'] == 1 )
        $assortmentIdList[$item['id_assortment']] = $item['id_assortment'];
    }

    $products = $daoProduct->getProductsByAttributes(['sync_id' => $assortmentIdList], false, 'sync_id');

    $newAssortment = [];
    foreach($assortmentIdList as $assortmentId)
    {
      if( !isset($products[$assortmentId]) )
        $newAssortment[] = $assortmentId;
    }

    $newAssortmentData = $eurowineApi->getAssortment($newAssortment);
    $csv = $this->createCsv($newAssortmentData);

    return [$csv, $newAssortmentData];
  }

  protected function sendEmail($csv, $message)
  {
    Yii::app()->params[YiiMailer::CONFIG_PARAMS] = [];

    $mailList = ['tatarinov@shogo.ru', 'lomakin@shogo.ru'];

    $notification = SNotification::model()->findByAttributes(['index' => 'botMessage']);
    if( !empty($notification->email) )
    {
      $mailList = explode(',', $notification->email);
    }

    $yiiMail = new YiiMailer();

    $yiiMail->setFrom('info@kupimvamvino.ru', 'KupimVamVinoBot');
    $yiiMail->setTo($mailList);
    $yiiMail->setSubject('Новые товары от '.date('Y.m.d'));

    $yiiMail->setBody($message);

    if( !empty($csv) )
    {
      $yiiMail->addStringAttachment($csv, 'new_assortment_'.date('Y_m_d').'.csv');
    }

    $yiiMail->send();
  }

  protected function createCsv($data, $delimiter = ';')
  {
    $csvData = [];

    foreach($data as $item)
    {
      $csvData[] = implode($delimiter, $item);
    }

    return implode("\n\r", $csvData);
  }
}