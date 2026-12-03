# Changelog „Auhof Schulseiten“

## 1.12.3 – 03.12.2026
- **Diashow „Breite des Inhalts“ erst auf breiten Fenstern eingerückt** (`assets/diashow.css`, `includes/diashow.php`): Rückmeldung zu 1.12.2 – auf Laptops (1201–1439 px) wirkten die schmalen grauen Ränder (40 px) wie ein Fehler, und der Abstand zum Menü störte. Jetzt unter 1440 px randlos wie „ganze Bildschirmbreite“, ab 1440 px (neue Konstante `AUHOF_DIASHOW_INHALT_AB`) 1200 px breit, mittig, mit Flächenfarbe seitlich; der Abstand oberhalb (1.12.2) entfällt. `sizes` entsprechend (`(min-width: 1440px) 1200px, 100vw`). Das Child-Theme richtet Kopf, Inhalt und Fuß ab derselben Breite auf die 1200-px-Linie aus.

## 1.12.2 – 03.12.2026
- **Diashow mit „Breite des Inhalts“ als Bühne** (`assets/diashow.css`): Die Diashow steht auf der Linie des Seiteninhalts (1200 px); links und rechts füllt die Flächenfarbe der Diashow bis zum Fensterrand (`box-shadow` mit `clip-path`, wie bei 1.12.1) und geht nahtlos in das graue Band darunter über. Sobald das Fenster breiter als der Inhalt ist (ab 1201 px), steht oberhalb des Bildes 1,5 rem Abstand in der Flächenfarbe, damit das Bild nicht am Menü klebt. Schmalere Fenster und Handy unverändert (volle Breite, kein Abstand).
  - Auf Wunsch nach Vergleich der Varianten (ganze Breite / Breite des Inhalts) bei 1440, 1920 und 2560 px; die Einstellung selbst bleibt im Backend unter „Diashow → Breite“.

## 1.12.1 – 03.12.2026
- **Diashow auf sehr breiten Bildschirmen begrenzt** (`assets/diashow.css`, `includes/diashow.php`): Bei „ganze Bildschirmbreite“ und fester Höhe wurde die Diashow auf breiten Bildschirmen (oder stark verkleinerter Browseransicht) zu einem flachen Streifen. Ab 1921 px Fensterbreite ist sie jetzt höchstens 1920 px breit und mittig; die Ränder links und rechts haben die Flächenfarbe der Diashow (`box-shadow` mit `clip-path`), sodass die graue Fläche bis zum Rand durchgeht. Bis 1920 px unverändert.
  - Neue Konstante `AUHOF_DIASHOW_MAX_BREITE` (1920); `sizes` der Bilder entsprechend (`(min-width: 1920px) 1920px, 100vw`), damit breite Bildschirme keine größeren Bilder als nötig laden. Einstellung „Breite des Inhalts“ unverändert (1200 px).

## 1.12.0 – 03.12.2026
- **Tabellen-Blöcke am Handy** (neu: `includes/tabellen.php`, `assets/tabellen.css`): Neue Tabellen-Blöcke haben in WordPress „Feste Breite der Tabellenzellen“ eingeschaltet – alle Spalten sind gleich breit. Auf schmalen Bildschirmen wurden dadurch lange Wörter mitten im Wort getrennt (z. B. „Schulveranstaltun|g“, „französischsprachig|en“). Bis 781 px Breite richtet sich die Spaltenbreite jetzt nach dem Inhalt (`table-layout: auto`), sehr lange Wörter dürfen mit Trennstrich umbrechen (`hyphens: auto`). Am Computer bleibt die eingestellte feste Breite.
  - Der Stil hängt am Tabellen-Block (`wp_enqueue_block_style`) und wird nur auf Seiten mit Tabelle geladen.

## 1.11.0 – 24.11.2026
- **Updates nur noch aus GitHub** (`includes/class-auhof-updater.php`, Plugin-Kopf): `Update URI: https://github.com/Europagymnasium-Auhof-Linz/auhof-wordpress-plugin`, einzige Quelle ist das GitHub-Repository. Codeberg wird nicht mehr gefragt; die Klasse nimmt keinen anderen Server als `github.com` an, auch wenn einer eingetragen würde.
  - Eigener Zwischenspeicher (`auhof_update_github_…`): Ergebnisse der Übergangsversion 1.10.0 (die auch Codeberg kannte) gelten nicht weiter.
  - Websites mit 1.8.0–1.9.0 (nur Codeberg) erreichen GitHub über die Übergangsversion 1.10.0 auf Codeberg; das Codeberg-Repository darum stehen lassen, bis alle Websites mindestens 1.10.0 haben.
- Geprüft auf der Testseite: `tests/plugin-update-test.php` 80/80 für beide Plugins (Update URI GitHub, kein Codeberg-Filter, Codeberg nicht angenommen und nie gefragt – auch wenn dort eine höhere Version läge, alter Zwischenspeicher ignoriert, Fehlerfälle 403/429/500/kein JSON/Objekt/leere Liste, Weiterleitungen nur innerhalb api.github.com, WordPress-Update-Prüfung, „Details ansehen“ nur mit GitHub, kaputtes Paket, Installation aus dem GitHub-Archiv im Hintergrund und im Browser), Sicherheit 58/58, Pinnwand 35/35, PDF 19/19, Termine 54/54, Beliebteste 33/33, `php -l` ohne Befund.

## 1.10.0 – 24.11.2026
- **Updates aus GitHub und Codeberg** (neu: `includes/class-auhof-updater.php`, ersetzt `class-auhof-codeberg-updater.php`): Übergang für den Umzug nach GitHub. Das Plugin fragt beide Repositories – GitHub `Europagymnasium-Auhof-Linz/auhof-wordpress-plugin` und Codeberg `europagymnasium-auhof-linz/auhof-wordpress-plugin` – und bietet die höhere Version an (bei Gleichstand von GitHub).
  - GitHub: Tags über `api.github.com`, Paket `/archive/refs/tags/vX.Y.Z.zip` (Ordner `auhof-wordpress-plugin-X.Y.Z` wird in `auhof-schulseiten` umbenannt).
  - Fällt eine Quelle aus (z. B. GitHub-Abrufgrenze 60 Anfragen/Stunde je Server ohne Anmeldung, Serverfehler, falsche Antwort), zählt die andere; dann nur 1 Stunde statt 6 zwischengespeichert.
  - Weiterleitungen wie bisher nur innerhalb desselben Servers (GitHub: nur `api.github.com`), höchstens drei; https, 256 KB, strenge Versionsprüfung, keine Website-Angaben im Abruf.
  - „Details ansehen“ verlinkt beide Repositories.
  - `Update URI` bleibt in dieser Version auf Codeberg. **Nach dem Umzug** (nächste Version, auf GitHub veröffentlicht): `Update URI` auf GitHub setzen und nur noch `github.com` als Quelle eintragen – dann zählen nur noch GitHub-Updates.
- Geprüft auf der Testseite: `tests/plugin-update-test.php` 100/100 für beide Plugins (Versionswahl zwischen den Quellen, Gleichstand, Ausfälle 403/429/500/kein JSON/Objekt je Quelle, Zwischenspeicher 6 h/1 h, Weiterleitungen inkl. abgelehnter Ziele, WordPress-Update-Prüfung, „Details ansehen“, kaputtes Paket, Installation aus GitHub- und Codeberg-Archiv im Hintergrund und im Browser), Sicherheit 58/58, Pinnwand 35/35, PDF 19/19, Termine 54/54, Beliebteste 33/33, `php -l` ohne Befund.

## 1.9.0 – 23.11.2026
- **Beitragsseite „Aktuelles“: Umschalter „Neueste | Beliebteste“** (neu: `includes/beliebteste.php`, `assets/beliebteste.css`). Ersetzt die frühere eigene Seite mit Kadence-Reitern (brauchte das Plugin Kadence Blocks und eine zweite, eigens gestaltete Beitragsliste).
  - Zwei Links unter der Überschrift (Navigation mit `aria-current`, 44 px hoch, ohne JavaScript). „Neueste“ = Beitragsseite wie bisher, „Beliebteste“ = dieselbe Seite unter `…/beliebteste/` mit denselben Kacheln, Seitennummern `…/beliebteste/page/2/`.
  - Sortierung nach Likes aus WP ULike (`wp_ulike_get_popular_items_ids()`), gezählt im laufenden Schuljahr ab 1. September; haben weniger als drei Beiträge Likes (z. B. im September), zählt das vorige Schuljahr mit. Hinweis über den Kacheln: „Beiträge mit den meisten Likes seit September 2026.“ Nur Beiträge mit Likes, höchstens 100.
  - Ohne WP ULike: kein Umschalter, `…/beliebteste/` leitet auf die Beitragsseite um.
  - „Beliebteste“ wird nicht zwischengespeichert (`DONOTCACHEPAGE`, Reihenfolge ändert sich mit jedem Like) und trägt `noindex`; Browsertitel „Aktuelles – Beliebteste“.
  - Adresse der Beitragsseite wird aus Einstellungen → Lesen übernommen; die Rewrite-Regel wird bei Änderungen neu geschrieben.
- Geprüft auf der Testseite (Staging mit WP ULike 5.2.6.1 und Test-Likes, danach entfernt): `tests/beliebteste-test.php` 33/33 (Schuljahr, Rückgriff aufs Vorjahr, Reihenfolge, Ausgabe, `aria-current`, Seitennummern, `noindex`, Fremdwerte, Leerzustand), 1280/390 px ohne Überlauf, axe ohne Befund; Sicherheit 58/58, Pinnwand 35/35, PDF 19/19, Termine 54/54, `php -l` ohne Befund.

## 1.8.3 – 23.11.2026
- **Terminvorschau zeigt alle Termine außer freien Tagen** (`includes/termine.php`): Bisher fielen zusätzlich alle Termine weg, die in Sintoora einer Klasse zugeordnet sind oder „Kl. 4L“ im Titel tragen (z. B. iKM-Plus, Sprachreisen, Performance, Skikurs) – die Vorschau war dadurch sehr dünn. Jetzt erscheinen alle kommenden Termine der Terminart „Allgemein (Homepage)“; ausgeblendet werden nur Ferien, Feiertage und schulfreie bzw. schulautonome Tage (`auhof_termine_ist_frei()`, unverändert).
  - Derselbe Termin für mehrere Klassen (gleiches Datum, gleiche Zeit, gleicher Titel) erscheint nur einmal.
  - Die Vorschau setzt `sintoora_kalender_hat_klasse()` nicht mehr voraus.
- Geprüft: `tests/termine-frei-test.php` 54/54 (zusätzlich: Liste = alle nicht freien Termine, keine Doppelten, Klassentermine enthalten), Sicherheit 58/58, Pinnwand 35/35, PDF 19/19, `php -l` ohne Befund.

## 1.8.2 – 23.11.2026
- **Terminvorschau ohne Ferien und Feiertage** (`includes/termine.php`): Ferien, Feiertage und schulfreie Tage stehen in Sintoora unter derselben Terminart wie echte Termine („Allgemein (Homepage)“). Sie werden jetzt am Titel erkannt und in der Startseiten-Vorschau ausgeblendet; im Klassenkalender bleiben sie.
  - `auhof_termine_ist_frei()`: Wortteile „Ferien“, „Feiertag“, „schulfrei“, „schulautonom“ und die österreichischen Feiertage (inkl. Florianitag). „unterrichtsfrei“ allein zählt nicht (z. B. Elternsprechtag mit unterrichtsfreiem Nachmittag bleibt). Erweiterbar über den Filter `auhof_termine_frei_muster`.
  - Der Zwischenspeicher der Vorschau trägt die Plugin-Version und wird nach einem Update sofort neu aufgebaut.
  - Grenze: Die Erkennung hängt an der Schreibweise in Sintoora (z. B. „Maria Empfaengnis“ ohne „ä“ würde nicht erkannt).
- Geprüft: `tests/termine-frei-test.php` 51/51 (alle 42 Titel des aktuellen Kalenders, Grenzfälle, fehlerhaftes Muster, Ausgabe der Vorschau), Updater 58/58, Sicherheit 58/58, Pinnwand 35/35, PDF 19/19, PHPCS/PHP 7.4+/Semgrep ohne Befund.

## 1.8.1 – 23.11.2026
- **Updates nach Umzug des Repositorys** (`includes/class-auhof-codeberg-updater.php`, Plugin-Kopf `Update URI`): Die Repositories liegen jetzt in der Organisation `europagymnasium-auhof-linz`. Version 1.8.0 fragte fest bei `europagym-auhof/…` an und folgte Weiterleitungen grundsätzlich nicht – nach dem Umzug kamen dort keine Updates mehr an.
  - Neue Adresse im Plugin-Kopf und im Updater.
  - Weiterleitungen von Codeberg werden jetzt schrittweise geprüft und gefolgt: höchstens drei, nur zu Adressen unter `https://codeberg.org/` (auch relative Angaben). Jedes andere Ziel (anderer Server, http, ähnlich klingender Name) gilt weiter als Fehler. Ein späterer Umzug oder eine Umbenennung unterbricht Updates damit nicht mehr.
  - Einmalig: Websites mit 1.8.0 bekommen 1.8.1 nicht automatisch angeboten (sie fragen noch an der alten Adresse) – 1.8.1 einmal von Hand installieren.

## 1.8.0 – 22.11.2026
- **Updates aus Codeberg** (`includes/class-auhof-codeberg-updater.php`, Plugin-Kopf `Update URI`): WordPress bietet neue Versionen aus dem öffentlichen Repository `europagym-auhof/auhof-wordpress-plugin` an. Auslöser ist ein neuer Tag `vX.Y.Z`; das Paket ist das Tag-Archiv von Codeberg, der Ordner wird beim Installieren in `auhof-schulseiten` umbenannt.
  - Sicherheit: nur https zur fest eingetragenen Adresse, keine Weiterleitungen, Antwort höchstens 256 KB, Versionsnummern streng geprüft (Beta-, Schad- und Pfad-Tags werden ignoriert), keine Angaben über die Website im Abruf. Ein Paket ohne die Plugin-Hauptdatei wird abgelehnt; das Plugin bleibt dann unverändert und aktiv.
  - „Details ansehen“ in der Plugin-Liste verlinkt auf Codeberg.
- Geprüft auf der Testseite mit nachgebildetem Codeberg (der Staging-Schutz sperrt die echte Verbindung): `tests/codeberg-update-test.php` 46/46 für beide Plugins – Versionsauswahl, Fehlerfälle, Zwischenspeicher, WordPress-Update-Prüfung, Installation als Hintergrund-Update und über „Jetzt aktualisieren“, abgelehntes Paket. Sicherheitstest 58/58, Pinnwand 35/35, PDF 19/19, PHPCS/PHP 7.4+/Semgrep ohne Befund.

## 1.7.1 – 21.11.2026
- **Pinnwand, großes Bild bei nur einer Info** (`includes/infos.php`, `assets/infos.css`): Eine einzelne Info bekam die ganze Breite (1200 px), das Foto wurde 16:9 und damit 674 px hoch. Jetzt steht ein großes Bild in breiten Kästchen (ab 560 px) links neben dem Text, höchstens 40 % bzw. 440 px breit – das Kästchen ist rund 250 statt 773 px hoch. In schmalen Kästchen (mehrere Infos nebeneinander, Handy) bleibt es oben.
  - Technik: Container-Abfrage auf dem Kästchen, neue innere Hülle `.auhof-info__karte`. Browser ohne Container-Abfragen zeigen das Bild oben wie bisher.
- Geprüft auf der Testseite mit 1, 2 und 3 Infos bei 1280/820/390 px: Bild jeweils links bzw. oben wie vorgesehen, kein Überlauf, axe 0 Befunde; `infos-test.php` 35/35. Eintrag des Benutzers vorher gesichert und danach unverändert wiederhergestellt.

## 1.7.0 – 21.11.2026
- **Pinnwand: Bild je Info** (`includes/infos.php`, `includes/infos-admin.php`, `assets/infos.css`, `assets/infos-admin.js`, `assets/admin.css`):
  - Im Backend „Bild wählen (optional)“ aus der Mediathek, „Bild ändern“, „Bild entfernen“ und die Darstellung „Klein, links neben dem Text“ oder „Groß, über der Überschrift“. Fehlt in der Mediathek der Alternativtext, erscheint ein roter Hinweis mit Link zum Bild.
  - Feste Darstellungen statt Prozent: Prozentwerte hängen von der Kästchenbreite ab, die am Handy und am Computer stark schwankt.
  - Startseite: passende Bildgröße per srcset, erst bei Bedarf geladen, Alternativtext aus der Mediathek.
  - Nur Bilder aus der Mediathek werden angenommen (andere IDs, Seiten, SVG → kein Bild); Darstellung nur aus der festen Liste.
- Geprüft auf der Testseite:
  - `tests/infos-test.php` 35/35 (neu: Bild-ID, ungültige ID/Seite, Schadcode, Darstellung, srcset, lazy, Alternativtext).
  - Backend-Formular im Browser mit nachgebildeter Mediathek: Bild wählen/ändern/entfernen, Hinweis bei fehlendem Alternativtext, neue Zeile mit +; gespeicherte Daten stimmen; axe 0 Befunde.
  - Startseite bei 1280/820/390 px: groß und klein, kein Überlauf, axe 0 Befunde. Beispieleinträge danach entfernt.
  - Sicherheitstest 58/58, PHPCS 0 Fehler, PHP 7.4+, Semgrep 0 Befunde, Seitentest 34/34, Tastatur 45/45.

## 1.6.2 – 21.11.2026
- **Pinnwand: Links, fett, kursiv im Text** (`includes/infos.php`, `includes/infos-admin.php`): Statt alles HTML zu entfernen, lässt `wp_kses` nur `<a href>` (http, https, mailto, tel), `<strong>`, `<em>`, `<b>`, `<i>` durch – beim Speichern und nochmals bei der Ausgabe. Attribute wie `onclick`, `style`, `target` und alle anderen Tags (Bilder, Skripte, iframes) werden entfernt, offene Tags geschlossen. Textfeld jetzt bis 1000 Zeichen, mit Hinweis, was erlaubt ist.
- Geprüft auf der Testseite: `tests/infos-test.php` 26/26 (u. a. `javascript:`-Link, `onclick`, `img`/`script`/`iframe`, offenes Tag), Sicherheitstest 58/58, PHPCS ohne Befund in den Pinnwand-Dateien, Semgrep 0 Befunde; Startseite mit Link und Fettschrift, axe 0 Befunde (Beispieleintrag danach entfernt).

## 1.6.1 – 21.11.2026
- Menüpunkt und Seitentitel „Aktuelle Infos“ heißen jetzt **„Pinnwand“**; Standard-Überschrift auf der Startseite ebenfalls „Pinnwand“ (eine selbst eingetragene Überschrift bleibt). Interne Namen (`auhof_infos`, `[auhof_infos]`) unverändert.
- Hinweis zum Abstand: Der Shortcode gehört **in** die graue Gruppe vor die Spalten „Aktuelles“/„Termine“. Als eigener Block zwischen zwei Gruppen addieren sich deren Innenabstände und der Blockabstand (auf der Hoster-Kopie gemessen rund 100 px darüber und 80 px darunter), und der Block steht außerhalb der Inhaltsbreite.
- Geprüft auf der Testseite: Menüpunkt, Seitentitel und Standard-Überschrift „Pinnwand“; `tests/infos-test.php` 19/19 (ohne Formular-Datei).

## 1.6.0 – 21.11.2026
- **Neu: „Aktuelle Infos“** (`includes/infos.php`, `includes/infos-admin.php`, `assets/infos.css`, `assets/infos-admin.js`):
  - Backend-Menü „Aktuelle Infos“: Einträge mit Überschrift, kurzem Text und optionalem Link; Häkchen „Anzeigen“; „+ Info hinzufügen“, „−“ entfernen (mit Rückfrage), ↑/↓ verschieben; Überschrift des Bereichs einstellbar. Höchstens 12 Einträge. Rechte wie die übrigen Schulseiten (Redakteur:innen, Administrator:innen).
  - Startseite: `[auhof_infos]` zeigt die angehakten Einträge als Karten über „Aktuelles“ und „Termine“. Ist keiner angehakt, erscheint gar nichts.
  - Nach dem Speichern wird die zwischengespeicherte Startseite (WP Fastest Cache) verworfen.
- **Diashow, Barrierefreiheit:** Am Handy hatte der Pause-Knopf keinen Namen für Screenreader (Beschriftung per `display:none` ausgeblendet, seit 1.2.0). Jetzt nur optisch ausgeblendet (`assets/diashow.css`).
- Geprüft auf der Testseite:
  - Backend-Formular im Browser bedient (+, ↑ per Tastatur, −, Häkchen), axe 0 Befunde; die gesendeten Daten über dieselbe Bereinigung gespeichert: Reihenfolge und Häkchen übernommen.
  - `tests/infos-test.php` 21/21: Schadcode in Titel/Text, `javascript:`-Links, Kürzung, Höchstzahl, Rechte je Rolle, keine REST-Freigabe, leere Ausgabe bei keinem bzw. keinem angehakten Eintrag.
  - Startseite 1280/390 px: Karten über „Aktuelles“, kein Überlauf; ohne angehakte Info kein Bereich und kein zusätzlicher Abstand.
  - Sicherheitstest 58/58, PHPCS 0 Fehler, PHP 7.4+, Semgrep 0 Befunde (34 Dateien), Seitentest 34/34, Diashow 11, Tastatur 45/45, axe 0 Befunde (Start, Raumplan, Lehrkräfte; 390/1280 px).

## 1.5.1 – 21.11.2026
- **Raumplan: nur noch ein Knopf „Drucken (PDF)“** (`includes/raumplan.php`): Er öffnet das fertige PDF. Der bisherige Knopf „Drucken“ (Drucken der Webseite) entfällt, weil er in Safari und am Handy kein sauberes Querformat liefert.
- **Aufgeräumt** (`assets/raumplan.js`, `assets/raumplan.css`): Geräte-Erkennung, gedrehte Grafik und `@page { size: auto }` für Handy/Safari entfernt (rund 110 Zeilen). Die einfache Druckseite für Strg+P bleibt.
- Geprüft auf der Testseite: PDF-Test 18/18 (ohne Prototyp-Vergleich, der in 1.5.0 bestanden wurde; `raumplan-pdf.php` ist unverändert), Sicherheitstest 58/58, PHPCS 0 Fehler, Semgrep 0 Befunde, Seitentest 34/34, Tastatur 45/45, axe 0 Befunde. Ein Knopf bei 1280 und 390 px, Datei 200 `application/pdf`, Strg+P ergibt 1 Seite.

## 1.5.0 – 21.11.2026
- **Raumplan als PDF** (`includes/raumplan-pdf.php`, Knopf „PDF“ in `includes/raumplan.php`, Stil in `assets/raumplan.css`):
  - Eigener PDF-Schreiber ohne fremde Bibliothek: A4 quer, alle Stockwerke im selben Maßstab, Vektor, Helvetica (eingebaut, keine Einbettung), rund 55 KB.
  - Wird am Server erzeugt, wenn der Raumplan gespeichert wird, nach einem Plugin-Update und wenn die Datei fehlt – nur durch berechtigte Personen. Ablage: `uploads/auhof-raumplan/raumplan.pdf`; der Link trägt einen Versionsanhang.
  - Der Knopf erscheint erst, wenn die Datei existiert (nach dem Update einmal ins Backend gehen).
  - Ein markierter Raum ist im PDF nicht hervorgehoben (eine Datei für alle).
- Geprüft mit dem JavaScript-Prototyp (`tests/raumplan-pdf-prototyp.mjs`, gleicher Ablauf):
  - PDF gültig, 1 Seite A4 quer, Aussehen wie die Druckseite.
  - Schrifteinpassung gegen den Browser verglichen: 139 Räume, gleiche Zeilenzahl und Drehung, Schriftgröße höchstens 2,7 % abweichend.
- Geprüft auf der Testseite (PHP-Teil):
  - `tests/raumplan-pdf-test.php` 19/19: Inhalt gleich wie der Prototyp (Abweichung nur Rundung der 3. Nachkommastelle), PDF-Aufbau (Positionen, Längen), keine aktiven Inhalte, Maskierung von Schadtext in Raumname/Schuljahr/Farbe, ohne Anmeldung keine Erzeugung, fester Ort.
  - Speichern der Einstellung erzeugt die Datei neu (neuer Raumname mit Umlauten, neues Schuljahr, neue Adresse); danach zurückgestellt.
  - Browser: Knopf „PDF“ bei 1280 und 390 px, Datei 200 `application/pdf`, 55 KB; Seitentest 34/34, Tastatur 45/45, axe 0 Befunde.
  - Sicherheitstest 58/58, PHPCS 0 Fehler, PHP 7.4+ kompatibel, Semgrep 0 Befunde (30 Dateien).
  - Nicht getestet: Drucken des PDFs aus Safari und vom Handy.

## 1.4.12 – 21.11.2026
- **Raumplan drucken in Safari zurückgestellt** (Basis 1.4.10, `assets/raumplan.js`):
  - 1.4.10 (gedrehte Grafik im Fluss): in Safari 2 Seiten, Grafik nach unten verschoben. 1.4.11 (Grafik `position:fixed`): in Safari leere Seite. Beides ließ sich in Playwright-WebKit nicht nachstellen; Safaris Druck verhält sich anders als der Browserkern.
  - Jetzt: gedrehte Grafik nur auf Android (dort vom Benutzer bestätigt). Safari/WebKit (Mac, iOS) bekommt die normale Druckseite mit `@page { size: auto }` – der in 1.4.9 per Screenshot bestätigte Stand: eine Seite, Plan aufrecht, im Hochformat verkleinert. Für volle Größe im Druckdialog Querformat wählen.
  - 1.4.11 nicht verwenden.

## 1.4.11 – 21.11.2026
- **Raumplan drucken in Safari, 2 Seiten** (Screenshot: Grafik begann weit unten auf Seite 1):
  - Messung in Playwright-WebKit (Testseite und Hoster-Kopie): Layout korrekt, Grafik oben, Kasten richtig groß. Der Fehler entsteht erst in Safaris Seitenumbruch (nicht nachstellbar ohne Druckdialog).
  - Zusätzlich für Safari/WebKit (Mac, iOS): Klasse `.rp-druck--fest` – Rahmen `position:fixed` auf der Seitenfläche, Grafik passt sich in Breite und Höhe ein, Fluss nur 1 px hoch. Android und Desktop unverändert.
  - Lösung: Rahmen `.rp-druck-bildrahmen` mit fest berechnetem Seitenverhältnis (`padding-top` in %), Grafik füllt ihn absolut, `preserveAspectRatio="xMidYMin meet"`, zusätzlich `width`/`height` am SVG.
  - Geprüft nur in Chromium (Android-, iPhone-, Safari-Kennung, Windows): je 1 Seite. In echtem Safari noch nicht bestätigt.

## 1.4.10 – 21.11.2026
- **Raumplan drucken in Safari** (Mac-Screenshot: ungedreht, verkleinert):
  - Safari baut die Druckseite nach der Fensterbreite auf, skaliert auf die Papierbreite und wertet `(orientation)` nach dem Fenster aus. CSS-Drehung und Formatvorgaben greifen deshalb nicht.
  - Lösung (`assets/raumplan.js` `druckBild()`, `assets/raumplan.css`): Auf Handys und in Safari wird eine bereits gedrehte Vektorgrafik gedruckt (hochkant, Plan quer darauf, alle Stockwerke im selben Maßstab). Der Browser muss sie nur auf Seitenbreite skalieren.
  - Seitenverhältnis 1,24: passt auf A4 und Letter samt Rand und Kopf-/Fußzeile.
  - Entsteht beim Drucken, also auch über Browsermenü oder Strg+P; markierter Raum und aktuelle Namen sind enthalten.
  - Die CSS-Drehung aus 1.4.7–1.4.9 ist entfernt.
  - Wählt man auf diesen Geräten selbst Querformat, wird die hochkante Grafik kleiner gedruckt. Standard ist hochkant.
- Geprüft (simuliert, Chromium mit den Kennungen von Android, iPhone, Mac Safari und Windows; für iPhone/Safari ohne `@page`):
  - 26 PDFs mit Kopf-/Fußzeile, A4 und Letter, Rand 6–15 mm: je 1 Seite, hoch auf Handy/Safari, quer am Computer.
  - Rechnerische Prüfung der Safari-Skalierung: passt.
  - Bildschirm pixelgleich zu 1.4.9.
  - Nicht getestet: echtes Safari und echte Geräte.

## 1.4.9 – 21.11.2026
- **Raumplan drucken am Handy, weiterhin 2 Seiten** (`assets/raumplan.js`, `assets/raumplan.css`):
  - Ursache (aus dem Screenshot von Brave/Android): Android übernimmt die Vorgabe „A4 quer“ für den Seitenaufbau, druckt aber auf hochkant liegendes Papier und verkleinert die Querseite darauf; deshalb füllte sie nur die obere Hälfte. Die Abfrage „Hochformat“ richtet sich nach dem Papier, also wurde gedreht, und der hohe gedrehte Plan passte nicht in die niedrige Querseite.
  - Die Annahme in 1.4.7/1.4.8, Android ignoriere `@page`, war falsch. Die Simulation hatte `@page` entfernt und den Fehler deshalb nicht gezeigt.
  - Lösung: Auf Handys und in Safari setzt `raumplan.js` `@page { size: auto; margin: 8mm }`. Damit folgt die Seite dem Papier: hochkant wird gedreht, quer gewählt bleibt ungedreht.
  - Die gedrehte Fläche ist jetzt 175 × 245 mm statt 230 mm, der Plan also größer.
- Geprüft:
  - Android-Kennung **mit** aktivem `@page`: Das Fehlerbild von 1.4.8 (2 Querseiten, Schnitt bei 5A/1E/FES) ist nachgestellt. Mit 1.4.9 ergeben A4 und Letter hoch mit Rand 8–20 mm sowie quer gewählt jeweils 1 Seite.
  - iPhone und Mac Safari (ohne `@page`) hoch und quer: je 1 Seite.
  - Windows Chrome unverändert 1 Seite quer.

## 1.4.8 – 21.11.2026
- **Raumplan drucken am Handy, zweite Seite** (`assets/raumplan.css`):
  - Ursache: Die gedrehte Fläche war 265 mm hoch und auf A4 berechnet. Android druckt häufig auf Letter (279 mm). Mit Rand blieben dort rund 263 mm, der untere bzw. rechte Teil des Plans brach auf eine zweite Seite um.
  - Lösung: Fläche 175 × 230 mm. Sie passt auf A4 und Letter hochkant mit bis zu 17 mm Rand seitlich und 24 mm oben/unten; der Plan wird etwas kleiner (rund 83 % statt 96 % der Höhe).
- Geprüft (simuliert mit Android-Kennung, ohne `@page`): A4 und Letter, hoch und quer, Rand 0/8/10/15/20 mm. Alle 20 Kombinationen ergeben 1 Seite, nichts abgeschnitten, Maßstab gleich. In 1.4.7 ergab Letter hoch ab 8 mm Rand 2 Seiten.
- Hinweis: Der Test für 1.4.7 hatte nur A4 geprüft.

## 1.4.7 – 21.11.2026
- **Raumplan drucken am Handy und in Safari** (`assets/raumplan.js`, `assets/raumplan.css`):
  - Diese Browser übernehmen die Vorgabe „A4 quer“ (`@page`) nicht und drucken hochkant. Eine Webseite kann das Querformat dort nicht erzwingen.
  - Neu: Auf Android und iOS (alle Browser, auch Brave) sowie in Safari am Mac wird die Druckseite bei Hochformat um 90° gedreht; der Plan liegt quer auf dem Blatt und nutzt es ganz aus.
  - Wählt man im Druckdialog selbst Querformat, bleibt der Plan ungedreht. Am Computer mit Chrome, Edge oder Firefox ändert sich nichts.
  - Erkennung: `navigator.userAgentData.mobile`, Kennung Android/iPhone/iPad (auch iPad mit Desktop-Kennung) oder Safari ohne Chrome/Firefox/Edge.
- Geprüft (simuliert in Chromium mit den Kennungen der Browser, `@page` für Handy/Safari entfernt):
  - Brave Android hoch mit 8 und 15 mm Rand sowie selbst quer, iPhone Safari hoch, Mac Safari hoch und quer, Windows Chrome und Firefox.
  - Alle ergeben genau 1 Seite; gedreht nur bei Hochformat, nichts abgeschnitten.
  - Nicht getestet: echte Geräte bzw. echtes Safari (WebKit stand nicht zur Verfügung).

## 1.4.6 – 21.11.2026
- **Raumplan, Stockwerksnamen einheitlich** (`data/raumplan.json`, Eintrag in `static`):
  - „3. Stock“ war aus der Vorlage fett und in normaler Schreibweise übernommen, die übrigen nicht fett in Großbuchstaben. Jetzt heißt er „3. STOCK“, nicht fett, gleiche Größe 13,45.
  - Die Position bleibt (rechts neben 8C, weil links oben Räume liegen), kein Raum wird überdeckt.
  - Wirkt am Bildschirm und im Druck. Raum-IDs und Geometrie sind unverändert.

## 1.4.5 – 21.11.2026
- **Raumplan drucken: ganzer Plan auf A4 quer** (`assets/raumplan.js`, `assets/raumplan.css`):
  - Beim Drucken entsteht aus dem aktuellen Plan eine eigene Druckseite mit allen vier Stockwerken, im selben Maßstab und so groß wie möglich, auf A4 quer (`@page`, Rand 8 mm). Der Titel lautet „Raumplan · Schuljahr …“.
  - Ansicht („Alle“ oder ein Stockwerk), Vergrößerung und Gerät spielen keine Rolle. Umbenannte Räume und ein markierter Raum erscheinen im Druck, weil die Druckseite erst beim Drucken gebaut wird.
  - Vorher hatte jedes Stockwerk im Raster eine eigene Höhengrenze und wurde daher unterschiedlich stark verkleinert; große Teile der Seite blieben leer.
  - Bei schmalerem Papier oder größeren Rändern schrumpfen alle Stockwerke gemeinsam.
  - Die Druckregeln aus 1.4.2/1.4.3 (Höhengrenzen für den Bildschirmplan) sind ersetzt.
- Geprüft:
  - 160 PDFs: Computer 1920/1280/820 px und Handy, alle Ansichten, normal/vergrößert/verkleinert, Standard, mit Kopf-/Fußzeile, 20 mm Rand, Letter. Alle ergeben genau 1 Seite quer, ohne Skriptfehler, mit identischer Druckgröße.
  - Fünf Papier-/Randvarianten: nichts abgeschnitten, Maßstab überall gleich.
  - Bildschirmansicht pixelgleich wie vorher.
  - Beim Entwickeln verkleinerte eine `(orientation: portrait)`-Regel den Druck auch quer auf 68 %. Das zeigte erst das angesehene PDF; die Regel wurde entfernt.

## 1.4.4 – 21.11.2026
- **Sicherheit, Datenumstellungen:**
  - `auhof_personen_daten_aktualisieren()` (Datenstand 2) und `auhof_organigramm_reihenfolge_uebernehmen()` (Datenstand 3) liefen bisher auf `init`, also auch beim ersten Seitenaufruf eines beliebigen Besuchers nach dem Update.
  - Sie hängen jetzt an `admin_init` und prüfen `auhof_schulseiten_recht()`. `admin_init` läuft auch bei `admin-ajax.php`/`admin-post.php` ohne Anmeldung, daher die zusätzliche Rechteprüfung.
  - Ein zweiter Durchlauf ändert ohnehin nichts.
- **Hinweis für den Server:** `readme.txt` der Plugins war öffentlich lesbar und verriet die Version. Gesperrt wird sie über eine `.htaccess`-Regel des Servers (readme/changelog/license, auch in Plugin-Ordnern), nicht im Plugin.
- Geprüft: PHP-Syntax, PHPCS 0 Fehler, PHP 7.4+ kompatibel, Semgrep 0 Befunde.

## 1.4.3 – 21.11.2026
- **Raumplan drucken, leere Seite am Ende** (`assets/raumplan.css`, Druckregeln am Ende):
  - Ursache: Das Theme gibt dem Inhaltsbereich 80 px Abstand oben und unten und der Seite eine Mindesthöhe von einer Seitenhöhe. Mit Plan, Überschrift und diesen Abständen war der Inhalt etwas höher als eine Seite, besonders im Querformat und am Handy.
  - Lösung: Beim Drucken verlieren alle Bereiche, die den Plan enthalten, diese Abstände und die Mindesthöhe. Die Planhöhe hat Reserve für Ränder bis 2 cm und Kopf-/Fußzeile: hoch 20 cm (Raster 9 cm), quer 13 cm (Raster 6 cm).
  - Geprüft: 160 Fälle (Computer/Handy, alle Ansichten, normal/vergrößert/verkleinert, A4/Letter, hoch/quer, Rand 1 cm sowie 2 cm mit Kopf-/Fußzeile). Vorher ergaben 41 davon 2 Seiten, jetzt alle 1 Seite. Die Darstellung am Bildschirm ist unverändert (pixelgleich).
  - Der Test in 1.4.2 lief ohne Seitenränder und hat den Fehler deshalb nicht gezeigt.

## 1.4.2 – 21.11.2026
- **Raumplan drucken** (`assets/raumplan.css`, Druckregeln am Ende):
  - Ursache: Im Druck behielt der Plan seine Bildschirmgröße (nach „+“ bis 300 %, „Alle“ als hoher Gesamtplan). Er war damit größer als eine Seite und ließ sich nicht teilen. Seite 1 enthielt dann nur die Überschrift, Seite 2 den Plan, Seite 3 den Überhang.
  - Lösung: Im Druck ist der Plan immer seitenbreit und höchstens 21 cm (Hochformat) bzw. 14 cm (Querformat) hoch, im Raster je Stockwerk 9,5/6,5 cm. Der Block wird nicht getrennt.
  - Geprüft: 80 Kombinationen (Bildschirm 1920/390 px, alle Ansichten, normal/vergrößert/verkleinert, A4 und Letter, hoch und quer), jeweils genau 1 Seite. Die Darstellung am Bildschirm ist unverändert.

## 1.4.1 – 21.11.2026
- **Raumplan am Handy:**
  - „−“ verkleinert die Stockwerksansicht in Stufen (75 %, 50 %) bis „ganzer Plan sichtbar“.
  - „+“ geht nur bis zur Ausgangsgröße zurück; am Handy wäre größer zu groß.
  - Am Computer und Tablet ist alles unverändert (Vergrößern bis 300 %).
  - Die gewählte Größe bleibt beim Wechsel der Ansicht erhalten.
  - Datei `assets/raumplan.js`.

## 1.4.0 – 21.11.2026
- **Reihenfolge je Funktion im Organigramm:**
  - Personen → Funktionen → Funktion bearbeiten zeigt alle Personen dieser Funktion mit einem Zahlenfeld. Eine kleinere Zahl steht weiter vorn; Personen ohne Zahl folgen alphabetisch.
  - CSV-Spalte „Funktionen“ mit Zahl in Klammern, z. B. „Administration (2), QMS (3)“.
  - Gespeichert in `_auhof_funktion_reihenfolge` bei der Person. Gespeichert wird nur bei gültiger Nonce, mit Bearbeitungsrecht und nur für Personen, die die Funktion haben.
  - Das Feld „Reihenfolge“ der Person wirkt nur noch auf der Kontakt-Seite.
  - Beim Update wird die bisherige Reihenfolge je Funktion als 1, 2, 3 … festgeschrieben (Datenstand 3); das Organigramm sieht danach gleich aus.
- Klassenvorstände je Klasse jetzt rein alphabetisch.
- CSV-Test bricht ab, bevor er etwas ändert, wenn Export → Import nicht verlustfrei ist.

## 1.3.1 – 21.11.2026
- **Neues Feld „Funktion“** (`_auhof_funktion`) getrennt von „Fächer“ (`_auhof_zusatz`); auch als CSV-Spalte (alte Spalte „Fächer / Funktion“ wird weiter als Fächer erkannt).
- **Ansichten** `[auhof_personen ansicht="lehrkraft|kontakt"]`: Lehrkräfte alphabetisch mit Fächern, ohne Foto und Telefon; Kontakt mit Funktion, Foto und Telefon.
- **Doppelte Personen zusammengeführt:** Gleiche E-Mail in „Lehrkräfte“ und einer Verwaltungsgruppe → der Verwaltungseintrag behält Foto, Telefon und Funktion, übernimmt Fächer, Gruppen, Funktionen und Klasse; der Lehrkraft-Eintrag kommt in den Papierkorb. Danach wandert bei Verwaltungseinträgen der alte Text von „Fächer“ nach „Funktion“.
- **Suche in der Personenliste:** „Alle Gruppen“ filterte versehentlich alles weg; die Suche findet jetzt auch E-Mail, Fächer, Funktion und Klasse. Spalte „Fächer / Funktion“ zeigt beide Felder.

## 1.3.0 – 21.11.2026
- **Organigramm** `[auhof_organigramm]` (`includes/organigramm.php`, `organigramm-admin.php`, `assets/organigramm.css/js`):
  - Gepflegt wird bei jeder Person: Feld „Klassenvorstand (Klasse)“ und Kasten „Funktionen“ (Taxonomie `auhof_funktion`, hierarchisch).
  - Die oberste Ebene bestimmt die Darstellung: `leitung` (erste Funktion als Kopf), `zweige` (Koordination; Klassen nach Buchstaben im Feld „Klassen“, z. B. A-E), `fach-args` (Liste), sonst Kästen; Unterfunktionen erscheinen als Rollen.
  - Gestaltung und Suche aus der Vorlage der Schule; Farben LISA blau, Kepler rot, eLLA violett, Leitung dunkelgrau. Nachnamen in normaler Schreibweise. Schuljahr automatisch ab September.
  - Grundstruktur (46 Funktionen) wird angelegt, wenn noch keine existiert.
- **CSV-Export/-Import der Personen** (`includes/personen-csv.php`, Personen → Import/Export):
  - Excel-tauglich (Strichpunkt, UTF-8 mit BOM); Windows-1252 und Komma werden erkannt. Excel-Formeln werden beim Export mit `'` geschützt.
  - Personen werden über ID, sonst E-Mail, sonst Vor- und Nachname erkannt.
  - Vorschau ohne Änderung; „Nicht in der Datei“ kommt nur nach Anhaken in den Papierkorb (nur Einträge aus dieser Liste).
  - Fehlende Spalten bleiben unverändert, leere Zellen löschen den Wert.
- `auhof_personen_wert_bereinigen()` als gemeinsame Bereinigung für Maske und Import.

## 1.2.1 – 21.11.2026
- **Bilder** (`includes/bilder.php`, neu):
  - Kamera- und GPS-Metadaten (EXIF/XMP/IPTC) werden verlustfrei aus verkleinerten Fassungen entfernt; Farbprofil und Pixel bleiben gleich. Beispiel: Vorschaubild 62,5 → 6,6 KB.
  - Neue JPEG-Zwischengrößen entstehen als WebP.
  - Der Bestand wird im Hintergrund bereinigt; fehlende Zwischengrößen der Beitragsbilder (1536 px) werden nachgeneriert.
  - Grund: In 158 von 1878 geprüften Fassungen war eine GPS-Position gespeichert, und die Übersicht „Aktuelles“ lud auf Handys Originale.
- **Raumplan am Handy:** Die Stockwerksansicht ist mindestens 1000 px breit und wischbar. Neu sind die Knöpfe „−“ und „+“ (100/150/200/300 %); bei Vergrößerung wird die Rasteransicht verlassen.
- **Plugin-Kopf:** „Requires at least: 6.3“ (Skript-Option `strategy`).

## 1.2.0 – 21.11.2026
- **Diashow** aus dem Theme übernommen:
  - Backend-Seite „Diashow“ zum Wählen und Ordnen der Bilder, mit Ausschnitt je Bild, Dauer, Breite, Höhe, Format am Handy und Bildunterschrift.
  - Zugeschnittene WebP-Fassungen für Computer und Handy, Ausgabe über `<picture>`.
  - Bilder werden nur geladen bzw. gewechselt, solange die Diashow sichtbar ist; der Datensparmodus wird beachtet.
  - Ergebnis: Desktop nach 20 s 3,0 → 1,5 MB, Handy-LCP 1,17 → 0,89 s.

## 1.1.0 – 21.11.2026
- **Terminvorschau** `[auhof_termine]`: die nächsten schulweiten Termine aus dem Sintoora-Plugin (Terminart „Allgemein (Homepage)“, ohne Klassentermine).

## 1.0.0 – 21.11.2026
- **Erste Version:**
  - Personen (Lehrkräfte, Verwaltung) mit Gruppen, Fotos, A–Z-Leiste;
  - Raumplan mit pflegbaren Raumnamen und Backend-Vorschau.
- **Übernahme:** 149 Lehrkräfte und 8 Verwaltungseinträge aus den bisherigen Seiten.
- **Rechte:** `edit_others_pages` statt `edit_pages`, weil Autoren auf dieser Website Seitenrechte haben.
