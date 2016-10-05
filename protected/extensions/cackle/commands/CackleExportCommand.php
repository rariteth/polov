<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package
 */
Yii::import('frontend.components.ar.*');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.*');

Yii::import('ext.cackle.models.*');
Yii::import('ext.cackle.components.*');
Yii::import('ext.cackle.components.api.*');
Yii::import('ext.cackle.components.data.export.*');


class CackleExportCommand extends LoggingCommand
{
  /**
   * @var CackleApi3 $api
   */
  private $api;

  public function actionIndex($t)
  {
    $this->api = new CackleApi3();

    switch($t)
    {
      case 'reviews':
        $this->reviewsExport();
        break;

      case 'comments':
        $this->commentsExport();
        break;

      default:
        echo 'Доступные параметры: reviews, comments'.PHP_EOL;
    }
  }

  protected function reviewsExport()
  {
    $this->logger->log('Экспорт отзывов');

    $criteria = new CDbCriteria();

    $reviews = CackleReview::model()->findAll($criteria);
    foreach($reviews as $review)
    {
      $export = new ReviewExport();
      $export->addReview($review);
      $json = $this->api->exportReviews($export->getJson());
      $result = CJSON::decode($json);
      $this->logger->log(Arr::arrayToString($result));
      sleep(5);
    }

    $this->logger->log('Экспорт завершен');
  }

  protected function commentsExport()
  {
    $this->logger->log('Экспорт коментариев');

    $criteria = new CDbCriteria();
    $criteria->limit = 5;

    $reviews = CackleComment::model()->findAll($criteria);
    foreach($reviews as $review)
    {
      $export = new CommentExport();
      $export->addComment($review);
      $json = $this->api->exportComments($export->getJson());
      $result = CJSON::decode($json);
      $this->logger->log(Arr::arrayToString($result));
      sleep(5);
    }

    $this->logger->log('Экспорт завершен');

    echo 'Пока не реализовано'.PHP_EOL;
  }
}