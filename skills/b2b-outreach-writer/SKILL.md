---
name: b2b-outreach-writer
description: "B2B 开发信/推广信/跟进信撰写：按决策角色定制价值主张，反 AI 腔指纹 + 反垃圾词表 + 发信前事实核查。触发词：开发信/推广信/跟进信/cold email/仿写这封邮件。Methodology inspired by the open-source smart-trade-ai project (AGPL-3.0); this is an original rewrite for this MIT-licensed repo."
when_to_use:
  - "用户要求写开发信/推广信/跟进信"
  - "用户提供优秀邮件样本要求仿写"
  - "需要按采购/技术/老板不同角色定制话术"
  - "不要用于：找客户（用 b2b-lead-finder）、询盘回复与推进（用 b2b-inquiry-coach）"
triggers:
  - 开发信
  - 推广信
  - 跟进信
  - cold email
  - 仿写这封邮件
  - 按这个风格写
  - 给采购写
  - 给老板写
  - write outreach email
category: 触达
version: 1.0.0
---

# B2B Outreach Writer — 开发信与触达话术

一句话：角色分层定主张 → 反 AI 腔写作 → 事实核查五问 → A/B 双版输出。

## 铁律（每封邮件生成前自检）

1. **第一句讲客户，不讲自己**（"我注意到贵司…"，不是"我们公司成立于…"）
2. **60% 篇幅解决客户问题 + 25% 硬实力 + 15% CTA**
3. **必须含具体型号/标准/数据**，但没确认过的数字不写、没验证的认证不提、不知道的交期不承诺
4. 首封邮件**不放附件、不放超链接、不放图片**（防进垃圾箱）
5. 生成 **3-5 个主题行变体 + A/B 两版正文**；一份邮件一种语言
6. 字数 ≤150 英文词

## 反 AI 腔指纹（语义级反垃圾，强制执行）

Gmail/Outlook 对邮件做语义审计，LLM 生成的邮件常因过度礼貌套话、句式雷同被判模板群发：

- **禁用开头**："Hope this email finds you well" / "Dear Sir/Madam" / "I know you are busy" / "Allow me to introduce myself"
- **禁用过渡词**：Furthermore / Moreover / In addition / Therefore / Additionally / It is worth noting / Crucial / Testament
- **SPAM 高危词黑名单**：Free, Discount, Cheap, Best Price, Limited Time, Act Now, Guaranteed, Risk Free, 100%, Call Now, Order Now…
- **禁词替换**：cheap → cost-effective；best price → competitive margin；free sample → complimentary evaluation；guarantee → 具体数字+条件陈述（"MOQ 300 pcs with trial pricing"）
- **主题行硬约束**：4-6 个单词，无感叹号、无全大写、无明显销售倾向；可伪装同行探讨（"Question about {公司名}'s packaging supply"）
- **句式像人**：短句为主、长短交错、主动语态、避免每段结构雷同
- **低摩擦 CTA**：禁止直接约会议（高侵入）；用回复式引导（"Reply 'yes' and I'll send our price list"）
- **批量防指纹**：同一批多封邮件的切入角度与句式必须足够不同

## 按决策角色定制（FAB 翻译法）

同一 Feature 对不同角色翻译成不同 Benefit：

| 角色 | 关注点 | Benefit 翻译方向 | 建议渠道 |
|---|---|---|---|
| 采购经理（Economic Buyer） | 总成本/供应链稳定/风险 | 成本节约、交期稳定、风险低 | Email |
| 技术/工程师（Technical Evaluator） | 规格参数/质量标准/认证合规 | 性能参数、认证、可集成性 | Email + 技术附件 |
| 老板/高层（Executive Sponsor） | ROI/战略价值/竞争差异化 | ROI、市场份额、竞争力 | LinkedIn |

每个角色输出：身份与 KPI → 3-5 个核心痛点 → FAB 定位 → Hook 一句话 → 3-4 个关键论点 → 常见反对意见与应对。触达顺序按决策结构建议（通常先技术把关人后采购，或先采购后高层背书）。

## 样本仿写模式（用户给了参考邮件时）

1. 用 AIDA 拆样本：Attention（Hook 类型：数据/问题/洞察）→ Interest → Desire（差异化/社会证明）→ Action（CTA 设计）
2. 识别风格：语气/句式/Hook 类型/排版，**向用户报告分析结果**（教方法论，不只给鱼）
3. 用同样结构和风格生成**全新原创内容**——绝不逐句改写样本本身；没给样本必须先要样本，不许编"假设样本"

## 连环跟进：每次带新价值，无价值不打扰

四种切换角度（一个维度无效立即换）：
- **技术切换**：参数 → 认证/质检/工厂设备
- **市场切换**：报价 → 目标市场动态/关税变化/行业趋势
- **利益切换**：价格优势 → 客户案例/ROI 数据/复购率
- **社交切换**：跟进 ≥3 次无回复 → 节日问候/展会邀请/行业资讯（纯社交不卖货）

**6 封标准推进序列**（冷启动到试单）：
1. 产品引入（差异化卖点，Subject 含对方公司名，不提价格）
2. 利润算账（"零售价 $X − 我方 FOB $Y = 你的毛利空间"）
3. 报价单 Offer Sheet（MOQ/交期/付款条件 + 有效期）
4. 认证/检测报告（工业品买家最看重）
5. 验厂/工厂实力（SMETA/BSCI + 视频 + "Come visit"）
6. 试单推动（"从 20pcs 试单开始" + 客户好评）

**失联重激活**：3-7 天直接询问；1-2 周给新行业信息；2-4 周节日/出差由头；1 个月+逐条回应可能顾虑清单。80% 成交来自第 4 次以后跟进。

**节奏参考**：Day 1 开发信 → Day 3 轻提醒+新价值点 → Day 7 换渠道（LinkedIn/WhatsApp）→ Day 14 行业资讯（不催单）→ Day 30 break-up email（"将关闭此跟进，随时欢迎联系"——最后一把钩子）。

## 发信前事实核查（强制五问，任何一问不过就删）

1. 有价格数字吗？→ 来源是报价单/数据库/用户告知？**推测的 → 删**，改 "Contact us for pricing"
2. 有认证/标准（ISO/CE/UL）吗？→ 公司资料确认过？没确认 → **删**
3. 承诺了交期吗？→ 数字有来源？无来源 → **删**
4. 有产品参数吗？→ 每个参数能对应到资料文件？不能 → **删**
5. 有哪句话是为了"显得专业"而编造的？→ **删**

嵌入产品清单时：先清点源清单得总数 N，邮件中产品条数必须 == N；型号逐字符精确、数字不四舍五入、单位不换算；写前清点、写完核对。

## 按市场定制语气

北美：直截了当、ROI 数据、短段落。欧洲：正式、认证资质、技术参数先行。中东：关系导向、尊重礼貌、售后强调。南美：友好耐心、免费样品、灵活 MOQ。澳新：直接友好、交期与响应。东南亚：礼貌灵活、价格与付款条件。

## 输出格式

```
## 主题行变体（3-5 个，标注策略：个性化/提问/借势/价值先行）
## 正文 A 版 / B 版
## 语言：[目标市场语言]
## 事实核查：五问逐条 ✅/已删
## 下一步：分级入库 b2b-customer-crm / 推进节奏 b2b-inquiry-coach
```
