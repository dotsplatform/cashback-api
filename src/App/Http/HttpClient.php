<?php
/**
 * Description of HttpClient.php
 * @copyright Copyright (c) MISTER.AM, LLC
 * @author    Liuba Kalyta <kalyta@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\Http;

use Dotsplatform\CashbackApi\Http\Exception\InvalidParamsDataException;
use Dotsplatform\CashbackApi\Http\Exception\ServerErrorException;
use Dotsplatform\CashbackApi\Http\Exception\UnprocessableEntityException;
use \GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ClientException;
use Dotsplatform\CashbackApi\Http\Exception\NotFoundException;
use Psr\Http\Message\ResponseInterface;

abstract class HttpClient
{
    private const INTERNAL_GATEWAY_TOKEN_HEADER = 'X-Internal-Gateway-Token';

    /*
     * Without a timeout Guzzle waits for the cashback service forever: a hung connection or gateway would hold the
     * caller's request or job until its Lambda limit. Defaults are used when the consumer's config has no value
     * (a published config/cashback.php from an older SDK version does not have these keys).
     */
    private const float DEFAULT_CONNECT_TIMEOUT_SECONDS = 2.0;

    private const float DEFAULT_TIMEOUT_SECONDS = 5.0;

    protected string $serviceHost;

    protected string $gatewayToken;
    protected GuzzleClient $client;

    public function __construct()
    {
        $this->serviceHost = config('cashback.cashback-server.url');
        $this->gatewayToken = $this->resolveGatewayToken();
    }

    private function resolveGatewayToken(): string
    {
        $token = config('cashback.cashback-server.token');
        if (!is_string($token)) {
            return '';
        }

        return $token;
    }

    protected function makeClient(): GuzzleClient
    {
        if (!isset($this->client)) {
            $this->client = new GuzzleClient(
                [
                    'base_uri' => $this->serviceHost,
                    'connect_timeout' => $this->getConnectTimeoutSeconds(),
                    'timeout' => $this->getTimeoutSeconds(),
                    'headers' => [
                        'Accept' => 'application/json',
                        self::INTERNAL_GATEWAY_TOKEN_HEADER => $this->gatewayToken,
                    ]
                ]
            );
        }

        return $this->client;
    }

    private function getConnectTimeoutSeconds(): float
    {
        return $this->getSecondsConfig(
            'cashback.cashback-server.connect_timeout_seconds',
            self::DEFAULT_CONNECT_TIMEOUT_SECONDS,
        );
    }

    private function getTimeoutSeconds(): float
    {
        return $this->getSecondsConfig(
            'cashback.cashback-server.timeout_seconds',
            self::DEFAULT_TIMEOUT_SECONDS,
        );
    }

    /**
     * Zero means "no timeout" for Guzzle, so a missing, empty or non-positive value falls back to the default.
     */
    private function getSecondsConfig(string $key, float $defaultSeconds): float
    {
        $configuredSeconds = config($key);
        if (!is_numeric($configuredSeconds)) {
            return $defaultSeconds;
        }

        $seconds = (float) $configuredSeconds;
        if ($seconds <= 0) {
            return $defaultSeconds;
        }

        return $seconds;
    }

    protected function get($uri, $params = []): ?array
    {
        $client = $this->makeClient();
        $response = $client->get($uri, $params);
        $statusCode = $response->getStatusCode();
        if ($statusCode == 404) {
            return null;
        }
        return json_decode((string)$response->getBody(), true);
    }

    /**
     * @param string $uri
     * @param array|null $body
     * @param array $params
     * @return array|null
     * @throws InvalidParamsDataException
     * @throws NotFoundException
     * @throws ServerErrorException
     * @throws UnprocessableEntityException
     */
    protected function post(string $uri, array $body = null, $params = []): ?array
    {
        $client = $this->makeClient();
        $params = $this->prepareRequestBody($body, $params);

        try {
            $response = $client->post($uri, $params);
        } catch (ClientException $e) {
            $this->parseResponseStatus($e->getResponse());
        }
        $responseBody = (string) $response->getBody();
        return json_decode($responseBody, true);
    }

    /**
     * @param string $uri
     * @param array|null $body
     * @param array $params
     * @return array|null
     * @throws InvalidParamsDataException
     * @throws NotFoundException
     * @throws ServerErrorException
     * @throws UnprocessableEntityException
     */
    protected function patch(string $uri, array $body = null, $params = []): ?array
    {
        $client = $this->makeClient();

        if (!is_null($body)) {
            if (!empty($params['json'])) {
                $params['json'] = $body;
            }
        }

        try {
            $response = $client->patch($uri, $params);
        } catch (ClientException $e) {
            $this->parseResponseStatus($e->getResponse());
        }

        $responseBody = (string)$response->getBody();
        return json_decode($responseBody, true);
    }

    /**
     * @param string $uri
     * @param array|null $body
     * @param array $params
     * @return array|null
     * @throws InvalidParamsDataException
     * @throws NotFoundException
     * @throws ServerErrorException
     * @throws UnprocessableEntityException
     */
    protected function put(string $uri, array $body = null, $params = []): ?array
    {
        $client = $this->makeClient();
        $params = $this->prepareRequestBody($body, $params);

        try {
            $response = $client->put($uri, $params);
        } catch (ClientException $e) {
            $response = $e->getResponse();
        }

        $this->parseResponseStatus($response);

        $responseBody = (string) $response->getBody();
        return json_decode($responseBody, true);
    }

    /**
     * @param string $uri
     * @param array $params
     * @throws InvalidParamsDataException
     * @throws NotFoundException
     * @throws ServerErrorException
     * @throws UnprocessableEntityException
     */
    protected function delete(string $uri, array $params = []): void
    {
        $client = $this->makeClient();
        try {
            $response = $client->delete($uri, $params);
        } catch (ClientException $e) {
            $response = $e->getResponse();
        }

        $this->parseResponseStatus($response);
    }

    /**
     * @param ResponseInterface $response
     * @throws InvalidParamsDataException
     * @throws NotFoundException
     * @throws ServerErrorException
     * @throws UnprocessableEntityException
     */
    protected function parseResponseStatus(ResponseInterface $response)
    {
        if ($response->getStatusCode() < 400) {
            return;
        }
        if ($response->getStatusCode() == 400) {
            throw new InvalidParamsDataException(json_decode($response->getBody(), true));
        }
        if ($response->getStatusCode() == 422) {
            throw new UnprocessableEntityException(json_decode($response->getBody(), true));
        }
        if ($response->getStatusCode() == 404) {
            throw new NotFoundException(json_decode($response->getBody(), true));
        }
        if ($response->getStatusCode() > 400 && $response->getStatusCode() < 500) {
            throw new InvalidParamsDataException(json_decode($response->getBody(), true));
        }
        throw new ServerErrorException(json_decode($response->getBody(), true));
    }

    private function prepareRequestBody(?array $body, array $params): array
    {
        if (!is_null($body)) {
            if (!empty($params['multipart'])) {
                $params['multipart'] = $body;
            } else if (!empty($params['json'])) {
                $params['json'] = $body;
            } else {
                $params['form_params'] = $body;
            }
        }
        return $params;
    }

}