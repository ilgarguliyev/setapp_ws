#!/usr/bin/env python
"""GA4 Data API query tool.

Examples:
    python ga_query.py --days 7
    python ga_query.py --days 30 --dimension pagePath --metric screenPageViews --limit 20
    python ga_query.py --days 28 --dimension country --metric activeUsers
    python ga_query.py --realtime
"""
import argparse
import json
import sys
from datetime import date, timedelta

from google.analytics.data_v1beta import BetaAnalyticsDataClient
from google.analytics.data_v1beta.types import (
    DateRange,
    Dimension,
    Metric,
    RunRealtimeReportRequest,
    RunReportRequest,
)
from google.oauth2 import service_account

import config


def client():
    creds = service_account.Credentials.from_service_account_file(
        config.CREDENTIALS_PATH,
        scopes=["https://www.googleapis.com/auth/analytics.readonly"],
    )
    return BetaAnalyticsDataClient(credentials=creds)


def run_report(days, dimension, metric, limit, order_by_metric):
    end = date.today()
    start = end - timedelta(days=days)
    req = RunReportRequest(
        property=f"properties/{config.GA4_PROPERTY_ID}",
        date_ranges=[DateRange(start_date=start.isoformat(), end_date=end.isoformat())],
        dimensions=[Dimension(name=d) for d in dimension],
        metrics=[Metric(name=m) for m in metric],
        limit=limit,
    )
    resp = client().run_report(req)
    return format_report(resp, dimension, metric)


def run_realtime(dimension, metric, limit):
    req = RunRealtimeReportRequest(
        property=f"properties/{config.GA4_PROPERTY_ID}",
        dimensions=[Dimension(name=d) for d in dimension],
        metrics=[Metric(name=m) for m in metric],
        limit=limit,
    )
    resp = client().run_realtime_report(req)
    return format_report(resp, dimension, metric)


def format_report(resp, dimensions, metrics):
    rows = []
    for r in resp.rows:
        row = {}
        for i, d in enumerate(dimensions):
            row[d] = r.dimension_values[i].value
        for i, m in enumerate(metrics):
            v = r.metric_values[i].value
            try:
                v = float(v) if "." in v else int(v)
            except (ValueError, TypeError):
                pass
            row[m] = v
        rows.append(row)
    return {"row_count": resp.row_count if hasattr(resp, "row_count") else len(rows), "rows": rows}


def main():
    p = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    p.add_argument("--days", type=int, default=7, help="Lookback window (default 7)")
    p.add_argument("--dimension", nargs="+", default=["date"], help="Dimensions (e.g. date pagePath country)")
    p.add_argument("--metric", nargs="+", default=["activeUsers", "sessions", "screenPageViews"], help="Metrics")
    p.add_argument("--limit", type=int, default=50)
    p.add_argument("--order-by", default=None, help="Metric to order by desc")
    p.add_argument("--realtime", action="store_true", help="Realtime report (last 30 min)")
    p.add_argument("--format", choices=["json", "table"], default="table")
    args = p.parse_args()

    if args.realtime:
        dims = args.dimension if args.dimension != ["date"] else ["country"]
        data = run_realtime(dims, args.metric, args.limit)
    else:
        data = run_report(args.days, args.dimension, args.metric, args.limit, args.order_by)

    if args.format == "json":
        print(json.dumps(data, indent=2, ensure_ascii=False, default=str))
    else:
        print_table(data["rows"])
        print(f"\n[{data['row_count']} total rows, showing {len(data['rows'])}]")


def print_table(rows):
    if not rows:
        print("(no rows)")
        return
    cols = list(rows[0].keys())
    widths = {c: max(len(str(c)), max(len(str(r[c])) for r in rows)) for c in cols}
    header = "  ".join(c.ljust(widths[c]) for c in cols)
    print(header)
    print("  ".join("-" * widths[c] for c in cols))
    for r in rows:
        print("  ".join(str(r[c]).ljust(widths[c]) for c in cols))


if __name__ == "__main__":
    try:
        main()
    except Exception as e:
        print(f"ERROR: {e}", file=sys.stderr)
        sys.exit(1)
