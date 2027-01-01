# 01 — Cloudflare 加站基线 / SSL / 域名迁移（生产实测）

## 1. 域名 DNS 迁移到 CF

1. 域名注册后 **NS 直接切 Cloudflare**（免费计划够 B2B 站用）。加站后等 zone active。
2. ⚠️ **大坑：原注册商解析记录全部失效**。域名原在阿里云/其他注册商配的邮箱记录、子域记录，NS 切走后**全部只认 CF**——切 NS 前先把记录清单导出，切完逐条在 CF 重建。
3. 主域用 www（`www.example.com` 为规范域），apex 做 301 到 www。

## 2. SSL 基线

- CF SSL/TLS 模式 = **Full (strict)**。
- 源站证书两条路：certbot（Let's Encrypt，90 天自动续）或 CF Origin Certificate（15 年免续期）。
- **certbot 路线的坑**：HTTP-01 验证要求 **TCP 80 必须常开放**（经 CF 的 301 跳 https，LE 会跟随且不校验目标证书；443 的 acme 位做兜底）。为了"安全"关掉 80 = 续期必挂。
- CF 的 Always Use HTTPS 开启后，**源站 nginx 已做单跳 301 的话，CF 侧别再叠 Redirect Rule**——两处都开会产生双跳 301。排查看完整响应链，别只看最终 200。

## 3. Cache Rules 必配三条（顺序重要，0A 放最上面）

```
0A: AI bot UA bypass cache    ← 已知 AI 爬虫 UA 全部强制回源
1A: /wp-content|wp-includes   ← 静态资源 edge 缓存 7d
1B: 匿名 HTML edge 7d          ← bypass: wp-admin / wp-json / /inquiry / /contact
                                 / cart / checkout / ?s= / preview= / 登录 cookie
```

**为什么 0A 必须存在**：CF 边缘直接打发 AI 爬虫，源站 nginx 日志全 0——你永远统计不到 GPTBot/ClaudeBot 抓了多少页。绕过缓存后，nginx 日志就是 GEO（AI 可见性）数据源，配合 24h/7d 分档统计。

## 4. CF 缓存纪律

- **HEAD 请求测缓存状态必错**——验证一律用 GET 看 `cf-cache-status` 响应头（HIT/MISS/EXPIRED）。
- purge 之后**必须双侧回热**（106 + 43 两台出口各跑一遍 warm 脚本），回热后以浏览器 UA 公网实测 HIT 才算发布闭环。purge 不回热 = 打空全球缓存，全站回源，用户可感变慢。
- 改缓存规则前先备份 ruleset JSON（可回滚）。
- 国内访问"忽快忽慢/此快彼慢"= CF anycast IP 质量抽签 + 浏览器缓存热度，**属正常现象，别误判为站点缺陷**。

## 5. 源站 nginx vhost 要点

- apex → www 单跳 301；wp-login.php 限速；`.well-known` acme 位放行；裸 IP vhost 保留 noindex（不参与收录）。
- 本地测试用 `curl -k --resolve 域名:443:127.0.0.1` 绕过公网直打源站。

## 6. 发布闭环（每次内容改动都走）

```
备份(~/backups/日期主题/) → 批量改 → DB 实查核对
→ CF purge → 双侧回热 → GET 实测 cf-cache-status: HIT
→ IndexNow(真 key) → live 断言（实抓 <title> 核对）
```
