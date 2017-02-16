<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\command\import\images;

class ProductImageEntity
{
  /** @var  string */
  private $syncId;

  /** @var  ImageEntity[] */
  private $images = [];

  public function __construct($syncId)
  {
    $this->syncId = $syncId;
  }

  public function addImage($directory, $image, $type = ImageEntity::TYPE_GALLERY)
  {
    $entity = new ImageEntity($directory, $image, $type);
    if( !$entity->isExist() )
      return false;
    if( $entity->isTypeMain() && $this->hasMainImage() )
      return false;
    if( $this->hasImage($image) )
      return false;

    $this->images[] = $entity;
  }

  public function hasMainImage()
  {
    return array_reduce($this->images, function ($result, ImageEntity $image)
    {
      return $result || $image->isTypeMain();
    }, false);
  }

  public function hasImage($name)
  {
    return array_reduce($this->images, function ($result, ImageEntity $image) use ($name)
    {
      return $result || $image->getName() == $name;
    }, false);
  }

  public function getSyncId()
  {
    return $this->syncId;
  }

  public function getImages()
  {
    return $this->images;
  }
}