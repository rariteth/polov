<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoFacet');

class FilterFacet
{
  /**
   * @var DaoFacet
   */
  private $daoFacet;

  /**
   * @var FilterFacet
   */
  private static $instance = null;

  private $aliasesVariants;

  /**
   * @return FilterFacet
   */
  public static function getInstance()
  {
    if( empty(self::$instance) )
      self::$instance = new FilterFacet();

    return self::$instance;
  }

  public function __construct()
  {
    $this->daoFacet = new DaoFacet();
  }

  public function getAliasByVariant($parameter, $variant)
  {
    return !empty($this->getAliasesVariants()[$parameter][$variant]) ? $this->getAliasesVariants()[$parameter][$variant]['alias'] : $variant;
  }

  public function getVariantByAlias($parameter, $alias)
  {
    if( !$parameterData = Arr::get($this->getAliasesVariants(), $parameter) )
      return $alias;

    foreach($parameterData as $variant => $item)
    {
      if( $item['alias'] === $alias )
        return $variant;
    }

    return $alias;
  }

  public function getPositionListByParameter($parameter)
  {
    $parameterData = Arr::get($this->getAliasesVariants(), $parameter, []);

    $positionList = [];
    foreach($parameterData as $variant => $item)
    {
      $positionList[$variant] = $item['position'];
    }

    return $positionList;
  }

  protected function getAliasesVariants()
  {
    if( is_null($this->aliasesVariants) )
    {
      $this->aliasesVariants = [];
      foreach($this->daoFacet->getVariantsByAttributes([]) as $item)
      {
        $this->aliasesVariants[$item['parameter']][$item['variant']] = [
          'position' => $item['position'],
          'alias' => $item['alias'],
        ];
      }
    }

    return $this->aliasesVariants;
  }
}