<?php

namespace argilla\modules\googleXml\controllers;

use Yii, FController, Utils;
use CException, CConsoleCommandRunner;

Yii::import('frontend.share.components.SqlIterator');

class GoogleXmlController extends FController
{
  protected function beforeAction($action)
  {
    Utils::yiiLogDisabled();

    return parent::beforeAction($action);
  }

  public function actionXml()
  {
    if( Yii::app()->request->getParam('force') === 'force' )
      $this->buildXml();

    $fileName = Yii::getPathOfAlias('frontend')."/../f/xml/google.xml";
    header('Content-Type: application/xml; charset=utf-8');
    header('Content-Length: '.filesize($fileName));
    readfile($fileName);
  }

  private function buildXml()
  {
    $runner = new CConsoleCommandRunner();
    $runner->commands = [
      'xml' => [
        'class' => \argilla\catalog\yml\YmlCommand::class,
      ],
    ];
    $runner->run([
      'yiic',
      'xml',
      'google',
      '--baseUrl='.Yii::app()->request->hostInfo,
    ]);
  }
}