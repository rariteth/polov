<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CackleReviewWidget extends CackleWidget
{
  protected function getWidgetOptions()
  {
    $options = [
      'id' => $this->siteId,
      'widget' => 'Review',
      'channel' => $this->getChannel(),
      'container' => $this->getContainer(),
      'product' => [
        'name' => CHtml::value($this, 'channel.name'),
      ],
      'callback' => [
        'ready' => ['%ready%'],
      ],

    ];

    if( !empty($this->ssoAuth) )
    {
      $options['ssoAuth'] = $this->ssoAuth;
      $options['ssoProvider'] = [
        'name' => 'Вход через сайт'.Yii::app()->params->project,
        'url' => Yii::app()->createUrl('user/login', array('light' => 'true')),
        'logo' => '/i/logo.png ',
      ];
    }

    return $options;
  }

  protected function getContent()
  {
    /**
     * @var CackleReview[] $reviews
     */
    if($reviews = CackleReview::model()->getReviewsByChannel($this->getChannel()) )
    {
      $items = array();
      foreach($reviews as $review)
      {
        $items[] = strtr($this->getTemplate('review'), array(
          '{id}' => $review->id,
          '{comment}' => $review->comment,
          '{dignity}' => $review->dignity,
          '{lack}' => $review->lack,
          '{author}' => $this->getAuthor($review),
          '{dateRaw}' => $review->date,
          '{date}' => $this->getDate($review)
        ));
      }

      return strtr($this->getTemplate('reviews'), array('{items}' => implode('', $items)));
    }

    return '';
  }
}