#!/bin/bash
# Funkwacht - postupgrade
# command <ZUFALLSKENNUNG> <NAME> <FOLDER> <VERSION> <BASEFOLDER> <TEMPFOLDER>
#
# postinstall.sh laeuft beim Upgrade ohnehin - der Installer ruft es immer
# auf, und dort wird auch der Dienst wieder gestartet. Wuerde dieses Skript
# es zusaetzlich aufrufen, liefe es ZWEIMAL, mit allem, was darin nicht
# idempotent ist.
#
# Was hier bleibt: das zwischengespeicherte Abbild verwerfen. Aendert sich
# der Aufbau von stand.json zwischen zwei Fassungen, zeigte die Oberflaeche
# sonst bis zum naechsten Durchlauf alte Felder - oder rechnete damit.
#
# WAS HIER AUSDRUECKLICH NICHT GELOESCHT WIRD: historie.json. Dort stehen seit
# 0.9.4 die Zaehler und der Verlauf der Heilversuche - also die Zahl, die die
# Hilfe als die nuetzlichste bewirbt ("steigt sie ueber Wochen an, ist ein
# Stick am Ende seiner Kraefte"), und die Grundlage der Bremse.
#
# BERICHTIGUNG zur Fassung 0.9.4: Dass es genuegt, hier nichts zu loeschen,
# war falsch. Der Installer selbst raeumt data/plugins/<x>/ bei JEDER
# Aktualisierung ab - gemessen an sbin/plugininstall.pl (Zweig master,
# 23.08.2026): &purge_installation steht im Upgrade-Zweig (:886), und deren
# Rumpf loescht ohne Bedingung (:1631). Zu diesem Zeitpunkt hier ist die
# Datei also laengst weg. Sie ueberlebt nur, weil preupgrade.sh sie vorher
# NEBEN den Ordner legt und postinstall.sh sie zurueckholt.
# [upgrade_daten] Argumente des Installers festhalten und den Baustein laden; am Ende raeumt er den Stand
# [upgrade_daten] fuer den Abbruchfall ab.
UPGD_ORDNER="$3"; UPGD_WURZEL="$5"
[ -f "$(dirname "$0")/upgrade_daten.sh" ] && . "$(dirname "$0")/upgrade_daten.sh"

ARGV3=$3
ARGV5=$5
PFOLDER="${ARGV3:-${LBPPLUGINDIR:-funkwacht}}"
BASE="${ARGV5:-${LBHOMEDIR:-}}"
# Die Wurzel wird GELESEN: $5 vom Installer, sonst $LBHOMEDIR - und dann
# nur diese; traegt sie kein config/plugins und data/plugins, geschieht
# nichts. Sind beide leer, wird vom eigenen Ablageort aufwaerts gesucht, bis
# ein Verzeichnis config/plugins, data/plugins UND config/system/general.json
# traegt (Regeln/06, Raumklima-Vorfall). Danach KEIN Rueckfall auf feste
# Ebenen. Bis 1.0.6 stand hier ein Rueckfall ueber dem eigenen Ablageort,
# ohne general.json und ohne Abbruch; in einem fremden Baum wurde dort
# angelegt bzw. geloescht (Pruefung-Funkwacht-1.0.6/messe_haken.sh, Faelle
# K1, K4, K6, K8).
fw_wurzel_suchen() {
    fw_v=$(cd "$1" 2>/dev/null && pwd -P) || return 1
    fw_i=0
    while [ -n "$fw_v" ] && [ "$fw_v" != "/" ] && [ "$fw_i" -lt 8 ]; do
        if [ -d "$fw_v/config/plugins" ] && [ -d "$fw_v/data/plugins" ] \
           && [ -f "$fw_v/config/system/general.json" ]; then
            echo "$fw_v"
            return 0
        fi
        fw_v=$(dirname "$fw_v")
        fw_i=$((fw_i + 1))
    done
    return 1
}
if [ -z "$BASE" ]; then
    BASE=$(fw_wurzel_suchen "$(dirname "$(readlink -f "$0")")") || BASE=""
elif [ ! -d "$BASE/config/plugins" ] || [ ! -d "$BASE/data/plugins" ]; then
    echo "<FAIL> $BASE (fuenftes Argument bzw. \$LBHOMEDIR) traegt kein config/plugins und data/plugins."
    BASE=""
fi
if [ -z "$BASE" ]; then
    echo "<FAIL> Es wurde keine LoxBerry-Wurzel gelesen oder gefunden: weder als fuenftes"
    echo "<FAIL> Argument noch in \$LBHOMEDIR, und oberhalb von $(dirname "$0") traegt kein"
    echo "<FAIL> Verzeichnis config/plugins, data/plugins und config/system/general.json."
    echo "<FAIL> Es wurde nichts angelegt, nichts geloescht und kein Dienst angefasst."
    exit 1
fi
case "$PFOLDER" in
    ''|.|..|*/*)
        echo "<FAIL> Ungueltiger Ordnername '$PFOLDER' - es wurde nichts angefasst."
        exit 1 ;;
esac
rm -f "$BASE/data/plugins/$PFOLDER/stand.json"

# ---------- Die Marke aus preupgrade.sh wegraeumen ----------
# Dies ist das LETZTE Hakenskript dieser Linie - ein postroot.sh gibt es
# nicht. Die Marke faellt hier und nicht frueher: postinstall.sh hat den
# Waechter mit FW_START_TROTZ_MARKE=1 schon gestartet, und faellt die Marke
# vor diesem Start, kann der Minutentakt genau dazwischen einen ZWEITEN
# Dienst starten. Gemessen am 18.09.2026 in WSL (200 Takte waehrend des
# Hakenlaufs): mit dieser Reihenfolge ein Dienst.
#
# Bleibt sie liegen - abgebrochene Installation -, gilt sie nach 3600 s
# ohnehin nicht mehr; dienst.sh rechnet das nach.
MARKE="$BASE/data/plugins/$PFOLDER.upgrade_laeuft"
if [ -f "$MARKE" ]; then
    rm -f "$MARKE"
    # Die Wirkung pruefen, nicht den Rueckgabewert.
    if [ -f "$MARKE" ]; then
        echo "<WARNING> Die Marke $MARKE liess sich nicht entfernen; der Waechter"
        echo "<WARNING> startet erst wieder, wenn sie aelter als eine Stunde ist."
    else
        echo "<OK> Aktualisierung abgemeldet."
    fi
fi

# ---------- Konfiguration vervollstaendigen (1.0.25, Regeln/05) ----------
# Fehlende Vorgaben werden einmal in funkwacht.json eingetragen - ueber
# fw_lib.php, den einzigen Schreiber der Datei (bin/fw_vervollstaendigen.php).
# HIER, nach dem Wegraeumen der Marke: mit Marke ruht das Vervollstaendigen,
# und der Waechter, den postinstall.sh gestartet hat, hat es deshalb
# ausgelassen; er liest die Datei in jedem Durchlauf neu. Geschrieben wird
# nur in eine Datei mit Aktionstoken, nur wenn etwas fehlt; dieses Skript
# laeuft als loxberry (Regeln/06), Eigentuemer und Rechte 0600 bleiben.
# "cd /": der Handstart aus einem fremden Heimverzeichnis (Regeln/06).
FW_VV="$BASE/bin/plugins/$PFOLDER/fw_vervollstaendigen.php"
if [ -f "$BASE/config/plugins/$PFOLDER/funkwacht.json" ] && [ -f "$FW_VV" ]; then
    if command -v php >/dev/null 2>&1; then
        FW_VV_ZEILE=$(cd / && LBHOMEDIR="$BASE" LBPPLUGINDIR="$PFOLDER" php "$FW_VV" "$PFOLDER" 2>&1 | tail -1)
        case "$FW_VV_ZEILE" in
            *";STAND=ergaenzt;"*)      echo "<OK> Konfiguration vervollstaendigt: ${FW_VV_ZEILE#*SCHLUESSEL=}" ;;
            *";STAND=vollstaendig;"*)  echo "<OK> Konfiguration vollstaendig, nichts ergaenzt." ;;
            *";STAND=ohne_merkwort;"*|*";STAND=ohne_datei;"*)
                echo "<INFO> Konfiguration nicht vervollstaendigt (noch nie gespeichert oder ohne Aktionstoken) -"
                echo "<INFO> das Speichern im Formular schreibt sie vollstaendig." ;;
            *";STAND=ruht;"*)          echo "<INFO> Konfiguration nicht vervollstaendigt: die Marke der Aktualisierung liegt noch. Der Waechter holt es beim naechsten Start nach." ;;
            *) echo "<WARNING> Konfiguration nicht vervollstaendigt: ${FW_VV_ZEILE:-keine Ausgabe}. Der Waechter versucht es beim naechsten Start erneut." ;;
        esac
        # 1.0.27: der Uebergang des Broker-Kennworts nach zugang.json (fw_zugang_uebergang(), dieselbe Zeile).
        case "$FW_VV_ZEILE" in
            *";KENNWORT=uebernommen;"*) echo "<OK> Broker-Kennwort aus funkwacht.json nach zugang.json (0600) uebernommen." ;;
            *";KENNWORT=fehler;"*)
                echo "<WARNING> Broker-Kennwort nicht nach zugang.json uebernommen - es bleibt in funkwacht.json und gilt"
                echo "<WARNING> weiter; Grund im Protokoll der Funkwacht. Der Waechter versucht es beim naechsten Start erneut." ;;
        esac
    else
        echo "<WARNING> Konfiguration nicht vervollstaendigt: php wurde nicht gefunden."
    fi
fi

# 1.0.27: findet sich das Broker-Kennwort wieder? Liegt seine Zweitschrift neben dem Konfigordner, muss zugang.json
# jetzt da und inhaltsgleich sein (postinstall.sh holt sie zurueck, der Uebergang oben schreibt beide gleich).
ZG="$BASE/config/plugins/$PFOLDER/zugang.json"
ZGB="$BASE/config/plugins/$PFOLDER.backup.zugang.json"
if [ -f "$ZGB" ]; then
    if [ -f "$ZG" ] && cmp -s "$ZG" "$ZGB"; then
        echo "<OK> Broker-Kennwort (zugang.json) ist nach der Aktualisierung da."
    elif [ -f "$ZG" ]; then
        echo "<WARNING> zugang.json weicht von ihrer Zweitschrift ab; es gilt zugang.json."
    else
        echo "<WARNING> zugang.json fehlt nach der Aktualisierung; der Mithoerer liest die Zweitschrift, die"
        echo "<WARNING> Oberflaeche stellt die Datei beim naechsten Aufruf daraus her."
    fi
fi

echo "<OK> postupgrade abgeschlossen - beim naechsten Durchlauf wird frisch gemessen."
# I4 (Pruefung 29.09.2026): die Schlusszeile nur nach NACHGESEHENEM
# Zurueckholen - postinstall.sh legt den Merker erst an, wenn jede Datei
# verglichen angekommen ist. Bis 1.0.8 stand sie immer da, auch direkt unter
# "Der Bestand konnte nicht gesichert werden" (Befund Installer 4).
# I3: danach wird die Sicherung weggeraeumt.
MERK="$BASE/data/plugins/$PFOLDER/bestand_zurueckgeholt"
BEST="$BASE/data/plugins/$PFOLDER.bestand"
if [ -f "$MERK" ]; then
    WAS=$(cat "$MERK" 2>/dev/null)
    rm -f "$MERK"
    echo "<INFO> Zaehler und Verlauf wurden ueber die Aktualisierung gerettet:$WAS"
    rm -rf "$BEST" 2>/dev/null
    if [ -d "$BEST" ]; then
        echo "<WARNING> Die Sicherung $BEST liess sich nicht wegraeumen."
    fi
fi
# [upgrade_daten] Alles ist zurueckgespielt: den Stand fuer den Abbruchfall abraeumen.
if command -v upgrade_daten_fertig >/dev/null 2>&1; then upgrade_daten_fertig "$UPGD_ORDNER" "$UPGD_WURZEL"; fi
exit 0
