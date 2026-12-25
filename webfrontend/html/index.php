<?php
/**
 * Funkwacht - der Endpunkt fuer den Miniserver
 *
 * Liegt im unangemeldeten Bereich und ist deshalb durch ein Wortzeichen
 * geschuetzt. Verglichen wird mit hash_equals, also in gleichbleibender Zeit -
 * ein einfaches == liesse sich ueber die Antwortzeit Zeichen fuer Zeichen
 * erraten.
 *
 *   ?token=<TOKEN>&aktion=status          alle Werte als Textzeilen
 *   ?token=<TOKEN>&aktion=json            dasselbe als JSON, mit den Texten
 *   ?token=<TOKEN>&aktion=geraet&nr=2     nur ein Stick
 *   ?token=<TOKEN>&aktion=quittieren[&nr=2]   die Bremse zuruecksetzen
 *   ?token=<TOKEN>&aktion=wartung&dauer=60    Wartung fuer 60 Minuten (0 = aus);
 *        dieselbe Dauer binnen 60 s: UNVERAENDERT=1, nichts beauftragt (X-7)
 *   ?selftest=1&token=<TOKEN>             antwortet, OHNE etwas auszuloesen
 *
 * ES GIBT KEINEN HEILBEFEHL VON AUSSEN. Ein solcher waere ein Hebel, mit dem
 * sich der USB-Bus des LoxBerry aus dem Netz zuruecksetzen liesse - das
 * Wortzeichen steht in der Adresse und ist damit im Netz sichtbar. Fuer eine
 * Auskunft reicht das, fuer einen Hebel nicht.
 *
 * WAS SEIT 1.0.0 GEHT, UND WARUM ES ETWAS ANDERES IST: quittieren und
 * Wartung. Beide SCHALTEN NICHTS - das eine erlaubt dem Waechter, wieder
 * selbst zu urteilen, das andere haelt ihn an. Ein Stick auf "Tagesgrenze"
 * liess sich vorher weder aus Loxone noch aus der Oberflaeche zuruecksetzen;
 * das war eine Sackgasse ohne Ausgang.
 *
 * UND ER LEGT NICHTS AN. fw_config(false) liest nur. Gemessen an 0.9.3: ein
 * einziger Aufruf OHNE Token, korrekt mit 403 beantwortet, hinterliess den
 * Konfigordner und eine frisch geschriebene funkwacht.json.
 *
 * SEIT 1.0.17 (Gruppe 44): ein eigener Schalter endpunkt_ein (Reiter MQTT). Eine Neuinstallation hat ihn aus -
 * neue Anlagen nehmen das MQTT-Gateway V2 und die Befehlsbruecke; beim Update setzt postinstall.sh 1, wenn der
 * Schluessel fehlt. Ausgeschaltet antwortet der Endpunkt nach dem Token mit 403 GRUND=ENDPUNKT_AUS. quittieren
 * und wartung pruefen und beauftragen in fw_befehl_annehmen() (fw_lib.php) - DIESELBE Funktion nimmt die Befehle
 * der Befehlsbruecke an.
 */

require_once __DIR__ . '/eingaben.php';
eingaben_pruefen();
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
require_once __DIR__ . '/fw_lib.php';
schaubild_band_http('aktion', array('nr', 'dauer'), array('status', 'json', 'geraet'));

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');

$fw_cfg = fw_config(false);          // NUR lesen - siehe Kopf
$fw_soll = $fw_cfg['aktionstoken'];
$fw_ist = isset($_GET['token']) && is_string($_GET['token']) ? $_GET['token'] : '';
/* Der Schutz faellt GESCHLOSSEN aus (U3, Pruefung 29.09.2026): ein
 * gespeichertes Token, das keine Zeichenkette in der Form ist, die dieses
 * Plugin erzeugt, gilt wie "kein Token gesetzt". Bis 1.0.8 wurde aus einem
 * zurueckgespielten ["x"] mit (string) das Wort Array - und jeder im Netz
 * konnte mit token=Array quittieren und die Wartung schalten. */
/* 1.0.32 (Entscheidung des Hausherrn 24.11.2026, Punkt 2 und 11): ein formwidriges, nicht leeres Wortzeichen gilt
 * weiter (gemeldet ueber fw_lade_beanstandungen()); kein Text (Liste, Zahl) gilt weiter wie keines (U3). */
if (!is_string($fw_soll) || trim($fw_soll) === '') {
    http_response_code(403);
    echo "FEHLER;OK=0;GRUND=KEIN_TOKEN_GESETZT\n";
    echo ($fw_soll === ''
        ? "Die Plugin-Oberflaeche wurde noch nie geoeffnet - es gibt noch kein Wortzeichen.\n"
        : "Das gespeicherte Wortzeichen hat nicht die Form, die das Plugin erzeugt - bitte in der Oberflaeche ein neues erzeugen.\n");
    exit;
}
if (!schaubild_band_frei(hash_equals($fw_soll, $fw_ist))) {
    http_response_code(403);
    echo "FEHLER;OK=0;GRUND=TOKEN\n";
    exit;
}

/* Gruppe 44 (1.0.17, G3, Hausform G39 E-E1 A): der HTTP-Endpunkt hat einen eigenen Schalter endpunkt_ein. Geprueft
 * NACH dem Token: ein falsches Token antwortet wie bisher TOKEN. Lesend, schaltend und ?selftest gleich. */
if (empty($fw_cfg['endpunkt_ein'])) {
    http_response_code(403);
    echo "FEHLER;OK=0;GRUND=ENDPUNKT_AUS\n";
    echo "Der HTTP-Endpunkt ist ausgeschaltet (Reiter MQTT, Haken 'HTTP-Endpunkt fuer Loxone'). "
       . "Neue Anlagen nehmen das MQTT-Gateway V2 und die Befehlsbruecke.\n";
    exit;
}

$fw_aktion = isset($_GET['aktion']) ? strtolower((string) $_GET['aktion']) : 'status';
$fw_erlaubt = array('status', 'json', 'geraet', 'quittieren', 'wartung');
if (!in_array($fw_aktion, $fw_erlaubt, true)) {
    http_response_code(400);
    echo "FEHLER;OK=0;GRUND=AKTION_UNBEKANNT\n";
    echo "Erlaubt sind: " . implode(', ', $fw_erlaubt) . "\n";
    exit;
}

/* ---------------- Selbstprobe ----------------
 * Hausstandard: jeder Endpunkt, der etwas ausloesen kann, beantwortet
 * ?selftest=1 - OHNE es auszuloesen. Damit laesst sich die Kette
 * Miniserver -> Adresse -> Wortzeichen pruefen, ohne dass dabei eine
 * Wartung beginnt oder eine Bremse faellt. */
/* 1.0.19 (Nachzug 01.11.2026, wie Renault NG 2.1.23): !empty statt isset - bis 1.0.18 galt auch ?selftest=0 und ?selftest= als Selbsttest,
 * und eine Adresse mit diesem Anhang tat nie etwas anderes. */
if (!empty($_GET['selftest'])) {
    $fw_stand = fw_stand();
    echo "SELFTEST;OK=1\n";
    echo "AKTION=" . $fw_aktion . "\n";
    echo "WIRKUNG=0\n";
    echo "GERAETE=" . (isset($fw_stand['geraete']) ? count($fw_stand['geraete']) : 0) . "\n";
    echo "ALTER=" . fw_alter() . "\n";
    echo "SCHREIBBAR=" . (is_dir(fw_paths()['datadir']) && is_writable(fw_paths()['datadir'])
                          ? 1 : 0) . "\n";
    exit;
}

$fw_stand = fw_stand();

/* ---------------- Quittieren und Wartung ----------------
 * quittieren setzt Bremse und Eskalationsstand zurueck, damit der Waechter wieder urteilen darf; wartung haelt das
 * Heilen fuer eine Weile an und geht von selbst wieder aus (dauer=0 beendet sie). Beide gehen ueber eine Datei an
 * den Waechter: er ist der einzige Schreiber der Historie. Gemeldet wird, WAS geschrieben wurde und WANN es
 * spaetestens wirkt.
 * Gruppe 44 (1.0.17, G2): die Pruefungen (Nr. 19: NR, GERAET_UNBEKANNT, DAUER; X-7: dieselbe Dauer binnen 60 s
 * UNVERAENDERT=1; BREMSE_MERKER; SCHREIBEN) und das Beauftragen stehen seit 1.0.17 in fw_befehl_annehmen()
 * (fw_lib.php) - DIESELBE Funktion nimmt die Befehle der Befehlsbruecke an (Regeln/07 Abschnitt 3a). Antwortzeilen
 * und HTTP-Codes wie bis 1.0.16 (Probe P-G2-5 byte-gleich). */
if (in_array($fw_aktion, fw_schaltende(), true)) {
    $fw_erg = fw_befehl_annehmen($fw_aktion, array(
        'nr'    => isset($_GET['nr']) ? $_GET['nr'] : null,
        'dauer' => isset($_GET['dauer']) ? $_GET['dauer'] : null), 'http');
    if ((int) $fw_erg['http'] !== 200) {
        http_response_code((int) $fw_erg['http']);
    }
    echo implode("\n", $fw_erg['zeilen']) . "\n";
    exit;
}

if ($fw_aktion === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    /* Das Alter gehoert in die Antwort, aber nicht in die Datei: es ist im
     * Augenblick der Frage zu rechnen, sonst waere es immer null. */
    $fw_stand['alter_stand'] = fw_alter();
    $j = json_encode($fw_stand, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($j === false) {
        /* json_encode gibt bei ungueltigem UTF-8 false zurueck. Ungeprueft
         * waere die Antwort eine leere Seite mit Status 200 - und eine leere
         * Antwort mit Erfolgsmeldung ist das Schlechteste, was eine
         * Schnittstelle liefern kann. */
        http_response_code(500);
        echo json_encode(array('ok' => 0, 'fehler' => json_last_error_msg()));
        exit;
    }
    echo $j;
    exit;
}

if ($fw_aktion === 'geraet') {
    $nr = isset($_GET['nr']) ? (int) $_GET['nr'] : 0;
    if (!isset($fw_stand['geraete'][(string) $nr])) {
        http_response_code(404);
        echo "FEHLER;OK=0;GRUND=GERAET_UNBEKANNT\n";
        exit;
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($fw_stand['geraete'][(string) $nr], JSON_UNESCAPED_UNICODE);
    exit;
}

echo fw_zeile($fw_stand);
