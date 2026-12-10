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

namespace WechatStoreSdk\Api\ChannelsShopProductStock;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 批量获取库存信息
 * Class Batchgetstock.
 */
final class Batchgetstock extends RpcRequest
{
    protected string $url = '/channels/ec/product/stock/batchget';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
