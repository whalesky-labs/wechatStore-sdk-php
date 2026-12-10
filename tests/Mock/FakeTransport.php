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

namespace WechatStoreSdk\Tests\Mock;

use WechatStoreSdk\Transport\TransportInterface;

final class FakeTransport implements TransportInterface
{
    /** @var list<array{method:string,url:string,options:array<string,mixed>}> */
    public array $requests = [];

    /** @var array{status:int,headers:array<string,array<int,string>>,body:string} */
    public array $response = ['status' => 200, 'headers' => [], 'body' => '{"errcode":0,"errmsg":"ok"}'];

    public function send(string $method, string $url, array $options = []): array
    {
        $this->requests[] = ['method' => $method, 'url' => $url, 'options' => $options];

        return $this->response;
    }
}
