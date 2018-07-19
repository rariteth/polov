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
}