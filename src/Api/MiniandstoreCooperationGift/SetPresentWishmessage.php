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
 * Name 指定礼物单祝福语
 * Class SetPresentWishmessage.
 */
final class SetPresentWishmessage extends RpcRequest
{
    protected string $url = '/channels/ec/order/presentorder/wishmessage/set';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
