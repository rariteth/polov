<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class Warehouse
{
  //Главный (SP)
  const SYNC_ID_MAIN_SP = '02ed1431-63a0-11e1-addf-002421e58cde';

  //Поставщики (сторонние поставщики)
  const SYNC_ID_THIRD_PARTY_VENDORS = '7053fa6d-7add-11e4-80fc-448a5b5dd583';

  //Орджоникидзе
  const SYNC_ID_ORDZHONIKIDZE = '9268befa-00ba-11e2-ae21-002421e58cde';

  //Главный (MS)
  const SYNC_ID_MAIN_MS = '9eda914f-0e0b-11e5-8113-448a5b5dd583';

  //Братиславская
  const SYNC_ID_BRATISLAVSKAYA = 'b3ce1f12-4d76-11e6-811e-448a5b5dd583';

  protected $id;

  protected $siteName;

  protected $name;

  protected $showOnUserTable;

  public function __construct($id, $name, $siteName = '', $showOnUserTable = 0)
  {
    $this->id = $id;
    $this->name = $name;
    $this->siteName = $siteName;
    $this->showOnUserTable = $showOnUserTable;
  }

  public function getId()
  {
    return $this->id;
  }

  public function getName()
  {
    return $this->name;
  }

  public function getSiteName()
  {
    return !empty($this->siteName) ? $this->siteName : $this->getName();
  }

  public function isShowOnUserTable()
  {
    return $this->showOnUserTable;
  }
}