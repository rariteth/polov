<?php

namespace argilla\modules\choosePickpoint;

class Container
{
  const ACTION_TO_BASKET = 'toBasket';

  const ACTION_DISALLOW_TO_BASKET = 'disallowToBasket';

  const ACTION_CHOOSE_PICKPOINT = 'choosePickpoint';

  const ACTION_CHANGE_REGION = 'changeRegion';

  protected $offer;

  protected $pickpointId;

  protected $pickpointList;

  protected $presenterAction;

  protected $availableCityList;

  protected $regionPopupText;

  /**
   * @return \ProductOffer
   */
  public function getOffer()
  {
    return $this->offer;
  }

  /**
   * @param mixed $offer
   *
   * @return Container
   */
  public function setOffer($offer)
  {
    $this->offer = $offer;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getPickpointId()
  {
    return $this->pickpointId;
  }

  /**
   * @param mixed $pickpointId
   *
   * @return Container
   */
  public function setPickpointId($pickpointId)
  {
    $this->pickpointId = $pickpointId;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getPickpointList()
  {
    return $this->pickpointList;
  }

  /**
   * @param mixed $pickpointList
   *
   * @return Container
   */
  public function setPickpointList($pickpointList)
  {
    $this->pickpointList = $pickpointList;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getPresenterAction()
  {
    return $this->presenterAction;
  }

  /**
   * @param mixed $renderAction
   *
   * @return Container
   */
  public function setPresenterAction($renderAction)
  {
    $this->presenterAction = $renderAction;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getAvailableCityList()
  {
    return $this->availableCityList;
  }

  /**
   * @param mixed $availableCityList
   *
   * @return Container
   */
  public function setAvailableCityList($availableCityList)
  {
    $this->availableCityList = $availableCityList;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getRegionPopupText()
  {
    return $this->regionPopupText;
  }

  /**
   * @param mixed $regionPopupText
   *
   * @return Container
   */
  public function setRegionPopupText($regionPopupText)
  {
    $this->regionPopupText = $regionPopupText;

    return $this;
  }
}