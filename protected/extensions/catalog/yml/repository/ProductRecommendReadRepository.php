<?php
/**
 * Created by ostashev@shogo.ru (19.07.2018 14:42)
 */

namespace argilla\catalog\yml\repository;


class ProductRecommendReadRepository
{
  use Repository;

  public function getRecommendByProductIdArray(array $productIdArray = []): iterable
  {
    return [];
  }
}
