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

class CheckEurowineProduct extends CConsoleCommand
{
  public function actionIndex()
  {
    $this->startChecking();
  }

  protected function startChecking()
  {
    $daoProduct = new DaoProduct();
    $eurowineApi = new EurowineApi();
    $remainders = $eurowineApi->getRemainders();

    $assortmentIdList = [];
    foreach($remainders as $item)
    {
      if( $item['s_storage'] !== 1 )
        continue;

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

    //$newAssortmentData = [['test', 'field2', 'русский язык']];

    $csv = $this->createCsv($newAssortmentData);
    $this->sendEmail($csv);
  }

  protected function sendEmail($newAssortmentData)
  {

    Yii::app()->params[YiiMailer::CONFIG_PARAMS] = [];

    $yiiMail = new YiiMailer();
    $yiiMail->setFrom('info@kupimvamvino.ru', 'KupimVamVinoBot');
    $yiiMail->setTo('tatarinov@shogo.ru');
    $yiiMail->setSubject('Новые товары от '.date('Y.m.d'));
    $yiiMail->setBody('Новые товары');
    $yiiMail->addStringAttachment($newAssortmentData, 'new_assortment_'.date('Y_m_d').'.csv');
    $yiiMail->send();
  }

  protected function createCsv($data, $delimiter = ';')
  {
    $csvData = [];

    foreach($data as $item)
    {
      $csvData[] = implode($delimiter, $item);
    }

    return implode("\n", $csvData);
  }
}