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

/** 查询大陆银行省份列表。 */
final class Ecgetprovince extends RpcRequest
{
    protected string $url = '/shop/funds/getprovince';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
