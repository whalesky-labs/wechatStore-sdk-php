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

namespace WechatStoreSdk\Api\Warehouse;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取指定地址下区域仓库的优先级
 * Class Getaddressprioritysort.
 */
final class Getaddressprioritysort extends RpcRequest
{
    protected string $url = '/channels/ec/warehouse/address/prioritysort/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
