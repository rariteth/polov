<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\contracts;

interface IDeliveryProvider
{
  /**
   * @param IDeliveryRequest $request
   * @return IDeliveryResponse
   */
  public function calc(IDeliveryRequest $request, IDeliveryResponse $response);
}