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
 * Name 获取打印报文
 * Class GetPrintContentSupplier.
 */
final class GetPrintContentSupplier extends RpcRequest
{
    protected string $url = '/channels/ec/logistics/ewaybill/biz/print/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
