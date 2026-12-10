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

namespace WechatStoreSdk\Api\ApimgntResource;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 完成视频上传
 * Class VideoFinishupload.
 */
final class VideoFinishupload extends RpcRequest
{
    protected string $url = '/shop/ec/basics/video/finishupload';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
