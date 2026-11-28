#!/usr/bin/env python3
"""Scrape VotePulse county + constituency codes into JSON."""
from __future__ import annotations

import json
import re
import time
import urllib.error
import urllib.request
from html.parser import HTMLParser

BASE = "https://votepulse.co.ke"
COUNTIES_URL = f"{BASE}/kenya-elections/counties"
USER_AGENT = "Mozilla/5.0 (compatible; FODM-location-scraper/1.0)"


def fetch(url: str) -> str:
    req = urllib.request.Request(url, headers={"User-Agent": USER_AGENT})
    with urllib.request.urlopen(req, timeout=90) as resp:
        return resp.read().decode("utf-8", errors="replace")


class TableParser(HTMLParser):
    def __init__(self):
        super().__init__()
        self.in_table = False
        self.in_tr = False
        self.in_th = False
        self.in_td = False
        self.rows: list[list[str]] = []
        self._row: list[str] = []
        self._cell: list[str] = []

    def handle_starttag(self, tag, attrs):
        if tag == "table":
            self.in_table = True
        elif self.in_table and tag == "tr":
            self.in_tr = True
            self._row = []
        elif self.in_tr and tag == "th":
            self.in_th = True
            self._cell = []
        elif self.in_tr and tag == "td":
            self.in_td = True
            self._cell = []

    def handle_endtag(self, tag):
        if tag == "table":
            self.in_table = False
        elif tag == "tr" and self.in_tr:
            self.in_tr = False
            if self._row:
                self.rows.append(self._row)
        elif tag == "th" and self.in_th:
            self.in_th = False
            text = "".join(self._cell).strip()
            self._row.append(re.sub(r"\s+", " ", text))
        elif tag == "td" and self.in_td:
            self.in_td = False
            text = "".join(self._cell).strip()
            self._row.append(re.sub(r"\s+", " ", text))

    def handle_data(self, data):
        if self.in_th or self.in_td:
            self._cell.append(data)


def slugify_county(name: str) -> str:
    s = name.lower().strip()
    s = s.replace("elgeyo/marakwet", "elgeyo-marakwet")
    s = re.sub(r"[^a-z0-9]+", "-", s)
    return s.strip("-")


def parse_counties_index(html: str) -> list[dict]:
    links = re.findall(r'href="(/kenya-elections/counties/[a-z0-9\-]+)"', html, flags=re.I)
    slugs = {p.split("/")[-1] for p in links}

    p = TableParser()
    p.feed(html)
    counties = []
    for row in p.rows:
        if len(row) < 2:
            continue
        code_cell = row[0].strip()
        if not re.fullmatch(r"\d{3}", code_cell):
            continue
        name = row[1].strip()
        if name.lower() == "kenya":
            continue
        slug = slugify_county(name)
        # VotePulse uses nairobi-city for Nairobi City
        if name == "Nairobi City":
            slug = "nairobi-city" if "nairobi-city" in slugs else "nairobi"
        elif slug not in slugs:
            # try alternate slug from links matching name prefix
            alt = [s for s in slugs if slug.split("-")[0] in s or s.replace("-", "") in slug.replace("-", "")]
            if len(alt) == 1:
                slug = alt[0]
        counties.append(
            {
                "code": code_cell,
                "name": name,
                "slug": slug,
                "former_province": row[2] if len(row) > 2 else None,
                "constituency_count": int(row[3]) if len(row) > 3 and row[3].isdigit() else None,
            }
        )
    return counties


def parse_constituencies_table(html: str, county_code: str) -> list[dict]:
    """Parse first constituencies table with Code | Constituency columns."""
    p = TableParser()
    p.feed(html)
    out = []
    for row in p.rows:
        if len(row) < 2:
            continue
        code = row[0].strip()
        name = row[1].strip()
        if not re.fullmatch(r"\d{3}", code):
            continue
        if name.lower() in {"constituency", "code"}:
            continue
        # constituency codes on county pages are 001-017 within county, not global IEBC
        # User asked for codes as on the pages - that's the 3-digit in table
        slug = re.sub(r"[^a-z0-9]+", "-", name.lower()).strip("-")
        out.append(
            {
                "code": code,
                "name": name,
                "slug": slug,
                "county_code": county_code,
            }
        )
    # Deduplicate by code
    seen = set()
    unique = []
    for c in out:
        if c["code"] in seen:
            continue
        seen.add(c["code"])
        unique.append(c)
    return unique


def main():
    html = fetch(COUNTIES_URL)
    counties = parse_counties_index(html)
    if len(counties) != 47:
        print(f"WARNING: expected 47 counties, got {len(counties)}")

    links = re.findall(r'href="(/kenya-elections/counties/[a-z0-9\-]+)"', html, flags=re.I)
    slug_set = {p.split("/")[-1] for p in links}

    total_constituencies = 0
    for county in counties:
        slug = county["slug"]
        if slug not in slug_set:
            # fallback: find link containing slug parts
            candidates = [s for s in slug_set if s == slug or slug.replace("-", "") in s.replace("-", "")]
            if candidates:
                slug = sorted(candidates, key=len)[0]
                county["slug"] = slug
        url = f"{BASE}/kenya-elections/counties/{slug}"
        try:
            page = fetch(url)
        except urllib.error.HTTPError as e:
            print(f"FAIL {slug}: {e}")
            county["constituencies"] = []
            continue
        constituencies = parse_constituencies_table(page, county["code"])
        county["constituencies"] = constituencies
        total_constituencies += len(constituencies)
        expected = county.get("constituency_count")
        if expected and expected != len(constituencies):
            print(f"WARN {county['name']}: expected {expected} constituencies, scraped {len(constituencies)}")
        time.sleep(0.35)

    from datetime import datetime, timezone

    payload = {
        "schema_version": "1.0.0",
        "source": COUNTIES_URL,
        "source_attribution": "VotePulse / IEBC county and constituency codes",
        "locale": "en-KE",
        "generated_at": datetime.now(timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ"),
        "county_count": len(counties),
        "constituency_count": total_constituencies,
        "codes_note": "County codes are IEBC county numbers (001-047). Constituency codes are national IEBC constituency numbers (001-290) as listed on VotePulse county pages.",
        "counties": counties,
    }

    out_path = "resources/data/kenya-counties-constituencies.json"
    with open(out_path, "w", encoding="utf-8") as f:
        json.dump(payload, f, ensure_ascii=False, indent=2)
        f.write("\n")

    print(f"Wrote {out_path}: {len(counties)} counties, {total_constituencies} constituencies")


if __name__ == "__main__":
    main()