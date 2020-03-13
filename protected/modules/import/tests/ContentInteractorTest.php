<?php

namespace argilla\modules\import\tests;

use argilla\modules\merlion\ContentDataProvider;
use argilla\modules\merlion\DataConverter;
use argilla\modules\merlion\MerlionDataSource;
use argilla\modules\import\ContentInteractor;
use argilla\modules\import\DataWriter;
use argilla\modules\import\ImportMediator;
use PHPUnit\Framework\TestCase;

class ContentInteractorTest extends TestCase
{
  public function testRun()
  {
    $importMediator = new ImportMediator();

    $merlionDataSource = new MerlionDataSource($importMediator);
    $argillaDataConverter = new DataConverter($importMediator);
    $argillaDataWriter = new DataWriter($importMediator);

    $importMediator->setDataSource($merlionDataSource);
    $importMediator->setDataConverter($argillaDataConverter);
    $importMediator->setDataDestination($argillaDataWriter);

    $merlionDataSource->run();

/*    $contendDataProvider = new ContentDataProvider();
    $interactor = new ContentInteractor($contendDataProvider);
    $interactor->run();*/
  }
}
