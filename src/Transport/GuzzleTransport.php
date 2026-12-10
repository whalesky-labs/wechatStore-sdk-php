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

namespace WechatStoreSdk\Transport;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use WechatStoreSdk\Exception\TransportException;

final class GuzzleTransport implements TransportInterface
{
    public function __construct(private readonly ClientInterface $client) {}

    public function send(string $method, string $url, array $options = []): array
    {
        try {
            $response = $this->client->request($method, $url, $options + ['http_errors' => false]);
        } catch (GuzzleException $exception) {
            throw new TransportException($exception->getMessage(), 0, $exception);
        }

        return [
            'status' => $response->getStatusCode(),
            'headers' => $response->getHeaders(),
            'body' => (string) $response->getBody(),
        ];
    }
}
