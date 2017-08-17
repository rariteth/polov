<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BCommandHandlerImportSyncId implements BCommandHandlerInterface
{
  public $map = [];

  public function handle(BCommand $command, $params = [])
  {
    foreach($this->products($command->file->getPath()) as $row) {
      if(count($row) < 2 || empty($row[0])) {
        continue;
      }

      Yii::app()->db->createCommand()->update('{{product}}', ['sync_id' => $row[1]], 'id = :id', [':id' => $row[0]]);
    }
  }

  private function products($path)
  {
    $reader = new SplFileObject($path);
    $reader->setFlags(SplFileObject::READ_CSV);
    $reader->seek(1);
    while( !$reader->eof() ) {
      yield array_map('trim', $reader->fgetcsv());
    }
  }
}