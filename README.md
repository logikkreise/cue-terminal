# Cue Terminal

Terminal-style child theme of [Cue](https://sitenerdy.com/themes/cue/) for [PS >cloudkreise](https://cloudkreise.de/).
Dark, code-first, PowerShell-blue accents, fonts bundled locally (no Google Fonts).

## Install / update

1. Keep the parent theme **Cue** installed.
2. Download `cue-terminal.zip` from the latest [Release](../../releases/latest) and upload it under
   *Appearance > Themes > Add New > Upload Theme* (WordPress offers to replace the installed version),
   or clone this repo into `wp-content/themes/cue-terminal/` on the server and `git pull` there.
3. If a template still looks like Cue, reset it in *Site Editor > Templates* (database copies override theme files).

## Structure

| Path | Purpose |
| --- | --- |
| `theme.json` | Palette, fonts, sizes, block styles |
| `assets/css/terminal.css` | Styles theme.json can't express (code blocks, chips, callouts) |
| `assets/js/code.js` | Language label, copy button, PowerShell highlighting |
| `functions.php` | Enqueues, block styles, "PS >" title, category chips, auto callouts, shortcodes |
| `templates/`, `parts/`, `patterns/` | Block templates (home, single, page, archive, search, 404), header/footer, post list |

See `readme.txt` for writing tips (callouts, code blocks).

## Releasing a new version

1. Bump `Version:` in `style.css` and `CUE_TERMINAL_VERSION` in `functions.php`.
2. Merge to `main`, then tag it: `git tag v1.0.3 && git push origin v1.0.3`.
3. The *Release theme zip* workflow builds `cue-terminal.zip` and attaches it to the release.

## License

GPL-2.0-or-later, see [LICENSE](LICENSE). Based on the Cue theme, (C) 2024 SiteNerdy, also GPL-2.0-or-later.
Bundled fonts (IBM Plex Sans, JetBrains Mono) are under the SIL Open Font License 1.1; license texts are in `assets/fonts/`.
