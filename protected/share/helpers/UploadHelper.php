<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class UploadHelper
{
  private static $TYPE_RANDOM = 'random';

  private static $TYPE_INCREMENT = 'increment';

  /**
   * Добавляет случайное число после имени файла
   *
   * @param string $fileName
   *
   * @return string
   */
  public static function generateRandomFileName($fileName)
  {
    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $name = pathinfo($fileName, PATHINFO_FILENAME);

    return $name . '_' . rand(1, 1000) . '.' . $ext;
  }

  public static function generateIncrementFileName($fileName)
  {
    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $name = pathinfo($fileName, PATHINFO_FILENAME);

    if(preg_match('/(.*_)(\d+)$/', $name, $matches))
    {
      $name = $matches[1].++$matches[2];
    }
    else
    {
      $name = $name.'_1';
    }

    return $name.'.'.$ext;
  }

  /**
   * Если файл существует с таким названием уже существует, то создаёт новое имя файла.
   *
   * @param string $path
   * @param string $fileName
   *
   * @return string
   */
  public static function createUniqueFileNameRandom($path, $fileName)
  {
    return self::createUniqueFileName($path, $fileName, self::$TYPE_RANDOM);
  }

  public static function createUniqueFileNameIncrement($path, $fileName)
  {
    return self::createUniqueFileName($path, $fileName, self::$TYPE_INCREMENT);
  }

  private static function createUniqueFileName($path, $fileName, $generateNameType)
  {
    if( strrpos($path, DIRECTORY_SEPARATOR) != strlen($path) - 1 )
      $path .= DIRECTORY_SEPARATOR;

    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $name = pathinfo($fileName, PATHINFO_FILENAME);

    $name = Utils::translite($name, true);
    $ext = Utils::translite($ext, true);

    $fileName = $name.'.'.$ext;

    while( file_exists($path . $fileName) )
    {
      switch($generateNameType)
      {
        case self::$TYPE_RANDOM:
          $fileName = self::generateRandomFileName($fileName);
        break;

        default:
          $fileName = self::generateIncrementFileName($fileName);
      }

    }
    return $fileName;
  }
} 