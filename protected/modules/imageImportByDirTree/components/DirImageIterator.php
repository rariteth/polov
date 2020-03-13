<?php

namespace argilla\modules\imageImportByDirTree\components;

use RecursiveIteratorIterator, RecursiveDirectoryIterator;
use RuntimeException;
use Generator;

class DirImageIterator
{
  private $startPath;

  public function createJoinedList($startPath, $returnRelativeFilePath = false, $delimiter)
  {
    return $this->create($startPath, $returnRelativeFilePath, $delimiter);
  }

  public function createSeparatedList($startPath, $returnRelativeFilePath = false)
  {
    return $this->create($startPath, $returnRelativeFilePath, null);
  }

  /**
   * @param $startPath
   * @param bool $returnRelativeFilePath
   * @param $joinDelimiter
   *
   * @return Generator
   */
  private function create($startPath, $returnRelativeFilePath = false, $joinDelimiter)
  {
    $this->checkAndSetStartPath($startPath);
    return $this->createIterator($returnRelativeFilePath, $joinDelimiter);
  }

  /**
   * @param $returnRelativeFilePath
   * @param $joinDelimiter
   *
   * @return Generator
   */
  private function createIterator($returnRelativeFilePath, $joinDelimiter)
  {
    $iterator = new RecursiveIteratorIterator(
      new RecursiveDirectoryIterator(
        $this->startPath,
        RecursiveDirectoryIterator::SKIP_DOTS
        | RecursiveDirectoryIterator::FOLLOW_SYMLINKS
      ),
      RecursiveIteratorIterator::CHILD_FIRST
    );

    $fileList = [];

    foreach($iterator as $iteratorFilePath => $fileInfo)
    {
      /** @var \SplFileInfo $fileInfo */
      if( $fileInfo->isFile() )
      {
        $fileList[] = $iteratorFilePath;
      }
      else if( !empty($fileList) )
      {
        $idFromDirectory = $fileInfo->getBasename();
        $formattedFileList = $this->formatFileList($fileList, $returnRelativeFilePath);

        if( !is_null($joinDelimiter) )
        {
          yield [$idFromDirectory, implode($joinDelimiter, $formattedFileList)];
        }
        else
        {
          $firstFile = true;
          foreach($formattedFileList as $filePath)
          {
            yield  [$idFromDirectory, $filePath, $firstFile];

            if( $firstFile )
              $firstFile = false;
          }
        }

        $fileList = [];
      }
    }
  }

  private function formatFileList($fileList, $returnRelativeFilePath)
  {
    natcasesort($fileList);
    $formattedFileList = [];

    foreach($fileList as $index => $filePath)
    {
      if( $returnRelativeFilePath )
        $filePath = trim(str_replace($this->startPath, '', $filePath), '/');

      $formattedFileList[] = $filePath;
    }

    return $formattedFileList;
  }

  private function checkAndSetStartPath($startPath)
  {
    if( !file_exists($startPath) )
      throw new RuntimeException('Директория '.$startPath.' не существует');

    if( !is_dir($startPath) )
      throw new RuntimeException('Путь '.$startPath.' не является директорией');

    $this->startPath =  $startPath;
  }
}