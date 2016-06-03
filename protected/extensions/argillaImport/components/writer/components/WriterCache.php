<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class WriterCache
{
  protected $cache;

  public function add($section, $data, $key = null)
  {
    $key = is_null($key) ? $this->createKey($data) : $key;

    $this->cache[$section][$key] = $data;
  }

  public function get($section, $key)
  {
    return isset($this->cache[$section], $this->cache[$section][$key]) ? $this->cache[$section][$key] : null;
  }

  public function inCache($section, $data)
  {
    $key = $this->createKey($data);
    return isset($this->cache[$section], $this->cache[$section][$key]);
  }

  public function createKey($data)
  {
    return serialize($data);
  }
}