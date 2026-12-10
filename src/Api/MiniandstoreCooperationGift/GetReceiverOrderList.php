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

namespace WechatStoreSdk\Api\MiniandstoreCooperationGift;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 查询收礼者订单列表
 * Class GetReceiverOrderList.
 */
final class GetReceiverOrderList extends RpcRequest
{
    protected string $url = '/channels/ec/order/receiverorderlist/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
