<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<article class="legal">
<h1>API and command line</h1>
<p>Manage your page from a terminal, your own code or an AI assistant. First <a href="/dashboard#api">create a token in your dashboard</a>. It gives full control of your page's profile and links, so keep it private. You can replace or remove it at any time.</p>

<h2 id="cli">Command line</h2>
<p>One Python file with nothing else to install. It needs Python 3.8 or newer.</p>
<pre><code>curl -O https://linkly.page/cli/linkly.py
python3 linkly.py login
python3 linkly.py me
python3 linkly.py add "My videos" youtube.com/@yourname
python3 linkly.py links
python3 linkly.py profile --bio "Designer and maker" --theme purple</code></pre>
<p>Add <code>--json</code> before the command for raw output. <code>python3 linkly.py --help</code> lists everything.</p>

<h2 id="ai">AI assistants</h2>
<p>The same file is an MCP server, so assistants that support MCP can read and edit your page. In Claude Code:</p>
<pre><code>claude mcp add linkly -e LINKLY_TOKEN=your_token -- python3 /full/path/to/linkly.py mcp</code></pre>
<p>For apps that use a JSON configuration, such as Claude Desktop:</p>
<pre><code>{
  "mcpServers": {
    "linkly": {
      "command": "python3",
      "args": ["/full/path/to/linkly.py", "mcp"],
      "env": { "LINKLY_TOKEN": "your_token" }
    }
  }
}</code></pre>
<p>Then ask in plain words, for example "add my new video to my linkly page". Check what an assistant plans to change before you allow it.</p>

<h2 id="api">REST API</h2>
<p>Base address <code>https://linkly.page/api/v1</code>. Send your token in the <code>Authorization</code> header. Bodies and replies are JSON. The limit is 120 requests a minute. A machine-readable description is at <a href="/openapi.json">openapi.json</a>.</p>
<table>
<tr><th>Request</th><th>Does</th><th>Body</th></tr>
<tr><td><code>GET /me</code></td><td>Page, profile and totals</td><td></td></tr>
<tr><td><code>PATCH /me</code></td><td>Change profile</td><td>name, bio, theme</td></tr>
<tr><td><code>GET /links</code></td><td>List links</td><td></td></tr>
<tr><td><code>POST /links</code></td><td>Add a link</td><td>title, url</td></tr>
<tr><td><code>PATCH /links/{id}</code></td><td>Change a link</td><td>title, url</td></tr>
<tr><td><code>DELETE /links/{id}</code></td><td>Delete a link</td><td></td></tr>
<tr><td><code>PUT /links/order</code></td><td>Reorder</td><td>ids (all of them)</td></tr>
</table>
<pre><code>curl https://linkly.page/api/v1/links \
  -H "Authorization: Bearer $LINKLY_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"title": "My shop", "url": "example.com/shop"}'</code></pre>
<p>Errors come back as <code>{"error": "..."}</code> with status 401 (token), 404 (no such link), 422 (bad input) or 429 (too many requests).</p>
</article>
<?= $this->endSection() ?>
