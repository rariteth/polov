<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\elasticSearch\common\components\yiiElasticSearchExtended;

use Yii;
use \YiiElasticSearch\DocumentInterface;

class Connection extends \YiiElasticSearch\Connection
{
  protected $lastSearchQuery = '';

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
    $this->lastSearchQuery = $query;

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

  /**
   * Perform a http request and return the response
   *
   * @param \Guzzle\Http\Message\RequestInterface $request the request to preform
   * @param bool $async whether or not to perform an async request
   *
   * @return \Guzzle\Http\Message\Response|mixed the response from elastic search
   * @throws \Exception
   */
  public function perform(\Guzzle\Http\Message\RequestInterface $request, $async = false)
  {
    try
    {
      $profileKey = null;
      if( $this->enableProfiling )
      {
        $profileKey = __METHOD__.'('.$request->getUrl().')';
        if( $request instanceof \Guzzle\Http\Message\EntityEnclosingRequest )
          $profileKey .= " ".$request->getBody();
        Yii::beginProfile($profileKey);
      }
      $response = $async ? $request->send() : json_decode($request->send()->getBody(true), true);
      Yii::trace("Sent request to '{$request->getUrl()}'", 'application.elastic.connection');
      if( $this->enableProfiling )
        Yii::endProfile($profileKey);

      return $response;
    }
    catch(\Guzzle\Http\Exception\BadResponseException $e)
    {
      $body = $e->getResponse()->getBody(true);
      if( ($msg = json_decode($body)) !== null && isset($msg->error) )
      {
        $this->createErrorMessage($msg);
      }
      else
      {
        throw new \CException($e);
      }
    }
    catch(\Guzzle\Http\Exception\ClientErrorResponseException $e)
    {
      throw new \CException($e->getResponse()->getBody(true));
    }
  }

  protected function createErrorMessage(\stdClass $msg)
  {
    $errorMessage = [];

    if ( is_object($msg->error))
    {
      $errorMessage[] = 'Возникла ошибка связанная с elasticSearch. Попробуйте произвести переиндексацию!';
      $errorMessage[] = 'Error message: '.$msg->error->reason;

      if( isset($msg->error->root_cause) && is_array($msg->error->root_cause) )
      {
        foreach($msg->error->root_cause as $error)
        {
          $errorMessage[] = $error->reason;
        }
      }
    }
    else
    {
      $errorMessage[] = 'Error: '.$msg->error;
    }

    $errorMessage[] = 'LastQuery: '.$this->lastSearchQuery;

    throw new \CException(implode("\n", $errorMessage));
  }
}