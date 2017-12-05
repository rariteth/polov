<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components\yiiElasticSearchExtended;

use \YiiElasticSearch\DocumentInterface;

class Connection extends \YiiElasticSearch\Connection
{
  public $baseUrl = "http://elastic:9200/";

  public function getMapping($index)
  {
    $client = $this->getClient();
    $request = $client->get($index.'/_mapping');

    return $this->perform($request, false);
  }

  public function putMapping($index, $type, $properties, $settings = [])
  {
    $client = $this->getClient();

    $settings = array_merge($settings, ['index' => [
      'max_result_window' => 100000,
      'number_of_shards' => 1,
      'number_of_replicas' => 0
    ]]);

    $data = [
      'settings' => $settings,
      'mappings' => [
        $type => [
          'properties' => $properties
        ]
      ]
    ];

    $request = $client->put($index, ["Content-type" => "application/json"])->setBody(json_encode($data));

    return $this->perform($request, false);
  }

  public function search(\YiiElasticSearch\Search $search)
  {
    $query = json_encode($search->toArray());
    $url = array();
    if( $search->index )
      $url[] = $this->indexPrefix.$search->index;
    if( $search->type )
      $url[] = $search->type;

    $url[] = "_search";
    $url = implode("/", $url);

    $client = $this->getClient();
    $request = $client->post($url, null, $query);
    $response = $this->perform($request);

    return new ResultSet($search, $response);
  }

  /**
   * @param DocumentInterface[] $documents
   * @param bool|false $async
   *
   * @return \Guzzle\Http\Message\Response|mixed
   * @throws \CException
   */
  public function multiIndex(array $documents, $async = false)
  {
    $client = $async ? $this->getAsyncClient() : $this->getClient();

    $bulk = '';
    foreach($documents as $document)
    {
      $bulk .= json_encode(['index' => ['_index' => $document->getIndex(), '_type' => $document->getType(), '_id' => $document->getId()]])."\n";
      $bulk .= json_encode($document->getSource())."\n";
    }

    $request = $client->put('_bulk')->setBody($bulk);

    return $this->perform($request, $async);
  }

  public function setAlias($index, $alias)
  {
    $client = $this->getClient();
    $request = $client->put($index.'/_alias/'.$alias);

    return $this->perform($request, false);
  }

  public function aliases(array $actions)
  {
    $client = $this->getClient();
    $request = $client->post('_aliases')->setBody(json_encode(['actions' => $actions]));

    return $this->perform($request, false);
  }

  public function reindex($sourceIndex, $destinationIndex)
  {
    $client = $this->getClient();
    $request = $client->post('_reindex')->setBody(json_encode([
      'source' => ['index' => $sourceIndex],
      'dest' => ['index' => $destinationIndex]
    ]));

    return $this->perform($request, false);
  }

  public function getIndexByAlias($alias)
  {
    $client = $this->getClient();
    $request = $client->get($alias.'/_alias');

    return $this->perform($request, false);
  }
}