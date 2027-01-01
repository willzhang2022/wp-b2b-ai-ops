# INSTALL — 客户开箱安装指南（15 分钟）

> 你是一台新电脑 + 一个 AI CLI 工具，目标是让 AI 能直接帮你改站。按顺序做完 5 步。
> 想一次装齐**扩展技能包**（获客/SEO/GEO/外链 + 22 个子智能体）？直接看文末"全量安装"，或把仓库链接发给 AI 说"装全部扩展包"。

## 前置条件

- 已安装 ZCode / WorkBuddy / Claude Code（命令能跑起来即可；三者兼容 CLAUDE.md 约定）
- 建站方已给你：① 站点后台账号 ② Application Password ③（可选）GSC/GA4 协作者邀请

## 第 1 步：拿钥匙（WP 后台生成 Application Password）

1. 登录 `https://你的域名/wp-admin`
2. 右上角头像 → **Profile（个人资料）**
3. 拉到最下方 **Application Passwords** 框 → 输入名称（如 `ai-ops`）→ **Add New Application Password**
4. 生成一串 24 位密码（空格分隔），**复制保存**——只显示一次

> 每个工具可以单独生成一个，方便单独吊销。

## 第 2 步：写配置（告诉 AI 站点在哪、用什么钥匙）

确定你的工具配置目录：ZCode/WorkBuddy 通常是 `~/.zcode/`，Claude Code 是 `~/.claude/`；若机器上同时有多个目录则都放（内容相同）。新建/编辑其中的 `CLAUDE.md`，在文件末尾追加：

```markdown
## 站点运维连接

- 站点: https://example.com
- WP 用户名: <后台登录用户名>
- Application Password: <粘贴生成的密码，保留空格原样>
- 后台地址: https://example.com/wp-admin
```

把 example.com 和凭据换成你的实际值。**这个文件就是 AI 的"钥匙串"**，SKILL 会自动读取。

## 第 3 步：装 Skill（AI 的操作规程）

**核心安装**（只装运维规程）：

```bash
git clone https://github.com/willzhang2022/wp-b2b-ai-ops.git
mkdir -p ~/.zcode/skills   # Claude Code 用 ~/.claude/skills；两个都有就都装
cp -r wp-b2b-ai-ops/skills/wp-b2b-ai-ops ~/.zcode/skills/
```

**全量安装**（推荐：运维 + 获客/SEO/GEO/外链 26 个技能 + 22 个子智能体）——把仓库链接发给你的 AI，粘贴：

```
请打开 https://github.com/willzhang2022/wp-b2b-ai-ops/blob/main/START-HERE.md
并严格按它执行，帮我搭好网站 AI 运维环境（含全部扩展技能包和子智能体）。
```

AI 会自动完成克隆、按模块装齐 skills 与 agents、适配脚本路径，并给你核对清单。也可以只点名装某几个模块（如"装 geo 和 b2b"）。

装完后重启 AI CLI，输入 `能用 wp-b2b-ai-ops 这个 skill 吗` 确认已加载；全量安装后再问一句 `现在有哪些技能？` 核对清单。

## 第 4 步：连通性自测（30 秒验证链路）

先跑一条纯 API 测试（把尖括号换掉）：

```bash
curl -u "<用户名>:<Application Password>" "https://example.com/wp-json/wp/v2/users/me"
```

看到返回自己的用户名和角色 = 通了。
报 401 = 密码错/被吊销；403 = 权限不够（找建站方调角色）。

然后在 AI 里说：

```
帮我查一下站点上最近发布的 3 个产品，列出标题和链接。
```

AI 列出真实产品 = 全链路贯通，可以开始日常运维。

## 第 5 步：跑第一个真实任务

从 [PROMPTS.md](PROMPTS.md) 里挑一条最简单的（查产品 / 改价格），让 AI 干一次并核对前台页面。

### 第 5b 步：业务口径档案（AI 替你记住"你们厂的事实"）

AI 写内容、回答客户问题，都以你的**业务口径档案**（`<配置目录>/brand-facts.md`）为准。安装时 AI 会自动初始化它（START-HERE 第 4b 步）：

- **你有上线网站** → AI 自动读你网站的公开页面生成草稿，你逐条确认"对/不对"，5 分钟；页面没写的信息 AI 不会瞎猜（标 UNKNOWN）。
- **还没网站/资料不在站上** → AI 一次性问卷，你按模板回复（没把握的写 UNKNOWN）。
- 这份档案含业务底牌（MOQ/价格策略/认证），**在你自己电脑上，不要发到任何群或网盘**；以后改口径直接跟 AI 说，它会提醒你做全站扫描。

## 全量安装后的可用能力速查

| 你说 | 触发 | 干什么 |
|---|---|---|
| "帮我找德国的客户" | b2b-lead-finder | 三通道搜索+背调+分级线索表 |
| "写一封开发信给 XX" | b2b-outreach-writer | 反 AI 腔开发信 A/B 双版 |
| "客户说贵怎么谈" | b2b-inquiry-coach | 六筹码谈判+30 天跟进表 |
| "写一篇 SEO 文章" | b2b-seo-aeo | SEO+AEO 双优化+发布清单 |
| "做一次 GEO 体检" | geo-audit | AI 可见性全面审计+报告 |
| "铺一批外链候选" | backlink-* 系列 | 源准备→筛选→工作簿（新站 0-6 个月别用） |

更多提示词见 PROMPTS.md 第二章。

## 常见故障速查

| 症状 | 原因 | 处理 |
|---|---|---|
| 401 Unauthorized | 密码错了/有空格问题/被吊销 | 后台重新生成一个，更新 CLAUDE.md |
| 403 Forbidden | 账号权限档位不够 | 找建站方升权限（一般不需要） |
| 404 on /wp-json/ | REST 被主机/插件禁用 | 找建站方开 REST |
| 图片上传失败 | 媒体权限或文件名重复 | 换唯一文件名重试；仍失败找建站方 |
| AI 说"找不到凭据" | CLAUDE.md 不在工具的配置目录 | 确认写在 ~/.zcode/CLAUDE.md（或工具实际读取的目录） |
| AI 要改主题/插件 | 硬规则缺失 | 确认第 2 步追加了 templates/CLAUDE.md |
| git clone 很慢/失败 | 国内网络访问 GitHub 波动 | 开代理重试，或仓库页面 Download ZIP 解压后按同样目录结构安装 |
| 全量装完技能列表少了 | agents/skills 目录装错位置 | 让 AI 重跑 START-HERE 第 2b 步并核对清单 |

## 安全提醒

- Application Password 泄露 = 别人能以你的身份改站。泄露立即去后台 **删除该 Application Password**（权限立刻失效，不用改主密码）。
- CLAUDE.md 含明文密码，**不要把这台机器的 ~/.claude 目录提交到任何 git 仓库**。
