# nextcloud-infra — companion files for "Building My Own Google Drive"

This is the sanitized Docker Compose bundle referenced in the blog post.
Domain names and paths are placeholders (`cloud.example.com`,
`/mnt/ncdata`, etc.) — swap them for your own before use.

**Read the blog post first.** This bundle assumes you've already:

1. Created a ZFS pool and dataset layout for the data/appdata disks
   (see the "Storage Design" section of the post).
2. Attached those as virtual disks to a VM, partitioned/formatted/mounted
   them inside the guest.
3. Created a dedicated Cloudflare Tunnel and grabbed its token.

## Setup

```bash
cp .env.example .env
# edit .env with your real domain, paths, and Cloudflare tunnel token

cd secrets
openssl rand -base64 32 > db_password.txt
openssl rand -hex 32 > redis_password.txt      # hex, not base64 — see note below
openssl rand -base64 20 > nc_admin_password.txt
chmod 600 *.txt
cd ..

docker compose up -d db redis
# wait ~15s for both to report healthy, then:
docker compose up -d app
# wait ~20s, then:
docker compose up -d cron caddy cloudflared
```

## Important notes carried over from the real deployment

- **Redis password must be hex, not base64.** A base64 password can contain
  `+`, `/`, `=` characters that get misinterpreted in the Redis connection
  string, causing session failures that are confusing to debug. Always
  generate this one specifically with `openssl rand -hex 32`.
- **The `nextcloud:*-fpm-alpine` image's `www-data` user is UID/GID 82**,
  not the 33 you might expect from Debian-based images. Any bind-mounted
  directory (your data dir, the appdata paths) needs to be `chown`'d to
  `82:82` before the stack will run cleanly.
- **`cloudflared`'s image has no shell** — its token comes from a plain
  `TUNNEL_TOKEN` environment variable, not a file-based secret like
  everything else in this stack.
- **In the Cloudflare Tunnel dashboard**, under the Public Hostname's TLS
  settings, you need both **"Origin Server Name"** set to your domain and
  **"No TLS Verify"** enabled — otherwise you'll get a 502 with Caddy's
  self-signed internal certificate. The "No TLS Verify" toggle has been
  observed to reset after saving other changes on the same page — worth
  double-checking it any time you touch that config.

Full explanation of all of the above, plus everything else about the
architecture, is in the blog post itself.
