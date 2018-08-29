<?php
Yii::import('frontend.models.product.components.AbstractCachedService');

/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 29.08.2018 8:19
 * @project oboima-gm
 *
 * @method static StatisticService getInstance()
 */
class StatisticService extends AbstractCachedService
{
    protected $productsCount;

    public function getProductsCount()
    {
        $this->init();

        return $this->productsCount;
    }

    /**
     * Рассчитать кол-во активных артикулов в коллекциях
     *
     * get() - вернёт массив коллекций с числом активных артикулов в каждой коллекции
     *
     * Данные для одной конкретной коллекции:
     * get($collectionId > 0) - вернёт кол-во активных артикулов в указанной коллекции
     * get($collectionId > 0, $partitionId > 0) - вернёт кол-во активных артикулов в указанной коллекции с учётом указанного раздела
     * get($collectionId > 0, false) - вернёт массив, где ключ - это id раздела, а значение - кол-во артикулов в указанной коллекции с учётом указанного раздела
     *
     * Данные для множества коллекций
     * get(null, $partitionId > 0) - вернёт массив, где ключ - это id коллекции, а значение - кол-во артикулов в указанной коллекции с учётом указанного раздела
     * get(null, false) - вернёт двумерный массив [$collectionId => [$partitionId => count, $partitionId_2 => $count_2, ...], $collectionId_2 => [...], ...]
     *
     * Возвращает только данные для тех случаев, где кол-во артикулов больше нуля
     *
     * @return array|int
     */
    public function getCollectionProductsCount($collectionId = null, $partitionId = null)
    {
        return $this->getInnerProductsCount('collections', 'collections_detail', $collectionId, $partitionId);
    }

    /**
     * @param null $collectionId
     * @return array|int
     *
     * get($collectionId > 0) - вернёт id раздела, в котором у указанной коллекции больше всего товаров
     * get() - вернёт массив, где ключ - это id коллекции, а значение - это id раздела, в котором у данной коллекции больше всего товаров
     */
    public function getCollectionMainPartition($collectionId = null)
    {
        return $this->getInnerMaxPartitionId('collections_detail', $collectionId);
    }

    /**
     * Рассчитать кол-во активных артикулов в категориях
     *
     * get() - вернёт массив категорий с числом активных артикулов в каждой категории
     *
     * Данные для одной конкретной категории:
     * get($categoryId > 0) - вернёт кол-во активных артикулов в указанной категории
     * get($categoryId > 0, $partitionId > 0) - вернёт кол-во активных артикулов в указанной категории с учётом указанного раздела
     * get($categoryId > 0, false) - вернёт массив, где ключ - это id раздела, а значение - кол-во артикулов в указанной категории с учётом указанного раздела
     *
     * Данные для множества категорий
     * get(null, $partitionId > 0) - вернёт массив, где ключ - это id категории, а значение - кол-во артикулов в указанной коллекции с учётом указанного раздела
     * get(null, false) - вернёт двумерный массив [$categoryId => [$partitionId => count, $partitionId_2 => $count_2, ...], $categoryId_2 => [...], ...]
     *
     * Возвращает только данные для тех случаев, где кол-во артикулов больше нуля
     *
     * @return array|int
     */
    public function getCategoryProductsCount($categoryId = null, $partitionId = null)
    {
        return $this->getInnerProductsCount('categories', 'categories_detail', $categoryId, $partitionId);
    }

    /**
     * @param null $categoryId
     * @return array|int
     *
     * get($collectionId > 0) - вернёт id раздела, в котором у указанной категории больше всего товаров
     * get() - вернёт массив, где ключ - это id категории, а значение - это id раздела, в котором у данной категории больше всего товаров
     */
    public function getCategoryMainPartition($categoryId = null)
    {
        return $this->getInnerMaxPartitionId('categories_detail', $categoryId);
    }

    protected function getInnerProductsCount($shortKey, $detailKey, $itemId, $subitemId)
    {
        $this->init();

        // Задана коллекция
        if (!is_null($itemId))
        {
            // Задана коллекция, а массив разделов надо вернуть как есть
            if (false === $subitemId)
                return Arr::getValue($this->productsCount, [$detailKey, $itemId], []);

            // Задана коллекция и задан раздел
            if (!is_null($subitemId))
                return Arr::getValue($this->productsCount, [$detailKey, $itemId, $subitemId], 0);

            // Задана коллекция, но НЕ задан раздел
            return Arr::getValue($this->productsCount, [$shortKey, $itemId], 0);
        }

        // Массив коллекций надо вернуть как есть вместе с подробным массивом разделов
        if (false === $subitemId)
            return Arr::getValue($this->productsCount, $detailKey, []);

        // Не задана коллекция, но задан раздел
        if (!is_null($subitemId))
        {
            return array_map(function ($item) use ($subitemId)
            {
                return Arr::get($item, $subitemId, 0, true);
            }, Arr::get($this->productsCount, $detailKey, [], true));
        }

        // Не задана коллекция и не задан раздел - вернуть массив коллекций с числом элементов в каждой коллекции
        return Arr::get($this->productsCount, $shortKey, [], true);
    }

    protected function getInnerMaxPartitionId($detailKey, $itemId)
    {
        $this->init();

        if (!is_null($itemId))
        {
            $data = Arr::getValue($this->productsCount, [$detailKey, $itemId], []);
            if (empty($data))
                return null;

            if (count($data) > 1)
                arsort($data);

            return array_keys($data)[0];
        }

        $ret = [];
        foreach (Arr::get($this->productsCount, $detailKey, [], true) as $id => $data)
        {
            if (count($data) > 1)
                arsort($data);

            $ret[$id] = array_keys($data)[0];
        }

        return $ret;
    }

    protected function init()
    {
        if (is_null($this->productsCount))
        {
            $cacheKey = $this->getKey(__METHOD__);
            if ($this->cacheExists($cacheKey))
            {
                $this->productsCount = $this->getCache($cacheKey);
            }
            else
            {
                $this->productsCount = [
                    'collections' => [],
                    'collections_detail' => [],
                    'categories' => [],
                    'categories_detail' => [],
                ];

                $this->calcCountByCollections();
                $this->calcCountByCategories();

                $this->setCache($cacheKey, $this->productsCount);
            }
        }
    }

    protected function calcCountByCollections()
    {
        $sql = "
          SELECT /*SQL_NO_CACHE*/ a.`collection_id`, a.`partition_id`, COUNT(a.`product_id`) as 'count'
          FROM " . ProductAssignment::table() . " a
            RIGHT JOIN " . Product::table() . " p ON p.id = a.product_id
          WHERE a.visible = 1 AND p.visible = 1 AND a.collection_id > 0
          GROUP BY a.`collection_id`, a.`partition_id`";

        $reader = Yii::app()->db->createCommand($sql)->query();
        while ($row = $reader->read())
        {
            if ((int) $row['count'] > 0)
                $this->productsCount['collections_detail'][$row['collection_id']][$row['partition_id']] = (int) $row['count'];
        }

        foreach( $this->productsCount['collections_detail'] as $itemId => $data)
        {
            $this->productsCount['collections'][$itemId] = array_sum($data);
        }
    }

    protected function calcCountByCategories()
    {
        $sql = "
          SELECT /*SQL_NO_CACHE*/ a.`category_id`, a.`partition_id`, COUNT(a.`product_id`) as 'count'
          FROM " . ProductAssignment::table() . " a
            RIGHT JOIN " . Product::table() . " p ON p.id = a.product_id
          WHERE a.visible = 1 AND p.visible = 1 AND a.category_id > 0
          GROUP BY a.`category_id`, a.`partition_id`";

        $reader = Yii::app()->db->createCommand($sql)->query();
        while ($row = $reader->read())
        {
            if ((int) $row['count'] > 0)
                $this->productsCount['categories_detail'][$row['category_id']][$row['partition_id']] = (int) $row['count'];
        }

        foreach( $this->productsCount['categories_detail'] as $itemId => $data)
        {
            $this->productsCount['categories'][$itemId] = array_sum($data);
        }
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
        return $method.crc32(serialize($args));
    }
}