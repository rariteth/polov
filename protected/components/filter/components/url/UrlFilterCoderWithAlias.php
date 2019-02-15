<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\url;

use argilla\filter\components\facet\FilterFacet;
use Yii, DaoFacet, CHtml;

Yii::import('frontend.share.components.dao.DaoFacet');


class UrlFilterCoderWithAlias extends UrlFilterCoder
{
  /**
   * @var DaoFacet
   */
  private $daoFacet;

  /**
   * @var array
   */
  private $aliasesParameters;

  public function __construct()
  {
    $this->init();
  }

  protected function createUrlElement($parameter, array $value)
  {
    $alias = [];
    foreach($value as $item)
    {
      $alias[] = urlencode($this->getAliasByVariant($parameter, $item));
    }

    return $this->getAliasByParameter($parameter).$this->paramDelimiter.implode($this->valueDelimiter, $alias);
  }

  protected function splitParam($param)
  {
    list($parameterAlias, $variantAliasList) = parent::splitParam($param);
    $parameter = $this->getParameterByAlias($parameterAlias);
    $variantList = $this->getVariantByAlias($parameter, $variantAliasList);

    return [$parameter, $variantList];
  }

  protected function init()
  {
    $this->daoFacet = new DaoFacet();
    $this->aliasesParameters = CHtml::listData($this->daoFacet->getParametersByAttributes([]), 'parameter', 'alias');
  }

  private function getAliasByParameter($parameter)
  {
    return !empty($this->aliasesParameters[$parameter]) ? $this->aliasesParameters[$parameter] : $parameter;
  }

  private function getParameterByAlias($alias)
  {
    $parameter = array_search($alias, $this->aliasesParameters);

    if( $parameter === false )
      return $alias;

    return $parameter;
  }

  private function getAliasByVariant($parameter, $variant)
  {
    if( $alias = FilterFacet::getInstance()->getAliasByVariant($parameter, $variant) )
      return $alias;

    return $variant;
  }

  private function getVariantByAlias($parameter, array $aliasList)
  {
    $variantList = [];

    foreach($aliasList as $alias)
    {
      $alias = urldecode($alias);
      $variant = FilterFacet::getInstance()->getVariantByAlias($parameter, $alias);
      $variantList[$variant] = $variant;
    }

    return $variantList;
  }
}