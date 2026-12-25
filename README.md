# Guide OS Theme

* **Contributors:** [Samuel Rüegger](https://github.com/srueegger/)
* **Requires at least:** 6.7
* **Tested up to:** 7.2
* **Requires PHP:** 8.3
* **License:** GPLv2
* **License URI:** [http://www.gnu.org/licenses/gpl-2.0.html](http://www.gnu.org/licenses/gpl-2.0.html)

## Description

WordPress Theme für die GuideOS Webseite.

## Aufbau

* `wp-content/themes/guide-os-theme`: Child-Theme von Twenty Twenty-Five mit eigenem News-Block (benötigt ACF Pro)
* `wp-content/plugins/guideos-language-modal`: Hinweis für Besucher ohne deutsche Browsersprache

WordPress selbst und alle übrigen Plugins sind nicht Teil des Repos.

## Build

Die `.min.css`- und `.min.js`-Dateien sind nicht versioniert und müssen nach jeder Änderung neu gebaut werden:

```bash
cd wp-content/themes/guide-os-theme
npm install
npx gulp css
npx gulp js
```

`npx gulp` baut alles und beobachtet danach die Dateien auf Änderungen.

## Deployment

Es gibt kein automatisches Deployment. Ablauf für das Theme:

1. Änderung per Pull Request nach `main` mergen und CSS aus `main` bauen.
2. Die betroffenen Dateien auf dem Server sichern.
3. Geänderte Dateien samt `.min.css` und `.min.js` hochladen, ohne `node_modules`.
4. WP-Rocket-Cache leeren und die Website prüfen.

Beim Ändern von `newsoverview.css` die `version` in `block.json` erhöhen, damit Browser die neue Datei laden.

**Achtung:** Anpassungen im Site-Editor liegen in der Datenbank und haben Vorrang vor den Dateien im Theme. Auf Prod betrifft das den Footer, die Templates `home` und `single` sowie die globalen Styles.

## Changelog

### 1.0.1
* News-Block: Alt-Texte, responsive Bilder und Anker korrigiert
* Fokusrahmen bei Tastaturbedienung wieder sichtbar

### 1.0.0
* Initial release

## Copyright

Guide OS Theme WordPress Theme, (C) 2025 Samuel Rüegger  
Guide OS Theme is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

Guide OS Theme is a child theme of [Twenty Twenty-Five](https://wordpress.org/themes/twentytwentyfive/), (C) the WordPress team, [GPLv2](http://www.gnu.org/licenses/gpl-2.0.html)