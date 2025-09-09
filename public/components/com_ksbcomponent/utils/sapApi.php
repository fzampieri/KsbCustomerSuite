<?php

require __DIR__.'/../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Predis\Client as PredisClient;

const SAP_API_CLIENT_ID = "vwZ6ZtjRMAoDubPUg3ZqVkAnhA34KhZg";
const SAP_CLIENT_SECRET = "SLz0npGI0N9N2pMq";
const SAP_CLIENT_BASE_URL = "https://ksb-qual.test02.apimanagement.eu10.hana.ondemand.com";


class SapApiToken {
    public $access_token;
    public $expires_in;

    // Constructor to initialize the properties
    public function __construct(string $access_token, int $expires_in) {
        $this->access_token = $access_token;
        $this->expires_in = $expires_in;
    }
}

class SapApi
{
    static function getTokenValue(): string {
        $redis = new PredisClient([
            'scheme'   => 'tcp',
            'host'     => 'redis_server',
            'port'     => 6379,
            'password' => '',
            'database' => 0,
        ]);
        if ($redis->exists('sap_api_auth_token')) {
            return $redis->get('sap_api_auth_token');
        } else {
            $token = self::refreshToken();
            $redis->set('sap_api_auth_token', $token->access_token);
            $redis->expire('sap_api_auth_token', $token->expires_in - 60);
            return $token->access_token;
        }
    }

    static function refreshToken(): SapApiToken
    {
        error_log("-----Refreshing SAP auth token");
        $authHeaderValue = base64_encode(SAP_API_CLIENT_ID . ":" . SAP_CLIENT_SECRET);
        $client = new Client();
        $headers = [
            'bypassTokenCache' => 'true',
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Authorization' => "Basic $authHeaderValue",
        ];
        $options = [
            'form_params' => [
                'grant_type' => 'client_credentials'
            ],
        ];
        $request = new Request('POST', SAP_CLIENT_BASE_URL . '/1/Security/OAuth/Token/issueToken', $headers);
        $res = $client->send($request, $options);
        $responseBody = $res->getBody()->getContents();
        $responseDict = json_decode($responseBody, true);
        if(!isset($responseDict['access_token'])) {
            throw new Exception("Unable to get token from SAP API. Response: " . print_r($responseDict, true));
        }
        return new SapApiToken($responseDict['access_token'], $responseDict['expires_in']);
    }

    private static function addDummyDrawing($responseBody) {
        if (sizeof($responseBody->d->drawing->results) == 0) {
            $responseBody->d->drawing->results = [
                [
                    "__metadata" => [
                        "id" => "https://SAP-CENTRAL-QUAL.INTERN.KSB.COM:443/sap/opu/odata/sap/ZES_ODATA_BOMFORSERIALNO_SRV/TechnicalDataSet(documentType='BTC',documentNumber='1234123412341234',documentPart='EN',documentVersion='02')",
                        "uri" => "https://SAP-CENTRAL-QUAL.INTERN.KSB.COM:443/sap/opu/odata/sap/ZES_ODATA_BOMFORSERIALNO_SRV/TechnicalDataSet(documentType='BTC',documentNumber='1234123412341234',documentPart='EN',documentVersion='02')",
                        "type" => "BOMforSerialno.TechnicalData"
                    ],
                    "documentType" => "BTC",
                    "documentNumber" => "1234123412341234",
                    "documentPart" => "EN",
                    "documentVersion" => "02",
                    "application" => "PDF",
                    "documentDescription" => "Exploded View"
                ]
            ];
        }
    }

    static function getBomBySerialNumber($serialNumber)
    {
        $tokenValue = self::getTokenValue();

        $client = new Client();
        $headers = [
            'Access_token' => $tokenValue,
            'Accept' => 'application/json',
        ];
        $request = new Request('GET', SAP_CLIENT_BASE_URL . "/1/I2C/BOMFORSERIALNO/SerialInfoSet(serialNumber='$serialNumber',year='2003',language='E',origin='',internal='')?\$expand=drawing,document,bom/component,bom/impeller", $headers);
        $response = $client->send($request);
        $responseBody = $response->getBody()->getContents();

        if ($response->getStatusCode() !== 200) {
            error_log("Error getting BOM from SAP API: " . $response->getStatusCode() );
            throw new Exception("Unable to get BOM from SAP API. Response: " . print_r($responseBody, true));
        }

        $response = json_decode($responseBody);
        if ($serialNumber == "997481684800020002") {
            self::addDummyDrawing($response);
        }
        return $response;
    }

    static function getTestBomResponse(): array {
        return json_decode(file_get_contents(__DIR__ . '/../test_data/sample_bom_response.json'), true);
    }

    static function getTestDrawingResponse(): array {
        return json_decode(file_get_contents(__DIR__ . '/../test_data/sample_drawing_response.json'), true);
    }

    static function getDrawingDocument($documentPath) {

        // hardcoded sample data for vegas conference
        // datasheet
        if ($documentPath === "/sap/opu/odata/sap/ZES_ODATA_BOMFORSERIALNO_SRV/TechnicalDataSet(documentType='BTC',documentNumber='4004606002000200',documentPart='EN',documentVersion='02')") {
            $testDrawingResponse = json_decode(file_get_contents(__DIR__ . '/../test_data/9974816848_sample_drawing_response.json'), true);
        }
        // exploded view drawing
        if ($documentPath === "/sap/opu/odata/sap/ZES_ODATA_BOMFORSERIALNO_SRV/TechnicalDataSet(documentType='BTC',documentNumber='1234123412341234',documentPart='EN',documentVersion='02')") {
            $testDrawingResponse = json_decode(file_get_contents(__DIR__ . '/../test_data/9974816848_exploded_view_response.json'), true);
        }

        if (!isset($testDrawingResponse['d']['fileStream'])) {
            throw new Exception("Document fetching not implemented yet.");
            throw new Exception("Key 'fileStream' not found in the response.");
        }
        $base64String = $testDrawingResponse['d']['fileStream'];
        $decodedFile = base64_decode($base64String);


        if ($decodedFile === false) {
            throw new Exception("Unable to decode base64 string.");
        }
        $documentNumber = $testDrawingResponse['documentNumber'];
        return $decodedFile;
    }

    static function getSerialNumberSearchResults($query) {
        $tokenValue = self::getTokenValue();
        $client = new Client();
        $headers = [
            'Access_token' => $tokenValue,
            'Accept' => 'application/json',
        ];
        $body = [
            'serialNumber' => $query,
            'description' => '',
            'page' => [
                'currentPage' => 0,
                'pageSize' => 20,
                'sort' => 'relevance'
            ]
        ];
        $options = [
            'headers' => $headers,
            'json' => $body
        ];
        $request = new Request('POST',
            SAP_CLIENT_BASE_URL . "/1/I2C/PARTIAL_SERIALNUMBER/search?lang=en&salesOrg=1000"
        );
        $response = $client->send($request, $options);
        $responseBodyDict = json_decode($response->getBody()->getContents(), true);

        if ($response->getStatusCode() !== 200) {
            error_log("Error getting SN search results from SAP API: " . $response->getStatusCode() );
            throw new Exception("Error getting SN search results from SAP API. Response: " . print_r($responseBodyDict, true));
        }

        return $responseBodyDict;
    }
}
