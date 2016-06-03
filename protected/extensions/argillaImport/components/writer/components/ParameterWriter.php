<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ParameterWriter extends AbstractLogClass
{
  /**
   * @var DaoParametersBehavior
   */
  protected $dao;

  /**
   * @var WriterCache
   */
  private $cache;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);

    $this->init();
  }

  public function addParameters($productId, $parametersData)
  {
    foreach($parametersData as $paramContainer)
    {
      try
      {
        $this->addParameterName($paramContainer);
        $this->addParameterVariant($paramContainer);
        $this->addProductParameter($productId, $paramContainer);
      }
      catch (CDbException $e)
      {
        $message = "Ошибка при записи параметрав продукта id = ".$productId.PHP_EOL;
        if( strpos($e->getMessage(), 'Duplicate entry') )
        {
          if( strpos($e->getMessage(), trim(DaoParametersBehavior::VARIANT_TABLE, '{}')) )
            $message .= "Дублирование ключа варианта".PHP_EOL;
          else if( strpos($e->getMessage(), trim(DaoParametersBehavior::PARAMETER_TABLE, '{}')) )
            $message .= "Дублирование ключа праметра продукта".PHP_EOL;
          else
            $message .= $e->getMessage().PHP_EOL;
        }
        else
        {
          $message .= $e->getMessage().PHP_EOL;
        }
        $message .= print_r($paramContainer, true);

        $this->logger->warning($message);
      }
    }
  }

  /**
   * @param ParamContainer $paramContainer
   */
  protected function addParameterName(ParamContainer $paramContainer)
  {
    if( $paramContainer->getParamNameId() )
      return;

    if( $parameterName = $this->getParameterName($paramContainer) )
    {
      $paramContainer->setParamNameId($parameterName['id']);
    }
    else
    {
      $parameterName = $this->saveParameterName($paramContainer);
    }

    $paramContainer->setParamNameId($parameterName['id']);
  }

  /**
   * @param ParamContainer $paramContainer
   */
  protected function addParameterVariant(ParamContainer $paramContainer)
  {
    if( $paramContainer->getVariantId() || $paramContainer->getType() == ParamContainer::TEXT )
      return;

    if( $variant = $this->getParameterVariant($paramContainer) )
    {
      $paramContainer->setVariantId($variant['id']);
    }
    else
    {
      $data = array(
        'param_id' => $paramContainer->getParamNameId(),
        'name' => $paramContainer->getValue()
      );

      if( $paramContainer->getVariantSyncId() )
        $data['sync_id'] = $paramContainer->getVariantSyncId();

      $variantId = $this->dao->insertVariant($data);
      $paramContainer->setVariantId($variantId);
    }
  }

  protected function getParameterVariant(ParamContainer $paramContainer)
  {
    $attributes = array();

    if( !empty($paramContainer->getVariantSyncId()) )
      $attributes['sync_id'] = $paramContainer->getVariantSyncId();
    else
    {
      $attributes['name'] = $paramContainer->getName();
      $attributes['param_id'] = $paramContainer->getParamNameId();
    }

    return $this->dao->getVariantByAttributes($attributes, true);
  }

  /**
   * @param $productId
   * @param ParamContainer $paramContainer
   */
  protected function addProductParameter($productId, ParamContainer $paramContainer)
  {
    $data = array(
      'param_id' => $paramContainer->getParamNameId(),
      'product_id' => $productId,
    );

    if( $paramContainer->getType() == ParamContainer::TEXT  )
    {
      $data['variant_id'] = null;
      $data['value'] = $paramContainer->getValue();
    }
    else
    {
      $data['variant_id'] = $paramContainer->getVariantId();
      $data['value'] = null;
    }

    $this->dao->insertParameter($data);
  }

  protected function getParameterName(ParamContainer $paramContainer)
  {
    $attributes = array();

    if( !empty($paramContainer->getParamNameSyncId()) )
      $attributes['sync_id'] = $paramContainer->getParamNameSyncId();
    else
      $attributes['name'] = $paramContainer->getName();

    return $this->dao->getParameterNameByAttributes($attributes);
  }

  public function saveParameterName(ParamContainer $paramContainer)
  {
    $data = array(
      'name' => $paramContainer->getName(),
      'parent' => 2,
      'type' => $paramContainer->getType(),
      'visible' => 1,
    );

    if( $paramContainer->getParamNameSyncId() )
      $data['sync_id'] = $paramContainer->getParamNameSyncId();

    $id = $this->dao->insertParameterName($data);

    return $this->dao->getParameterNameByAttributes(array('id' => $id));
  }

  protected function init()
  {
    $this->dao = new DaoParametersBehavior();
    $this->dao->init();

    $this->cache = new WriterCache();
  }
}