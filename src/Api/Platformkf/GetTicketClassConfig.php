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

namespace WechatStoreSdk\Api\Platformkf;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 查询工单分类配置
 * Class GetTicketClassConfig.
 */
final class GetTicketClassConfig extends RpcRequest
{
    protected string $url = '/channels/ec/platformkf/getticketclassconfig';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
