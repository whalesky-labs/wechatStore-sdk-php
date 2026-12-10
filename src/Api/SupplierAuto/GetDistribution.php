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

namespace WechatStoreSdk\Api\SupplierAuto;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取分配方式
 * Class GetDistribution.
 */
final class GetDistribution extends RpcRequest
{
    protected string $url = '/channels/ec/supplier/relation/get_distribute';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
