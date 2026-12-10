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

namespace WechatStoreSdk\Api\Coupon;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取用户优惠券ID列表
 * Class Getusercouponlist.
 */
final class Getusercouponlist extends RpcRequest
{
    protected string $url = '/channels/ec/coupon/get_user_coupon_list';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
