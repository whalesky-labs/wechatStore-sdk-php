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

namespace WechatStoreSdk\Api\ChannelsShopProductShop;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 删除商品
 * Class Deleteproduct.
 */
final class Deleteproduct extends RpcRequest
{
    protected string $url = '/channels/ec/product/delete';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
