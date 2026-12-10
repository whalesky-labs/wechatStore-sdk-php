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

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;

final class HttpClientFactory
{
    private const MAX_POOL_SIZE = 32;

    /** @var array<string, ClientInterface> */
    private static array $clientPool = [];

    /** @param array<string, mixed> $options */
    public static function create(array $options): ClientInterface
    {
        if (! RuntimeMode::canReuseClient()) {
            return new Client($options);
        }

        $cacheKey = hash('sha256', serialize($options));
        if (! isset(self::$clientPool[$cacheKey])) {
            if (count(self::$clientPool) >= self::MAX_POOL_SIZE) {
                array_shift(self::$clientPool);
            }

            self::$clientPool[$cacheKey] = new Client($options);
        }

        return self::$clientPool[$cacheKey];
    }

    public static function clearPool(): void
    {
        self::$clientPool = [];
    }
}
