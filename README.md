# baolog

线报社区 WordPress 主题。PHP 薄壳保 SEO 首屏 + Vue 3 组件岛做交互，服务器只需 PHP，构建在 GitHub Actions 完成。

## 目录结构

```
├── *.php              WordPress 模板（必须在根目录，WP 按文件名匹配）
├── inc/               PHP 逻辑：功能模块 + rest/ 接口
├── template-parts/    可复用模板片段（列表、分页、导航、弹窗）
├── pages/             页面模板（登录/注册/投稿/工具等）
├── src/               Vue 3 + TypeScript 组件源码
├── assets/            css / js / dist（构建产物，不进仓库）
├── framework/         主题选项后台
├── font/ images/      字体与图片
└── package.json 等    前端构建配置
```

## 用法

- 普通用户：下载 Release 的主题 zip，后台上传启用
- 开发者：克隆后 `npm ci && npm run build`，再启用主题
- 本站部署：推 v2 分支，Actions 自动构建并 FTPS 部署

## 功能

线报列表、24 小时/一周热门、点赞、评论、登录注册、投稿、搜索、分享、抖音/蓝奏解析工具。
