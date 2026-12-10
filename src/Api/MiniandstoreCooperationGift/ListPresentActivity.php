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
 * Name 查询小店礼物活动列表
 * Class ListPresentActivity.
 */
final class ListPresentActivity extends RpcRequest
{
    protected string $url = '/channels/ec/b2c/activity/list/promoter/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
