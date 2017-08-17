<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class ProductAssignment
{
  /** @var  Section */
  public $section;

  /** @var  Type */
  public $type;

  /** @var  Category */
  public $category;

  /** @var  Year */
  public $year;

  /** @var  Country */
  public $country;

  /**
   * ProductAssignment constructor.
   *
   * @param Section $section
   * @param Type $type
   * @param Category $category
   * @param Country $country
   * @param Year $year
   */
  public function __construct(Section $section, Type $type = null, Category $category = null, Country $country = null, Year $year = null)
  {
    $this->section = $section;
    $this->type = $type;
    $this->category = $category;
    $this->country = $country;
    $this->year = $year;
  }
}