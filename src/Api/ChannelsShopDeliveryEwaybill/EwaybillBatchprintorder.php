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
 * Name 批量打印通知
 * Class EwaybillBatchprintorder.
 */
final class EwaybillBatchprintorder extends RpcRequest
{
    protected string $url = '/channels/ec/logistics/ewaybill/biz/order/batchprint';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
