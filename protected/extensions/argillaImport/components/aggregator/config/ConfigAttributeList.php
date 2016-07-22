<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ConfigAttributeList
{
  /**
   * @var ConfigAttribute[]
   */
  protected $configAttributes = array();

  protected $indexListCache;

  public function setConfigAttributes($configAttributes)
  {
    $this->configAttributes = $configAttributes;
    $this->invalidateCache();
  }

  /**
   * @param ConfigAttribute $configAttribute
   */
  public function addConfigAttribute(ConfigAttribute $configAttribute)
  {
    $this->configAttributes[$configAttribute->getAttribute()] = $configAttribute;
    $this->invalidateCache();
  }

  /**
   * @return ConfigAttribute[]
   */
  public function getConfigAttributes()
  {
    return $this->configAttributes;
  }

  /**
   * @return array
   */
  public function getIndexList()
  {
    if( is_null($this->indexListCache) )
    {
      $this->indexListCache = array();
      foreach($this->getConfigAttributes() as $configAttribute)
      {
        if( is_null($configAttribute->getIndex()) )
          continue;

        $this->indexListCache[$configAttribute->getIndex()] = $configAttribute->getIndex();
      }
    }

    return $this->indexListCache;
  }

  protected function invalidateCache()
  {
    $this->indexListCache = null;
  }
}