<?php

namespace argilla\modules\import;

class ImportMediator implements ImportMediatorInterface
{
  /** @var ImportComponentInterface */
  private $dataSource;

  /** @var ImportComponentInterface */
  private $dataConverter;

  /** @var ImportComponentInterface */
  private $dataDestination;

  public function setDataSource(ImportComponentInterface $dataSource)
  {
    $this->dataSource = $dataSource;
  }

  public function setDataConverter(ImportComponentInterface $dataConverter)
  {
    $this->dataConverter = $dataConverter;
  }

  public function setDataDestination(ImportComponentInterface $dataDestination)
  {
    $this->dataDestination = $dataDestination;
  }

  public function sendData(ImportComponentInterface $component, array $data): void
  {
    if( $component == $this->dataSource )
    {
      // В источнике закончались данные
      if( empty($data) )
        return;

      // dataConverter может отсутствовать
      if( $this->dataConverter )
        $this->dataConverter->getData($data);
      else
        $this->dataDestination->getData($data);
    }

    if( $component == $this->dataConverter )
    {
      $this->dataDestination->getData($data);
    }

    //В текущей реализации не требудется обработка, но может понадобится позже
/*    if( $component == $this->dataDestination )
    {
      $this->dataSource->getData([]);
    }*/
  }
}