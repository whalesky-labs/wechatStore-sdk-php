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

namespace WechatStoreSdk\Api\ChannelsShopOrder;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 礼物订单新增备注信息
 * Class Presentnote.
 */
final class Presentnote extends RpcRequest
{
    protected string $url = '/channels/ec/order/presentnote/add';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
