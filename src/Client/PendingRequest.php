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

use WechatStoreSdk\Exception\ValidationException;

final class PendingRequest
{
    /** @var array<string, mixed> */
    private array $params = [];

    public function __construct(
        private readonly WechatStoreClient $client,
        private readonly string $apiName,
        private readonly ?string $requestClass = null,
    ) {}

    /** @param array<string, mixed> $params */
    public function setParams(array $params): self
    {
        $this->params = $params;

        return $this;
    }

    /** @param array<string, mixed> $params */
    public function mergeParams(array $params): self
    {
        $this->params = array_replace($this->params, $params);

        return $this;
    }

    /** @throws ValidationException */
    public function send(): array
    {
        return $this->client->call($this->apiName, $this->params, $this->requestClass);
    }
}
