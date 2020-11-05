<?php
namespace argilla\modules\merlion\components;

use argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult;
use argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult;
use argilla\modules\merlion\api\wsdlClasses\ItemsResult;
use argilla\modules\merlion\components\pageLoader\DumpAndPriceSource;
use argilla\modules\merlion\components\pageLoader\ImagePageLoaderSource;
use argilla\modules\merlion\components\pageLoader\PageLoader;
use argilla\modules\merlion\components\pageLoader\PageLoaderWithCallback;
use argilla\modules\merlion\components\pageLoader\ProductPageLoaderSource;
use argilla\modules\merlion\components\pageLoader\PropertyPageLoaderSource;
use Arr;
use Iterator;

class MerlionDataLoader
{
  /**
   * @param array $categoryIdList
   * @param int $pageSize
   *
   * @return Iterator|ItemsResult[]
   */
  public function getProducts($categoryIdList = [], $pageSize = 500): Iterator
  {
    $productSource = new ProductPageLoaderSource();
    $productSource->setPageSize($pageSize);
    $pageLoader = new PageLoader($productSource);

    foreach($categoryIdList as $categoryId)
    {
      $productSource->setCriteria($categoryId);

      foreach($this->filterEmptyObjects($pageLoader->getIterator()) as $product)
      {
        /** @var ItemsResult $product*/
        $product->setRequestCategoryId($categoryId);

        yield $product;
      }
    }
  }

  /**
   * @param array $categoryList
   *
   * @return Iterator|ItemsImagesResult[]
   */
  public function getParametersByCategoryList(array $categoryList): Iterator
  {
    $products = iterator_to_array($this->getProducts($categoryList, 100));
    $productIdList = $this->extractProductIdList($products);

    return $this->getParameters($productIdList, 500);
  }

  /**
   * @param array $categoryList
   *
   * @return Iterator|ItemsImagesResult[]
   */
  public function getImagesByCategoryList(array $categoryList): Iterator
  {
    $products = iterator_to_array($this->getProducts($categoryList, 500));
    $productIdList = $this->extractProductIdList($products);

    return $this->sortImages($this->filterImages($this->getImages($productIdList)));
  }

  public function getImagesByCategoryListPerPage(array $categoryList, callable $callback): void
  {
    $products = iterator_to_array($this->getProducts($categoryList, 500));
    $productIdList = $this->extractProductIdList($products);

    $imageSource = new ImagePageLoaderSource();
    $imageSource->setPageSize(100);
    $imageSource->setCriteria($productIdList);
    $pageLoader = new PageLoaderWithCallback($imageSource);
    $pageLoader->setCallback(function($data) use ($callback) {
      $arrayObj = new \ArrayObject($data);
      $filteredData = iterator_to_array($this->sortImages($this->filterImages($this->filterEmptyObjects($arrayObj->getIterator()))));
      call_user_func($callback, $filteredData);
    });

    $pageLoader->run();
  }

  public function extractProductIdList(array $products): array
  {
    return array_filter(array_map(function (\argilla\modules\merlion\api\wsdlClasses\ItemsResult $itemsResult) {
      return $itemsResult->getNo();
    }, $products));
  }

  /**
   * @param array $productIdList
   * @param int $productIdListPageSize
   * @param int $parametersPageSize
   *
   * @return Iterator|ItemsPropertiesResult[]
   */
  public function getParameters(array $productIdList, $productIdListPageSize = 500, $parametersPageSize = 500): Iterator
  {
    $propertySource = new PropertyPageLoaderSource();
    $propertySource->setPageSize($productIdListPageSize);
    $propertySource->setCriteria($productIdList);
    $pageLoader = new PageLoader($propertySource);
    return $this->filterEmptyObjects($pageLoader->getIterator());
  }

  public function getParametersPerPage(array $productIdList, $productIdListPageSize = 500, callable $callback): void
  {
    $propertySource = new PropertyPageLoaderSource();
    $propertySource->setPageSize($productIdListPageSize);
    $propertySource->setCriteria($productIdList);
    $propertySource->setParametersPageSize(null);
    $pageLoader = new PageLoaderWithCallback($propertySource);
    $pageLoader->setCallback(function($data) use ($callback) {
      $arrayObj = new \ArrayObject($data);
      $filteredData = iterator_to_array($this->filterEmptyObjects($arrayObj->getIterator()));
      call_user_func($callback, $filteredData);
    });

    $pageLoader->run();
  }

  public function getDumpAndPrice(array $productIdList, $pageSize = 500)
  {
    $priceSource = new DumpAndPriceSource();
    $priceSource->setPageSize($pageSize);
    $priceSource->setCriteria($productIdList);
    $pageLoader = new PageLoader($priceSource);
    return $this->filterEmptyObjects($pageLoader->getIterator());
  }

  /**
   * @param array $productIdList
   * @param int $pageSize
   *
   * @return Iterator|ItemsImagesResult[]
   */
  private function getImages(array $productIdList, $pageSize = 500): Iterator
  {
    $imageSource = new ImagePageLoaderSource();
    $imageSource->setPageSize($pageSize);
    $imageSource->setCriteria($productIdList);
    $pageLoader = new PageLoader($imageSource);
    return $this->filterEmptyObjects($pageLoader->getIterator());
  }

  /**
   * @param Iterator $iterator
   *
   * @return Iterator|ItemsImagesResult[]
   */
  private function filterImages(Iterator $iterator): Iterator
  {
    $bigImagesList = [];

    $bigAndMiddleList = [];

    /** @var ItemsImagesResult $item */
    foreach($iterator as $item)
    {
      // пропускаем мелкие картинки
      if( $item->getSizeType() == 's' )
        continue;

      $bigAndMiddleList[] = $item;

      if($item->getSizeType() == 'b')
        $bigImagesList[$item->getNo()] = $item->getNo();
    }

    /** @var ItemsImagesResult $item */
    foreach($bigAndMiddleList as $item)
    {
      // пропускаем средние картинки если есть большие
      if( $item->getSizeType() == 'm' && !empty($bigImagesList[$item->getNo()]) )
        continue;

      yield $item;
    }
  }

  private function sortImages(Iterator $iterator)
  {
    $groupedImageList = [];
    /** @var ItemsImagesResult $item */
    foreach($iterator as $item)
    {
      $groupedImageList[$item->getNo()][$item->getViewType()][$item->getFileName()] = $item;
    }
    // сортировка

    $order = ['v', 'd', 'p'];
    foreach($groupedImageList as $key => $list)
    {
      foreach($order as $viewType)
      {
        if( !($fileList = Arr::cut($list, $viewType)) )
          continue;

        ksort($fileList, SORT_NATURAL);

        foreach($fileList as $file)
          yield $file;
      }
    }
  }

  /**
   * Если нет данных в ответе от мерлиона, то создвется поустой объект
   * Данный метод отфильторвывает такие объеты, что бы получтьи пустой результат
   * @param $iterator
   *
   * @return \Iterator
   */
  private function filterEmptyObjects($iterator): \Iterator
  {
    foreach($iterator as $item)
    {
      if( is_null($item) || is_null($item->getNo()) )
        continue;

      yield $item;
    }
  }

  /**
   * @param $categoryId
   * @param $pageSize
   *
   * @return \Generator
   */
 /* protected function getProductsByCategoryId($categoryId, $pageSize)
  {
    $page = 1;

    while(1) {
      $products = $this->api->getProducts($categoryId, $page, $pageSize);
      $productIdList = $this->extractProductIdList($products);
      $parameters = [];
      $parameters = $this->getParameters($productIdList, $pageSize);

      $data = $this->mergeData($products, $parameters);

      foreach($data as $datum)
        yield $datum;

      if( empty($products) || count($products) < $pageSize )
      {
        break;
      }

      $page++;
    }
  }*/

  /**
   * @param ItemsResult[] $products
   * @param ItemsPropertiesResult[] $parameters
   *
   * @return array
   */
/*  private function mergeData($products, $parameters): array
  {
    /** @var ProductDataContainer[] $data
    $data = [];
    
    foreach($products as $product)
    {
      $data[$product->getNo()] = new ProductDataContainer($product, $product->getNo());
    }
    
    foreach($parameters as $parameter)
    {
      if( empty($data[$parameter->getNo()]) )
        continue;

      $data[$parameter->getNo()]->addParameter($parameter);
    }
    
    return  $data;
  }*/
}