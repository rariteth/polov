<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoFacet');

class UrlFilterCoderWithAlias extends UrlFilterCoder
{
  /**
   * @var DaoFacet
   */
  private $daoFacet;

  private $aliases;

  public function __construct()
  {
    $this->init();
  }

  protected function createUrlElement($key, $value)
  {
    return $this->getAliasByParameter($key).$this->paramDelimiter.$value;
  }

  protected function splitParam($param)
  {
    list($alias, $value) = parent::splitParam($param);

    return [$this->getGetParameterByAlias($alias), $value];
  }

  protected function init()
  {
    $this->daoFacet = new DaoFacet();
    $this->aliases = CHtml::listData($this->daoFacet->getParametersByAttributes([]), 'parameter', 'alias');
  }

  private function getAliasByParameter($parameterId)
  {
    return !empty($this->aliases[$parameterId]) ? $this->aliases[$parameterId] : $parameterId;
  }

  private function getGetParameterByAlias($alias)
  {
    $parameter = array_search($alias, $this->aliases);

    if( $parameter === false )
      return $alias;

    return $parameter;
  }
}