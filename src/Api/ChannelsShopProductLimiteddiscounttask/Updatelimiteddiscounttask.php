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

namespace WechatStoreSdk\Api\ChannelsShopProductLimiteddiscounttask;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 更新限时抢购任务
 * Class Updatelimiteddiscounttask.
 */
final class Updatelimiteddiscounttask extends RpcRequest
{
    protected string $url = '/channels/ec/product/limiteddiscounttask/update';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
