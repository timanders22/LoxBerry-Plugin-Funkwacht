<?php
/** Schaubild der Linie: was gezeigt und bedient wird. Zeichnen, Pruefen und Senden macht schaubild.php. */
if (!function_exists('fw_config')) {
    $fw_sb_dir = basename(dirname(__DIR__)) === 'plugins' ? dirname(__DIR__, 3) . '/html/plugins/' . basename(__DIR__) : dirname(__DIR__) . '/html';
    require_once $fw_sb_dir . '/fw_lib.php';
}
if (PHP_SAPI !== 'cli' && realpath((string) $_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) { http_response_code(403); exit; }

if (!function_exists('fw_schaubild')) {

/** Heilversuche je Zeile seit $ab aus den Tagesdateien, aeltester zuerst: [nr => [[zeit, stufe, ergebnis], ...]]. */
function fw_schaubild_versuche($ab, array $namen)
{
    $aus = array();
    foreach (array_reverse(fw_verlaufsdateien()) as $f) {
        if (preg_match('/funkwacht_([0-9]{8})\.csv\z/', $f, $m) !== 1 || $m[1] < date('Ymd', $ab)) { continue; }
        foreach ((array) @file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $z) {
            $x = explode(';', $z);
            if (count($x) < 6 || !ctype_digit($x[0]) || (int) $x[0] < $ab) { continue; }
            $nr = (int) $x[1];
            if (isset($namen[$nr]) && $namen[$nr] === $x[2]) { $aus[$nr][] = array((int) $x[0], $x[3], $x[4]); }
        }
    }
    return $aus;
}

/** Ausgang des Versuchs vor $bis laut Ereignisliste: array(Zeit, geholfen) oder null. */
function fw_schaubild_ausgang(array $ereignisse, $nr, $ab, $bis)
{
    foreach (array_reverse($ereignisse) as $e) {
        if (!is_array($e) || !isset($e['zeit'], $e['nr'], $e['text']) || !is_string($e['text']) || (int) $e['nr'] !== $nr || $e['zeit'] <= $ab || $e['zeit'] > $bis) { continue; }
        if (preg_match('/ hat (nicht )?geholfen\z/', $e['text'], $m) === 1) { return array((int) $e['zeit'], !isset($m[1])); }
    }
    return null;
}

function fw_schaubild()
{
    $c = fw_config(false);
    $L = fw_schaubild_linie();
    $s = fw_stand();
    $h = fw_historie();
    $jetzt = time();
    $stand = isset($s['zeit']) ? (int) $s['zeit'] : 0;
    $ab = $jetzt - 7 * 86400;
    $sauber = array();
    foreach (fw_geraete(false) as $nr => $g) { $sauber[$nr] = str_replace(';', ',', fw_mqtt_wert_saeubern($g['name'])); }
    $versuche = fw_schaubild_versuche($ab, $sauber);
    $ereignisse = isset($h['ereignisse']) && is_array($h['ereignisse']) ? $h['ereignisse'] : array();
    $adresse = !empty($c['endpunkt_ein']) && fw_token_gueltig($c['aktionstoken']) ? fw_endpunkt() . '?token=' . rawurlencode($c['aktionstoken']) . '&aktion=' : '';
    $spuren = array();
    $karten = array();
    $knoepfe = array();
    foreach (fw_geraete(false) as $nr => $g) {
        $e = isset($s['geraete'][(string) $nr]) && is_array($s['geraete'][(string) $nr]) ? $s['geraete'][(string) $nr] : null;
        $strecken = array();
        $liste = isset($versuche[$nr]) ? $versuche[$nr] : array();
        foreach ($liste as $i => $v) {
            $ende = isset($liste[$i + 1]) ? $liste[$i + 1][0] : $jetzt;
            $a = fw_schaubild_ausgang($ereignisse, $nr, $v[0], $ende);
            $strecken[] = array('von' => $v[0], 'bis' => $a ? $a[0] : min($ende, $v[0] + (int) $g['ruhe_s']), 'art' => $a && $a[1] ? 'warn' : 'schlecht',
                'text' => sprintf(fw_t($a ? ($a[1] ? 'BILD.V_GEHOLFEN' : 'BILD.V_NICHT') : 'BILD.V_OFFEN'), $v[1]));
        }
        $da = $e !== null && $e['name'] === $g['name'];
        if ($da) {
            $grund = isset($e['grund']) && is_string($e['grund']) ? $e['grund'] : '';
            $satz = $grund !== '' ? fw_klartext('GRUND.' . strtoupper($grund)) : '';
            $lage = $grund === 'aus' ? 'aus' : (empty($e['ok']) ? 'fehler' : ($grund === 'erholung' ? 'warn' : 'an'));
            $art = array('aus' => 'grau', 'fehler' => 'schlecht', 'warn' => 'warn', 'an' => 'gut');
            $strecken[] = array('von' => $stand - max(0, (int) $e['seit']), 'bis' => $stand, 'art' => $art[$lage], 'text' => $satz);
            $alter = isset($e['alter']) && (int) $e['alter'] >= 0 ? (int) $e['alter'] : null;
            $rg = array();
            if (count($knoepfe) < 10 && ((int) $e['stufe'] > 0 || !empty($e['heil24']) || in_array($e['warum'], array('abstand', 'tagesgrenze', 'keine_stufe_mehr'), true))) {
                $rg[] = 'quittieren_' . $nr;
                $knoepfe[] = array('id' => 'quittieren_' . $nr, 'name' => sprintf(fw_t('BILD.R_QUITTIEREN'), $g['name']), 'befehl' => '{nr}/quittieren', 'teile' => array('nr' => (string) $nr), 'knopf' => fw_t('BILD.K_QUITTIEREN'), 'rueckmeldung' => false)
                    + ($adresse !== '' ? array('http' => $adresse . 'quittieren&nr=' . $nr) : array());
            }
            $werte = array(array(fw_t('BILD.SO_SEIT'), schaubild_dauer((int) $e['seit'], $L)),
                           array(fw_t('BILD.VERSUCHE'), sprintf(fw_t('BILD.VON'), (int) $e['heil24'], (int) $g['je_tag'])));
            if (!empty($e['letzte'])) { $werte[] = array(fw_t('BILD.LETZTER'), date('d.m. H:i', (int) $e['letzte'])); }
            if (!empty($e['warum'])) { $werte[] = array(fw_t('BILD.WARUM'), fw_klartext('WARUM.' . strtoupper((string) $e['warum']))); }
            $karten[] = array('name' => $g['name'], 'lage' => $lage, 'text' => $satz, 'werte' => $werte, 'regler' => $rg,
                'anteil' => $alter === null || $g['hoechstalter'] <= 0 ? null : 100 * $alter / $g['hoechstalter'],
                'anteil_text' => $alter === null ? '' : sprintf(fw_t('BILD.STUMM'), schaubild_dauer($alter, $L), schaubild_dauer((int) $g['hoechstalter'], $L)));
        } else {
            $karten[] = array('name' => $g['name'], 'lage' => 'weg', 'text' => fw_t('BILD.UNGEPRUEFT'));
        }
        $spuren[] = array('name' => $g['name'], 'strecken' => $strecken);
    }
    $rest = max(0, (int) (isset($h['wartung_bis']) ? $h['wartung_bis'] : 0) - $jetzt);
    $regler = array_merge($knoepfe, array(
        array('id' => 'wartung', 'name' => fw_t('BILD.R_WARTUNG'), 'befehl' => 'wartung', 'wert' => (int) ceil($rest / 60), 'einheit' => 'min', 'schritt' => 5, 'rueckmeldung' => false, 'hilfe' => sprintf(fw_t('BILD.H_WARTUNG'), (int) $c['takt']))
            + ($adresse !== '' ? array('http' => $adresse . 'wartung&dauer={w}') : array()),
        array('id' => 'quittieren', 'name' => fw_t('BILD.R_ALLE'), 'befehl' => 'quittieren', 'knopf' => fw_t('BILD.K_QUITTIEREN'), 'rueckmeldung' => false, 'hilfe' => sprintf(fw_t('BILD.H_QUITTIEREN'), (int) $c['takt']))
            + ($adresse !== '' ? array('http' => $adresse . 'quittieren') : array())));
    $sperre = isset($s['sperre']) && is_string($s['sperre']) && $s['sperre'] !== '' ? sprintf(fw_t('BILD.SPERRE'), fw_klartext('WARUM.' . strtoupper($s['sperre']))) : '';
    return array('stand' => $stand > 0 ? $stand : null, 'alt_ab' => 3 * (int) $c['takt'], 'hinweis' => $sperre, 'regler' => $karten ? $regler : array(), 'teile' => array(
        array('art' => 'zeitleiste', 'id' => 'band', 'titel' => fw_t('BILD.T_BAND'), 'text' => fw_t('BILD.X_BAND'), 'von' => $ab, 'bis' => $jetzt, 'spuren' => $spuren,
            'legende' => array('gut' => fw_t('BILD.L_GUT'), 'warn' => fw_t('BILD.L_WARN'), 'schlecht' => fw_t('BILD.L_SCHLECHT')), 'leer' => fw_t('BILD.LEER')),
        array('art' => 'karten', 'id' => 'sticks', 'titel' => fw_t('BILD.T_KARTEN'), 'text' => fw_t('BILD.X_KARTEN'), 'karten' => $karten, 'leer' => fw_t('BILD.LEER'))));
}

function fw_schaubild_speichern($block)
{
    if (fw_upgrade_laeuft()) { return fw_t('BILD.G_UPDATE'); }
    $c = fw_config();
    $c['schaubild'] = $block;
    return fw_config_speichern($c) ? true : fw_klartext('FEHLER.SPEICHERN');
}

function fw_schaubild_tun($aktion, array $param)
{
    list($ok, $grund) = fw_befehl_quittung(fw_befehl_annehmen($aktion, $param, 'schaubild'));
    $t = array('GERAET_UNBEKANNT' => 'BILD.UNGEPRUEFT', 'SCHREIBEN' => 'BILD.G_AUFTRAG', 'BREMSE_MERKER' => 'BILD.G_AUFTRAG');
    return array($ok, isset($t[$grund]) ? fw_t($t[$grund]) : $grund);
}

function fw_schaubild_linie()
{
    static $L = null;
    if ($L !== null) { return $L; }
    $L = array(
        't' => 'fw_t',
        'titel' => 'Funkwacht',
        'bild' => 'fw_schaubild',
        'cfg' => function () { return fw_config(false); },
        'speichern' => 'fw_schaubild_speichern',
        'befehle' => function () {
            $f = '';
            foreach (array(fw_paths()['bindir'], dirname(__DIR__, 2) . '/bin') as $o) { if ($f === '' && $o !== '' && is_file($o . '/befehle_zuordnung.php')) { $f = $o . '/befehle_zuordnung.php'; } }
            if ($f === '') { return array(); }
            $z = require $f;
            $z['befehle']['quittieren']['tun'] = function ($w, $t) { return fw_schaubild_tun('quittieren', array('nr' => '0')); };
            $z['befehle']['{nr}/quittieren']['tun'] = function ($w, $t) { return fw_schaubild_tun('quittieren', array('nr' => isset($t['nr']) ? (string) (int) $t['nr'] : '')); };
            $z['befehle']['wartung']['tun'] = function ($w, $t) { return fw_schaubild_tun('wartung', array('dauer' => (string) $w)); };
            return $z;
        },
        'sperre' => function ($befehl, $wert) { return fw_upgrade_laeuft() ? fw_t('BILD.G_UPDATE') : ''; },
    );
    return $L;
}

}
return fw_schaubild_linie();
