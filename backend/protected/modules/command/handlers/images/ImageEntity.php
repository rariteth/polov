<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\command\import\images;

class ImageEntity
{
  const TYPE_MAIN = 'main';

  const TYPE_GALLERY = 'gallery';

  const ALLOWED_TYPES = [
    self::TYPE_MAIN,
    self::TYPE_GALLERY,
  ];

  private $type;

  private $directory;

  private $name;

  public function __construct($directory, $name, $type = self::TYPE_GALLERY)
  {
    $this->changeDirectory($directory);
    $this->changeName($name);
    $this->changeType($type);
  }

  public function changeName($name)
  {
    $this->name = trim($name);
  }

  public function changeDirectory($directory)
  {
    if( !is_readable($directory) )
      throw new \DomainException("$directory не найдена");
    $this->directory = rtrim($directory, '/').'/';
  }

  public function changeType($type)
  {
    if( !in_array($type, static::ALLOWED_TYPES) )
      throw new \DomainException("Не верный тип изображения: $type");
    $this->type = $type;
  }

  public function isExist()
  {
    return file_exists($this->getPath());
  }

  public function isTypeMain()
  {
    return $this->type === static::TYPE_MAIN;
  }

  /**
   * @return string
   */
  public function getPath()
  {
    return $this->getDirectory().$this->getName();
  }

  /**
   * @return mixed
   */
  public function getDirectory()
  {
    return $this->directory;
  }

  /**
   * @return mixed
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @return mixed
   */
  public function getType()
  {
    return $this->type;
  }
}
