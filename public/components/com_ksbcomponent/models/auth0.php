<?php
require __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Table\Table;

class KsbComponentModelAuth0 extends BaseDatabaseModel {
    function __construct() {
        parent::__construct();
        $this->tokenTable = $this->_createTable("ApiToken", "KsbComponentTable");
    }

    private function refreshAuthToken() {
        $params = JComponentHelper::getParams('com_ksbcomponent');
        $auth0ClientSecret = $params->get('auth0_client_secret');
        $auth0ApiClientId = $params->get('auth0_api_client_id');
        $auth0Domain = $params->get('auth0_domain');
        $auth0Audience = $params->get('auth0_audience');
        
        if (!$auth0ClientSecret) {
            throw new Exception("auth0_client_secret not set. Please configure this in Administrator->System->Global Configuration->KsbComponent");
        }
        
        if (!$auth0ApiClientId) {
            throw new Exception("auth0_api_client_id not set. Please configure this in Administrator->System->Global Configuration->KsbComponent");
        }
        
        if (!$auth0Domain) {
            throw new Exception("auth0_domain not set. Please configure this in Administrator->System->Global Configuration->KsbComponent");
        }
        
        if (!$auth0Audience) {
            throw new Exception("auth0_audience not set. Please configure this in Administrator->System->Global Configuration->KsbComponent");
        }
        
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json'
        ];
        $body = json_encode([
            'client_id' => $auth0ApiClientId,
            'client_secret' => $auth0ClientSecret,
            'audience' => $auth0Audience,
            'grant_type' => 'client_credentials'
        ]);
        $request = new Request('POST', 'https://' . $auth0Domain . '/oauth/token', $headers, $body);
        $res = $client->sendAsync($request)->wait();
        $token = json_decode($res->getBody());
        return $token;
    }

    private function getOrRefreshAuthToken() {
        $tokenRow = $this->tokenTable->load(['api_name' => 'auth0Api']);
        if ($tokenRow) {
            $expiryTime = strtotime($this->tokenTable->expiry);
            $currentTime = time();
            if ($expiryTime > ($currentTime + 60)) {
                return $this->tokenTable->token;
            }
        }
        $tokenResponse = $this->refreshAuthToken();

        $this->tokenTable->bind(array(
            "api_name" => "auth0Api",
            "token" => $tokenResponse->access_token,
            "expiry" => date('c', time() + $tokenResponse->expires_in), // ISO timestamp of when token expires
        ));
        $this->tokenTable->check();
        $this->tokenTable->store();
        $this->tokenTable->load(['api_name' => 'auth0Api']);
        if ($this->tokenTable->getError()) {
            throw new Exception("error refreshing token: " . $this->tokenTable->getError());
        }
        return $this->tokenTable->token;
    }

    function sendVerificationEmail($auth0UserId) {
        $token = $this->getOrRefreshAuthToken();
        $params = JComponentHelper::getParams('com_ksbcomponent');
        $auth0Domain = $params->get('auth0_domain');
        
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => "Bearer $token"
        ];

        $body = json_encode(['user_id' => $auth0UserId]);
        $request = new Request('POST', 'https://' . $auth0Domain . '/api/v2/jobs/verification-email', $headers, $body);
        $res = $client->sendAsync($request)->wait();
        return $res->getBody();
    }

    function addApplicationMetadataToUser($auth0UserId, $metadataArray) {
        $token = $this->getOrRefreshAuthToken();
        $params = JComponentHelper::getParams('com_ksbcomponent');
        $auth0Domain = $params->get('auth0_domain');
        
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => "Bearer $token"
        ];

        $body = json_encode(['app_metadata' => $metadataArray]);
        $request = new Request('PATCH', 'https://' . $auth0Domain . '/api/v2/users/' . $auth0UserId, $headers, $body);
        $res = $client->sendAsync($request)->wait();
        return $res->getBody();
    }
} 