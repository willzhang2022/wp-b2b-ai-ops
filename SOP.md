# SOP：WordPress B2B 站交接客户自主 AI 运维（建站方执行手册）

> 适用：建站方把 WP+Woo B2B 独立站移交给非技术客户，客户用 CLI 智能体（ZCode / WorkBuddy）自主运营。
> 配套：`skills/wp-b2b-ai-ops/SKILL.md`（装客户机）、`PROMPTS.md`（客户提示词库）。

## P0 前置条件（不满足不交接）

- [ ] 自动备份已上线，**恢复演练过一次**。备份口径按项目拍板（默认建议：异地+30天；mf 站实际口径：本机滚动单份 latest，每日覆盖）
- [ ] 站点询盘链路端到端实测通过（真人路径 + 机器人隔离路径）
- [ ] 自定义代码清单已固化成文档（主题/mu-plugins/脚本，标注"客户 AI 禁碰"）

## P1 基建（约 1.5 天，建站方做）

1. **客户 WP 账号**：默认建议 Shop Manager 档位（管产品/订单，无主题/插件权限）。若客户拍板直接用管理员账号（如 mf 站口径），必须在 CLAUDE.md 硬规则里加强第 1 条（禁碰主题/插件/设置），备份成为唯一安全网。
2. **Application Password**：后台 用户→个人资料 生成，连同站点 URL 写进客户机全局 `~/.zcode/CLAUDE.md`。**建议让客户自己生成**——密码不经过建站方，泄露可自助吊销。
3. **装 Skill**：`skills/wp-b2b-ai-ops/` → 客户机 `~/.zcode/skills/`。
4. **数据权限**：客户 Gmail 加为 GSC Property 协作者 + GA4 协作者。
5. **自动化**：IndexNow mu-plugin（发布/更新自动推送）；每周链接体检（零404）+ 询盘自测 cron，异常推群。
6. **边界说明**：把"客户能做 / 做不了"清单发给客户（见 README 安全边界表），书面确认。
7. **服务器安全基线（新站装完必做，mf 站 01-02 实测）**：

   ```nginx
   # /etc/nginx/sites-available/<站>: server 块内加一行，封死 xmlrpc 爆破
   location = /xmlrpc.php { return 403; }
   ```

   ```bash
   # sshd: 关 root 直登（密码登录本就该关，只留公钥）
   sudo sed -i "s/^#\?PermitRootLogin.*/PermitRootLogin no/" /etc/ssh/sshd_config && sudo systemctl reload ssh
   # fail2ban: 10分钟错5次封1小时
   sudo apt-get install -y fail2ban
   printf "[sshd]\nenabled = true\nmaxretry = 5\nfindtime = 600\nbantime = 3600\n" | sudo tee /etc/fail2ban/jail.d/sshd.local
   sudo systemctl enable --now fail2ban
   # ufw: 先放行 SSH 再 enable（先 enable 再放行=把自己锁死）
   sudo ufw allow 22/tcp && sudo ufw allow 80/tcp && sudo ufw allow 443/tcp && sudo ufw --force enable
   ```

   改完必须重连验证 SSH 可用、站点 200，再断开原会话。

## P2 带跑（半天，建站方陪客户）

用客户自己的机器、她自己的智能体账号，跑一批真实任务：

1. 5 个 SKU 改价（看她确认旧→新价的流程）
2. 1 个完整上新（图 + SKU/MOQ/价格四件套）
3. 1 篇 GEO 文章（图 + 内链 + FAQ）
4. 1 份 GSC/GA4 周报

教会为止。客户能独立复跑 P2 的四件事，才算通过。

## P3 客户自主运营（持续）

- 客户日常用 PROMPTS.md 提示词库 + SKILL 规程自主操作。
- 批量重写（>50 条）、专题改版等大批活：先由建站方带跑 1-2 批，客户学会再自干。
- 聊天 AI（Meta AI/ChatGPT 等）定位 = 文案草稿机，落地发布一律回执行巷道。

## P4 建站方托底（月度）

- 备份可用性抽查（每月恢复演练一次抽样）
- GSC 收录/排名曲线复盘 + 询盘数据对账
- 品牌串扰抽查（客户 AI 是否误引其他站素材）
- 插件/核心安全更新（月度窗口统一做，自动更新关闭）
- 工单响应：停站 / 询盘收不到 = 最高优先级

## 退出条款（写进合同）

- 建站方保留的路径/凭据清单一次性移交（或书面封存）
- 客户另请他人接手时，交接包（备份+文档+凭据）一次性交付

## 常见坑（生产实测）

| 坑 | 定式 |
|---|---|
| 图片 sideload 全挂 | 服务器上操作 uploads 必须 `sudo -u www-data wp`；客户 API 路径则检查媒体权限 |
| FAQ json 被剥转义 | meta 必须存原生数组，不要存序列化字符串 |
| 标题截断 | SEO 标题 ≤60 字符，批量重写用"整字段重写"而非整串替换 |
| 通知 webhook 存了旧 URL | webhook 配置存完整 URL，改域名时逐个重验 |
| CF 缓存吞验证 | HEAD 测缓存必错，验证用 GET；改版后双侧回热 |
| 会话/凭据过期无人知 | 询盘链路 cron 自测兜底，异常推群 |
| Woo Coming Soon 默认开 | wp-cli 装站后 `wp option update woocommerce_coming_soon no`，否则访客只见占位页、模板全不渲染（mf 12-31 实踩） |
| FluentSMTP sender_email 不能手改 | 加密校验绑定，改字段触发异常；要改走后台界面连密码一起重存；误清空从 db 备份恢复 option（mf 01-01 实踩，已恢复） |
| /products/ 布局不对 | 必须用 Woo Shop 归档页（slug=products）渲染主题 archive-product.php，不要建普通页面塞 [products] 短代码（ts 验证模式，mf 12-31 实踩） |
