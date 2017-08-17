<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class ProductAvailable
{
  /** @var  int */
  public $position;

  /** @var  int */
  public $visible;

  /** @var  int */
  public $dump;

  /**
   * ProductAvailable constructor.
   *
   * @param int $position
   * @param int $visible
   * @param int $dump
   */
  public function __construct($position, $visible, $dump)
  {
    $this->position = (int) $position;
    $this->visible = (int) $visible;
    $this->dump = (int) $dump;
  }
}