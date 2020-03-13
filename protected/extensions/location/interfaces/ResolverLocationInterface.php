<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\location\interfaces;

use argilla\ext\location\LocationObject;

interface ResolverLocationInterface
{
  /**
   * @param $ip
   *
   * @return LocationObject;
   */
  public function resolveByIp($ip);

  /**
   * @param $city
   *
   * @return LocationObject;
   */
  public function resolveByCity($city);

  /**
   * @param $address
   * @param $limit
   *
   * @return LocationObject[];
   */
  public function getSuggestionsByAddress($address, $limit);

  /**
   * @param $id
   *
   * @return LocationObject
   */
  public function getById($id);

  /**
   * @param $defaultLocationId
   *
   * @return LocationObject
   */
  public function getDefaultLocation($defaultLocationId);

  public function getLocationList(): array ;
}