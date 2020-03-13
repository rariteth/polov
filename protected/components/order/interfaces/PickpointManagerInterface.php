<?php
namespace argilla\order\interfaces;

interface PickpointManagerInterface
{
  public function getPickpointList();

  /** @return \argilla\modules\remainder\models\Warehouse */
  public function getSelectedWarehouse();

  public function fillForm(\FOrderForm $form);
}