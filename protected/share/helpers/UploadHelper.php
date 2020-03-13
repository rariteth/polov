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

  private static $reservedNameList = [];

  /**
   * Добавляет случайное число после имени файла
   *
   * @param string $fileName
   * @param bool $withExtension
   *
   * @return string
   */
  public static function generateRandomFileName($fileName, $withExtension = true)
  {
    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $name = pathinfo($fileName, PATHINFO_FILENAME);

    $uniqueFileName = $name . '_' . rand(1, 1000);

    if( $withExtension )
    {
      $uniqueFileName .= '.' . $ext;
    }

    return $uniqueFileName;
  }

  public static function generateIncrementFileName($fileName, $withExtension = true)
  {
    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $name = pathinfo($fileName, PATHINFO_FILENAME);

    if(preg_match('/(.*_)(\d+)$/', $name, $matches))
    {
      $name = $matches[1].(++$matches[2]);
    }
    else
    {
      $name = $name.'_1';
    }

    if( $withExtension )
    {
      $name .= '.' . $ext;
    }

    return $name;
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

  /**
   * @param $path
   * @param $fileName
   * @param bool $reservation сохраянянить уникальное имя в кэше для исключения колизий
   *
   * @return mixed|null|string|string[]
   */
  public static function createUniqueFileNameIncrement($path, $fileName, $reservation = false)
  {
    return self::createUniqueFileName($path, $fileName, self::$TYPE_INCREMENT, false, $reservation);
  }

  public static function cancelReservation($path, $fileName)
  {
    if( isset(self::$reservedNameList[$path][$fileName]) )
      unset(self::$reservedNameList[$path][$fileName]);
  }

  /**
   * @param $path
   * @param $fileName
   * @param $generateNameType
   * @param bool $checkExtension - проверять уникальность с учетом расширения файла
   * @param bool $reservation сохраянянить уникальное имя в кэше для исключения колизий
   *
   * @return mixed|null|string|string[]
   */
  private static function createUniqueFileName($path, $fileName, $generateNameType, $checkExtension = false, $reservation = false)
  {
    if( strrpos($path, DIRECTORY_SEPARATOR) != strlen($path) - 1 )
      $path .= DIRECTORY_SEPARATOR;

    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $name = pathinfo($fileName, PATHINFO_FILENAME);

    $name = Utils::translite($name, true);
    $ext = Utils::translite($ext, true);

    if( $checkExtension )
    {
      $fileName = $name.'.'.$ext;

      while(file_exists($path.$fileName) ||self::isReserved($path, $fileName))
      {
        $fileName = self::generateFileName($fileName, $generateNameType, true);
      }
    }
    else
    {
      $fileName = $name;

      while(glob($path.$fileName.'.*') || self::isReserved($path, $fileName.'.'.$ext))
        $fileName = self::generateFileName($fileName, $generateNameType, false);

      $fileName .= '.'.$ext;
    }

    if( $reservation )
      self::$reservedNameList[$path][$fileName] = $fileName;

    return $fileName;
  }

  private static function isReserved($path, $fileName)
  {
    $result = !empty(self::$reservedNameList[$path][$fileName]);

    if($result)
    {
      $e = 1234;
    }

    return $result;
  }

  private static function generateFileName($fileName, $generateNameType, $withExtension)
  {
    switch($generateNameType)
    {
      case self::$TYPE_RANDOM:
        $fileName = self::generateRandomFileName($fileName, $withExtension);
        break;

      default:
        $fileName = self::generateIncrementFileName($fileName, $withExtension);
    }

    return $fileName;
  }
} 