# field-playbook — 生产实测章节索引

> 本目录收录 2026-12-30 之后 多个生产站点（2026-12-30 之后实测）实战沉淀的专项章节。**与旧文档冲突时，以本目录口径为准。**

| 章节 | 主题 | 核心坑 |
|---|---|---|
| [01-cloudflare-site-baseline.md](01-cloudflare-site-baseline.md) | CF 加站基线 / SSL / 域名迁移 | 阿里云解析切 NS 即死；双跳 301；HEAD 测缓存必错 |
| [02-corporate-email-dkim.md](02-corporate-email-dkim.md) | 企业邮箱 DNS 四件套与 DKIM | MX 误挂 www；验证记录灰云；DKIM 远程验证 |
| [03-server-hardening.md](03-server-hardening.md) | 服务器与 SSH 加固 | 控制台防火墙自锁 SSH；TCP80 必须常开放 |
| [04-products-archive-import.md](04-products-archive-import.md) | WooCommerce 建品导入与 /products/ 归档页 | Coming Soon 劫持；无价商品不可购买；卡片高低不一 |
| [05-inquiry-antispam.md](05-inquiry-antispam.md) | 询盘系统反垃圾与通知链路 | 询盘绝对不能丢弃；隔离表兜底；SMTP 裸机发不出 |

配套：`skills/wp-b2b-ai-ops`（日常运维规程）、`SOP.md`（交接 SOP）、`templates/CLAUDE.md`（硬规则模板）。
