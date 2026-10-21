<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
    xmlns:s="http://www.sitemaps.org/schemas/sitemap/0.9"
    xmlns:xhtml="http://www.w3.org/1999/xhtml">
<xsl:output method="html" version="1.0" encoding="UTF-8" indent="yes"/>

<xsl:template match="/">
<html>
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Setapp — Sitemap</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
    <style>
        :root{
            --bg: #2a1130;
            --bg-2: #1c0a23;
            --surface: rgba(255,255,255,0.06);
            --border: rgba(255,255,255,0.10);
            --text: #f5ebf2;
            --text-dim: rgba(245,235,242,0.72);
            --primary: #d8b4fe;
            --accent: #ec4899;
            --brand: #601853;
        }
        *{ box-sizing: border-box; }
        body{
            margin: 0;
            background: linear-gradient(180deg, var(--bg) 0%, var(--bg-2) 100%);
            color: var(--text);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
        }
        body::before{
            content:''; position: fixed; inset: 0; pointer-events: none; z-index: 0;
            background:
                radial-gradient(800px 480px at 10% -10%, rgba(216,180,254,0.30), transparent 60%),
                radial-gradient(700px 460px at 110% 4%, rgba(244,114,182,0.25), transparent 60%);
        }
        .wrap{ position: relative; z-index: 1; max-width: 1100px; margin: 0 auto; padding: 60px 24px; }
        h1{
            font-size: clamp(28px, 4vw, 44px);
            font-weight: 800;
            margin: 0 0 12px;
            background: linear-gradient(90deg, #ffffff 0%, #e9b3ff 50%, var(--accent) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .lede{ color: var(--text-dim); font-size: 16px; margin: 0 0 32px; }
        .pill{
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(192,132,252,0.14);
            border: 1px solid rgba(192,132,252,0.32);
            color: var(--primary);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 16px;
        }
        .card{
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            overflow: hidden;
        }
        table{ width: 100%; border-collapse: collapse; font-size: 14px; }
        thead th{
            text-align: left;
            padding: 16px 20px;
            color: var(--text-dim);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-weight: 700;
            border-bottom: 1px solid var(--border);
            background: rgba(255,255,255,0.03);
        }
        tbody td{
            padding: 12px 20px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }
        tbody tr:last-child td{ border-bottom: none; }
        tbody tr:hover{ background: rgba(192,132,252,0.06); }
        a{
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            word-break: break-all;
        }
        a:hover{ color: #fff; text-decoration: underline; }
        .priority{
            display: inline-block;
            min-width: 36px; text-align: center;
            padding: 3px 10px;
            border-radius: 999px;
            background: rgba(74,222,128,0.12);
            border: 1px solid rgba(74,222,128,0.30);
            color: #4ade80;
            font-weight: 700;
            font-size: 12px;
        }
        .lastmod{ color: var(--text-dim); font-variant-numeric: tabular-nums; font-size: 13px; }
        .footer{ margin-top: 28px; color: var(--text-dim); font-size: 13px; text-align: center; }
        @media (max-width: 640px){
            .wrap{ padding: 32px 14px; }
            thead th, tbody td{ padding: 10px 12px; font-size: 12px; }
            .priority{ font-size: 11px; padding: 2px 8px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <span class="pill">XML Sitemap</span>
        <h1>Setapp Sitemap</h1>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>URL</th>
                        <th style="width:200px;">Last modified</th>
                        <th style="width:90px; text-align:center;">Priority</th>
                    </tr>
                </thead>
                <tbody>
                    <xsl:for-each select="s:urlset/s:url">
                        <xsl:sort select="s:priority" order="descending" data-type="number"/>
                        <tr>
                            <td>
                                <a href="{s:loc}"><xsl:value-of select="s:loc"/></a>
                            </td>
                            <td class="lastmod">
                                <xsl:value-of select="substring(s:lastmod, 1, 10)"/>
                            </td>
                            <td style="text-align:center;">
                                <span class="priority"><xsl:value-of select="s:priority"/></span>
                            </td>
                        </tr>
                    </xsl:for-each>
                </tbody>
            </table>
        </div>

        <p class="footer">
            This XML sitemap is consumed by search engines (Google, Bing, Yandex).
            Visible to humans here, machine-readable underneath.
        </p>
    </div>
</body>
</html>
</xsl:template>

</xsl:stylesheet>
