# Kaderníctvo Košútka – web + rezervačný systém

PHP 8+, JS, SCSS. Bez databázy (dáta sú v jednom súbore), bez Composeru a bez buildu na serveri.

## Nasadenie na WebSupport
1. Celý obsah priečinka nahrajte cez FTP do koreňa domény (`/web`). Priečinky `práca/`, `logo.jpg`, `priestory.jpg`, `router.php` a `assets/scss/` sa nahrávať nemusia.
2. Priečinok `data/` musí byť zapisovateľný (chmod 755/775). Súbor s dátami `data/data.json.php` sa vytvorí sám pri prvej návšteve.
3. Otvorte `https://kosutka.sk/admin/`, vytvorí sa účet správcu (heslo min. 10 znakov).
4. V `.htaccess` odkomentujte presmerovanie na HTTPS.
5. V `includes/config.php` zmeňte `CRON_TOKEN`.
6. V administrácii → Nastavenia skontrolujte kontakty, pošlite testovací e-mail.
7. Voliteľné: v administrácii hostingu nastavte denný cron na `https://kosutka.sk/cron/reminders.php?token=VÁŠ_TOKEN` (pripomienky deň vopred).
8. Schránka `rezervacie@kosutka.sk` musí na hostingu existovať (odosielateľ e-mailov).

## Úpravy
- Ceny, služby, otváracie hodiny, voľno: administrácia.
- Štýly: `assets/scss/*.scss`, preklad: `sass assets/scss/main.scss assets/css/main.css --style=compressed` (a to isté pre `admin.scss`).
- E-mailové šablóny: `includes/mail/*.php`.
- Lokálny test: `php -S localhost:8080 router.php` (e-maily sa lokálne ukladajú do `data/outbox/`).

## Dáta (bez databázy)
- Všetko (služby, ceny, hodiny, rezervácie, admin účet) je v jednom súbore `data/data.json.php`. Je to obyčajný JSON, na prvom riadku má PHP „zámku“, aby sa jeho obsah nedal otvoriť cez prehliadač. Ten riadok pri ručnej úprave nemažte.
- Zápis je atómový a pod zámkom, takže súčasné rezervácie sa nestratia ani nezdvoja.
- Raz denne sa automaticky robí záloha do `data/backup/` (posledných 14). Obnova = skopírovať zálohu cez `data/data.json.php`.
- Presun na iný hosting = skopírovať priečinok `data/`.
