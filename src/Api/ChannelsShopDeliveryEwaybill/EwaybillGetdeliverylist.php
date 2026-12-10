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
 * Name 查询开通的快递公司列表
 * Class EwaybillGetdeliverylist.
 */
final class EwaybillGetdeliverylist extends RpcRequest
{
    protected string $url = '/channels/ec/logistics/ewaybill/biz/delivery/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
