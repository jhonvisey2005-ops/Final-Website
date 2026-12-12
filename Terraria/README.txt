TERRARIA ENCYCLOPEDIA
====================

A beginner-friendly, fan-made Terraria information website built with:
- HTML
- CSS
- Bootstrap 5 CSS
- PHP
- Vanilla JavaScript (animations only)

One small vanilla JavaScript file (assets/js/main.js) adds animations. No script libraries,
Bootstrap JavaScript bundle, MySQL, or database server are required. Search uses a normal PHP
GET form, and expandable entry details use native HTML <details> and <summary> elements
(upgraded to a pop-up window when JavaScript is on).

ANIMATIONS
----------
- Scroll reveal (cards, panels and headings fade/slide/pop in as you scroll)
- "Read details" opens an animated pop-up window (Esc / click outside to close)
- Scroll progress bar, back-to-top button, hero parallax, count-up entry numbers
- Respects the visitor's "reduce motion" setting; the site works without JavaScript

PAGES
-----
- Home dashboard (index.php)
- Terraria overview (pages/terraria.php)
- Items and Weapons (pages/items.php)
- Enchantments and Modifiers (pages/enchantments.php)
- Biomes (pages/biomes.php)
- Bosses (pages/bosses.php)
- NPCs and Characters (pages/npcs.php)
- Crafting and Materials (pages/crafting.php)
- World Map (pages/world-map.php)
- Fun Facts (pages/fun-facts.php)
- About (pages/about.php)

RUN WITH XAMPP
--------------
1. Install XAMPP from https://www.apachefriends.org/.
2. Open XAMPP Control Panel and start Apache. MySQL is not needed.
3. Extract this folder into C:\xampp\htdocs\ so the path is:
   C:\xampp\htdocs\terraria-encyclopedia\
4. Open this address in your browser:
   http://localhost/terraria-encyclopedia/

BOOTSTRAP
---------
Bootstrap 5 is loaded as a CSS stylesheet from jsDelivr CDN. Internet access is needed
for the Bootstrap stylesheet. The website's own CSS is in assets/css/style.css.
The navigation is a simple wrapping link bar and does not need a JavaScript hamburger menu.

EDIT CONTENT
------------
The website content is stored in data/content.php as PHP arrays. You can add or edit
items, bosses, NPCs, biomes, crafting entries, enchantments, and facts there.

IMAGES (API)
------------
There are NO local image files. Pictures are loaded automatically from the Terraria Wiki
MediaWiki API (https://terraria.wiki.gg/api.php - free, no API key).

- includes/config.php  : API address, thumbnail size, cache time, SSL option
- includes/images.php  : asks the API for the picture of each entry's NAME (one batched
                         request per page), follows wiki redirects, then caches the result
                         in cache/images.json so later page loads are instant
- If an entry has no picture (or you are offline) a green placeholder tile is shown.

To add a new entry you only need name/type/description/detail in data/content.php.
If the entry name is not the wiki page title, add a 'wiki' key, for example:
    ['name'=>'Hallow', 'wiki'=>'The Hallow', ...]
'wiki' can also be a list of titles to try in order: 'wiki'=>['Title A','Title B'].

Troubleshooting:
- Only placeholders? Check your internet, then delete cache/images.json and refresh.
- XAMPP "SSL certificate" problem? Set 'verify_ssl' => false in includes/config.php
  (local testing only).
- cache/ must be writable (it is on XAMPP by default). It is listed in .gitignore.

Credits: wiki text is CC BY-NC-SA; Terraria artwork belongs to Re-Logic. Images are shown
live from the wiki and are not stored in this project.

This is an independent fan-made educational project and is not affiliated with or endorsed
by Re-Logic. Terraria is a trademark of its respective owner.
