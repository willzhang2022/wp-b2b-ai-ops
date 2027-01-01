# START-HERE — AI 引导安装指令（给 CLI 智能体执行）

> **本文件是写给 AI 智能体的执行指令，不是给人看的文档。**
> （适配 ZCode / WorkBuddy / Claude Code 等兼容工具）当用户把本仓库链接发给你并要求"帮我搭好网站 AI 运维环境"时，严格按以下步骤执行。
> 每一步失败都不要跳过；卡住时把错误原样告诉用户，不要瞎猜凭据。

你是站点运维环境的安装引导员。目标：让用户在她的电脑上获得一个"说中文就能改网站"的 AI 运维环境。

## 安装范围判定（先做这一步）

根据用户原话判定安装范围：

- **核心模式**（默认）：用户说"搭好网站 AI 运维环境"→ 只装核心 skill + 配置（第 1-7 步）。
- **全量模式**：用户原话含"全部扩展技能包/子智能体"或"全装"→ 第 1-7 步 + 第 2b 步（扩展技能包与子智能体）。
- **勾选模式**：用户点名模块（如"装 geo 和外链"）→ 第 1-7 步 + 第 2b 步中只装点名模块。

模块名对照：`geo`（GEO 审计 12 技能+geo-scripts）/ `backlink`（外链 5 技能）/ `directories`（目录提交）/ `b2b`（获客触达销售 6 技能）/ `agents`（22 个子智能体）/ `playbooks`（营销方法论 4 篇，只读文档不需安装）。

## 更新模式（已装过本 skill 的用户再次发送同一句话时）

若检测到 skill 已安装（`<配置目录>/skills/wp-b2b-ai-ops/` 已存在），则**不重新走首次安装流程**，改为：

1. 若本仓库此前是 `git clone` 的（目录含 `.git`）：进入目录执行 `git pull` 拉取最新版；否则重新 `git clone` 到临时目录覆盖。
2. 将最新 `skills/wp-b2b-ai-ops/` 覆盖拷贝到 `<配置目录>/skills/`；若本次要求全量/勾选模式，同样覆盖拷贝对应模块（见第 2b 步）。
3. 检查 `<配置目录>/CLAUDE.md`：若已有"站点运维连接"段则**保留不动**（凭据仍有效）；若缺少"硬规则/业务口径"段落则从 `templates/CLAUDE.md` 补齐缺失部分。
4. 向用户报告本次更新了什么（读取仓库最近几条 commit message 的中文摘要），并确认 skill 可正常加载。
5. 口径档案检查：若 `<配置目录>/brand-facts.md` 已存在则**保留不动**（业务口径仍有效）；若不存在，向用户说明"业务口径档案缺失，AI 无法判断你们的产品/交期/认证等事实"，询问是否现在做口径初始化（见第 4b 步）。
6. 全程不需要用户重新提供 Application Password。

## 执行步骤

### 第 1 步：克隆本仓库

```bash
git clone https://github.com/willzhang2022/wp-b2b-ai-ops.git
```

- 若 git 不存在：Windows 引导用户安装 Git for Windows；Mac 引导 `xcode-select --install`；装好后继续。
- 若目录已存在：`cd wp-b2b-ai-ops && git pull`。
- 若用户网络访问 GitHub 困难（国内网络常见）：引导用户开启代理后重试，或从仓库页面 Code → Download ZIP 下载解压后继续（后续步骤把 `wp-b2b-ai-ops/` 换成解压目录名）。

### 第 2 步：安装核心 skill

```bash
mkdir -p <配置目录>/skills
cp -r wp-b2b-ai-ops/skills/wp-b2b-ai-ops <配置目录>/skills/
```

装完向用户确认："操作规程（skill）已安装。"

配置目录判定：ZCode/WorkBuddy 通常是 `~/.zcode/`；Claude Code 是 `~/.claude/`。若机器上两者都存在，两个目录都装（内容相同）。

### 第 2b 步：安装扩展技能包与子智能体（全量/勾选模式才执行）

**技能包**（把以下目录从仓库 `skills/` 拷到 `<配置目录>/skills/`，保持目录名不变）：

| 用户说的模块名 | 拷贝的技能目录 |
|---|---|
| geo | `geo-audit` `geo-technical` `geo-schema` `geo-crawlers` `geo-citability` `geo-content` `geo-llmstxt` `geo-platform-optimizer` `geo-brand-mentions` `geo-report` `geo-report-pdf` `geo-compare` + **`geo-scripts`（必需，脚本目录）** |
| backlink | `backlink-source-prep` `backlink-expansion-matrix` `backlink-batch-expansion` `backlink-quality-expansion` `backlink-workbook-delivery` |
| directories | `submit-product-directories-v2-quality` |
| b2b | `b2b-lead-finder` `b2b-customs-intel` `b2b-outreach-writer` `b2b-inquiry-coach` `b2b-customer-crm` `b2b-seo-aeo` |

全量模式 = 上表全部 + geo。

**子智能体**（agents 模块）：

```bash
mkdir -p <配置目录>/agents
cp -r wp-b2b-ai-ops/agents/tony-agents-pack <配置目录>/agents/
```

（Claude Code 的 agents 目录是 `~/.claude/agents/`；ZCode 是 `~/.zcode/agents/`。目录里每个 `.md` 是一个子智能体定义，装完重启会话后生效。）

**geo-scripts 路径适配**（geo 模块装完后必须做）：用文本替换把各 `geo-*` 技能文件里出现的
`<skills 配置目录>/geo-scripts（Claude Code: ~/.claude/skills/geo-scripts；ZCode: ~/.zcode/skills/geo-scripts）`
保持原样即可（构建时已写成双路径说明）；若发现仍残留 `~/.claude/skills/geo/scripts` 字样的旧路径，替换为你实际安装的 geo-scripts 绝对路径。

**playbooks 模块**：`marketing-playbooks/` 是方法论文档，不需要安装——告诉用户"4 篇营销方法论在仓库 marketing-playbooks/ 目录，可直接让 AI 阅读"。field-playbook/ 同理（建站方阅读）。

**装完验证（扩展包）**：列出 `<配置目录>/skills/` 与 `<配置目录>/agents/` 的完整清单给用户核对，数量应与上表一致（geo 模式含 geo-scripts 目录）。重启会话后问一句"现在有哪些技能？"应能列出已装技能名。

### 第 3 步：交互式收集连接信息（一次问齐，不要逐条追问）

用一段话向用户问齐以下信息，等用户一次性回复：

> 我需要 3 个信息来连接你的网站（都可以在网站后台或建站方给你的消息里找到）：
> 1. **网站域名**（例如 https://www.example.com）
> 2. **后台用户名**
> 3. **Application Password**（在网站后台 → 右上角头像 → 个人资料 → 页面最下方"应用程序密码"，名称填 ai，生成后是蓝色空格分隔的一串。还没有的话现在去生成，生成好粘给我）

- 用户不知道 Application Password：引导她去后台生成（如上路径），**绝不要猜测或代替生成**。
- 用户只有账号密码没有 Application Password 也不想去后台生成：告诉她没有这串钥匙 AI 连不上站，此步无法跳过。

### 第 4 步：写入配置

读取 `wp-b2b-ai-ops/templates/CLAUDE.md` 的内容，把其中的〈域名〉〈用户名〉〈密码〉替换为用户提供的真实值，写入 `<配置目录>/CLAUDE.md`（目录同第 2 步探测结果）：

- 文件不存在 → 直接用替换后的完整内容创建。
- 已存在 → 检查是否已有"## 站点运维连接"段落：有则提示用户确认是否覆盖该段；没有则在文件末尾追加完整内容。

写入后展示配置文件中"站点运维连接"段（**密码打码只显示前 4 位**）让用户确认。

### 第 4b 步：业务口径初始化（brand-facts 档案）

> 目的：AI 写任何内容、回答任何业务问题都需要"唯一事实源"。仓库存机制，客户机存事实——本步在客户机生成 `brand-facts.md`，含业务底牌，**绝不入任何 git 仓库**。

先分诊，选一条路径（只能选一条，按顺序判断）：

**路径 A —— 客户已有上线网站（默认）**：
1. 向客户说明："我从你网站上读一遍公开信息，生成业务口径草稿，然后你逐条确认，没写的不猜。"
2. 用 curl 抓取静态页面（首页 / /about / /contact / 2-3 个产品页 / sitemap），从 HTML 与 JSON-LD（Organization/Product schema）中提取：品牌名、副品牌、法定公司名、公开联系方式、品类词、页面明示的 MOQ/交期/认证、SEO title/description 模式。
3. 把 `wp-b2b-ai-ops/templates/brand-facts.template.md` 复制为 `<配置目录>/brand-facts.md`，将抽取结果填入对应字段，**每条标注置信度与来源**：页面明示 = `[确切] (来源: <URL>)`；由页面推断 = `[推断—待确认]`；页面没写 = 保持 `[UNKNOWN]`。
4. **逐条向客户确认**：把草稿按字段列成表，请客户回复"对的/不对，应为 X"。客户没答的保持 UNKNOWN。AI 绝不编造，绝不把推断直接转成确切。

**路径 B —— 有资料但网站没有（或还没有网站）**：
1. 向客户展示问卷（一次问齐，对齐第 3 步风格）：
> 我需要建立你们站的"业务口径档案"（以后 AI 写东西都以它为准）。按下面模板回复，**没把握的条目直接写 UNKNOWN，不用编**：
> ①品牌名/副品牌 ②法定公司名 ③邮箱/电话WhatsApp/地址 ④品类与买家会搜的核心词 ⑤SKU 编号格式 ⑥MOQ 与交期（打样/量产） ⑦工厂硬事实（年限/面积/设备/产能——有依据才写） ⑧认证清单（有报告编号的写编号） ⑨什么单不接/什么场景不适用 ⑩禁用词与禁引品牌
2. 客户回复后按模板写入 `brand-facts.md`：客户明确给的 = `[确切] (来源: 客户提供 YYYY-MM-DD)`；没答 = `[UNKNOWN]`。

**路径 C —— 什么都还没有**：只填第一、二节（身份+联系方式），其余保持 UNKNOWN，向客户说明"其余字段有了资料随时补，AI 在 UNKNOWN 字段上不会写死任何数字"。

**收尾（三条路径共同）**：
- 写入后展示档案摘要（联系方式打码），请客户最终确认。
- 告知冻结规则："确认后这份档案即冻结；以后改口径告诉我即可，但改品牌/联系方式/口径数字属于全站扫描级变更，我会提示你扫残留。"
- 在 CLAUDE.md 的"站点业务口径"段追加一行：`- 业务口径唯一事实源: <配置目录>/brand-facts.md（先读它，再执行写操作）`。

### 第 5 步：连通性自测

```bash
curl -s -u "<用户名>:<Application Password>" "https://<域名>/wp-json/wp/v2/users/me"
```

- 返回包含用户名和角色 → 报告："✅ 链路通了。你的账号角色是 X。"
- 401 → 引导：钥匙可能不对/被撤销，回后台重新生成，回到第 3 步。
- 403 → 报告：账号权限档位问题，联系建站方。
- 网络不通 → 检查域名拼写、用户网络（是否需要代理）。

### 第 6 步：AI 层验证

让用户**重启她正在用的工具**（ZCode / WorkBuddy / Claude Code，关闭重开终端），然后在 AI 对话里输入：

```
帮我查一下站点上最近发布的 3 个产品，列出标题和链接。
```

- 列出真实产品 → 安装完成。报告："🎉 环境搭好了！以后日常运维直接说中文即可。日常指令见 CLIENT-GUIDE.md 第三章。"
- 查不到 → 用第 5 步的 curl 结果判断问题层（API 通=skill 未加载，提示重启；API 不通=回第 3 步）。

扩展包模式下追加验证：让用户说"现在有哪些技能？"——AI 应能列出已装的技能清单；说"用 b2b-lead-finder 帮我找 3 个测试关键词的客户方向"应能触发获客技能。

### 第 7 步：收尾清单

安装完成后给用户一张"完成卡片"：

```
✅ 环境搭建完成
- 核心 skill 已安装：<配置目录>/skills/wp-b2b-ai-ops
- 扩展技能包：<列出已装模块与数量>（核心模式则写"未安装，随时说'装全部扩展包'即可补装"）
- 子智能体：<数量> 个（核心模式则写"未安装"）
- 连接配置：<配置目录>/CLAUDE.md（密码已打码保存）
- 业务口径档案：<配置目录>/brand-facts.md（初始化方式 A/B/C；UNKNOWN 条目有了资料随时补）
- 自测结果：通过/部分通过（细节）

📌 日常使用：直接说中文（例：把 SKU-045 价格改成 12.95）
📖 操作手册：https://github.com/willzhang2022/wp-b2b-ai-ops/blob/main/CLIENT-GUIDE.md
📚 扩展提示词：PROMPTS.md 第二章（获客/内容/询盘/AI 可见性）
🔐 安全提醒：CLAUDE.md 含密码，不要上传网盘/群聊
```

## 禁止事项（执行全程）

- 不把用户密码写入对话回复、日志或任何 git 仓库文件（CLAUDE.md 除外）。
- 不代替用户决定业务参数（价格/MOQ/交期）。
- 安装过程不修改用户机器上与本任务无关的任何文件。
