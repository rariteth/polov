<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 29.08.2018 7:29
 * @project oboima-gm
 */

abstract class AbstractCachedService
{
    // Кэширование
    protected $cachePrefix = 'AbstractCachedService';
    protected $cacheExpire = 950;
    protected $instanceKey;

    protected static $instances = [];

    /**
     * @return static
     */
    public static function getInstance(...$params)
    {
        $key = static::class . (empty($params) ? '' : crc32(serialize($params)));

        if (!isset(self::$instances[$key]))
        {
            self::$instances[$key] = new static(...$params);
            self::$instances[$key]->instanceKey = $key;
        }

        return self::$instances[$key];
    }

    protected function __construct()
    {
        $this->cachePrefix = static::class;
    }

    /**
     * Генерирует ключ для кэширования
     *
     * @param string $method
     * @param array $args = []
     * @return string
     */
    protected function getKey($method, $args = [])
    {
        return $this->instanceKey.$method.(empty($args) ? '' : crc32(serialize($args)));
    }

    /**
     * @param string $key
     *
     * @return bool
     */
    protected function cacheExists($key)
    {
        return Yii::app()->cache->offsetExists($this->cachePrefix.$key);
    }

    /**
     * @param $key
     *
     * @return mixed
     */
    protected function getCache($key)
    {
        return Yii::app()->cache->offsetGet($this->cachePrefix.$key);
    }

    /**
     * @param string $key
     * @param mixed $data
     */
    protected function setCache($key, $data)
    {
        Yii::app()->cache->set($this->cachePrefix.$key, $data, $this->cacheExpire, Utils::getDependency());
    }
}