<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package
 */
Yii::import('ext.cackle.models.*');
Yii::import('ext.cackle.components.export.*');

Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.*');

Yii::import('ext.cackle.models.*');
Yii::import('ext.cackle.components.*');
Yii::import('ext.cackle.components.api.*');
Yii::import('ext.cackle.components.data.*');

class CackleCommand extends LoggingCommand
{
  public function actionExport($t)
  {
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

  public function actionSync($mode = 'update')
  {
    $cackleReviews = new CackleSync(new CackleReviewManager());
    $cackleComments = new CackleSync(new CackleCommentManager());

    if( $mode === 'clear' )
    {
      if( !$this->confirm("Вы дейстивительно хотите очистить данные?".PHP_EOL."Все текущие записи будут потеряны!") )
        return;

      $cackleReviews->create();
      $cackleComments->create();
    }
    else
    {
      $cackleReviews->update();
      $cackleComments->update();
    }
  }

  protected function reviewsExport()
  {
    $this->logger->log('Экспорт отзывов');

    $export = new ReviewExport($this->logger);
    $criteria = new CDbCriteria();

    $reviews = CackleReview::model()->findAll($criteria);
    $export->export($reviews);

    $this->logger->log('Экспорт завершен');
  }

  protected function commentsExport()
  {
    $this->logger->log('Экспорт коментариев');

    $criteria = new CDbCriteria();
    $comments = CackleComment::model()->findAll($criteria);

    $export = new CommentExport($this->logger);
    $export->export($comments);

    $this->logger->log('Экспорт завершен');
  }
}