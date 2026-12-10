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

namespace WechatStoreSdk\Api\MiniandstoreBasic;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取文件下载链接
 * Class Getdownloadurl.
 */
final class Getdownloadurl extends RpcRequest
{
    protected string $url = '/channels/ec/open/get_download_url';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
