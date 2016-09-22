<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CommerceMLContractor implements IXmlDocument
{
  protected $contractor;

  public function __construct(Contractor $contractor)
  {
    $this->contractor = $contractor;
  }

  public function writeXml(XMLWriterComponent $writer)
  {
    $writer->startElement('Контрагенты');
    $writer->startElement('Контрагент');

    $writer->writeElement(new XmlElement('Ид', $this->contractor->getId()));
    $writer->writeElement(new XmlElement('Наименование', $this->contractor->name));
    $writer->writeElement(new XmlElement('ПолноеНаименование', $this->contractor->fullName));
    $this->writeContractorAddress($writer);

    $this->writeContractorContacts($writer);
    $writer->writeElement(new XmlElement('Роль', $this->contractor->role));
    $writer->endElement();
    $writer->endElement();
  }

  protected function writeContractorAddress(XMLWriterComponent $writer)
  {
    $writer->startElement('АдресРегистрации');
    $writer->writeElement(new XmlElement('Представление', $this->contractor->address));
    $writer->endElement();
  }

  protected function writeContractorContacts(XMLWriterComponent $writer)
  {
    $writer->startElement('Контакты');
    $this->writePhone($writer);
    $this->writeEmail($writer);
    $writer->endElement();
  }

  protected function writePhone(XMLWriterComponent $writer)
  {
    if( empty($this->contractor->phone) )
      return;

    $writer->startElement('Контакт');
    $writer->writeElements(XmlElementList::createByArray([
      'Тип' => 'Телефон рабочий',
      'Значение' => $this->contractor->phone
    ]));
    $writer->endElement();
  }

  protected function writeEmail(XMLWriterComponent $writer)
  {
    if( empty($this->contractor->email) )
      return;

    $writer->startElement('Контакт');
    $writer->writeElements(XmlElementList::createByArray([
      'Тип' => 'Электронная почта',
      'Значение' => $this->contractor->email
    ]));
    $writer->endElement();
  }
}