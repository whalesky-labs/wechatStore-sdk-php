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
 * Name 查看订单真实号审核状态
 * Class Getrealnumberviewaudit.
 */
final class Getrealnumberviewaudit extends RpcRequest
{
    protected string $url = '/channels/ec/order/realnumberviewaudit/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
