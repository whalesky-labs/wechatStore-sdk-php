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
 * Name 拒绝用户修改收货地址申请
 * Class Rejectorderaddressmodifyapply.
 */
final class Rejectorderaddressmodifyapply extends RpcRequest
{
    protected string $url = '/channels/ec/order/addressmodify/reject';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
