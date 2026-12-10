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

namespace WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 电子面单取消下单
 * Class EwaybillCancelorder.
 */
final class EwaybillCancelorder extends RpcRequest
{
    protected string $url = '/channels/ec/logistics/ewaybill/biz/order/cancel';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
