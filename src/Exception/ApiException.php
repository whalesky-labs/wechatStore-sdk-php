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

namespace WechatStoreSdk\Exception;

final class ApiException extends WechatStoreException
{
    /** @param array<string, mixed> $response */
    public function __construct(
        string $message,
        private readonly int|string|null $apiCode,
        private readonly ?string $requestId,
        private readonly array $response = [],
    ) {
        parent::__construct($message, is_numeric($apiCode) ? (int) $apiCode : 0);
    }

    public function apiCode(): int|string|null
    {
        return $this->apiCode;
    }

    public function requestId(): ?string
    {
        return $this->requestId;
    }

    /** @return array<string, mixed> */
    public function response(): array
    {
        return $this->response;
    }
}
