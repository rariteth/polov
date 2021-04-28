<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример подключения:
 * <pre>
 *   ...
 *   public function behaviors()
 *   {
 *     return CMap::mergeArray(parent::behaviors(), array(
 *       'productTextBehavior' => array('class' => 'backend.modules.product.modules.text.frontend.ProductTextBehavior')
 *     ));
 *   }
 *   ...
 * </pre>
 */
Yii::import('backend.modules.product.modules.text.frontend.ProductText');

/**
 * Class ProductTextBehavior
 * @property FController $owner
 */
class ProductTextBehavior extends SBehavior
{
  const UPPER = 'content_upper';

  const MAIN = 'content';

  const HINT = 'header_hint';

  private $listTexts;

  /**
   * @param string $location
   *
   * @return string
   */
  public function getText($location = self::UPPER)
  {
    if( Yii::app()->request instanceof FilterHttpRequest )
      $url = Yii::app()->request->getCurrentFilterUrl();
    else
      $url = $this->owner->getCurrentUrl();

    $url = Utils::clearGetParams($url);

    if( !($textModel = $this->findTextModel($url)) )
      return '';

    return $textModel->{$location};
  }

  /**
   * @return string
   */
  public function getBottomText()
  {
    return $this->getText(self::MAIN);
  }

  public function getHeaderHint(): string
  {
    return $this->getText(self::HINT);
  }

  /**
   * @param CModel $model
   * @param string $attribute
   * @param string $location
   *
   * @return string
   */
  public function getModelText($model, $attribute = 'notice', $location = self::UPPER)
  {
    if( $text = $this->getText($location) )
    {
      return $text;
    }
    else if( $model instanceof CComponent && ($model->canGetProperty($attribute) || in_array($attribute, array_keys($model->attributes)) ) )
    {
      return $model->$attribute;
    }

    return '';
  }

  private function findTextModel($url)
  {
    if( is_null($this->listTexts) )
    {
      $this->listTexts = ProductText::model()->findAll();
    }

    foreach($this->listTexts as $text)
    {
      if( Utils::urlCompare($url, $text->url, $text->regular_expression) )
      {
        return $text;
      }
    }

    return null;
  }
}

