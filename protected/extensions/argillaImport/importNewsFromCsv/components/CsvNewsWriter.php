<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.writer.*');
Yii::import('frontend.share.exception.*');

class CsvNewsWriter extends AbstractWriter
{
  /**
   * @var DaoNewsBehavior
   */
  protected $daoNews;

  protected $outputPath;

  protected $previews;

  /**
   * @var EPhpThumb
   */
  protected $phpThumb;

  public function init()
  {
    $this->daoNews = new DaoNewsBehavior();
    $this->daoNews->init();

    $this->outputPath = ImportHelper::createPath(GlobalConfig::instance()->rootPath, 'f/news');
    $this->previews = array(
      'origin' => array(4500, 4500),
      'big' => array(600, 460),
      'pre' => array(250, 190),
    );

    $this->phpThumb = Yii::createComponent(array(
      'class' => 'ext.phpthumb.EPhpThumb',
      'options' => array(
        'jpegQuality' => 95,
      ),
    ));

    $this->phpThumb->init();
  }

  protected function prepareData(array $data)
  {

    return $data;
  }

  protected function writeItem(array $itemData)
  {
    $this->saveNews($itemData);


  }

  protected function saveNews($itemData)
  {
    if( !($sectionData = $this->daoNews->getSectionByAttributes(array('name' => $itemData['section_id']), true)) )
    {
      $sectionId = $this->daoNews->insertSection(array(
        'name' => $itemData['section_id'],
        'url' => Utils::translite($itemData['section_id']),
        'visible' => 1
      ));
    }
    else
    {
      $sectionId = $sectionData['id'];
    }
    $itemData['section_id'] = $sectionId;

    if( file_exists($itemData['img']) )
    {
      $imageContainer = new ImageContainer();
      $imageContainer->setImage($itemData['img']);
      $file = $imageContainer->getImage();
      $newFileName = $imageContainer->getNormalizeName();
      $itemData['img'] = $newFileName;
      $this->createImages($file, $newFileName);
    }
    else
    {
      $itemData['img'] = '';
    }

    $this->daoNews->insertNews($itemData);
  }

  protected function createImages($file, $newFileName)
  {
    foreach($this->previews as $preview => $sizes)
    {
      $newPath = $this->createFilePath($preview, $newFileName);
      /**
       * @var EThumbnail $thumb
       */
      try
      {
        $thumb = $this->phpThumb->create($file);
        $thumb->resize($sizes[0], $sizes[1]);
        $thumb->save($newPath);
        chmod($newPath, 0775);
      }
      catch(Exception $e)
      {
        $this->logger->warning($e->getMessage());
      }
    }
  }

  protected function createFilePath($preview, $fileName)
  {
    $fullFileName = ($preview === 'origin' ? "" : $preview.'_').$fileName;

    return ImportHelper::createPath($this->outputPath, $fullFileName);
  }

  public function report()
  {

  }
}