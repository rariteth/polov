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

  /**
   * @var array
   */
  private $aliasesParameters;

  /**
   * @var array
   */
  private $aliasesVariants;

  public function __construct()
  {
    $this->init();
  }

  protected function createUrlElement($parameter, $value)
  {
    return $this->getAliasByParameter($parameter).$this->paramDelimiter.$this->getAliasByVariant($parameter, $value);
  }

  protected function splitParam($param)
  {
    list($parameterAlias, $variantAlias) = parent::splitParam($param);
    $parameter = $this->getParameterByAlias($parameterAlias);
    $variant = $this->getVariantByAlias($parameter, $variantAlias);

    return [$parameter, $variant];
  }

  protected function init()
  {
    $this->daoFacet = new DaoFacet();
    $this->aliasesParameters = CHtml::listData($this->daoFacet->getParametersByAttributes([]), 'parameter', 'alias');
    $this->aliasesVariants = CHtml::listData($this->daoFacet->getVariantsByAttributes([]), 'variant', 'alias', 'parameter');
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
    return !empty($this->aliasesVariants[$parameter][$variant]) ? $this->aliasesVariants[$parameter][$variant] : $variant;
  }

  private function getVariantByAlias($parameter, $alias)
  {
    if( !$parameterData = Arr::get($this->aliasesVariants, $parameter) )
      return $alias;

    $variant = array_search($alias, $parameterData);

    if( $variant === false )
      return $alias;

    return $variant;
  }
}