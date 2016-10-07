<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\contracts;

interface ICity
{
  /**
   * ID населенного пункта
   * @return string
   */
  public function getId();

  /**
   * Название населенного пункта
   * @return string
   */
  public function getName();
}