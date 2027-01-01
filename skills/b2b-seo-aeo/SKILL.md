---
name: b2b-seo-aeo
description: "SEO + AEO 双优化文章：Google 排名与 AI 搜索（ChatGPT/Perplexity/Google AI Overviews）同时优化。Pillar/Cluster 结构、AEO 问题三类法、14 项优化清单。触发词：SEO 文章/AEO/写博客/内容营销。Methodology inspired by the open-source smart-trade-ai project (AGPL-3.0); rewritten with site-launch-0to1 field-tested rules for this MIT-licensed repo."
when_to_use:
  - "写博客文章/行业文章/关键词文章"
  - "用户提到 SEO、AEO、AI 搜索优化、内容营销"
  - "不要用于：付费广告（不在本技能范围）"
triggers:
  - SEO 文章
  - AEO 文章
  - 写博客
  - 内容营销
  - 长尾关键词
  - Pillar Page
  - 主题集群
  - write blog post
  - answer engine optimization
category: 内容
version: 1.0.0
---

# B2B SEO + AEO 双优化文章

一句话：SEO 赢排名，AEO 赢引用——AI 搜索引擎引用"能被一段话提炼出硬核事实"的页面，不是最长的页面。

## 铁律

1. **必须 SEO 和 AEO 同时做**——只做 SEO 会在 AI 搜索里不可见
2. **硬事实前置**：年限/产能/认证等具体数字放最前面；AI 引用的前提是页面能被一段话提炼出明确结论
3. **没有数据不硬编**："独家测试""行业领先"无报告编号 = 买家工程师一眼识破
4. **站内纪律（生产实测口径）**：SEO 标题 ≤60 字符硬校验防截断；内链只链**更早发布**的文章；发布前逐链 HEAD 检查 200；FAQ 结构化数据存原生数组格式
5. **每次跟进必须能回答"买家读完能做什么决定"**——补上别人没答的决策信息，不是写更长

## 双优化工作流

### Phase 1 — 关键词与意图
- web_search 看该关键词的 SERP 和 AI 回答现状：谁被引用？答案缺什么？
- 长尾扩展：Google "People Also Ask" + "Related Searches"；用 AI 模拟进口商视角（"德国采购经理会怎么搜…"）
- 优先选**低竞争 + 转化意图**的长尾词

### Phase 2 — 结构设计
**Pillar Page**（行业基础大篇，>1500 词）：
```
H1 主标题（≤60 字符，主关键词前置）
开头 2-3 句直接回答核心问题（AI 摘要抓这里）
H2 每个角度一节（每节回答一个具体问题）
每 100-150 词一个 H3 小标题
FAQ 区块（3-5 问，schema-ready 问答对）
内链到 Cluster 文章 + 外链权威来源
```
**Cluster Article**（细分问题，>800 词）：围绕 Pillar 的一个子问题写透。

### Phase 3 — 双策略写作
**SEO 侧**：核心词出现在 H1、前 100 词、至少一个 H2；LSI 词自然分布；标题含数字或问句；图片文件名含关键词（连字符）、Alt 描述含关键词、压缩 ≤100KB。
**AEO 侧**：开头直接给答案（AI 常摘开头）；多用结构化列表和表格（AI 偏好提取）；每个 H2 对应一个 AEO 问题，答案 1-3 句核心 + bullet；引文标注来源（AI 偏好引用有出处的信息）。

**AEO 问题三类法**：
- 比较式："X vs Y：哪种更适合 Z 应用？"
- 成本效率式："How much does X cost per unit for bulk orders?"
- 全周期式："What should I check before importing X from China?"

### Phase 4 — B2B 内容八项决策价值清单（动笔前逐项标状态）

适用边界 / 交期范围 / MOQ 与阶梯价逻辑 / 样品流程 / 失败条件（什么情况劝退定制）/ 测试方法（只写有报告的标准）/ 参数解释（选型对比表）/ 验货售后。**未确认的绝不写死数字**。反例速查：不写适用边界→买家错采退货索赔；只写"交期快捷"→旺季赶不出来首单变终单；冰冷 "MOQ: 3000pcs" 不解释→中小买家直接关页；吹"耐腐蚀极佳"无报告号→工程师识破。

### Phase 5 — 14 项发布前清单

Title ≤60 字符 / Meta Description 120-160 字符 / 关键词 / URL slug 含主词 / H1-H3 层级 / 图片 Alt / 可读性 / Schema 标记 / Canonical / OG 标签 / Twitter Card / 面包屑 / 替代关键词 / 内容丰富度（≥1 个数据点 + 1 个案例 + 1 个对比）。

## GEO 日常纪律（月度）

- Google AI Overviews 没有专用优化（官方口径）：可抓取、可索引、内容清晰、不雷同即可；llms.txt 作为基建部署（见 geo-llmstxt 技能），但不当排名杠杆宣传
- 每月抽 1 天：把 5-8 个高意图问题发给 ChatGPT/Perplexity + Google，记录谁被引用、答案是否稳定；连续 2-3 个月稳定引用的同行 = 标杆，拆解其事实密度
- 验证三指标：GSC 生成式 AI 表现曝光 / utm_source=chatgpt.com 流量 / 询盘表单"从哪知道我们"字段分布。**"被 AI 引用"是过程指标，询盘才是结果指标**；每月首个工作日复盘，不天天盯曲线

## 新站冷启动节奏（生产实测口径）

新站前 6 个月不追求外链（1 篇解决真问题的好文 > 100 条垃圾外链）；每周 1 篇精品 > 日更流水账；Ahrefs/SEMrush 类工具不深陷。写作流水线：AI 大纲（带知识库要点+核心词）→ 人工深改填血肉 → 实拍图/数据/案例 → 文末 CTA。

## 输出格式

```
## 元数据：标题 / 目标关键词 / Meta 描述 / AI 摘要（2-3 句直接答案）
## 正文（Markdown，可直接发布）
## FAQ（问答对，schema-ready）
## 发布自检：14 项清单逐项 ✅ + 八项价值清单状态表
```
