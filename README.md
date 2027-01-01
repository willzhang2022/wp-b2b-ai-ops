# WP B2B AI Ops — 让非技术客户用 CLI 智能体安全运维 WordPress B2B 独立站

## 场景（这个仓库解决什么问题）

你给客户做了一个 WordPress B2B 独立站（询盘模式，WooCommerce 产品目录），交付后客户提出：
**"以后我自己用 AI 工具来运营维护这个站。"**

客户不是技术人员。直接给服务器权限，AI 一句错误命令就可能把生产站改坏；
完全不放手，客户又没有自主能力。这个仓库提供一套经过生产验证的**半托管交接方案**：

- **一条执行巷道**：客户在本地用 CLI 智能体（ZCode / WorkBuddy / Claude Code 等兼容 CLAUDE.md 的 CLI Agent），
  通过 WordPress Application Password 调 REST API，完成 90% 的日常运维——
  改价格、上新产品、发博客、补 FAQ、看 GSC/GA4 数据周报。
- **一个草稿层**：任何聊天 AI（Meta AI / ChatGPT / 豆包…）只负责出文案初稿，**不落地**；
  落地发布一律走执行巷道，保证每一步可审计、可回滚。
- **一层托底**：建站方保留架构层（主题代码 / 插件 / 服务器 / CF / DNS / 邮箱），
  每日自动备份 + 月度巡检兜底。

```
客户（非技术）
 ├─ 执行巷道：CLI 智能体 + Application Password → 生产站 REST API（改价/上新/发博/周报）
 ├─ 草稿层：  聊天 AI 出初稿 → 人工审 → 执行巷道落地
 └─ 架构需求：提需求 → 建站方工单
建站方托底：每日备份 + 月度巡检 + 应急响应
```

核心设计原则：**高频低危给客户，低频高危留建站方，聊天 AI 只出稿不执行。**

## 一句话引导安装（推荐入口）

用户拿到仓库链接后，**只需要把自己电脑上的 AI 工具打开，粘贴这一句话**：

```
请打开 https://github.com/willzhang2022/wp-b2b-ai-ops/blob/main/START-HERE.md
并严格按它执行，帮我搭好网站 AI 运维环境。
```

AI 会自动：克隆仓库 → 装 skill → 交互式问你 3 个连接信息 → 写配置 → 连通自测 → 给完成卡片。
全程无需手动敲配置，详见 [START-HERE.md](START-HERE.md)。

**要连扩展技能包一起装**（获客/SEO/GEO/外链全套 + 22 个子智能体），粘贴这句：

```
请打开 https://github.com/willzhang2022/wp-b2b-ai-ops/blob/main/START-HERE.md
并严格按它执行，帮我搭好网站 AI 运维环境（含全部扩展技能包和子智能体）。
```

## 仓库内容

| 文件/目录 | 用途 |
|---|---|
| [INSTALL.md](INSTALL.md) | 客户开箱安装指南：Application Password → 配置 → 装 skill → 自测，15 分钟 |
| [START-HERE.md](START-HERE.md) | **AI 引导安装指令**（给智能体执行）：首次安装 + 更新模式 + 全量/勾选装扩展包 |
| [templates/CLAUDE.md](templates/CLAUDE.md) | 客户端硬规则+连接配置模板，追加到客户 `~/.zcode/CLAUDE.md` |
| [templates/brand-facts.template.md](templates/brand-facts.template.md) | 业务口径档案模板：安装时 AI 初始化（有站自动读站抽取/无站问卷收集），客户逐条确认后冻结为唯一事实源——仓库存机制，客户机存事实 |
| [skills/wp-b2b-ai-ops/](skills/wp-b2b-ai-ops/SKILL.md) | 核心技能——WP B2B 站运维操作规程（REST API 配方 + 硬规则 + 内容方法论） |
| [SOP.md](SOP.md) | 建站方视角的完整交接 SOP：基建清单 → 带跑 → 客户自主 → 托底条款 |
| [CLIENT-GUIDE.md](CLIENT-GUIDE.md) | **给客户的完整中文操作手册**：首次配置、日常操作步骤、安全须知、应急流程 |
| [PROMPTS.md](PROMPTS.md) | 客户日常运维提示词库：上新、改价、发博、SEO/GEO、周报、应急 + 扩展模块提示词 |
| [field-playbook/](field-playbook/README.md) | 生产实测专项章节：CF 加站基线 / 企业邮 DKIM / 服务器加固 / 建品导入与归档页 / 询盘反垃圾 |
| [skills/](skills/) | 扩展技能包（见下表） |
| [agents/tony-agents-pack/](agents/tony-agents-pack/) | 22 个子智能体（工程/内容/获客/审查四线） |
| [marketing-playbooks/](marketing-playbooks/) | 营销方法论 4 篇：EDM / CRO / 品牌市场 / 数据诊断 |
| [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md) | 第三方组件许可与署名 |

## 扩展技能包一览（skills/）

| 模块 | 技能 | 一句话用途 |
|---|---|---|
| 运维（核心） | `wp-b2b-ai-ops` | REST API 运维规程：改价/上新/发博/FAQ/SEO 标题/GSC 周报 |
| GEO 审计 ×12 | `geo-audit` `geo-technical` `geo-schema` `geo-crawlers` `geo-citability` `geo-content` `geo-llmstxt` `geo-platform-optimizer` `geo-brand-mentions` `geo-report` `geo-report-pdf` `geo-compare` | AI 搜索可见性全套：技术审计/可引用性评分/schema/llms.txt/爬虫接入检查/报告生成（配套 `geo-scripts/`） |
| 外链 ×5 | `backlink-source-prep` `backlink-expansion-matrix` `backlink-batch-expansion` `backlink-quality-expansion` `backlink-workbook-delivery` | 外链双线矩阵：源数据准备→编排→批量池→质量编辑→工作簿交付（**新站 0-6 个月冷启动期不用**） |
| 目录提交 | `submit-product-directories-v2-quality` | 产品目录站真实提交：资格深筛+质量门禁+授权级执行+证据留档 |
| 获客 ×2 | `b2b-lead-finder` `b2b-customs-intel` | 多通道找客户+九模块背调；海关数据四层筛选挖采购商 |
| 触达 ×1 | `b2b-outreach-writer` | 开发信/推广信/跟进信：反 AI 腔+角色分层+事实核查五问 |
| 销售推进 ×1 | `b2b-inquiry-coach` | 询盘回复黄金 2 小时 SOP+双 AI 对抗打磨+五阶段管线+谈判六筹码 |
| 客户管理 ×1 | `b2b-customer-crm` | A/B/C/D 分级+DMU 映射+15 维画像 |
| 内容 ×1 | `b2b-seo-aeo` | SEO+AEO 双优化文章：Pillar/Cluster+八项决策价值清单 |

## 安全边界（为什么这样设计）

| 客户侧 | 建站方 |
|---|---|
| ✅ 产品上下架 / 改价 / 文案 / FAQ / 博客 / 内链 / 周报 | 🔒 主题与 mu-plugins 代码 |
| ✅ SEO 标题优化 / GEO 内容 / AI 可见性自测 | 🔒 插件装卸与更新（月度窗口统一做） |
| ✅ GSC / GA4 数据读取 | 🔒 服务器 / CF / DNS / 企业邮箱 |
| ❌ 无 SSH（物理隔离，非约定） | 🔒 GSC property 迁移 / 批量百条级重写 |

所有写操作走 REST API + WP 修订版本，可回滚；兜底是每日备份。
客户物理上做不了高危操作——安全边界靠权限设计，不靠口头约定。

## 冲突修订记录（旧方法 → 生产实测新口径）

以 2026-12-30 之后 生产站实测为准，旧文档/旧技能与之冲突处已按此修订：

| # | 旧做法 | 生产站实测新口径 | 落点 |
|---|---|---|---|
| 1 | IndexNow 靠 mu-plugin 自动推送即可 | 发布闭环 purge 后**必须用 webroot 真 key 主动提交**；假 key 返回 202 假成功 | `skills/wp-b2b-ai-ops` GEO 节 |
| 2 | llms.txt 是"early adopter 杠杆" | 上线当天部署作 GEO **基建**，不当排名杠杆宣传（Google 官方：AIO 无专用优化） | `b2b-seo-aeo` GEO 纪律 |
| 3 | 外链越早铺越好 | **新站 0-6 个月不追求外链**；内容优先，成长期再上批量+质量双线 | backlink 模块标注 + `b2b-seo-aeo` |
| 4 | SEO 标题无长度纪律 | ≤60 字符硬校验防截断（批量重写用整字段重写） | `b2b-seo-aeo` + SOP 坑表 |
| 5 | Coming Soon 开着无所谓 | 上线第一条检查：无痕窗口确认无 Coming Soon 劫持 | `field-playbook/04` |
| 6 | 无价商品随手补 price=0 | 无价商品保持无价，模板适配询盘按钮（Woo 视为不可购买的坑） | `field-playbook/04` |
| 7 | 防火墙先收紧再放行 | **先放行 SSH 再收紧**（控制台防火墙自锁事故定式） | `field-playbook/03` |
| 8 | 邮箱记录配在注册商处 | NS 切 CF 后一切记录只认 CF；验证 CNAME 灰云；DKIM 后台远程验证 | `field-playbook/02` |

## 适用与不适配

**适用**：WordPress + WooCommerce 的 B2B 询盘站、内容站；客户想自主运营但无技术背景；单人/小团队交接。权限档位默认建议 Shop Manager，客户拍板用管理员亦可（见 SOP P1）。

**不适配**：SaaS 建站平台（Shopify 等，API 形态不同但思路可平移）；需要客户自管服务器的场景；大团队多角色协作。

## License

MIT — 拿去用，署名随意。第三方组件许可与署名见 [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md)（geo 技能与外链技能为上游 MIT 项目原样收录；b2b 技能与营销方法论为改写版并注明灵感来源）。
