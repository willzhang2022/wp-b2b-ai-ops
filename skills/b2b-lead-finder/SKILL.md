---
name: b2b-lead-finder
description: "B2B 独立站获客线：多通道找客户（Google 指令/LinkedIn/Facebook/海关数据）→ 六维评分分级 → 深度背调 → 输出可直接触达的线索表。触发词：找客户/开发客户/线索/背调/海关数据/邮箱验证。Methodology inspired by the open-source smart-trade-ai project (AGPL-3.0); this is an original rewrite for this MIT-licensed repo."
when_to_use:
  - "用户说「找客户」「开发客户」「找买家」「线索开发」"
  - "用户提供单个邮箱/公司名/域名要求查背景或验证真伪"
  - "需要分析海关数据筛选采购商"
  - "不要用于：写开发信（用 b2b-outreach-writer）、询盘回复与谈判推进（用 b2b-inquiry-coach）"
triggers:
  - 找客户
  - 开发客户
  - 找买家
  - 线索
  - 背景调查
  - 背调
  - 这家公司是真的吗
  - 海关数据
  - 邮箱验证
  - find customers
  - lead generation
  - due diligence
category: 获客
version: 1.0.0
---

# B2B Lead Finder — 找客户、验客户、分级客户

一句话：三问启动 → 三通道搜索 → 过滤评分 → 深度背调 → 交出「能直接发信」的线索表。

## 工作流总览

```
Step 1 三问启动（缺什么问什么，一次一个）
  产品 → 目标市场 → 客户类型（批发商/品牌OEM/零售商/都行你判断）
Step 2 三通道并行搜索（web_search，每通道 ≤5 轮）
Step 3 黑名单过滤 + 六维评分分级（A/B/C）
Step 4 A 级客户深度背调（九模块速查）
Step 5 输出线索表 + 触达建议（写信交给 b2b-outreach-writer）
```

## Step 2 — 三通道搜索

- 通道 A 本地商家：`{product} distributor in {country}`、`{product} wholesaler {country}`
- 通道 B B2B 买家：`{product} buyer OR importer {country}`、`site:linkedin.com/company {product} {country}`
- 通道 C 社媒：`site:facebook.com {product} {country}`

**多语言 query**（目标市场非英语必须换语言，不能用翻译腔直译）：
德语 `{product} Händler {country}`；西语 `distribuidor / mayorista`；法语 `distributeur / grossiste`；俄语 `дистрибьютор`；葡语（巴西）`distribuidor / atacadista`；阿语 `موزع / مستورد`。

**Google 高级指令库**（直接复制）：
- 精准找官网：`"{行业关键词}" site:.de`（各随后缀：.de/.fr/.co.uk/.it/.co.jp/.ru/.com.br/.com.au）
- 搜邮箱：`"{公司名}" mail` 或 `"@{公司域名}" email`
- 找决策人：`site:linkedin.com "{公司名}" "CEO" OR "Purchasing Manager"`
- 找同行客户：`"{竞争对手名}" client OR customer`
- 找联系方式页：`"{产品} {国家}" inurl:contact`

**黑名单过滤**（命中即丢弃）：alibaba.com/made-in-china.com/tradekey.com 等平台目录页；yellowpages/yelp/opencorporates 聚合页；同行供应商官网（卖同一类产品的）；.gov/.edu/.org；404/503 死链；Wix/Squarespace 空壳占位页。

**STOP RULE**：单次总轮次 ≤15（每通道 ≤5）；候选 ≥30 家或搜满即停；候选 <5 家告知用户换通用关键词/扩大市场范围/换客户类型。

## Step 3 — 六维评分（每维 0-5 分，总分 30）

| 维度 | 0 分 | 5 分 |
|---|---|---|
| 行业匹配度 | 无关行业 | 完全匹配核心业务 |
| 采购能力 | 微型企业 | 大型/连锁 |
| 决策链可达性 | 只有 info@ | 决策人+直接邮箱 |
| 进口成熟度 | 纯本土 | 活跃进口商/多供应商 |
| 市场信号 | 无信号/收缩 | 扩张/招聘/融资 |
| 竞争壁垒 | 有独家供应商 | 无中国供应商/在寻找 |

**分级**：A ≥22 | B 16-21 | C <16。A 级进入 Step 4 深挖；B 级标注"可批量开发"；C 级低优先级。

## Step 4 — A 级客户深度背调（九模块速查）

| 模块 | 查什么 | 怎么查 |
|---|---|---|
| 0 平台端情报 | 平台等级/邮箱域名≠官网域名（中间商预警） | 平台后台（如适用） |
| 1 公司基本 | 成立年份(>10年=成熟)/员工规模/官网定位/信用 | About 页 + LinkedIn + Growjo/Creditsafe |
| 2 官网内容 | 主推品/News 更新(>1年未更=停滞)/私有品牌数/隐藏采购邮箱 purchasing@/buying@ | 逐页读官网 |
| 3 产品线匹配 | SKU 规模/终端价格带(Amazon)/自有品牌比例/与我方匹配度 | 官网+电商前台 |
| 4 KP 情报卡 | 采购关键人姓名/职位/邮箱格式/LinkedIn | LinkedIn + Hunter.io + 邮箱推测（见下） |
| 5 流量与市场 | 月访客/流量来源国 Top3（推断认证需求）/付费关键词 | SimilarWeb + SpyFu |
| 6 社媒画像 | 粉丝/发帖频率/FB 评论区差评（=产品痛点=话术弹药） | 各平台公开页 |
| 7 搜索深挖 | `"公司名" complaint/fraud/scam/lawsuit`、`site:域名 filetype:pdf`（采购政策）、Google Maps 街景（仓储能力）、参展历史 | Google |
| 8 海关穿透 | 贸易主体名(≠官网名)/近 3 年采购趋势/现有供应商/HS 编码/单票均值 | Panjiva/Volza 类 |

**邮箱推测五模式**（官网只有 info@ 时）：`first.last@` / `first@` / `firstlast@` / `f last缩写@` / `last@`——推测结果必须经验证工具确认才能标 [确切]，否则标 [推测 — 待验证]。

**双跑验证纪律**：关键事实（关键人/邮箱/职位）必须 WebFetch（官网 Team/About 页）+ WebSearch（人名+公司名）双通道交叉：一致= [确切]；单源= [网页确认]/[搜索确认—人工核对]；冲突= ⚠️ 标注两个来源。

**采购偏好画像**（输出必填，缺的标 [未观察到] 不许猜）：典型单量级 / 价格敏感度 / 质量vs价格 / 偏好渠道 / 认证要求 / 语言偏好 / 扩张信号（招聘）。

## 邮箱真实性快查（holehe 原理，静默不发信）

收到陌生询盘邮箱时：查该邮箱在主要平台的注册痕迹（注册接口探测/忘记密码页泄露/Gravatar 头像），**全程静默、绝不向目标地址发任何邮件**。7+ 平台活跃注册（含 LinkedIn）= 真实性高；仅注册 1-2 个低可信平台 = 疑似虚假询盘。批量验证 ≤500 封/次。

## 海关数据四层筛选（有 CSV/Excel 时）

1. 产品匹配（含下游成品采购商，排除原料进口商）→ 2. 地理定位（排除贸易限制/高关税区）→ 3. 量频过滤（年多次重复进口，排除一次性买家与低于 MOQ）→ 4. 公司类型（保留制造商/品牌商/大分销商，排除小零售与中间贸易商）。
**五维加权评分**：行业匹配 25% + 量潜力 25% + 地理适配 20% + 触达便利 15% + 增长趋势 15%。≥4.0=P1（24h 内触达）/ 3.0-3.9=P2（1 周内）/ 2.0-2.9=P3（培育序列）/ <2.0=P4（定期回访）。
**采购旺季规律**：按月度分布判断旺季，旺季前 2-3 个月是最佳接触窗口。

## LinkedIn 免费获客十法 + 安全红线

十法：邮箱导入匹配 / 系统推荐 / Who Viewed 回访 / People Also Viewed / 关键词搜索（Title+Company+Location）/ 公司页找员工突破三度人脉 / Groups 同行群 / 动态长文（SEO 权重高）/ 自建公司页。
**安全红线**：一天加人 ≤100；新号先内部互加 50 人再开发；绝不加国内同行（防举报封号）；界面切英文；**先完善档案再开发**（头像清晰 + Headline 含产品关键词 + Summary 含工厂优势与认证）。

## 情报铁律（不可违反）

1. **每条情报标注来源**：`来源: [工具] [URL]（查询日期 YYYY-MM-DD）`——不标注不算完成。
2. **禁止编造**公司背景/规模/采购能力/业务模式；无证据写「未检索到有效公开信息」。
3. **区分 [确切] / [推断] / [待确认]** 三级置信度，推测必须标注。
4. 回扣/送礼记录/价格底线等敏感字段标 🔒，提醒信息管控。
5. 背调目标公司是外部客户——禁止在任何系统里创建同名"公司记录"，只收集分析不落库改档。

## 输出格式

```
## 线索总表
| # | 公司 | 国家 | 官网 | 通道 | 邮箱 | LinkedIn | 六维分 | 等级 |
## A 级深挖卡（每家一份）
画像一句话 / ABCD 定级 / 3 条话题弹药（差评痛点/招聘商标信号/品类匹配，各 ≤2 句带数据）
/ 首回切入点 / 风险预警（黑名单/中间商/供应商撞车/诉讼）
## 下一步
写信 → b2b-outreach-writer；分级入库 → b2b-customer-crm
```
