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
 * Name 搜索银行列表
 * Class Ecgetbanklist.
 */
final class Ecgetbanklist extends RpcRequest
{
    protected string $url = '/shop/funds/getbanklist';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
