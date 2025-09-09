<?php
require __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\MVC\Model\BaseModel;
use Joomla\CMS\Table\Table;
use Predis\Client as PredisClient;

const INFOR_API_CLIENT_ID = "5c57ee5487e061360af4";
const INFOR_CLIENT_SECRET = "23d1961e13a7fbd6d347d37d2a1b118d4e1976dc0c6ee3c3d227eccce16fc401";
const INFOR_CLIENT_BASE_URL = "https://ksbinc-kongapi.ksbusa.com/api";

class KsbComponentModelInfor extends BaseDatabaseModel {
    function __construct() {
        parent::__construct();
        $this->tokenTable = $this->_createTable("ApiToken", "KsbComponentTable");

    }

    public function getInventoryList($product_code, $pump_code, $motor_code) {
        $token = $this->getOrRefreshAuthToken();
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => "Bearer $token"
        ];
        $url = INFOR_CLIENT_BASE_URL . '/inventory-list?product_code=' . urlencode($product_code);
        if ($pump_code !== null) {
            $url .= '&pump=' . urlencode($pump_code);
        }
        if ($motor_code !== null) {
            $url .= '&motor=' . urlencode($motor_code);
        }
        $request = new Request('GET', $url, $headers);
        $res = $client->sendAsync($request)->wait();
        return $res->getBody();
    }

    private function refreshAuthToken() {
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/x-www-form-urlencoded'
        ];
        $options = [
            'form_params' => [
                'client_id' => INFOR_API_CLIENT_ID,
                'client_secret' => INFOR_CLIENT_SECRET,
                'grant_type' => 'client_credentials'
            ]];
        $request = new Request('POST', 'https://ksbinc-kongapi.ksbusa.com/api/oauth2/token', $headers);
        $res = $client->sendAsync($request, $options)->wait();
        $token = json_decode($res->getBody());
        return $token;
    }

    private function getOrRefreshAuthToken() {
        $tokenRow = $this->tokenTable->load(['api_name' => 'inforApi']);
        if ($tokenRow) {
            $expiryTime = strtotime($this->tokenTable->expiry);
            $currentTime = time();
            if ($expiryTime > ($currentTime + 60)) {
                return $this->tokenTable->token;
            }
        }
        $tokenResponse = $this->refreshAuthToken();

        $this->tokenTable->bind(array(
            "api_name" => "inforApi",
            "token" => $tokenResponse->access_token,
            "expiry" => date('c', time() + $tokenResponse->expires_in), // ISO timestamp of when token expires
        ));
        $this->tokenTable->check();
        $this->tokenTable->store();
        $this->tokenTable->load(['api_name' => 'inforApi']);
        if ($this->tokenTable->getError()) {
            throw new Exception("error refreshing token: " . $this->tokenTable->getError());
        }
        return $this->tokenTable->token;
    }

    function getStockInfoForItems($items) {
        $token = $this->getOrRefreshAuthToken();
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => "Bearer $token"
        ];

        $body = json_encode(array("items" => $items));
        $request = new Request('POST', 'https://ksbinc-kongapi.ksbusa.com/api/stock-info', $headers, $body);
        $res = $client->sendAsync($request)->wait();
        return $res->getBody();
    }

    function testCall() {
        $token = $this->getOrRefreshAuthToken();
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => "Bearer $token"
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
