<?php
/**
 * Základná konfigurácia webu Kaderníctvo Košútka.
 * Väčšinu vecí (kontakty, hodiny, ceny, e-mail pre upozornenia) sa dá meniť v administrácii.
 */

date_default_timezone_set('Europe/Bratislava');

// Odosielateľ všetkých e-mailov (musí byť schránka na doméne hostingu, inak ich spamfiltre zahodia)
const MAIL_FROM       = 'rezervacie@kosutka.sk';
const MAIL_FROM_NAME  = 'Kaderníctvo Košútka';

// Kam chodia upozornenia na nové rezervácie a správy z kontaktného formulára
// (dá sa prepísať v administrácii → Nastavenia)
const MAIL_ADMIN_DEFAULT = 'rezervacie@kosutka.sk';

// Tajný kľúč pre cron skript (pripomienky rezervácií). Pred nasadením ZMEŇTE.
const CRON_TOKEN = 'zmen-ma-na-nahodny-retazec';

// Úložisko dát: jeden súbor JSON (bez databázy). Vytvorí sa samo pri prvej návšteve.
const DATA_DIR  = __DIR__ . '/../data';
const DATA_FILE = DATA_DIR . '/data.json.php';   // .php + zámka na prvom riadku: cez web sa obsah nikdy nezobrazí
const DATA_GUARD = "<?php http_response_code(403); exit; ?>
";

// Zobrazovanie chýb (na ostrom nasadení nechajte false)
const DEBUG = false;
