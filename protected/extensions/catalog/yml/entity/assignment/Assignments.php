<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 17:36)
 */

namespace argilla\catalog\yml\entity\assignment;


class Assignments
{
  /** @var integer */
  public $productId;

  /** @var Partition */
  public $partition;

  /** @var Category */
  public $category;

  /** @var Collection */
  public $collection;

  public function getYmlCategoryId()
  {
    return sprintf("1%'.04d%'.04d%'.04d", $this->partition->id,null, null);
  }
}