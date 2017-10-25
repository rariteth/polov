<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AssociationWidget extends CWidget
{
  /**
   * @var BActiveRecord|Assc
   */
  public $model;

  public $label = 'Состав сета';

  public function run()
  {
    if( !($associatedProducts = $this->getAssociatedProducts()) )
      return;

    $html = '';
    foreach($associatedProducts as $productData)
    {
      $properties = '';
      $properties .= ' вид: '.($productData['visible'] ? 'да' : 'нет');
      $properties .= ' наличие: '.($productData['dump'] === 1 ? 'да' : 'нет');

      $html .= $productData['name'].' ('.$productData['price'].$properties.')<br>';
    }

    echo '<tr class=""><th class=""><label>'.$this->label.'</label></th><td>'.$html.'</td></tr>';
  }

  private function getAssociatedProducts()
  {
    $associatedProductsIdList = [];

    foreach($this->model->associations as $association)
    {
      if( $association->dst !== 'BProduct' )
        continue;

      $associatedProductsIdList[] = $association->dst_id;
    }

    $daoProduct = new DaoProduct();
    $associatedProducts = $daoProduct->getProductsByAttributes(['id' => $associatedProductsIdList]);

    return $associatedProducts;
  }
}