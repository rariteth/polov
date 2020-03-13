<?php

namespace argilla\modules\jsBuilder\components;

use argilla\core\filesystem\FileSystem;

class JsBuilder
{
  private $fileSystem;

  private $basePath;
  /**
   * JsBuilder constructor.
   */
  public function __construct()
  {
    $this->fileSystem = new FileSystem();
    $this->basePath = \GlobalConfig::instance()->rootPath;
  }

  public function getScriptList($maskList): array
  {
    $this->setBasePath($maskList);
    $this->fillSubDirList($maskList);

    return $this->createFileList($maskList);
  }

  public function getScripUrlList($maskList)
  {
    return array_map(function ($file) {
      return str_replace($this->basePath, '', $file);
    }, $this->getScriptList($maskList));
  }

  private function fillSubDirList(&$pathList): void
  {
    $fullPathList = [];

    foreach($pathList as $index => $path)
    {
      if( !preg_match('/(.*)(\/\*\*\/)(.*)/', $path, $match) )
      {
        $fullPathList[$path] = $path;
        continue;
      }

      $suffix = isset($match[3]) ? '/'.$match[3] : '';
      $dirList = $this->fileSystem->getDirectoryListRecursive($match[1]);
      natsort($dirList);

      array_walk($dirList, function ($dir) use ($suffix, &$fullPathList) {
        $mask = $dir.$suffix;
        $fullPathList[$mask] = $mask;
      });
    }

    $pathList = $fullPathList;
  }

  private function createFileList($pathList) : array
  {
    $fileList = [];

    foreach($pathList as $mask)
    {
      if( !preg_match('/(.*)(\*)/', $mask, $match) )
      {
        $fileList[$mask] = $mask;
      }

      $list = glob($mask);
      natsort($list);

      $this->mergeFileLists($fileList, $list);
    }

    return $fileList;
  }

  private function setBasePath(&$list): void
  {
    $list = array_map(function ($item) {
      return $this->basePath.'/'.ltrim($item, '/');
    }, $list);
  }

  private function mergeFileLists(&$list1, $list2): void
  {
    array_walk($list2, function ($file) use (&$list1) {
      $list1[$file] = $file;
    });
  }
}