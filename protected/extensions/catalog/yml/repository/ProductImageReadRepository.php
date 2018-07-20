<?php
/**
 * Created by ostashev@shogo.ru (19.07.2018 14:42)
 */

namespace argilla\catalog\yml\repository;


use argilla\catalog\yml\entity\ProductImage;

class ProductImageReadRepository
{
  use Repository;

  /**
   * @param null $conditions
   * @param array $params
   * @return iterable
   * @throws \CException
   * @throws \ReflectionException
   */
  public function getImages($conditions = null, $params = []): iterable
  {
    $images = [];
    foreach ($this->fetchImages($conditions, $params) as $productId => $image) {
      if (!isset($images[$productId])) {
        $images[$productId] = [];
      }
      $images[$productId][] = $image;
    }
    return $images;
  }

  /**
   * @param null $conditions
   * @param array $params
   * @return iterable
   * @throws \CException
   * @throws \ReflectionException
   */
  private function fetchImages($conditions = null, $params = []): iterable
  {
    foreach ($this->find('{{product_img}} img', $conditions, $params)->query() as $row) {
      yield $row['parent'] => $this->hydrate(ProductImage::class, [
        'name' => $row['name'],
        'type' => $row['type'],
      ]);
    }
  }
}