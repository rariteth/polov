<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 16:12)
 */

namespace argilla\catalog\yml\repository;


trait Hydrator
{
  private $hydrator;

  public function __construct()
  {
    $this->hydrator = new \ElisDN\Hydrator\Hydrator();
  }

  /**
   * @param string|object $target
   * @param array $data
   * @return object
   * @throws \ReflectionException
   */
  private function hydrate($target, array $data)
  {
    return $this->hydrator->hydrate($target, $data);
  }

  /**
   * @param object $object
   * @param array $fields
   * @return array
   * @throws \ReflectionException
   */
  private function extract($object, array $fields)
  {
    return $this->hydrator->extract($object, $fields);
  }
}