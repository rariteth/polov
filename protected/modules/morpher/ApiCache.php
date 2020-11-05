<?php
namespace argilla\modules\morpher;

class ApiCache
{
  protected $cache;

  public function __construct()
  {
    $this->cache = new \CFileCache();
    $this->cache->cachePath = \GlobalConfig::instance()->rootPath.'/protected/runtime/morpherCache';
    $this->cache->cacheFileMode = 0777;
    $this->cache->init();
  }

  public function get($key)
  {
    return $this->cache->get($this->createKey($key));
  }

  public function set($key, $data)
  {
    $this->cache->set($this->createKey($key), $data, 0);
  }

  protected function createKey($key)
  {
    return md5(serialize($key));
  }
}