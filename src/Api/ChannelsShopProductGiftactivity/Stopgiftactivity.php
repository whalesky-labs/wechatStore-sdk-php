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

namespace WechatStoreSdk\Api\ChannelsShopProductGiftactivity;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 停止赠品活动
 * Class Stopgiftactivity.
 */
final class Stopgiftactivity extends RpcRequest
{
    protected string $url = '/channels/ec/product/activity/stop';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
