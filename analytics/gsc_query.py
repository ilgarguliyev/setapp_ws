#!/usr/bin/env python
"""Google Search Console API query tool.

Examples:
    python gsc_query.py --days 28
    python gsc_query.py --days 28 --dimension query --limit 50
    python gsc_query.py --days 28 --dimension page --limit 30
    python gsc_query.py --days 28 --dimension query page --limit 100
    python gsc_query.py --striking-distance
    python gsc_query.py --inspect https://exportfrom.jp/
    python gsc_query.py --sitemaps
"""
import argparse
import json
import sys
from datetime import date, timedelta

from google.oauth2 import service_account
from googleapiclient.discovery import build

import config

SCOPES = ["https://www.googleapis.com/auth/webmasters.readonly"]


def service():
    creds = service_account.Credentials.from_service_account_file(
        config.CREDENTIALS_PATH, scopes=SCOPES
    )
    return build("searchconsole", "v1", credentials=creds, cache_discovery=False)


def search_analytics(days, dimensions, limit, filters=None):
    end = date.today() - timedelta(days=2)  # GSC data lag ~2 days
    start = end - timedelta(days=days)
    body = {
        "startDate": start.isoformat(),
        "endDate": end.isoformat(),
        "dimensions": dimensions,
        "rowLimit": limit,
    }
    if filters:
        body["dimensionFilterGroups"] = [{"filters": filters}]
    resp = service().searchanalytics().query(siteUrl=config.GSC_SITE_URL, body=body).execute()
    rows = []
    for r in resp.get("rows", []):
        row = {}
        for i, d in enumerate(dimensions):
            row[d] = r["keys"][i]
        row["clicks"] = r.get("clicks", 0)
        row["impressions"] = r.get("impressions", 0)
        row["ctr"] = round(r.get("ctr", 0) * 100, 2)
        row["position"] = round(r.get("position", 0), 1)
        rows.append(row)
    return rows


def striking_distance(days=28, limit=50):
    """Pages/queries ranked 8-20 — easy wins."""
    rows = search_analytics(days, ["query"], 1000)
    filtered = [r for r in rows if 8 <= r["position"] <= 20 and r["impressions"] >= 10]
    filtered.sort(key=lambda r: r["impressions"], reverse=True)
    return filtered[:limit]


def inspect_url(url):
    body = {"inspectionUrl": url, "siteUrl": config.GSC_SITE_URL}
    return service().urlInspection().index().inspect(body=body).execute()


def list_sitemaps():
    return service().sitemaps().list(siteUrl=config.GSC_SITE_URL).execute()


def main():
    p = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    p.add_argument("--days", type=int, default=28)
    p.add_argument("--dimension", nargs="+", default=["query"], help="query, page, country, device, date, searchAppearance")
    p.add_argument("--limit", type=int, default=50)
    p.add_argument("--striking-distance", action="store_true", help="Position 8-20 opportunities")
    p.add_argument("--inspect", metavar="URL", help="URL inspection")
    p.add_argument("--sitemaps", action="store_true")
    p.add_argument("--format", choices=["json", "table"], default="table")
    args = p.parse_args()

    if args.inspect:
        data = inspect_url(args.inspect)
        print(json.dumps(data, indent=2, ensure_ascii=False))
        return
    if args.sitemaps:
        data = list_sitemaps()
        print(json.dumps(data, indent=2, ensure_ascii=False))
        return
    if args.striking_distance:
        rows = striking_distance(args.days, args.limit)
    else:
        rows = search_analytics(args.days, args.dimension, args.limit)

    if args.format == "json":
        print(json.dumps(rows, indent=2, ensure_ascii=False))
    else:
        print_table(rows)
        print(f"\n[{len(rows)} rows]")


def print_table(rows):
    if not rows:
        print("(no rows)")
        return
    cols = list(rows[0].keys())
    widths = {c: max(len(str(c)), max(len(str(r[c])) for r in rows)) for c in cols}
    for c in cols:
        widths[c] = min(widths[c], 80)
    header = "  ".join(c.ljust(widths[c]) for c in cols)
    print(header)
    print("  ".join("-" * widths[c] for c in cols))
    for r in rows:
        print("  ".join(str(r[c])[: widths[c]].ljust(widths[c]) for c in cols))


if __name__ == "__main__":
    try:
        main()
    except Exception as e:
        print(f"ERROR: {e}", file=sys.stderr)
        sys.exit(1)
