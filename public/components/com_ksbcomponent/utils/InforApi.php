<?php
require __DIR__.'/../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\MVC\Model\BaseModel;
use Joomla\CMS\Table\Table;
use Predis\Client as PredisClient;

const INFOR_API_CLIENT_ID = "NONEYET";
const INFOR_CLIENT_SECRET = "NONETYET";
const INFOR_CLIENT_BASE_URL = "https://ksbinc-kongapi.ksbusa.com/api";

class InforApi extends BaseDatabaseModel {
    function __construct() {
        parent::__construct();
        $this->app = JFactory::getApplication();
        $this->tokenTable = $this->_createTable("ApiToken", "KsbComponentTable");
    }

    private function getAuthToken() {
        $tokenTable = $this->Table::getInstance('ApiToken', 'KsbComponentTable');
        $tokenRow = $tokenTable->get('asdf');
        print_r($tokenRow);
    }

    function testCall() {
        return $this->getAuthToken();
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer qQsp76oxY8C8Vjlu7YW4LJrcpkvrp3CU'
        ];
        $body = '{
  "items": [
    {
      "itemId": 1,
      "productId": "00129272",
      "quantity": "1",
      "unit": "PCE"
    },
    {
      "itemId": 2,
      "productId": "01529363",
      "quantity": "1",
      "unit": "PCE"
    },
    {
      "itemId": 3,
      "productId": "44444444",
      "quantity": "1",
      "unit": "PCE"
    }
  ]
}';
        $request = new Request('POST', 'https://ksbinc-kongapi.ksbusa.com/api/stock-info', $headers, $body);
        $res = $client->sendAsync($request)->wait();
        return $res->getBody();

    }
    function getStockInfoForIdents($idents) {

    }
}
