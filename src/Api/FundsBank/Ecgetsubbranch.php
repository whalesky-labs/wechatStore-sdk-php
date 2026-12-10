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

namespace WechatStoreSdk\Api\FundsBank;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 查询支行列表
 * Class Ecgetsubbranch.
 */
final class Ecgetsubbranch extends RpcRequest
{
    protected string $url = '/shop/funds/getsubbranch';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
