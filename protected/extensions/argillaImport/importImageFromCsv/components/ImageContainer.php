<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ImageContainer
{
  const TYPE_MAIN = 'main';

  const TYPE_GALLERY = 'gallery';

  protected $image;

  protected $type;

  protected $parentId;

  protected $newName;

  public function setImage($image)
  {
    $this->image = $image;
  }

  public function getImage()
  {
    return $this->image;
  }

  public function getNormalizeName()
  {
    $fileName = pathinfo($this->image, PATHINFO_BASENAME);
    return $this->normalizeFileName($fileName);
  }

  public function setType($type)
  {
    $this->type = $type;
  }

  public function getType()
  {
    return $this->type;
  }

  public function setParentId($parentId)
  {
    $this->parentId = $parentId;
  }

  public function getParentId()
  {
    return $this->parentId;
  }

  public function setNewName($newName)
  {
    $this->newName = $newName;
  }

  protected function normalizeFileName($file)
  {
    $name = !empty($this->newName) ? $this->newName : pathinfo($file, PATHINFO_FILENAME);
    $ext = pathinfo($file, PATHINFO_EXTENSION);

    return strtolower(Utils::translite($name)).'.'.$ext;
  }
}