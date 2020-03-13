<?php

namespace argilla\core\filesystem;

class FileSystemChangeDetector
{
  private $fileSystem;

  private $path;

  private $hashPath;

  public function __construct(string $dir)
  {
    $this->fileSystem = new \argilla\core\filesystem\FileSystem();
    $this->path = \GlobalConfig::instance()->rootPath.'/'.ltrim($dir, '/');
    $this->hashPath = \GlobalConfig::instance()->rootPath.'/protected/runtime/dir_hash/.dir_hash_'.strtr(mb_strtolower(ltrim($dir, '/')), ['/' => '_']);
  }

  public function isChanged()
  {
    $createdHash = $this->createDirHash($this->path);
    $readHash = $this->readDirHash();

    return $createdHash !== $readHash;
  }

  private function createDirHash($path)
  {
    $data = [];

    $fileCount = 0;
    foreach($this->fileSystem->getFileListRecursiveIterator($path) as $file)
    {
      $hashData = [
        $file->getCTime(),
        $file->getMTime(),
        $file->getSize(),
        $file->getRealPath()
      ];

      $data[] = implode('_', $hashData);
      $fileCount++;
    }

    $data[] = $fileCount;

    return md5(serialize($data));
  }

  private function readDirHash(): string
  {
    $data = '';
    if( file_exists($this->hashPath) )
      $data = file_get_contents($this->hashPath);

    return $data;
  }

  public function saveDirHash()
  {
    try
    {
      $this->createHashDir();
      $newCreated = !file_exists($this->hashPath);

      file_put_contents($this->hashPath, $this->createDirHash($this->path));

      if($newCreated)
        @chmod($this->hashPath, 0777);
    }
    catch(\Throwable $throwable)
    {

    }
  }

  private function createHashDir()
  {
    $dir = dirname($this->hashPath);
    if( !file_exists($dir) )
      \CFileHelper::createDirectory($dir);
  }
}