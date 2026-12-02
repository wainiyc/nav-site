# AI 接管文档

> 适用对象：零上下文的 AI 或新维护者。目标：30 分钟内定位入口、构建、运行、测试。
> 本文档基于 2026-12-02 对旧项目 `D:\Workbuddy\nav-site` 的实际勘察生成；运行时相关结论本机无法验证，已标注「待确认」。

## 0. 30 秒速览

- **项目**：个人导航站 — 自托管的 PHP 导航首页，含分类/站点管理后台与 6 套可切换主题。
- **技术栈**：原生 PHP 7.4+（`pdo`/`pdo_mysql`）、MySQL 5.7/8.0、Nginx 或 Apache；无 Composer、无构建步骤、无前端框架。
- **Web 根**：`src/`。部署时把 `src/` 下全部内容放到站点根目录（或子目录），无需改代码。
- **入口**：前台 `src/index.php`；初始化 `src/install.php`；后台 `src/admin/login.php`。
- **初始化判定**：`config/config.php` 与 `install.lock` 同时存在才算已安装，否则首页跳转向导。
- **构建**：无构建步骤；部署包为 `src/` 内容的 zip。
- **运行**：把 `src/` 置于 Web 根 + 配置 Web 服务器防护规则 + 访问首页按向导初始化（本机未验证，待确认）。
- **测试**：`python tests/selfcheck.py`（六场景静态自检）。
- **当前版本**：`0.1.0`。
- **硬约束**：旧项目零改动；`config/config.php` 与 `install.lock` 禁止入库；版本归档只增不改。

## 1. 文档来源与差异说明

| 文档 | 判定 | 处理 |
| --- | --- | --- |
| `部署/部署说明.md`（旧，146 行） | **部分可用** | 迁移为 `docs/使用说明.md` 并保留原文；其已覆盖环境要求、宝塔建站、初始化、主题切换、安全、重装、FAQ |
| 缺口：项目目标/技术栈概览、目录地图、模块职责、命令与预期结果、版本策略与发布流程、决策记录、结构化已知坑、AI 接管入口 | — | 由本文档与 `docs/开发文档.md`、`docs/版本总览.md` 补齐 |
| README / CONTRIBUTING / AGENTS.md / CLAUDE.md | **完全缺失** | 旧项目不存在，已新生成 |

差异：原说明面向「部署操作」，本文档面向「AI 接管与开发」，两者互为补充，不重复。

## 2. 业务硬约束（不能改 / 改前必须确认）

1. **路径体系**：全站相对路径。`NAV_BASE` 由入口定义（根页面 `''`、`admin/` 页面 `'../'`）；`url()` 与 `asset()` 基于它拼接。后台模块内跳转必须用 `redirect_admin()`，误用 `redirect()` 会多叠一层 `../` 导致 404 — 这是旧项目已知坑。
2. **Web 根边界**：`src/` 即站点根，不得在其内部再套一层目录；`docs/`、`tests/`、`releases/` 不得置于 Web 可访问路径。
3. **安装判定**：必须同时存在 `config/config.php` 与 `install.lock`。删除任一即进入/允许重装。
4. **配置安全**：`config/config.php` 含数据库口令，禁止提交仓库；后台通过 `nav_save_config()` 原子写（临时文件 + rename），不要直接覆盖。
5. **主题白名单**：`nav_themes()` 的键必须与 `app/themes/<key>.php` 一一对应；`index.php` 会校验文件存在性，非法值回退 `classic`。新增主题须同时改注册表与模板文件。
6. **数据访问**：SQL 全部 PDO 预处理；表名经 `tbl()` 加前缀；前缀经 `valid_prefix()` 白名单校验；输出到 HTML 必须 `e()`；表单必须带 CSRF token。
7. **图标抓取**：仅公网 http/https，拦截本机/内网（SSRF 防护），超时 5 秒、上限 100 KB。不要放宽这些限制。
8. **建表幂等**：`create_tables.php` 使用 `CREATE TABLE IF NOT EXISTS`，重装不破坏已有数据。
9. **版本只增不改**：禁止覆盖 `releases/vX.Y.Z/`；归档脚本同版本已存在时报错退出。
10. **旧项目零改动**：`D:\Workbuddy\nav-site` 保持原样作为回退源。

## 3. 代码地图

```
nav-site/
├── README.md                    项目概览与快速开始
├── CHANGELOG.md                 版本变更日志（当前 0.1.0）
├── .gitignore                   排除 config.php / install.lock / zip / 缓存
├── src/                         Web 根（= 旧「源码/」，逐字节一致）
│   ├── index.php                前台入口：查询数据 → 校验主题 → include 主题模板
│   ├── install.php              初始化向导页（JS 分步调用 install API）
│   ├── .htaccess                Apache 根防护
│   ├── nginx.conf.example       Nginx 防护规则模板
│   ├── admin/                   后台：login/index/categories/sites/settings/fetch_icon/logout + _header/_footer
│   ├── app/
│   │   ├── bootstrap.php        路径常量、会话、安装判定、加载配置与 PDO
│   │   ├── helpers.php          url/asset/e/csrf/flash/nav_themes/nav_save_config 等
│   │   ├── db.php               PDO 连接与查询封装、tbl() 前缀
│   │   ├── install/             8 个初始化步骤接口 + common.php
│   │   └── themes/              6 套前台主题模板（classic 为兜底）
│   ├── assets/                  css(4) / js(3) / favicons / img（占位）
│   └── config/                  .htaccess + index.html（运行时生成 config.php）
├── docs/
│   ├── 使用说明.md              迁移自旧「部署/部署说明.md」
│   ├── 开发文档.md              架构、模块职责、约定、扩展方式
│   ├── AI_HANDOFF.md            本文档
│   ├── 版本总览.md              版本策略与归档列表
│   └── design/                  6 个 HTML 视觉原型（旧「样式方案/」）
├── tests/selfcheck.py           六场景静态自检
└── releases/v0.1.0/             源码快照 + 文档快照 + SHA256SUMS + 功能说明 + zip（不进 git）
```

### 调用链

`index.php` → `bootstrap.php` → `helpers.php` + `db.php` → 查询置顶/分类/站点 → `nav_current_theme()` → `app/themes/<key>.php` 渲染。
后台页面 → `bootstrap.php` → `require_admin()` → `_header.php` → 页面逻辑 → `_footer.php`。

## 4. 完整规则（构建 / 运行 / 测试）

### 4.1 构建

- **无构建系统**。部署包 = `src/` 目录内容的 zip（归档脚本生成 `releases/v0.1.0/nav-site-v0.1.0.zip`）。
- 生成命令（在具备 Python 的机器上）：`python tools/...` — 本项目当前**无独立归档脚本**，归档由维护流程按 `docs/版本总览.md` 约定手工/临时脚本完成，需人工保证幂等（同版本目录已存在则拒绝）。**待确认**：是否需要补充常驻归档脚本。

### 4.2 运行（待确认：本机无 PHP/MySQL，以下命令未在真实环境复跑）

```bash
# 1. 将 src/ 全部内容放到 Web 站点根目录（或子目录）
# 2. Apache：确认 .htaccess 生效（AllowOverride All, mod_rewrite）
#    Nginx：把 src/nginx.conf.example 规则加入 server {}
# 3. 设置权限：config/ 与 assets/favicons/ = 755；其余 PHP = 644
# 4. 浏览器访问首页 → 进入 install.php 向导 → 填写站点/数据库/管理员信息
# 5. 完成后访问 admin/login.php
```

预期结果：向导 7 步全部通过并生成 `config/config.php` + `install.lock`；首页按所选主题渲染分类与站点；后台可登录并保存设置。

### 4.3 测试

```bash
python tests/selfcheck.py
```

六场景（详见脚本）：① PHP 文件结构完整性 ② 路径引用可达性 ③ 部署包与源码一致性 ④ 敏感文件排除 ⑤ 版本号一致性 ⑥ 文档存在性与关键规则一致性。
预期：`6/6 PASS`；本机无 PHP 时 `php -l` 类检查标注为「待确认」并跳过。

## 5. 决策记录

| # | 决策 | 依据 | 默认值 | 风险 |
| --- | --- | --- | --- | --- |
| 1 | 项目名/仓库名 `nav-site` | 旧目录名，符合小写连字符规范 | `nav-site` | 与 `/d/Project` 现有项目无冲突（已确认） |
| 2 | 起始版本 `0.1.0` | 旧项目无版本号、无 CHANGELOG | `0.1.0` | 若有未记录的内部版本需更正 |
| 3 | `src/` 作为 Web 根，零路径适配 | 全站相对路径 + `NAV_ROOT` 自动推导，28 项引用校验全可达 | 原样复制 | 低 |
| 4 | `部署/` 重复文件不迁移 | 42 项与 `源码/` 逐字节一致（`diff -qr` 验证） | 仅归档 zip + 说明 | 低 |
| 5 | 设计原型归入 `docs/design/` | 消费者是开发者/AI，非运行时 | `docs/design/` | 低 |
| 6 | 文档计划：部分可用 → 迁移 + 补齐 | 旧说明覆盖部署但缺开发/AI 接管信息 | 新生成 `AI_HANDOFF.md` | 低 |
| 7 | 运行时验证降级为静态自检 | 本机无 PHP/MySQL/Docker/gh | 静态 6 场景 + 标注待确认 | 中：需在有 PHP 环境复跑 |
| 8 | 仓库私有、中文描述、个人账号 `wainiyc` | 连接器认证身份；用户确认稿 | 私有 / 个人 | 低 |
| 9 | Git 提交沿用本机身份 | 用户确认；不改全局配置 | `wainicyc / 2392901134@qq.com` | 低：与 GitHub 登录名拼写不同 |

## 6. 已知坑

1. **后台跳转 404**：旧版本 `admin/*.php` 用 `redirect()` 会叠加 `../`；现用 `redirect_admin()`，不要改回。
2. **主题切换后前台没变化**：`config/config.php` 需属主为 PHP 运行用户且权限 644；浏览器强制刷新（Ctrl+F5）。
3. **初始化卡在第一步**：`config/` 与 `assets/favicons/` 必须 755 且归属 PHP 运行用户。
4. **子目录部署样式丢失**：确认 `assets/` 与 `index.php` 同级，即上传的是完整 `src/` 内容。
5. **图标抓取失败**：目标站禁止抓取或图标 >100 KB 时自动降级；可手填图标地址。
6. **压缩包多余层级**：旧 zip 解压若出现一层 `nav-site/`，需把内容上移到站点根（归档包已按 `src/` 平铺生成，正常不应出现）。
7. **本机验证缺口**：无 PHP/MySQL，`php -l` 与 Web 启动未完成，标为待确认。
8. **推送通道**：本地 SSH key 未授权、无 `gh` 命令；托管须走已连接的代码托管通道，禁止把 token 写入仓库/日志。

## 7. 常见任务 Recipe

| 任务 | 步骤 |
| --- | --- |
| 新增站点分类 | 后台 `分类管理` → 新增；或数据库 `nav_categories` 插入并按 `sort` 排序 |
| 新增导航站点 | 后台 `站点管理` → 新增，填名称/URL/分类；图标可自动抓取或手填 |
| 切换前台主题 | 后台 `外观设置` → 选主题 → 保存；确认 `config/config.php` 可写 |
| 新增一套主题 | 复制 `classic.php` → 在 `nav_themes()` 注册 → 校验 `index.php` 白名单逻辑 → 跑自检 |
| 重装站点 | 备份数据库与 favicons → 删除 `install.lock` 与 `config/config.php` → 重新访问首页 |
| 发布新版本 | 更新 CHANGELOG/版本总览/本文档版本号 → 新建 `releases/vX.Y.Z/`（拒绝覆盖）→ 生成 SHA256SUMS → 跑自检 → 提交推送 |
| 接手检查 | 读本文件 0–2 节 → 跑 `python tests/selfcheck.py` → 核对 `docs/使用说明.md` 部署步骤 |

## 8. 验收清单

- [x] `src/` 与旧 `源码/` 逐字节一致（42 文件）
- [x] 路径引用 28 项全部可达，0 缺失
- [x] `docs/AI_HANDOFF.md` 存在并覆盖 9 个必备章节
- [x] 旧说明文档迁移为 `docs/使用说明.md` 并给出可用性判定与缺口
- [x] 六场景静态自检可执行（结果见执行报告）
- [ ] PHP 语法与 Web 启动验证（待确认：本机无 PHP/MySQL）
- [x] 版本号 `0.1.0` 在 README/CHANGELOG/版本总览/归档/脚本中一致
- [x] `config/config.php`、`install.lock`、`*.zip` 已由 `.gitignore` 排除
- [x] 归档目录 `releases/v0.1.0/` 已生成且含校验和
- [x] 旧项目基线校验和未变

## 9. 交接清单

- [x] 项目目标、技术栈、目录地图、模块职责已记录
- [x] 构建/运行/测试命令及预期结果已记录（运行时待确认）
- [x] 业务硬约束、已知坑、不能改的地方已记录
- [x] 版本策略与发布流程已记录
- [x] 决策记录（依据/默认值/风险）已记录
- [ ] 接手人需在具备 PHP 7.4+ 与 MySQL 的环境复跑 §4.2 与 §4.3，回填验证结果
- [ ] 如需常驻归档脚本，按 §4.1 的待确认项补充
