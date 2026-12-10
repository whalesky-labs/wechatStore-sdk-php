#!/usr/bin/env python3
"""Import the public WeChat Shop API reference into the SDK manifest."""

from __future__ import annotations

import concurrent.futures
import gzip
import html
import json
import re
import urllib.error
import urllib.request
from pathlib import Path


BASE = "https://developers.weixin.qq.com"
INDEX = f"{BASE}/doc/store/shop/dev_before/guide.html"
OUTPUT = Path(__file__).resolve().parents[1] / "resources" / "api-manifest.json"
CALLBACK_OUTPUT = Path(__file__).resolve().parents[1] / "resources" / "callback-manifest.json"
HEADERS = {"User-Agent": "wechatStore-sdk-php-doc-importer/1.0"}


def fetch(url: str) -> bytes:
    request = urllib.request.Request(url, headers=HEADERS)
    with urllib.request.urlopen(request, timeout=45) as response:
        data = response.read()
        if response.headers.get("Content-Encoding") == "gzip" or data.startswith(b"\x1f\x8b"):
            data = gzip.decompress(data)
        return data


def clean(value: str) -> str:
    return re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", " ", value))).strip()


def parse_page(item: tuple[str, str]) -> dict | None:
    path, title = item
    markdown_path = re.sub(r"\.html(?:\?.*)?$", ".md", path)
    try:
        text = fetch(BASE + markdown_path).decode("utf-8", "replace")
    except (OSError, urllib.error.URLError, TimeoutError):
        return {"title": title, "doc": BASE + path, "unavailable": True}

    name_match = re.search(r"接口英文名[：:]\s*`?([A-Za-z0-9_.-]+)", text)
    name = name_match.group(1) if name_match else Path(path).stem
    call_match = re.search(r"```(?:bash|http)?\s*\n(GET|POST|PUT|DELETE|PATCH)\s+(https?://[^\s`]+)", text, re.I)
    method = "POST"
    endpoint = None
    if call_match:
        method = call_match.group(1).upper()
        endpoint = re.sub(r"\?.*$", "", call_match.group(2))

    schemas = {}
    sections = re.split(r"^###\s+", text, flags=re.M)
    for section in sections:
        heading = section.splitlines()[0].strip() if section.splitlines() else ""
        fence = re.search(r"```json\s*\n(.*?)\n```", section, re.S)
        if not heading or not fence:
            continue
        try:
            payload = json.loads(fence.group(1))
        except json.JSONDecodeError:
            continue
        if isinstance(payload, list) and payload and isinstance(payload[0], dict) and "参数名" in payload[0]:
            schemas[heading] = payload

    cloud_match = re.search(r"调用方法[：:]\s*`?([A-Za-z0-9_.-]+)", text)
    permission_sets = re.findall(r"权限集\s*id\s*为[：:]\s*([0-9,，、\s]+)", text, re.I)
    permission_ids = []
    for permission_text in permission_sets:
        permission_ids.extend(re.findall(r"\d+", permission_text))

    operation = re.sub(r"[^A-Za-z0-9]+", " ", name).strip()
    operation = "".join(word[:1].upper() + word[1:] for word in operation.split())
    relative = path.split("/API/", 1)[-1].rsplit("/", 1)[0]
    category = re.sub(r"[^A-Za-z0-9]+", " ", relative)
    category = "".join(word[:1].upper() + word[1:] for word in category.split()) or "General"
    return {
        "name": name,
        "operation": operation,
        "title": title,
        "category": category,
        "method": method,
        "endpoint": endpoint,
        "cloudMethod": cloud_match.group(1) if cloud_match else None,
        "permissionSetIds": sorted(set(permission_ids), key=int),
        "supportsThirdParty": "支持第三方平台代微信小店商家调用" in text,
        "doc": BASE + path,
        "schemas": schemas,
        "unavailable": False,
    }


def parse_callback(item: tuple[str, str]) -> dict:
    path, title = item
    markdown_path = re.sub(r"\.html(?:\?.*)?$", ".md", path)
    try:
        text = fetch(BASE + markdown_path).decode("utf-8", "replace")
    except (OSError, urllib.error.URLError, TimeoutError):
        return {"title": title, "doc": BASE + path, "unavailable": True}

    event_match = re.search(r"事件英文名[：:]\s*`?([A-Za-z0-9_.-]+)", text)
    schemas = {}
    sections = re.split(r"^###\s+", text, flags=re.M)
    for section in sections:
        heading = section.splitlines()[0].strip() if section.splitlines() else ""
        fence = re.search(r"```json\s*\n(.*?)\n```", section, re.S)
        if not heading or not fence:
            continue
        try:
            payload = json.loads(fence.group(1))
        except json.JSONDecodeError:
            continue
        if isinstance(payload, list) and payload and isinstance(payload[0], dict) and "参数名" in payload[0]:
            schemas[heading] = payload

    return {
        "title": title,
        "eventName": event_match.group(1) if event_match else None,
        "doc": BASE + path,
        "schemas": schemas,
        "unavailable": False,
    }


def main() -> None:
    source = fetch(INDEX).decode("utf-8", "replace")
    links = re.findall(r"<a\b[^>]*href=[\"']([^\"']+)[\"'][^>]*>(.*?)</a>", source, re.S | re.I)
    pages: dict[str, str] = {}
    for href, label in links:
        if "/doc/store/shop/API/" not in href or not href.endswith(".html"):
            continue
        pages[href] = clean(label)

    with concurrent.futures.ThreadPoolExecutor(max_workers=12) as executor:
        entries = list(executor.map(parse_page, pages.items()))
    entries = [entry for entry in entries if entry is not None]
    entries.sort(key=lambda entry: (entry.get("category", ""), entry.get("name", ""), entry["doc"]))

    OUTPUT.parent.mkdir(parents=True, exist_ok=True)
    OUTPUT.write_text(json.dumps({"source": INDEX, "apis": entries}, ensure_ascii=False, indent=2) + "\n")
    callback_url = f"{BASE}/doc/store/shop/dev_before/message_push.html"
    callback_source = fetch(callback_url).decode("utf-8", "replace")
    callback_pages: dict[str, str] = {}
    for href, label in re.findall(r"<a\b[^>]*href=[\"']([^\"']+)[\"'][^>]*>(.*?)</a>", callback_source, re.S | re.I):
        if "/doc/store/shop/notify/" in href and href.endswith(".html"):
            callback_pages[href] = clean(label)
    with concurrent.futures.ThreadPoolExecutor(max_workers=8) as executor:
        callbacks = list(executor.map(parse_callback, callback_pages.items()))
    callbacks.sort(key=lambda entry: (entry.get("eventName") or "", entry["doc"]))
    CALLBACK_OUTPUT.write_text(json.dumps({"source": callback_url, "events": callbacks}, ensure_ascii=False, indent=2) + "\n")
    print(f"Imported {len(entries)} API documentation pages to {OUTPUT}")
    print(f"Parsed operations: {sum(bool(entry.get('endpoint')) for entry in entries)}")
    print(f"Unavailable pages: {sum(bool(entry.get('unavailable')) for entry in entries)}")
    print(f"Imported {len(callbacks)} callback event documents to {CALLBACK_OUTPUT}")


if __name__ == "__main__":
    main()
