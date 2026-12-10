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

namespace WechatStoreSdk\Api\SupplierOrder;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 拉取代发单列表
 * Class DropshipList.
 */
final class DropshipList extends RpcRequest
{
    protected string $url = '/channels/ec/order/dropship/list';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
