<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class BRobots
 * @property $data
 */
class BRobots extends CFormModel
{
  protected $filePath;

  public function __construct($scenario = '')
  {
    parent::__construct($scenario);

    $this->filePath = GlobalConfig::instance()->rootPath.'/robots.txt';

    if( !file_exists($this->filePath) )
      $this->createRobotsTxt();
  }

  public function saveData($data)
  {
    if( $this->isAllowedEdit() )
      file_put_contents($this->filePath, $data);
  }

  public function getData()
  {
    return file_get_contents($this->filePath);
  }

  public function isAllowedEdit()
  {
    $gitIgnore = file_get_contents(GlobalConfig::instance()->rootPath.'/.gitignore');
    if( preg_match('/robots.txt/', $gitIgnore) )
      return true;

    return false;
  }

  protected function createRobotsTxt()
  {
    $defaultData =  [
      'User-agent: *',
      'Disallow: /'
    ];
    $this->saveData(implode(PHP_EOL, $defaultData));
  }
}