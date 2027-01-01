# 03 — 服务器与 SSH 加固（生产实测，含自锁事故定式）

## 1. 🔴 控制台防火墙自锁 SSH（血泪事故，先读这节）

**事故还原**：在云厂商**控制台防火墙**（不是服务器内的 ufw）收紧端口只留 443 → SSH 22 被锁 → 三个网络视角全超时 → 等于把自己锁在门外。

**恢复定式**：
1. 通过云厂商控制台的 VNC/OrcheShell 救援通道登机；
2. 服务器内确认 `ufw status` = inactive、sshd 正常监听 22 → 锁在**控制台级**，不是系统级；
3. 控制台防火墙放行 TCP 22（来源限制到常用出口 IP 更佳）→ 恢复。

**铁律：动防火墙之前，先放行 SSH，再收紧其他端口。顺序反了就是自锁。** 腾讯云/阿里云/AWS 全适用。

## 2. 基线加固清单

| 项 | 做法 |
|---|---|
| SSH 密钥登录 | 106/本机公钥装好免密；禁密码登录（`PasswordAuthentication no`）前**先验证密钥能进** |
| wp-login 限速 | nginx 对 `wp-login.php` 做 limit_req（配合 limit-login-attempts 插件双保险） |
| 裸 IP 收口 | 裸 IP vhost 保留 noindex 且 80/443 最小开放；验收走正式域名 |
| 备份 | 每日 DB + wp-content 备份（生产口径：本机滚动单份 latest 每日覆盖；资源允许可加异地）；**恢复演练过一次才叫备份** |
| 插件更新 | 关自动更新，月度窗口统一手动做（自动更新 = 主题/插件兼容性不可控） |

## 3. 长任务纪律

- 服务器侧长任务一律 `nohup ... > log 2>&1 &` 后台跑 + 结束通知，**禁止在会话里 sleep 轮询**。
- WordPress 服务器上的文件操作用 `sudo -u www-data wp ...`（否则 uploads 属主错，媒体 sideload 全挂）。

## 4. 证书续期（certbot 路线）

- **TCP 80 必须常开放**（HTTP-01 经 CF 301 跳 https，LE 跟随且不校验目标证书；443 acme 位兜底）——为了安全关 80 = 续期必挂（见 01 章）。
- certbot 装好后确认自动续期 timer 在跑（`systemctl list-timers | grep certbot`）+ deploy hook 自动 reload nginx。
- 到期前 30 天手动 `certbot renew --dry-run` 演练一次。

## 5. 询盘链路自测 cron（兜底）

每周 cron 走前台真人路径提交一条自测询盘（隔离表路径，不落正式库），确认「落库 + 邮件通知 + 企微推送」三通道齐活；异常推群。**凭据/链路过期无人知是常态，必须靠自测兜底**（详见 05 章）。

## 6. 客户侧边界（与 README 安全边界表一致）

客户 AI 只走 REST API（Application Password），**物理上没有 SSH**——本章节供建站方托底动作清单，不是给客户的操作手册。
