<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.exception.*');
Yii::import('frontend.extensions.argillaImport.components.exceptions.*');
Yii::import('frontend.extensions.argillaImport.components.abstracts.AbstractImportWriter');

Yii::import('frontend.extensions.argillaImport.importNewsFromCsv.config.*');

/**
 * Class NewsWriter
 * @property string $sourcePath
 */
class NewsWriter extends AbstractLogClass
{

}