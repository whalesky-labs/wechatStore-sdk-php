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

namespace WechatStoreSdk\Api\LeagueItem;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 更新联盟推广计划信息
 * Class Upditem.
 */
final class Upditem extends RpcRequest
{
    protected string $url = '/channels/ec/league/item/upd';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
