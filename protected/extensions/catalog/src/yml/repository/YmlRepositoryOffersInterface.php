<?php


namespace argilla\catalog\yml\repository;


use argilla\catalog\yml\activeRecord\Offer;

interface YmlRepositoryOffersInterface
{
  /** @return Offer[] */
  public function getOffers();
}