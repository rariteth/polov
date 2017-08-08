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
      if(count($row) !== 3 || empty($row[1])) {
        continue;
      }

      if(isset($row[0])) {
        Yii::app()->db->createCommand()->update('{{product}}', ['sync_id' => $row[1]], 'id = :id', [':id' => $row[0]]);
      } else {
        Yii::app()->db->createCommand()->update('{{product}}', ['sync_id' => $row[1]], 'articul = :articul', [':articul' => $row[2]]);
      }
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