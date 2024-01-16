

<?php
/**
 *
 * @property FController $owner
 */
class ReviewBehavior extends SBehavior
{
  const UPPER = 'regular_url';
  
  const countReview = 6;
  
  private $listReviews;
  
  /**
   * @param string $location
   *
   * @return string
   */
  public function getReviews($location = self::UPPER)
  {
    if( Yii::app()->request instanceof FilterHttpRequest )
      $url = Yii::app()->request->getCurrentFilterUrl();
    else
      $url = $this->owner->getCurrentUrl();
    
    $url = Utils::clearGetParams($url);
    
    return $this->findReviewsUrl($url);
  }
  
  private function findReviewsUrl($url)
  {
    $reviews = array();
    if( is_null($this->listReviews))
    {
      $criteria = new \CDbCriteria();
      $criteria->condition = "regular_url != '' AND visible = 1";
      $criteria->order = 'date_time DESC';
      //$criteria->limit = 6;
      
      $this->listReviews = \argilla\modules\review\models\Review::model()->findAll($criteria);
    }
    
    foreach($this->listReviews as $item)
    {
      if( Utils::urlCompare($url, $item->regular_url, $item->regular_expression) )
      {
        $reviews[] =  $item;
      }
    }
    
    return !empty($reviews) ? array_slice( $reviews, 0, self::countReview): $reviews;
  }
}

