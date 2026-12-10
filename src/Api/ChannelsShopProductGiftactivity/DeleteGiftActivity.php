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

namespace WechatStoreSdk\Api\ChannelsShopProductGiftactivity;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 删除赠品活动
 * Class DeleteGiftActivity.
 */
final class DeleteGiftActivity extends RpcRequest
{
    protected string $url = '/channels/ec/product/activity/del';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
