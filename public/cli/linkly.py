#!/usr/bin/env python3
"""Manage your linkly.page from the terminal, or let an AI assistant do it over MCP.

  linkly.py login                     save your API token (make one in the dashboard)
  linkly.py me                        your page, views and clicks
  linkly.py links                     list links
  linkly.py add "Title" URL           add a link
  linkly.py edit ID [--title T] [--url U]
  linkly.py rm ID                     delete a link
  linkly.py order ID ID ...           reorder (list every id)
  linkly.py profile [--name N] [--bio B] [--theme light|dark|purple|artist]
  linkly.py mcp                       run as an MCP server (stdio)

The token comes from LINKLY_TOKEN, or the file saved by "login". Needs Python 3.8+ only.
"""
import argparse, getpass, json, os, sys, urllib.error, urllib.request
from pathlib import Path

BASE = os.environ.get("LINKLY_URL", "https://linkly.page").rstrip("/") + "/api/v1"
SAVED = Path.home() / ".config" / "linkly" / "token"


class ApiError(Exception):
    pass


def token():
    t = os.environ.get("LINKLY_TOKEN") or (SAVED.read_text().strip() if SAVED.exists() else "")
    if not t:
        raise ApiError('No token. Run "linkly.py login" or set LINKLY_TOKEN.')
    return t


def call(method, path, body=None):
    req = urllib.request.Request(BASE + path, method=method, data=None if body is None else json.dumps(body).encode(),
                                 headers={"Authorization": "Bearer " + token(), "Content-Type": "application/json",
                                          "User-Agent": "linkly-cli/1"})
    try:
        with urllib.request.urlopen(req, timeout=30) as res:
            return json.load(res)
    except urllib.error.HTTPError as e:
        try:
            message = json.load(e)["error"]
        except Exception:
            message = "request failed"
        raise ApiError("%s (HTTP %d)" % (message, e.code))
    except urllib.error.URLError as e:
        raise ApiError("Could not reach %s: %s" % (BASE, e.reason))


def given(**kw):
    return {k: v for k, v in kw.items() if v is not None}


def _schema(props, required=()):
    return {"type": "object", "properties": props, "required": list(required), "additionalProperties": False}


S, I = {"type": "string"}, {"type": "integer"}
TOOLS = {
    "get_page": ("Get the user's linkly page: address, profile, theme, views and clicks.", _schema({}),
                 lambda a: call("GET", "/me")),
    "update_profile": ("Change the display name, bio or theme (light, dark, purple, artist).",
                       _schema({"name": S, "bio": S, "theme": {"type": "string", "enum": ["light", "dark", "purple", "artist"]}}),
                       lambda a: call("PATCH", "/me", a)),
    "list_links": ("List the links on the page, in order, with click counts.", _schema({}),
                   lambda a: call("GET", "/links")),
    "add_link": ("Add a link to the public page.", _schema({"title": S, "url": S}, ["title", "url"]),
                 lambda a: call("POST", "/links", a)),
    "update_link": ("Change a link's title or address.", _schema({"id": I, "title": S, "url": S}, ["id"]),
                    lambda a: call("PATCH", "/links/%d" % int(a["id"]), {k: v for k, v in a.items() if k != "id"})),
    "delete_link": ("Permanently delete a link.", _schema({"id": I}, ["id"]),
                    lambda a: call("DELETE", "/links/%d" % int(a["id"]))),
    "reorder_links": ("Set the order of links. List every link id once.", _schema({"ids": {"type": "array", "items": I}}, ["ids"]),
                      lambda a: call("PUT", "/links/order", a)),
}


def mcp():
    """A small MCP server over stdio: one JSON-RPC message per line."""
    for line in sys.stdin:
        try:
            msg = json.loads(line)
        except ValueError:
            continue
        if "id" not in msg:  # notification
            continue
        method, params, reply = msg.get("method"), msg.get("params") or {}, {"jsonrpc": "2.0", "id": msg["id"]}
        if method == "initialize":
            reply["result"] = {"protocolVersion": params.get("protocolVersion", "2025-06-18"), "capabilities": {"tools": {}},
                               "serverInfo": {"name": "linkly", "version": "1.0.0"}}
        elif method == "ping":
            reply["result"] = {}
        elif method == "tools/list":
            reply["result"] = {"tools": [{"name": n, "description": d, "inputSchema": s} for n, (d, s, _) in TOOLS.items()]}
        elif method == "tools/call" and params.get("name") in TOOLS:
            try:
                out, bad = json.dumps(TOOLS[params["name"]][2](params.get("arguments") or {})), False
            except (ApiError, KeyError, ValueError, TypeError) as e:
                out, bad = str(e), True
            reply["result"] = {"content": [{"type": "text", "text": out}], "isError": bad}
        else:
            reply["error"] = {"code": -32601, "message": "Unknown method or tool"}
        print(json.dumps(reply), flush=True)


def show(data):
    if "links" in data and isinstance(data["links"], list):
        for l in data["links"]:
            print("%6d  %-30s %5d clicks  %s" % (l["id"], l["title"][:30], l["clicks"], l["url"]))
        if not data["links"]:
            print("No links yet.")
    else:
        for k, v in data.items():
            print("%-7s %s" % (k, v))


def main():
    p = argparse.ArgumentParser(description="Manage your linkly.page.", epilog=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    p.add_argument("--json", action="store_true", help="print raw JSON")
    sub = p.add_subparsers(dest="cmd", required=True)
    for name in ("login", "me", "links", "mcp"):
        sub.add_parser(name)
    c = sub.add_parser("add"); c.add_argument("title"); c.add_argument("url")
    c = sub.add_parser("edit"); c.add_argument("id", type=int); c.add_argument("--title"); c.add_argument("--url")
    c = sub.add_parser("rm"); c.add_argument("id", type=int)
    c = sub.add_parser("order"); c.add_argument("ids", type=int, nargs="+")
    c = sub.add_parser("profile"); c.add_argument("--name"); c.add_argument("--bio"); c.add_argument("--theme", choices=["light", "dark", "purple", "artist"])
    a = p.parse_args()

    if a.cmd == "mcp":
        return mcp()
    if a.cmd == "login":
        t = getpass.getpass("API token: ").strip()
        SAVED.parent.mkdir(parents=True, exist_ok=True)
        with os.fdopen(os.open(SAVED, os.O_WRONLY | os.O_CREAT | os.O_TRUNC, 0o600), "w") as f:
            f.write(t)
        os.environ["LINKLY_TOKEN"] = t
        print("Saved. Your page: " + call("GET", "/me")["url"])
        return
    run = {
        "me": lambda: call("GET", "/me"),
        "links": lambda: call("GET", "/links"),
        "add": lambda: call("POST", "/links", {"title": a.title, "url": a.url}),
        "edit": lambda: call("PATCH", "/links/%d" % a.id, given(title=a.title, url=a.url)),
        "rm": lambda: call("DELETE", "/links/%d" % a.id),
        "order": lambda: call("PUT", "/links/order", {"ids": a.ids}),
        "profile": lambda: call("PATCH", "/me", given(name=a.name, bio=a.bio, theme=a.theme)),
    }[a.cmd]()
    print(json.dumps(run, indent=2)) if a.json else show(run)


if __name__ == "__main__":
    try:
        main()
    except ApiError as e:
        sys.exit("linkly: %s" % e)
