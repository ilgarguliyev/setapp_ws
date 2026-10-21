# Analytics tools

GA4 Data API + Google Search Console API üçün CLI script-lər.

## Setup
```powershell
cd c:\wamp64\www\setapp_ws\analytics
py -m venv .venv
.venv\Scripts\python.exe -m pip install -r requirements.txt
```

Service account key: `.credentials/ga-sc-key.json` (git-ə düşmür).

Config: `config.py` — property ID, site URL.

## GA4 (`ga_query.py`)
```powershell
.venv\Scripts\python.exe ga_query.py --days 7
.venv\Scripts\python.exe ga_query.py --days 30 --dimension pagePath --metric screenPageViews --limit 20
.venv\Scripts\python.exe ga_query.py --days 28 --dimension country sessionDefaultChannelGroup
.venv\Scripts\python.exe ga_query.py --realtime
.venv\Scripts\python.exe ga_query.py --days 7 --format json
```

Dimensions: `date`, `pagePath`, `country`, `deviceCategory`, `sessionSource`, `sessionMedium`, `sessionDefaultChannelGroup`, `landingPage`, etc.
Metrics: `activeUsers`, `sessions`, `screenPageViews`, `bounceRate`, `averageSessionDuration`, `eventCount`, `conversions`, etc.

## GSC (`gsc_query.py`)
```powershell
.venv\Scripts\python.exe gsc_query.py --days 28 --dimension query --limit 50
.venv\Scripts\python.exe gsc_query.py --days 28 --dimension page --limit 30
.venv\Scripts\python.exe gsc_query.py --days 28 --dimension query page --limit 100
.venv\Scripts\python.exe gsc_query.py --striking-distance
.venv\Scripts\python.exe gsc_query.py --inspect https://setapp.az/
.venv\Scripts\python.exe gsc_query.py --sitemaps
```

GSC datası ~2 gün gecikir (API məhdudiyyəti).

## Təhlükəsizlik
- `.credentials/` qovluğu `.gitignore`-dadır — key heç vaxt repo-ya düşməməlidir
- Köhnə kompromis olunmuş key (`9dbca52be05f...`) GCP Console-dan silinib
