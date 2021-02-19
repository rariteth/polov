<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers.behaviors
 */
class SeoBehavior extends CBehavior
{
  public $ogTags = [];

  /**
   * @return Counter[]
   */
  public function getCounters()
  {
    // Возможность отключения счетчиков на сервере разработки
    if( env('APP_ENV') == 'dev' && env('APP_COUNTERS_DISABLE', false) )
      return [];

    $criteria = new CDbCriteria();

    if( !($this->owner->action->id === $this->owner->id && $this->owner->id === 'index') )
      $criteria->compare('main', '<>1');

    return Counter::model()->findAll($criteria);
  }

  public function getCopyrights($key = 'copyright')
  {
    $copyrights = LinkBlock::model()->getLinks($key, Yii::app()->request->requestUri);

    return $copyrights;
  }

  public function getCopyright($key = 'copyright')
  {
    if( $copyrights = $this->getCopyrights($key) )
      return Arr::reset($copyrights);

    return '';
  }

  /**
   * Example:
   * $this->registerSocialShare($model->getHeader(), $model->getImage(), $model->notice);
   * @link https://habr.com/ru/post/278459/
   * @link http://ogp.me/
   *
   * @param string $title
   * @param string $image
   * @param string $description
   * @param int $descriptionMaxLength
   */
  public function registerSocialShare($title, $image = null, $description = null, $descriptionMaxLength = 200)
  {
    $this->setSocialNetworksShare($title, $image, $description, $descriptionMaxLength);
    $this->setTwitterShare($title, $image, $description, $descriptionMaxLength);

    if( $clientScript = Yii::app()->clientScript )
      foreach($this->ogTags as $tag => $content)
        $clientScript->registerMetaTag($content, null, null, array('property' => $tag));
  }

  protected function setSocialNetworksShare($title, $image = null, $description = null, $descriptionMaxLength = 200)
  {
    $this->ogTags = [
      'og:type' => 'website',
      'og:site_name' => env('APP_NAME'),
      'og:locale' => 'ru_RU',
      'og:title' => $title,
      'og:url' => Yii::app()->controller->getCurrentAbsoluteUrl(),
    ];

    if( $image )
      $this->ogTags['og:image'] = $image;

    if( $description )
      $this->ogTags['og:description'] = Utils::stripText(strip_tags($description), $descriptionMaxLength);
  }

  protected function setTwitterShare($title, $image = null, $description = null, $descriptionMaxLength = 200)
  {
    $this->ogTags['twitter:title'] = $title;
    $this->ogTags['twitter:url'] = Yii::app()->controller->getCurrentAbsoluteUrl();
    $this->ogTags['twitter:domain'] = Utils::getDomain(2);
    $this->ogTags['twitter:site'] = env('APP_NAME');

    if( $image )
      $this->ogTags['twitter:image:src'] = $image;

    if( $description )
      $this->ogTags['twitter:description'] = Utils::stripText(strip_tags($description), $descriptionMaxLength);

    //<meta name="twitter:creator" content="@...">
  }
}