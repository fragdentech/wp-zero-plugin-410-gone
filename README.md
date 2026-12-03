# wp-zero-plugin-410-gone

Lightweight WordPress **Must-Use Plugin (`mu-plugin`)** that serves instant, database-free **`HTTP 410 Gone`** responses for retired URLs — replacing fragile `.htaccess` rewrite chains and bloated redirect plugins.

> **Full engineering walkthrough:**
> - English: [WordPress 410 Gone Without .htaccess Bloat (MU-Plugin)](https://fragdentech.de/en/wordpress-410-gone-without-htaccess-mu-plugin/)
> - Deutsch: [WordPress 410 Gone ohne .htaccess-Bloat (MU-Plugin)](https://fragdentech.de/wordpress-410-gone-ohne-htaccess-mu-plugin/)
> - Companion Tool: [Free `.htaccess` & `robots.txt` Generator](https://fragdentech.de/en/tools/htaccess-robots-generator/)

## Why `muplugins_loaded` Instead of `.htaccess`?

- **Zero SQL queries:** fires on `muplugins_loaded` before `WP_Query`, theme templates, or plugins execute.
- **O(1) hash-map lookup:** reads `gone-urls.txt` into a PHP associative array once per request.
- **Clean SEO headers:** sends `HTTP/1.1 410 Gone` + `X-Robots-Tag: noindex, nofollow` so Googlebot and Bingbot drop dead URLs faster than `404`.
- **Instant rollback:** delete the file or remove a line from `gone-urls.txt` — no Apache reload required.

## Installation

1. Copy `ft-410-gone.php` into `wp-content/mu-plugins/ft-410-gone.php`.
2. Copy `gone-urls.example.txt` to `wp-content/mu-plugins/gone-urls.txt` and add your retired paths (one per line).
3. Verify with `curl`:

```bash
curl -sI https://example.com/old-promo-2023/ | head -n 6
# HTTP/2 410
# x-robots-tag: noindex, nofollow
```

## License

MIT — © Oleksii Kulakov ([fragdentech.de](https://fragdentech.de))
