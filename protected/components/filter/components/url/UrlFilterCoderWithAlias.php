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
  }

  private function getAliasByParameter($parameter)
  {
    return !empty($this->aliasesParameters[$parameter]) ? $this->aliasesParameters[$parameter] : $parameter;
  }

  private function getParameterByAlias($alias)
  {
    $parameter = array_search($alias, $this->aliasesParameters);

    if ($parameter === false && !empty($this->aliasesParameters[$alias]))
    {
        // Попытка доступа по id параметра, когда для него явно прописан alias
        $this->addErrorParameter($alias, "Для параметра '{$alias}' нужно использовать псевдоним '{$this->aliasesParameters[$alias]}'");
    }

    if ($parameter === false)
        return $alias;

    return $parameter;
  }

  private function getAliasByVariant($parameter, $variant)
  {
    return FilterFacet::getInstance()->getAliasByVariant($parameter, $variant);
  }

  private function getVariantByAlias($parameter, $alias)
  {
    return FilterFacet::getInstance()->getVariantByAlias($parameter, $alias);
  }

  private function addErrorParameter($parameter, $error = true)
  {
      $this->errors['parameters'][$parameter] = $error;
  }

  private function addErrorVariant($variant, $error = true)
  {
      $this->errors['variants'][$variant] = $error;
  }
}