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
 * Name 批量增加覆盖区域
 * Class Addcoverlocations.
 */
final class Addcoverlocations extends RpcRequest
{
    protected string $url = '/channels/ec/warehouse/coverlocations/add';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
