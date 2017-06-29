<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CacheDependency
{
  const TABLE = '{{cache_dependency}}';

  const KEY_FILTER = 'filter';

  protected $dependencyChain;

  protected $dependencyChainFilter;

  private static $instance;

  /**
   * @return CacheDependency
   */
  public static function getInstance()
  {
    if( is_null(self::$instance) )
    {
      self::$instance = new self;
    }

    return self::$instance;
  }

  public function __construct()
  {
    $this->dependencyChain = new CChainedCacheDependency();

    if( $force = Yii::app()->request->getQuery('force', false) )
      $this->dependencyChain->getDependencies()->add(new CExpressionDependency('time()'));
  }

  public function getFilterDependency()
  {
    if( is_null($this->dependencyChainFilter) )
    {
      $dependencies = $this->dependencyChain->getDependencies();
      $dependencies[] = new CDbCacheDependency('SELECT last_modify from '.self::TABLE.' WHERE id = '.Yii::app()->db->quoteValueWithType(self::KEY_FILTER, PDO::PARAM_STR));
      $this->dependencyChainFilter = new CChainedCacheDependency($dependencies);
    }

    return $this->dependencyChainFilter;
  }

  public function getDependency()
  {
    return $this->dependencyChain;
  }

  public function refreshFilterDependency()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('id', self::KEY_FILTER);
    $command = Yii::app()->db->commandBuilder->createSqlCommand("UPDATE `".self::TABLE."` SET `last_modify` = '".date('Y-m-d H:i:s')."' WHERE `id` = ".Yii::app()->db->quoteValueWithType(self::KEY_FILTER, PDO::PARAM_STR));
    $command->execute();
  }
}