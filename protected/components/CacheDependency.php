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

  protected $dependencyChain;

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
    $id = 'filter';
    $this->dependencyChain->getDependencies()->add(new CDbCacheDependency('SELECT last_modify from '.self::TABLE.' WHERE id = '.Yii::app()->db->quoteValueWithType($id, PDO::PARAM_STR)));

    return $this->dependencyChain;
  }

  public function getDependency()
  {
    return $this->dependencyChain;
  }
}