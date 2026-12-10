# 更新日志 / Changelog

记录各版本面向用户的变更。
Records user-visible changes for each SDK release.

## [未发布 / Unreleased]

### 中文

### English

## [1.0.0] - 2026-12-10

### 中文

#### 新增

- 首次发布微信小店 PHP SDK，采用 MIT License。
- 新增微信小店官方文档中 292 个 API 的请求类和客户端快捷方法。每个请求类声明接口路径、HTTP 方法和内容类型。
- 新增服务商授权辅助功能，支持获取组件 Token、预授权码、授权账号信息和商家授权 Token。
- 新增回调签名校验、消息解密、XML 解析，以及 43 种官方回调事件的分发功能。
- 新增 multipart 图片上传支持和官方文档描述的视频上传 API 调用流程。
- 新增 FPM、CLI 和 Swoole/OpenSwoole 协程环境的自动识别。可通过 `WechatStoreClient::setRuntimeMode()` 或 `WECHATSTORE_RUNTIME_MODE` 环境变量覆盖运行模式，同时兼容 `OCEANENGINE_RUNTIME_MODE`。
- 新增项目安装与使用说明、API 清单导入脚本、测试覆盖，以及 CI 和发布工作流。
- 新增本地 `.env` 配置模板和接口调试脚本，支持配置凭证、接口名称及 JSON 请求参数。

#### 变更

- FPM 和 CLI 模式默认复用配置相同的 Guzzle Client。Swoole 模式默认绕过全局 Client 池。
- 为全部 292 个 API 请求类添加接口名称和类名注释，并更新生成器以保留该格式。
- 补充全部 292 个 API 快捷方法的模拟分发测试，校验请求路径和 HTTP 方法。
- 更新 README 的 Packagist 安装说明，并明确运行环境和接口调用方式。

### English

#### Added

- Initial release of the WeChat Shop PHP SDK under the MIT License.
- Added request classes and client methods for 292 documented WeChat Shop APIs. Each request class declares its endpoint path, HTTP method, and content type.
- Added service-provider authorization helpers for component tokens, pre-authorization codes, authorizer information, and authorizer access tokens.
- Added callback signature verification, message decryption, XML parsing, and event dispatch for 43 documented callback events.
- Added multipart image upload support and the documented video upload API flow.
- Added automatic runtime detection for FPM, CLI, and Swoole/OpenSwoole coroutine environments. Runtime mode can be overridden with `WechatStoreClient::setRuntimeMode()` or the `WECHATSTORE_RUNTIME_MODE` environment variable. `OCEANENGINE_RUNTIME_MODE` is also supported for compatibility.
- Added repository setup instructions, API catalog import scripts, test coverage, and CI and release workflows.
- Added a local `.env` template and API debugging script for credentials, API names, and JSON request parameters.

#### Changed

- Reuse Guzzle clients with matching configuration in FPM and CLI modes. Swoole mode bypasses the global client pool by default.
- Added API name and class annotations to all 292 API request classes, and updated the generator to preserve this format.
- Added mock dispatch tests for all 292 API client methods, validating request paths and HTTP methods.
- Updated the README with Packagist installation instructions and clarified runtime configuration and API usage.
