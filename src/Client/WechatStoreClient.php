<?php

declare(strict_types=1);
/**
 * This file is part of WeChat Shop SDK for PHP.
 *
 * @link     https://github.com/whalesky-labs/wechatStore-sdk-php
 * @document https://developers.weixin.qq.com/doc/store/shop/dev_before/guide.html
 * @contact  westng
 * @license  MIT
 */

namespace WechatStoreSdk\Client;

use GuzzleHttp\ClientInterface;
use WechatStoreSdk\Exception\ApiException;
use WechatStoreSdk\Exception\ValidationException;
use WechatStoreSdk\Generated\ApiClientMethods;
use WechatStoreSdk\Transport\GuzzleTransport;
use WechatStoreSdk\Transport\TransportInterface;

final class WechatStoreClient
{
    use ApiClientMethods;

    /** @var null|array<string, array<string, mixed>> */
    private static ?array $apiMap = null;

    private readonly TransportInterface $transport;

    private readonly string $accessToken;

    private readonly string $baseUrl;

    /** @param array<string, mixed> $options */
    public function __construct(
        private readonly string $appId = '',
        private readonly string $appSecret = '',
        array $options = [],
        ?TransportInterface $transport = null,
        ?ClientInterface $httpClient = null,
    ) {
        $this->accessToken = (string) ($options['accessToken'] ?? $options['authorizerAccessToken'] ?? '');
        $this->baseUrl = rtrim((string) ($options['baseUrl'] ?? ''), '/');
        $this->transport = $transport ?? new GuzzleTransport($httpClient ?? HttpClientFactory::create([
            'connect_timeout' => (float) ($options['connectTimeout'] ?? 10),
            'timeout' => (float) ($options['timeout'] ?? 30),
            'headers' => ['User-Agent' => (string) ($options['userAgent'] ?? 'WechatStoreSdk-PHP/1.0')],
        ]));
    }

    /** @param array<int, mixed> $arguments */
    public function __call(string $name, array $arguments): PendingRequest
    {
        if ($arguments !== []) {
            throw new ValidationException(sprintf('API method [%s] does not accept arguments. Set parameters on the returned request.', $name));
        }

        $this->resolveApi($name);

        return new PendingRequest($this, $name);
    }

    public static function setRuntimeMode(string $mode): void
    {
        RuntimeMode::set($mode);
    }

    public static function getRuntimeMode(): string
    {
        return RuntimeMode::get();
    }

    public function appId(): string
    {
        return $this->appId;
    }

    public function appSecret(): string
    {
        return $this->appSecret;
    }

    /** @param array<string, mixed> $params */
    public function api(string $apiName, array $params = []): array
    {
        return $this->call($apiName, $params);
    }

    /** @param array<string, mixed> $params */
    public function call(string $apiName, array $params = [], ?string $requestClass = null): array
    {
        $api = $this->resolveApi($apiName);
        if ($requestClass !== null) {
            $request = new $requestClass();
            if (! $request instanceof RpcRequest) {
                throw new ValidationException(sprintf('API request class [%s] must extend %s.', $requestClass, RpcRequest::class));
            }
            $api['endpoint'] = ($this->baseUrl !== '' ? $this->baseUrl : 'https://api.weixin.qq.com') . $request->getUrl();
            $api['method'] = $request->getMethod();
        }
        $url = $this->resolveUrl((string) ($api['endpoint'] ?? ''));
        if ($url === '') {
            throw new ValidationException(sprintf('API [%s] has no parsed endpoint in the documentation manifest.', $apiName));
        }

        $queryNames = $this->parameterNames($api, '查询参数');
        $query = [];
        $body = $params;
        foreach ($queryNames as $name) {
            if (array_key_exists($name, $params)) {
                $query[$name] = $params[$name];
                unset($body[$name]);
            }
        }

        if (in_array('access_token', $queryNames, true) && ! isset($query['access_token'])) {
            if ($this->accessToken !== '') {
                $query['access_token'] = $this->accessToken;
            }
        }

        $options = ['query' => $query];
        if ($body !== []) {
            if (str_contains((string) ($api['endpoint'] ?? ''), '/upload')) {
                $options['multipart'] = $this->multipartParts($body);
            } else {
                $options['json'] = $body;
            }
        }

        $response = $this->transport->send((string) ($api['method'] ?? 'POST'), $url, $options);
        $decoded = json_decode($response['body'], true);
        if (! is_array($decoded)) {
            if ($response['status'] < 200 || $response['status'] >= 300) {
                throw new ApiException('WeChat API returned an HTTP error with a non-JSON response.', $response['status'], null);
            }

            return ['raw' => $response['body']];
        }

        if ((int) ($decoded['errcode'] ?? 0) !== 0) {
            throw new ApiException(
                (string) ($decoded['errmsg'] ?? 'WeChat API request failed.'),
                $decoded['errcode'] ?? null,
                isset($decoded['rid']) ? (string) $decoded['rid'] : null,
                $decoded,
            );
        }

        if ($response['status'] < 200 || $response['status'] >= 300) {
            throw new ApiException('WeChat API returned an HTTP error.', $response['status'], isset($decoded['rid']) ? (string) $decoded['rid'] : null, $decoded);
        }

        return $decoded;
    }

    /** @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function upload(string $apiName, string $filePath, array $params = [], string $fieldName = 'media'): array
    {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            throw new ValidationException(sprintf('Upload file [%s] does not exist or is not readable.', $filePath));
        }

        $params[$fieldName] = fopen($filePath, 'rb');

        return $this->call($apiName, $params);
    }

    /** @return array<string, mixed> */
    public function apiManifest(): array
    {
        $manifestPath = dirname(__DIR__, 2) . '/resources/api-manifest.json';
        $contents = file_get_contents($manifestPath);
        $manifest = $contents === false ? null : json_decode($contents, true);

        return is_array($manifest['apis'] ?? null) ? array_column($manifest['apis'], null, 'name') : [];
    }

    protected function createApiRequest(string $apiName, string $requestClass): PendingRequest
    {
        return new PendingRequest($this, $apiName, $requestClass);
    }

    /** @return array<string, mixed> */
    private function resolveApi(string $name): array
    {
        $map = self::loadApiMap();
        $entry = $map[strtolower($name)] ?? null;
        if ($entry === null) {
            throw new ValidationException(sprintf('Unknown WeChat Shop API [%s]. Check the official English interface name.', $name));
        }

        return $entry;
    }

    /** @return array<string, array<string, mixed>> */
    private static function loadApiMap(): array
    {
        if (self::$apiMap !== null) {
            return self::$apiMap;
        }

        $manifestPath = dirname(__DIR__, 2) . '/resources/api-manifest.json';
        $contents = file_get_contents($manifestPath);
        $manifest = $contents === false ? null : json_decode($contents, true);
        if (! is_array($manifest) || ! is_array($manifest['apis'] ?? null)) {
            throw new ValidationException('The WeChat Shop API manifest could not be loaded. Run composer docs:import.');
        }

        self::$apiMap = [];
        foreach ($manifest['apis'] as $entry) {
            if (isset($entry['name'])) {
                self::$apiMap[strtolower((string) $entry['name'])] = $entry;
                self::$apiMap[strtolower((string) ($entry['operation'] ?? $entry['name']))] = $entry;
            }
        }

        return self::$apiMap;
    }

    /** @param array<string, mixed> $api
     * @return list<string>
     */
    private function parameterNames(array $api, string $sectionPrefix): array
    {
        foreach (($api['schemas'] ?? []) as $heading => $fields) {
            if (! str_starts_with((string) $heading, $sectionPrefix) || ! is_array($fields)) {
                continue;
            }

            return array_values(array_map(
                static fn (array $field): string => (string) ($field['参数名'] ?? ''),
                array_filter($fields, static fn ($field): bool => is_array($field) && isset($field['参数名'])),
            ));
        }

        return [];
    }

    private function resolveUrl(string $documentedUrl): string
    {
        if ($this->baseUrl === '' || ! str_starts_with($documentedUrl, 'https://')) {
            return $documentedUrl;
        }

        $path = parse_url($documentedUrl, PHP_URL_PATH) ?: '/';

        return $this->baseUrl . $path;
    }

    /** @param array<string, mixed> $fields
     * @return list<array{name:string, contents:mixed, filename?:string}>
     */
    private function multipartParts(array $fields): array
    {
        $parts = [];
        foreach ($fields as $name => $value) {
            if (is_resource($value)) {
                $parts[] = ['name' => (string) $name, 'contents' => $value, 'filename' => basename(stream_get_meta_data($value)['uri'] ?? 'upload.bin')];
            } elseif (is_string($value) && is_file($value)) {
                $parts[] = ['name' => (string) $name, 'contents' => fopen($value, 'rb'), 'filename' => basename($value)];
            } else {
                $parts[] = ['name' => (string) $name, 'contents' => is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)];
            }
        }

        return $parts;
    }
}
