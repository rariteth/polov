<?php
/**
 * Gets the value of an environment variable
 * @link http://php.net/manual/en/function.getenv.php
 *
 * @param string $key
 * @param mixed $default
 *
 * @return string the value of the environment variable varname, or default if value false
 */
function env($key, $default = null)
{
  $value = getenv($key);

  if ($value === false) {
    return $default instanceof Closure ? $default() : $default;
  }

  switch (strtolower($value)) {
    case 'true':
    case '(true)':
      return true;
    case 'false':
    case '(false)':
      return false;
    case 'empty':
    case '(empty)':
      return '';
    case 'null':
    case '(null)':
      return null;
  }

  if (strlen($value) > 1 && mb_strpos($value, '"') === 0 && mb_strpos($value, '"', -1) === 0) {
    return substr($value, 1, -1);
  }
  return $value;
}

function el(string $tag, $attributes = null, $content = null) : string
{
  return \Spatie\HtmlElement\HtmlElement::render(...func_get_args());
}

function elif(string $tag, $attributes = null, $content = null, $condition = null) : string
{
  if( empty($attributes) && empty($content) )
    return '';

  if( is_array($attributes) && empty($content) )
    return '';

  if( (!empty($attributes) || !empty($content)) && (boolean) $condition == false )
    return '';

  return \Spatie\HtmlElement\HtmlElement::render(...func_get_args());
}

/**
 * Функция пробрасывает вызов из eval в класс с namespace
 *
 * Пример вызова:
 *  evalProxy(['\argilla\modules\remainder\components\DumpByWarehouse', 'getValue'], $data);
 * @param $callableArray
 * @param $data
 *
 * @return int
 */
function evalProxy($callableArray, $data)
{
  return call_user_func($callableArray, $data);
}

//Зуменяем имя базы данных на тестовую
function setTestDbName(&$config) {
  preg_match("/dbname=([\w\-_]+)/", $config['components']['db']['connectionString'], $matches);
  $testDbName = env('TEST_DB_NAME', $matches[1].'_test');
  $config['components']['db']['connectionString'] = preg_replace("/dbname=([\w\-_]+)/", "dbname=".$testDbName, $config['components']['db']['connectionString']);
}

function svg($path)
{
  return file_get_contents(GlobalConfig::instance()->rootPath.'/'.ltrim($path, '/'));
}

/**
 * Class GlobalConfig
 *
 * @property string $rootPath
 * @property string $frameworkPath
 * @property string $backendPath
 * @property string $frontendPath
 * @property string $frontendConfigPath
 * @property string $backendConfigPath
 */
class GlobalConfig
{
  private $rootPath;

  private $frontendPath;

  private $frontendConfigPath;

  private $backendPath;

  private $backendConfigPath;

  /**
   * @var GlobalConfig $instance
   */
  private static $instance;

  public function __construct()
  {
    $this->rootPath = dirname(__DIR__);
    $this->frontendPath = $this->rootPath . '/protected';
    $this->frontendConfigPath = $this->rootPath . '/protected/config';
    $this->backendPath = $this->rootPath . '/backend/protected';
    $this->backendConfigPath = $this->rootPath . '/backend/protected/config';
  }

  /**
   * @param $name
   * @return mixed
   * @throws Exception
   */
  public function __get($name)
  {
    if (property_exists($this, $name))
      return $this->{$name};

    throw new Exception('Property "' . get_class($this) . '.' . $name . '" is not defined.');
  }

  /**
   * @return GlobalConfig
   */
  public static function instance()
  {
    return self::$instance ?? (self::$instance = new self());
  }

  public function getProjectName()
  {
    return env('APP_NAME');
  }
}