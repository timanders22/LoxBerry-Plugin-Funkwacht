# Funkwacht

**Wächter für Funksticks am LoxBerry — Zigbee, Z-Wave, Bluetooth.**
Merkt, wenn ein Stick verstummt, weckt ihn in Stufen wieder auf — und misst
nach, ob es geholfen hat.

Version 1.0.37 · LoxBerry ab 3.0 · PHP 7.4 und 8.x · Python 3 mit paho-mqtt
(Debian-Paket, über `dpkg/apt`)

---

## Neu in 1.0.37

- **Berichtigt – Fehlmeldungen nach einem Neustart:** Kurz nach einem Neustart des LoxBerry ist jede Protokolldatei alt und jedes MQTT-Thema leer; das Plugin meldete deshalb gesunde Sticks als gestört und kurz darauf als wieder in Ordnung. Jetzt meldet es eine Störung frühestens fünf Minuten nach dem Start und erst, wenn der Stick seitdem länger als „Stumm bis“ schweigt.
- **Berichtigt – Fehlmeldung und Heilversuch nach einer Aktualisierung:** Während einer Aktualisierung hört niemand zu, und ein Stick der Art MQTT galt danach zu Unrecht als verstummt. Er wird jetzt erst beurteilt, wenn der Mithörer so lange zugehört hat, wie „Stumm bis“ angibt. Das gilt auch, wenn der Broker ausfällt, wenn er die Anmeldung abweist und wenn sich die Uhr des LoxBerry nach dem Hochfahren um Stunden vorstellt.
- Hat der Mithörer länger als zehn Minuten keine Verbindung zum Broker, nennen es der Healthcheck und der Reiter *Test*. So lange bleibt das Plugin zu den Sticks der Art MQTT still.
- **Berichtigt – falsche Entwarnung nach einem Heilversuch:** Die Erholungszeit nach einem Heilversuch zählte als Genesung, und auf „Gestört“ folgte „Wieder in Ordnung“ und erneut „Gestört“. Jetzt kommt eine Störung einmal und die Entwarnung erst, wenn der Stick sich wirklich meldet.
- **Berichtigt – abgeschaltete Sticks:** Wer einen gestörten Stick abschaltet oder seine Zeile leert, bekommt keine Meldung „Wieder in Ordnung“ mehr. Dasselbe gilt, wenn in der Zeile eines gestörten Sticks ein anderer eingetragen wird. Wer einen gestörten Stick nur umbenennt, bekommt die Störung noch einmal unter dem neuen Namen. Rückt ein gestörter Stick in eine andere Zeile, bleibt er gemeldet: Es kommt keine zweite Meldung, und die Entwarnung kommt einmal. Während der Wartung wird weder eine Störung noch eine Entwarnung gemeldet; was danach noch gilt, kommt nach ihrem Ende.
- Antwortet eine Adresse, ein Dienst oder ein Container bei einer einzelnen Messung nicht, ist das noch keine Meldung; erst die zweite Messung in Folge zählt. Ein neu eingetragener Stick der Art MQTT hat dafür so lange Zeit, wie „Stumm bis“ angibt.
- Kommt eine zweite Meldung hinzu, während die erste noch gesprochen wird, geht sie jetzt gleich danach hinaus. Bisher blieb sie bis zum nächsten Anlass liegen; war die Störung dann schon vorbei, ging sie trotzdem noch hinaus und die Entwarnung fehlte. Eine erledigte Störung wird nicht mehr nachgereicht.
- Der Healthcheck des LoxBerry nennt dieselben Störungen, die auch gemeldet sind.
- **Speicherkarte voll oder schreibgeschützt:** Ein verstummter Stick wird auch dann nur einmal gemeldet, die Entwarnung kommt einmal, und es bleibt bei den eingestellten Heilversuchen. Bisher meldete und heilte der Wächter in jedem Durchlauf von neuem oder schwieg beim nächsten Ausfall.
- **Ansagen und SignalBot:** Tritt dieselbe Störung nach einer Entwarnung bald wieder ein und hält an, kommt die zweite Meldung, sobald die Sperre vorbei ist (SignalBot 60 Minuten, Ansage nach „Dieselbe Ansage höchstens einmal in“); bisher blieb sie aus. Ist der MQTT-Broker gerade nicht erreichbar, wird die Entwarnung über SignalBot nachgereicht, sobald er wieder da ist; bisher ging sie verloren. Wird eine Meldung eingeschaltet, während die Störung schon besteht, kommt sie nach der üblichen Wartezeit einmal; bisher blieb sie aus. Wer die Ansage ausschaltet, während eine Meldung noch auf das Ende der Sperre wartet, bekommt sie über SignalBot, sofern das eingeschaltet ist.
- **Healthcheck bei voller oder gesperrter Speicherkarte:** Lassen sich Daten- oder Konfigurationsordner des Plugins nicht beschreiben, nennt der Healthcheck das jetzt als Warnung.
- **LoxBerry-Benachrichtigung geht nicht mehr verloren:** Nimmt der Webserver des LoxBerry sie gerade nicht an, etwa kurz nach einem Stromausfall, versucht es das Plugin später erneut.

## Neu in 1.0.36

- **Healthcheck in allen Plugins gleich:** Der Healthcheck läuft jetzt über ein gemeinsames Modul. Die Meldungen gibt es in Deutsch und Englisch, ein Fehler nennt den Namen des Plugins, und bricht die Selbstprüfung ab, steht das da statt eines Fragezeichens. Fehlende Haken im MQTT-Gateway V2 sind nur noch ein Hinweis, keine Warnung mehr.
- Fehlt in der `general.json` die Angabe, ob das MQTT-Gateway von selbst startet (LoxBerry 3.0), gilt es jetzt wie bei LoxBerry selbst als eingeschaltet. Bisher meldete das Plugin dort zu Unrecht, das Gateway sei aus.
- **Einstellungen gehen nicht mehr verloren:** Ist die Einstellungsdatei leer (`{}`), holt das Plugin sie jetzt aus seiner Zweitschrift zurück, wie schon bei einer fehlenden oder beschädigten Datei. Bisher legte es neue Vorgaben mit einem neuen Aktionstoken an und überschrieb damit auch die Zweitschrift. Auch das Kennwort eines eigenen MQTT-Brokers kommt jetzt zurück, wenn seine Datei leer oder beschädigt ist; bis dahin nimmt der Mithörer es aus der Zweitschrift.
- Während einer Aktualisierung fassen „Starten“ und „Neu starten“ den Dienst nicht an und sagen es. Die Installation startet ihn am Ende selbst, wenn er vorher lief; „Anhalten“ wirkt weiterhin und gilt auch danach.
- Wird eine abgebrochene Aktualisierung wiederholt, etwa nach einem Stromausfall, kommen Einstellungen und Daten auf den Stand davor zurück.
- Springt die Uhr des LoxBerry während einer Aktualisierung zurück, ruht der Hintergrundlauf trotzdem bis zu ihrem Ende. Bisher konnte er mitten in der Aktualisierung anlaufen.

## Neu in 1.0.35

- **Neuer Reiter „Schaubild“:** Er zeigt die letzten sieben Tage aller Sticks untereinander, dazu je Stick den Zustand, die Stille und die Heilversuche. Quittieren und Wartung lassen sich dort bedienen; das ist ab Werk gesperrt. Der Probelauf zeigt, was gesendet würde, und darunter stehen die letzten 20 Befehle.
- **Berichtigt – ungültige Angaben zur Sprachausgabe:** Steht in der Konfigurationsdatei ein ungültiger Wert (etwa der Port 0 nach einer Bearbeitung von Hand), gilt die Ansage als ausgeschaltet. Bisher arbeitete das Plugin mit dem ungültigen Wert weiter. Der gelbe Kasten über den Reitern nennt das Feld und den Stand, der wirklich gilt.
- **Berichtigt – Entfernen eines anderen Plugins:** LoxBerry ruft beim Entfernen eines Plugins auch die Entfernungsskripte der Plugins auf, deren Name gleich beginnt. Dieses Plugin prüft jetzt, ob es selbst gemeint ist, und tut sonst nichts.
- Das Entfernungsskript und das Dienstskript erkennen das LoxBerry-Verzeichnis nur noch an, wenn darin `config/system/general.json` liegt.
- Beschriftungen sind mit ihrem Eingabefeld verbunden: Ein Klick auf den Text setzt den Cursor in das Feld, und ein Vorleseprogramm nennt es.
- Kommt ein Eingabewert als Liste statt als Text, antwortet das Plugin mit „400“ und einer Erklärung statt mit einer PHP-Meldung.
- Reiter *Test*: Ist ein Eintrag der Sprachausgabe ungültig, nennt die Prüfzeile ihn samt Grund. Bisher stand dort nur, dass die Ansage aus ist.

## Neu in 1.0.34

- Gemeinsames Sprachmodul 1.5.1 (Beitrag von Liver64, AWM-Abfuhr PR #4): Ist das Plugin Sonos4Lox auf demselben LoxBerry installiert und sind dort Zonen eingerichtet, wird die Sonos-Zone (Sprachausgabe und weitere Ausgabeziele) aus einer Liste gewählt statt von Hand eingetippt. Ohne Sonos4Lox bleibt das Eingabefeld. Ein gespeicherter Zonenname, den Sonos4Lox nicht mehr kennt, bleibt erhalten und wählbar.
- In der Oberfläche fehlte an einzelnen Stellen das Leerzeichen zwischen zwei Angaben, weil PHP den Zeilenumbruch hinter `?>` verschluckt (etwa „Zustandaus“ statt „Zustand aus“); berichtigt.

## Neu in 1.0.32

- **Themen-Präfix auf einem gemeinsamen Bereich (Entscheidung des Hausherrn 23.11.2026 „Nur gemeinsame Bereiche“):** Ein MQTT-Präfix, das einer der gemeinsamen Bereiche unter `haus/` ist oder darin beginnt (`haus/<bereich>` bzw. `haus/<bereich>/…` für abfahrt, abfuhr, alarm, ansage, anwesenheit, energie, fahrzeug, kalender, klima, pv, raumklima, sonne, speicher, strompreis, szene, tag, tuer, usv, wetter), weisen Speichern im Reiter *MQTT* und das Zurückspielen einer Sicherung jetzt mit Namen ab: Dort liefern die Plugins einander Zustände ohne eigenes Präfix. `haus` allein und andere Präfixe unter `haus/` (etwa `haus/fenster`) bleiben erlaubt; Groß und Klein zählen wie bei MQTT. Ist ein solches Präfix schon gespeichert, ändert sich am Betrieb nichts – das Plugin sendet weiter darunter, nennt es einmal im Protokoll, und der Reiter *Test* zeigt die Zeile „Liegt das Themen-Präfix außerhalb der gemeinsamen Bereiche unter haus/?“ rot. Liste und Texte kommen aus dem gemeinsamen Modul `haus_bereiche.php` bzw. `haus_bereiche.py` im Dienst.
- **Gespeicherte Einstellungen, die beim Laden nicht gelten (Entscheidung des Hausherrn 23./24.11.2026, Regeln/05 „Lade-Beanstandungen“):** Trägt die Konfigurationsdatei einen ungültigen Wert, arbeitet das Plugin weiter mit einem gültigen, sagt es aber jetzt. Ein gelber Kasten über den Reitern nennt jetzt jedes Feld mit gespeichertem und verwendetem Wert, die Selbstprüfung im Reiter *Test* zeigt die Zeile „Gelten die gespeicherten Einstellungen beim Laden so, wie sie gespeichert sind?“ rot, und das Protokoll nennt die Namen einmal je Änderung. Bis 1.0.31 geschah das still – Grenzen je Gerät und global wurden geklemmt, ungültige Arten und Ruhezeiten ersetzt –, und das Anlegen eines Tokens schrieb die bereinigte Konfiguration in die Datei. Das Vervollständigen ruhte bisher, solange das Aktionstoken eine falsche Form hatte; jetzt genügt ein vorhandenes. Das Vervollständigen trägt nur noch fehlende Einstellungen nach und lässt die gespeicherten Werte stehen. Speichern behält bei einem genannten Feld, das Sie nicht ändern, den gespeicherten Wert, und die angezeigten Werte übernimmt nur der Knopf „Angezeigte Werte übernehmen“ mit gesetztem Haken. Token und Zugangsdaten erscheinen in keiner Meldung mit ihrem Wert, das Protokoll nennt keinen Wert. Gemeinsames Sicherungsmodul 1.3.0.
- **Wortzeichen in falscher Form, MQTT-Thema mit Großbuchstaben (Entscheidung des Hausherrn 24.11.2026):** Ein gespeichertes Wortzeichen, das nicht die übliche Form hat, gilt jetzt auch am unangemeldeten Endpunkt weiter und wird im gelben Kasten, im Reiter *Test* und im Protokoll genannt, ohne seinen Wert zu zeigen. Bis 1.0.31 antwortete der Endpunkt darauf mit „kein Wortzeichen gesetzt“. Ein MQTT-Thema mit Großbuchstaben in der Konfigurationsdatei gilt nicht mehr als ungültig – gesendet wurde schon immer unter genau diesem Thema; das Formular speichert weiterhin in Kleinbuchstaben.
- **Dienst und Oberfläche lesen die Einstellungen gleich (Entscheidung des Hausherrn 24.11.2026):** Der Wächterdienst bereinigt MQTT-Thema, Ruhezeiten und Haken jetzt genau wie die Oberfläche. Steht in der Konfigurationsdatei ein ungültiges Thema, sendet er unter dem Thema, das der gelbe Kasten als verwendet nennt – bis 1.0.31 sendete er unter dem rohen Wert. Ein Haken mit dem Wert „0“ gilt jetzt auch im Dienst als aus. Wer seine Einstellungen über das Formular gespeichert hat, merkt keine Änderung.
- **Meldungen an SignalBot über das gemeinsame Modul (Entscheidung des Hausherrn 24.11.2026):** Der Schalter *Zusätzlich an SignalBot schicken* bleibt, wie er gespeichert ist. Die Meldung geht jetzt je Stick unter `haus/meldung/funkwacht` an SignalBot (ab 0.9.44, dort „Meldungen unter haus/meldung annehmen“) und nicht mehr an eine Adresse; das Feld *Adresse des SignalBot-Endpunkts* entfällt. Sie trägt den Satz der Ansage und bei einer Störung den Grund; die Ansage selbst bleibt, wie sie war. „Wieder in Ordnung“ kommt nur nach einer gemeldeten Störung. Dieselbe Meldung höchstens einmal in 60 Minuten, insgesamt höchstens 10 je Stunde. Der Knopf *Testmeldung senden* steht unter dem Schalter.

## Neu in 1.0.31

- Gemeinsames Sprachmodul 1.5.0 (Entscheidung des Hausherrn 22.11.2026): Die Nachtruhe der Ansagen kann an Nicht-Schultagen (Samstag, Sonntag, Feiertage, Ferien) später enden. Neues Feld „Nachtruhe an Nicht-Schultagen bis“ bei „Wann gesprochen wird“, ab Werk leer: Dann gilt die Zeit, die im Plugin Ferien und Feiertage eingestellt ist (MQTT-Thema `haus/ansage/nachtruhe_frei_bis`); ohne sie endet die Nachtruhe wie an Schultagen. Ob heute ein Schultag ist, sagt `haus/kalender/heute/frei` (nur bei `haus/kalender/datum` = heute); ohne diese Aussage zählen nur Samstag und Sonntag. Dringende Ansagen übergehen die Nachtruhe wie bisher. Ohne Vorgabe und ohne eigene Zeit ändert sich nichts.
- Reiter Test: neue Zeile zum Ende der Nachtruhe an Nicht-Schultagen (Quelle der Zeit, Art des heutigen Tages).

## Neu in 1.0.30

- **Geändert – keine eigene Nummer des Rechenkerns mehr (Entscheidung des Hausherrn 22.11.2026):** Die Schlusszeile des Selbsttests („Funkwacht-Kern … und Dienst: … Fälle geprüft“) und das Feld `kern` der Fähigkeitsdatei nennen jetzt die installierte Fassung des Plugins aus `bin/fw_fassung.py`, wie Mithörer und Suchhilfe. Bis 1.0.29 stand dort fest „1.2.0“, eine eigene Zählung des Kerns, die seit 1.0.0 nie nachgezogen wurde. Ist keine Fassung feststellbar, steht in der Schlusszeile „ohne Fassungsangabe“ und im Feld `kern` nichts. Gemessen auf dem Arbeitsrechner (Python, nachgebildete Installation); am Gerät nicht gemessen.

## Neu in 1.0.29

- Die Kopfzeile zeigt jetzt die installierte Fassung, einheitlich in allen Plugins.

## Neu in 1.0.28

- **Behoben – Takt lief während des Updates:** Während einer Aktualisierung ruht jetzt der Minutentakt, bevor irgendetwas angelegt wird. Bis 1.0.27 lief er in der Lücke zwischen dem Löschen der alten Fassung und `postinstall.sh` und legte im Datenordner `befehle/` neu an. Ist die Marke eine Stunde oder älter, liegt sie in der Zukunft oder enthält sie keine Unixzeit, gilt sie nicht, damit eine abgebrochene Aktualisierung den Takt nicht dauerhaft stilllegt. Alle Plugins dieser Reihe fragen die Marke mit demselben Block ab. Es wirkt schon beim Update auf diese Fassung, denn der Installer legt die Takte der neuen Fassung vor der Lücke an, und das `preupgrade.sh` der neuen Fassung legt die Marke an. Gemessen in einer Nachstellung des Update-Ablaufs auf dem Arbeitsrechner (WSL); am Gerät nicht gemessen.
- **Geändert – Befehlsbrücke 1.0.3:** Während einer Aktualisierung legen Wächter und Start der Befehlsbrücke nichts mehr an. Bis 1.0.2 entstanden in der Lücke `befehle/`, die Optionsdateien und die Sperrdatei, bevor die Marke den Start abwies. Gemessen in einer Nachstellung auf dem Arbeitsrechner (WSL); am Gerät nicht gemessen.
- **Gemeinsames Sprachmodul 1.4.4:** Das Modul bringt einen gemeinsamen Weg mit, die Einstellungen der Sprachausgabe in der Konfiguration zu prüfen: unbekannte Einträge verwerfen, jeden ungültigen Eintrag einzeln nennen und alles mit denselben Sätzen melden. Dieses Plugin ruft diesen Weg nicht auf; an seinem Verhalten ändert sich dadurch nichts. Gemessen auf dem Arbeitsrechner: Abschrift byte-gleich mit der Stammfassung 1.4.4, Abschnitt [ANSAGE] der Sprachdateien um die drei Sätze dieses Wegs ergänzt und gleich der Textdatei 1.4.4 (317 Schlüssel), Syntax unter PHP 7.4 und 8.4; am Gerät nicht gemessen.

## Neu in 1.0.27

- **Verhalten geändert – Einstellungen sichern und zurückspielen mit dem gemeinsamen Sicherungsmodul 1.2.11,** wie in den übrigen Plugins dieses Hauses:
  - Die Sicherungsdatei trägt jetzt einen Kopf mit dem Kennzeichen des Plugins (`_plugin`) und seiner Fassung. Die Datei eines anderen Plugins wird als Ganzes abgewiesen. Sicherungen der Fassungen 1.0.0 bis 1.0.26 werden weiter angenommen; die Meldung sagt dann „ältere Sicherung erkannt“.
  - Ein Eintrag, den diese Fassung nicht kennt, weist die Datei nicht mehr ab: Er wird verworfen und mit seinem Namen genannt, der Rest wird zurückgespielt. Bis 1.0.26 wurde die ganze Datei abgewiesen.
  - Ein leerer Wert in der Datei überschreibt keinen gesetzten Wert mehr; der bisherige bleibt und wird genannt.
  - Was eine ältere Sicherung noch nicht kannte (Sprachansage, weitere Ausgabeziele, Befehle über MQTT, HTTP-Endpunkt, Regeln der Ansage), behält den geltenden Wert, und die Meldung nennt es jetzt. Bis 1.0.26 geschah das bei den Feldern der Sprachausgabe still.
  - Einträge der geltenden Einstellungen, die diese Fassung nicht kennt (etwa aus einer Bearbeitung von Hand), fallen beim Zurückspielen weg und werden mit ihrem Namen genannt, nie mit ihrem Wert. Im Block der Sprachausgabe blieben sie bis 1.0.26 still stehen.
  - Der Haken „Ja, die geltenden Einstellungen durch die Sicherung ersetzen“ und die Prüfung der hochgeladenen Datei kommen aus dem Modul und lauten wie in den übrigen Plugins. Eine Datei darf höchstens 256 KB groß sein; bis 1.0.26 lag die Grenze bei 1 MB.
  - Wie bisher wird eine Datei als Ganzes abgewiesen, wenn ein Wert nicht passt, wenn sie ein Sprechtoken trägt oder wenn einer Stick-Zeile ein Feld fehlt; dann ändert sich nichts.
- **Verhalten geändert – das Broker-Kennwort steht in einer eigenen Datei.** Das Kennwort für einen eigenen MQTT-Broker (Reiter *MQTT*) liegt jetzt in `zugang.json` im Konfigurationsordner, nur für das Plugin lesbar (Rechte 0600), mit einer Zweitschrift neben dem Ordner wie die übrigen Einstellungen. Bis 1.0.26 stand es in `funkwacht.json`. Eine bestehende Anlage wird am Ende der Aktualisierung bzw. beim ersten Aufruf der Oberfläche umgestellt: Das Kennwort wird übernommen und aus `funkwacht.json` entfernt; das Protokoll sagt es in einer Zeile, ohne das Kennwort. Gelingt das nicht, bleibt es in `funkwacht.json` und gilt dort weiter. Der Reiter *Test* zeigt in einer neuen Zeile, ob das Kennwort in seiner eigenen Datei liegt. Die Sicherung trägt das Kennwort weiter, jetzt im Abschnitt `zugang`. Der Wächter führt das Kennwort nicht mehr unter seinen eigenen Vorgaben, wo es ohne Wirkung stand; er liest es wie oben beschrieben aus `zugang.json`, solange die Umstellung aussteht aus `funkwacht.json`.
- **Einstellungen vervollständigt:** Die Regeln der Sprachansage und der Vermerk, woher die Sprechtoken stammen, gehören jetzt zu den Vorgaben. Beim Start des Wächters werden sie einmal in `funkwacht.json` eingetragen, mit dem Wert, der schon bisher galt.
- **Knopf „Dokumentation“:** `plugin.cfg` nennt jetzt `WEBSITE=` mit diesem Repository; LoxBerry übernimmt die Adresse bei der Installation und zeigt sie in der Plugin-Verwaltung als Knopf.
- Gemessen auf dem Arbeitsrechner unter PHP 7.4 und 8.4 mit dem Prüfstand, der über einen Webserver die echten Knöpfe drückt und die Sicherungen aller 27 Vorfassungen zurückspielt, und mit Proben für den Übergang des Kennworts. Am Gerät nicht gemessen.
- **Sicherungsmodul 1.2.11:** Wandelt ein Plugin beim Zurückspielen eine Sicherung aus einer Textdatei um, sagt die Meldung das jetzt mit einem gemeinsamen Satz, und Mängel darin werden in allen Plugins mit denselben Bezeichnungen genannt. Dieses Plugin wandelt keine Textdateien um; an seinem Verhalten ändert sich dadurch nichts. Gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4. Am Gerät nicht gemessen.

## Neu in 1.0.26

- **Broker-Anschluss im Reiter MQTT:** Das Formular prüft den Anschluss jetzt mit derselben Regel wie das Zurückspielen einer Sicherung: ein bis fünf Ziffern, 1 bis 65535, oder leer. Bis 1.0.25 nahm es auch Werte mit führenden Nullen über fünf Ziffern an (etwa `000080`); die eigene Sicherung ließ sich danach nicht mehr zurückspielen. Ein so gespeicherter Wert bleibt stehen, bis der Reiter *MQTT* das nächste Mal gespeichert wird; dann meldet das Formular ihn und verlangt eine Berichtigung. Die Prüfung braucht die PHP-Erweiterung ctype nicht mehr; sie steht nicht in `dpkg/apt`, und ohne sie brach das Speichern ab.
- **Sicherung zurückspielen:** Ein MQTT-Thema, eine Uhrzeit der Ruhezeit, die SignalBot-Adresse oder ein Broker-Anschluss mit einem Zeilenumbruch am Ende wird jetzt abgewiesen. Bis 1.0.25 nahm das Zurückspielen einen solchen Wert an und speicherte ihn samt Umbruch; der Wächter hätte das Thema mit dem Umbruch benutzt. Eine Sicherung, die das Plugin selbst geschrieben hat, trägt keinen solchen Wert.
- **Reiter Test ohne SimpleXML:** Fehlt die PHP-Erweiterung SimpleXML, sagt die Prüfzeile „Vorlage wohlgeformt“ jetzt „nicht feststellbar“, statt den Reiter abzubrechen.
- Am gemessenen LoxBerry sind ctype und SimpleXML geladen; dort ändert sich nur die Prüfung des Broker-Anschlusses. Gemessen auf dem Arbeitsrechner unter PHP 7.4 und 8.4, nicht am Gerät.

## Neu in 1.0.25

- **Konfiguration wird vervollständigt.** Fehlen in `funkwacht.json` Einstellungen, die eine spätere Fassung eingeführt hat, trägt das Plugin sie jetzt einmal mit ihrer Vorgabe in die Datei ein – beim Start des Wächters und am Ende einer Aktualisierung (`postupgrade.sh`). Bis 1.0.24 ergänzte es sie nur beim Lesen im Speicher; in der Datei standen sie erst nach dem nächsten Speichern im Formular. Die Einstellungen, mit denen das Plugin arbeitet, ändern sich dadurch nicht: eingetragen wird genau der Wert, der schon bisher galt.
- Geschrieben wird nur in eine Datei mit gültigem Aktionstoken, nur wenn wirklich etwas fehlt, nicht während einer Aktualisierung und mit denselben Rechten (0600) und derselben Zweitschrift wie beim Speichern. Vorhandene Werte bleiben wörtlich stehen, auch unbekannte Schlüssel. Das Protokoll nennt die Namen der eingetragenen Einstellungen, nie ihre Werte.
- Geprüft auf dem Arbeitsplatz unter PHP 7.4 und 8.4 mit einem Prüfstand in nachgebildeter Gerätegestalt; am LoxBerry noch nicht gemessen.
- `endpunkt_ein` trägt das Vervollständigen nicht ein: den Übergang einer bestehenden Anlage setzt weiter allein die Aktualisierung, und ein hier festgeschriebenes „aus“ könnte eine spätere Aktualisierung nicht mehr berichtigen.
- Leere Objekte (`{}`) in der Datei bleiben beim Vervollständigen erhalten, auch verschachtelte und solche unter unbekannten Schlüsseln; sie werden dabei nicht mehr zu leeren Listen (`[]`). Das Speichern im Formular bleibt, wie es war.

## Neu in 1.0.24

- Gemeinsames Sprachmodul 1.4.3: Als LoxBerry-Wurzel aus `LBHOMEDIR` gilt für die Sprachausgabe nur noch ein Ordner mit `config/plugins`, `data/plugins` und `config/system/general.json`; bis 1.4.2 genügte `config/system`, und ein Prüfstand oder Rest mit diesem Ordner wurde wie ein LoxBerry gelesen. Auf einem LoxBerry ändert sich nichts.

## Neu in 1.0.23

- Gemeinsames Sprachmodul 1.4.2: Wird eine Ansage bewusst nicht gesprochen (gerade eben schon gesagt, gesperrt oder Ruhezeit), steht das im Protokoll jetzt so – und nicht mehr als Fehler.

## Neu in 1.0.22

- **Update:** Scheitert die Sicherung oder die Marke, bricht das Update ab und die bisherige Fassung bleibt.
- **Sprechtoken:** Ein von Hand eingetragenes Alexa- oder Google-Token wird nicht mehr vom Token des Nachbar-Plugins überschrieben.
- **Formular:** Tafel- und HomePod-Felder gehören jetzt zu den Feldern, die eine Beanstandung im Formular mitführt und markiert. Ein beanstandeter Tafel- oder HomePod-Name bleibt zur Korrektur im Feld stehen.
- **Sicherung zurückspielen:** Ungültige Regeln der Sprachausgabe in der Datei werden gemeldet und die Datei wird abgewiesen, statt sie still zu übergehen.
- **Dienst:** Ein unbekannter Schalter von Hand startet nicht mehr den Wächter.

## Neu in 1.0.21

- Vor einem Download wird jeder offene Ausgabepuffer geleert: PHP-Warnungen oder Reste landen nicht mehr in der heruntergeladenen Datei.

## Neu in 1.0.20

* **Ansagen auch auf den offenen Dashboard-Tafeln, ab Werk an.** Mit Dashboard ab 0.9.40 und einer offenen Tafel kommt jede Ansage dieses Plugins auch dort an: Gong, Sprache und der Text groß. Ohne Dashboard oder ohne offene Tafel wird das Ziel ohne Fehler übergangen. Ausschalten: Reiter *Einstellungen*, Haken „Auch auf offenen Dashboard-Tafeln ansagen“; ein gespeichertes Aus bleibt. Es gelten dieselben Regeln wie für die Lautsprecher.
* **Gemeinsame Sprachausgabe 1.4.0.** Einstellungen und ein gespeichertes Aus bleiben, wie sie sind; am Gerät ist nichts einzurichten.

## Neu in 1.0.19

**Ab dieser Fassung sind die Sprachansagen ab Werk an, auch nach einem Update, wenn Sie die Ausgabeart nie gespeichert haben.** Eine gespeicherte Einstellung bleibt, wie sie ist, auch „aus“. **Ausschalten:** Reiter *Einstellungen*, Abschnitt Ansage bei Störung, Ausgabeart **„aus“** wählen und speichern; das bleibt auch nach jedem weiteren Update aus.

* **Was angesagt wird:** Stick gestört (dringend, also auch nachts) und wieder da (nur, wenn die Störung angesagt wurde), jeder Anlass mit eigenem Haken.
* **Wohin:** ab Werk zugleich Loxone Music Server (braucht seine Adresse), Google-Lautsprecher über Chromecast4lox (braucht dort ein Standardgerät oder hier den Namen) und Amazon Echo über Alexa-NG. Ein Ziel, das nicht bereitsteht, wird ohne Fehler übergangen; der Reiter *Test* sagt, was ihm fehlt. Das Sprechtoken der beiden Plugins müssen Sie nicht abschreiben: Es wird übernommen, in der Konfiguration gespeichert und nachgezogen; ein von Hand eingetragenes bleibt.
* **Wann nicht:** Nachtruhe 22 bis 7 Uhr (einstellbar, wird nicht nachgeholt; Dringendes spricht trotzdem), dieselbe Ansage höchstens einmal in 30 Minuten (einstellbar) und solange Loxone das retained MQTT-Thema `haus/ansage/ruhe` auf 1 setzt (das gilt auch für Dringendes). Die Testansage im Reiter *Test* spricht immer.
* **Der Minutenlauf wartet nicht auf Lautsprecher:** Gesprochen wird in einem eigenen Vorgang.
* **Berichtigt:** Die Zeilen der Befehlsbrücke im Protokoll tragen das Wort „Befehlsbruecke“ nur noch einmal.


## Neu in 1.0.18

Bilder der Einbindung erneuert: Die Seitenbilder zeigen jetzt die Musterprojekt-Seiten in der Hausform (MQTT-Gateway V2 und Befehlsbrücke statt der früheren HTTP-Vorlagen). Sonst keine Änderung gegen 1.0.17.

## Neu in 1.0.17

Hausform (Gruppe 44): MQTT-Gateway V2, Befehlsbrücke, Healthcheck – und die Zigbee-Vorlagen erkennen den Dienst.

* **Zigbee2MQTT oder Zigbee2MqttNG:** Die Vorlagen „über MQTT“ und „als Paket“ setzen den Dienst
  `zigbee2mqttng`, wenn das Plugin Zigbee2MqttNG installiert ist (Plugin-Datenbank, Gegenprobe systemd), sonst
  `zigbee2mqtt`; der Reiter Einstellungen zeigt, was erkannt wurde. Die eigene Vorlage „Zigbee2MqttNG über MQTT“
  entfällt. Gespeicherte Zeilen bleiben unberührt. Der Protokollpfad unter Zigbee2MqttNG ist noch nicht am Gerät
  gemessen – bitte mit „Jetzt messen“ prüfen.
* **Gateway V2:** neues Lebenszeichen `funkwacht/zaehler` (0…999 je Durchgang, nie retained); Reiter MQTT mit der
  Tabelle der Datenpunkte (Name in Loxone, Noncached nur für `ok`, `zaehler`, je Stick `ok` und
  `status/befehle`); Reiter Test prüft die Haken.
* **Befehle über MQTT:** `funkwacht/befehl/quittieren`, `…/befehl/<n>/quittieren` und `…/befehl/wartung <Minuten>`
  über die Befehlsbrücke 1.0.2 (Haken „Befehle über MQTT annehmen“, ab Werk aus; Vorlage im Reiter MQTT). Dieselben
  Prüfungen wie der HTTP-Endpunkt; einen Heilbefehl gibt es weiter nicht.
* **HTTP-Endpunkt** mit eigenem Schalter: nach einem Update an, bei einer Neuinstallation aus.
* **Healthcheck** für den LoxBerry: misst der Wächter, wie alt ist seine Messung, sind Zeilen gestört.
* Über ein Update gerettet werden jetzt auch die Merker der Altwert-Abräumung und die Wiederholsperre der Ansage.
* Sprachausgabe 1.2.1: Sonos (Sonos4Lox, SonoX) wählbar, höchstens 20 s je Ansage.
* **Mehrere Lautsprecher gleichzeitig (Sprachmodul 1.2.1):** Unter der Ausgabeart (jetzt „Ziel 1“) nimmt die Tabelle
  *Weitere Ausgabeziele (gleichzeitig)* bis zu fünf weitere Ziele auf – etwa Google-Lautsprecher (Chromecast 4 Lox NG)
  in einem Raum und Amazon Echo (Alexa-NG) in einem anderen neben dem Loxone Music Server. Die Ansage geht an alle
  eingeschalteten Ziele zugleich (eine Ansage dauert so lange wie das langsamste Ziel, höchstens 20 s);
  scheitert eines, sprechen die anderen. Protokoll und Reiter Test nennen jedes Ziel, im Reiter Test gibt es je Ziel
  eine Testansage. Die bestehende Einstellung ist unverändert Ziel 1; ohne weitere Ziele verhält sich alles wie in
  1.0.16. Antwort an Loxone, MQTT-Themen und Brückenbefehl `ansage` bleiben, wie sie sind.
* **Vor einem Zurückgehen** auf 1.0.16 oder älter die weiteren Ziele entfernen: ältere Fassungen kennen die Liste nicht
  und fielen beim Laden auf die Werkseinstellung der Sprachausgabe zurück.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.0.16

Baustein-Listen im Reiter „Einbindung in Loxone“ wieder wortgleich mit dem Musterprojekt; kein Verhalten
geändert.

* **Seite „Funkwacht“:** Die Typen heißen wie in Loxone Config – „Status“ (Nr. 1 und 3), „Analogkomparator“
  (Nr. 2 und 4) und „Benachrichtigung“ (Nr. 7).
* **Seite „Funkwacht Sticks“:** `FW_<NAME>_HEIL7T` und `FW_<NAME>_HEIL24` sind „Heilversuche …, auch
  erfolglose“ (Nr. 7 und 10); „Heilversuche“ statt „Heilungen“ auch beim Schwellwertschalter
  „Zigbee-Stick verschleißt“ (Nr. 15), in der Meldung „Funkstick braucht Pflege“ (Nr. 27) und im Status
  „Zigbee-Stick Pflege“ (Nr. 28). Neu verbinden muss niemand; Meldungstext und Statuszeilen lassen sich am
  vorhandenen Baustein von Hand angleichen. Ebenso im Status „Zigbee-Stick“ (Nr. 9): „<v7> Heilversuche in
  7 Tagen“.
* **Reiter „Logdateien“:** Das Balkenbild heißt „Heilversuche je Tag“ – es zählt jeden Versuch, auch einen
  erfolglosen, wie `HEIL7T`.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.0.15

Einbindung in Loxone in Vollausstattung: drei Seiten aus dem gemeinsamen Musterprojekt mit drei Bildern und
Schritt-für-Schritt-Anleitung.

* **Reiter „Einbindung in Loxone“:** Statt der bisherigen Liste mit 15 Zeilen stehen dort die drei Seiten des
  [LoxBerry-Plugins Musterprojekts](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt), je mit
  Kasten „So übernehmen Sie diese Seite“, Tabelle, Hinweisen und Bild: „Funkwacht“ (21 Zeilen: Wächter und
  Sticks, Lebenszeichen `FW_TS` mit Analogwertvalidierung, 300 s Verzögerung vor der Meldung),
  „Funkwacht Sticks“ (30 Zeilen: alle 13 Werte eines Sticks, Status mit dem Grund, Meldung „Funkstick braucht
  Pflege“, zwei Texteingänge über das MQTT-Gateway) und „Funkwacht Steuerung“ (6 Zeilen: quittieren und Wartung
  über die Vorlage der Steuerbefehle). Die Namen folgen dem ersten eingetragenen Stick; ohne Stick steht das
  Beispiel „Zigbee“.
* **Wer die alte Liste schon gebaut hat:** an den beiden Analogwert-Vergleichern Von/Voff eintragen
  („Ein Stick gestört“ 0,5/0,2, „Wächter selbst tot“ 300/120) – mit der Werkseinstellung 5/1 meldete ein
  einzelner gestörter Stick nie, und „Wächter selbst tot“ schaltete grundlos; das ODER „Stick gestört oder
  Alarm“ bekommt an I2 direkt `FW_ALARM` (der Ausgang eines Status-Bausteins ist kein Ein/Aus). Merker,
  „Statistik“ als Baustein und „Versuche minus Heilungen“ entfallen.
* **Vorlage der virtuellen Eingänge:** `FW_ALTER` jetzt MinVal −1 (ohne Messung liefert der Endpunkt −1),
  `FW_ALTER` und `FW_<NAME>_ALTER` MaxVal 31536000 statt 86400 – darüber zeigte Loxone 0. Wirkt erst nach
  neuem Einlesen; am vorhandenen Eingang lassen sich beide Grenzen von Hand ändern.
* **Texte berichtigt, kein Verhalten geändert:** `STUFE` ist die zuletzt versuchte Stufe (nicht die nächste),
  `ALARM` steht auch während Mindestabstand, Anlaufschonzeit und Sperren auf 1, `HEILUNGEN`/`GEHEILT`
  zählen Heilbefehle, die ohne Fehler liefen, `HEIL24`/`HEIL7T` zählen jeden Heilversuch. Die Kommentare der
  Vorlage ändern sich mit (kein neues Einlesen nötig).
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.0.14

Reiter „Einbindung in Loxone“ zeigt ein Bild der Bausteine aus dem gemeinsamen Musterprojekt und
verlinkt die Projektdatei.

* Unter der Baustein-Liste steht das Bild der Seite „Funkwacht“ aus dem
  [LoxBerry-Plugins Musterprojekt](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt); das Bild liegt im Plugin,
  nachgeladen wird nichts. Config kürzt lange Bausteinnamen, die vollen Namen stehen in der Tabelle.
* Baustein-Liste unverändert.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.0.13

Baustein-Liste in der Schreibweise des Leitungswerkzeugs, gemeinsame Sprachausgabe 1.1.2.

* **Baustein-Liste (Reiter Loxone):** Die Spalte „Eingänge verbinden mit“ nennt die Verbindungen in fester
  Form: `I1 = #2, I2 = #3` statt „Eingang 1: #2, Eingang 2: #3“, an der Meldung `Ausgang der einzigen
  Quelle (#6)`, an den Statusbausteinen `V1 = FW_OK`. Gleiche Bausteine, gleiche Verbindungen.
* **Sprachausgabe 1.1.2:** gemeinsames Modul und Abschnitt [ANSAGE] mit 157 Sätzen. Den Satz zu einem
  unbekannten Eintrag im Block der Sprachausgabe bringt jetzt das Modul mit; die eigene Umlenkung ist
  gestrichen (gleicher Wortlaut). Dazu aus dem Modul: Zeichenzahl bei kaputtem UTF-8 in Zeichen, die
  Meldung „Port abgewiesen“ nennt das Feld nicht mehr doppelt.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.0.12

Kopf wie alle Hausplugins: Statusübersicht über den Reitern, Zusammenfassung oben im ersten Reiter.

* **Zusammenfassung** des Plugins in einem grünen Kasten oben im Reiter Einstellungen.
* Die Statuskacheln über den Reitern (Wächter, Sticks, gestört, geheilt, Versuche, letzte Prüfung)
  bleiben, wie sie sind.
* Nur Oberfläche; gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.0.11

Ansage bei Störung über die gemeinsame Sprachausgabe (ab Werk aus).

* **Wann:** Wechselt der Befund eines Sticks auf gestört oder zurück auf in Ordnung, sagt die Funkwacht
  das an – dieselbe Stelle, an der sie heute die LoxBerry-Meldung und SignalBot auslöst. Beide Anlässe
  sind einzeln abwählbar; höchstens einmal je Anlass und Stick in 30 Minuten, nie Werte im Takt.
* **Ausgabe:** Loxone Music Server, MusicServer4Home, eigene Adressvorlage, Alexa-NG oder
  Google-Lautsprecher über Chromecast 4 Lox NG. Adresse und Vorlage müssen im Heimnetz liegen; die
  Sprechtoken stehen in keiner Sicherung, keiner Seite und keinem Protokoll.
* **Wie:** Der Wächter (Python) ruft dafür `bin/fw_ansage.php` auf und übergibt den Auftrag auf der
  Standardeingabe; gesprochen wird über die gemeinsame Sprachausgabe in PHP. LoxBerry-Meldung, SignalBot,
  MQTT und Endpunkt laufen unverändert weiter. In Loxone ist dafür nichts anzulegen.
* Einstellungen im Reiter Einstellungen (Abschnitt Melden), Testansage und Prüfzeile im Reiter Test.
* **Zigbee2MqttNG:** neue Vorlage „Zigbee2MqttNG über MQTT (nur melden)“ (Dienst `zigbee2mqttng`, Thema
  `zigbee2mqtt/bridge/health` wie bisher). Nennt ein Eintrag einen Dienst, den das System nicht kennt (etwa
  `zigbee2mqtt` nach dem Umstieg), steht in der Lage „Dienst … nicht vorhanden – Zigbee2MqttNG?“, und es wird
  nicht geheilt (`warumnr` 10). Die Importvorlage erlaubt dafür jetzt bis 10; wer die Zahl in Loxone
  auswertet, liest die Vorlage neu ein (eine ältere kappt bei 9).

## Neu in 1.0.10

Baustein-Liste nach A4 mit echten Eingangsnamen (Nachzug B: X-8, A4).
Gemessen am Prüfstand unter PHP 7.4 und 8.5
(Windows, `php -S`, ohne Stick und mit zwei Sticks, deutsch und englisch); nicht am Gerät.

* **Baustein-Liste im Reiter „Einbindung in Loxone“ neu aufgebaut:** Die Sammelstörung lief bisher über ein ODER
  mit drei Eingängen (#5). Jetzt sind es zwei ODER mit je zwei Eingängen (#5 „Stick gestört oder Alarm“, #6
  „Sammelstörung Funkwacht“); die folgenden Zeilen rücken um eins (Benachrichtigung jetzt #7).
* **Die Eingänge je Stick tragen ihre echten Namen:** Bisher stand dort `G<n>OK`, `G<n>HEIL7T` usw. – das ist der
  Feldname in der Antwortzeile, nicht der Name des virtuellen Eingangs. Jetzt nennt die Liste den Titel aus der
  Importvorlage, z. B. `FW_ZIGBEESTICK_OK` für den ersten eingetragenen Stick; ohne Stick steht `FW_NAME_OK`.
* **In Loxone:** nichts zu tun – ein schon gebautes ODER mit drei Eingängen wirkt gleich.

## Neu in 1.0.9

Welle 4 der Verbesserungsliste (`Pruefung-Durchgang-2026-09-29/VERBESSERUNGEN_OFFEN.md`, Entscheidungen 16, 19 und 21).
Gemessen mit Attrappen unter PHP 7.4, 8.3 und 8.5; nicht am Funkstick.

* **Kennung Pflicht ab Stufe 2/3:** Ein Gerät mit Stufe 2 oder 3 ohne Kennung wird
  beim Speichern beanstandet, und der Wächter lehnt diese Stufe ab (bisher löste
  er unbind/bind bzw. uhubctl aus).
* **Strengere Dienstnamen:** `.versteckt`, `@x`, `x@`, `systemd`,
  `x.service.service` werden beanstandet; der Wächter setzt dafür keinen
  Neustart mehr ab.
* Hinweis schon beim Speichern, wenn der Wächter die Stufe 3 an einem
  Wurzelverteiler ablehnen würde.
* „Protokoll leeren“ nur noch mit Bestätigungshaken.
* Art „Docker“: Fehlt Docker oder der Zugriff, verweist die Oberfläche auf das
  Plugin [Docker NG](https://github.com/timanders22/LoxBerry-Plugin-Docker-NG).
* Die Vorlage „Zigbee2MQTT über MQTT“ meldet nur (Heilen ab Werk aus).
* **Wartung aus Loxone:** Derselbe Wert innerhalb von 60 s ergibt `UNVERAENDERT=1`;
  `dauer=abc` oder `dauer=5000` und `quittieren&nr=abc` werden mit 400
  abgewiesen statt die Wartung auszuschalten bzw. alles zu quittieren.
* **Nach einer Beanstandung wird nichts gespeichert,** die Eingaben kommen markiert
  zurück; „Einstellungen sichern“ warnt bei auffälligen Werten.
* **Neuinstallation:** neues `preinstall.sh`, Reste einer früheren Installation
  kommen nicht mehr zurück.

## Neu in 1.0.8

Durchsicht vom 29.09.2026 mit vier Prüfern (Code, Oberfläche, Installer, MQTT); jeder Punkt ist gemessen und hat eine
Gegenprobe, die an 1.0.7 rot und an 1.0.8 grün ist.

**Heilen trifft nur noch den richtigen Stick.**
- Vor dem Aus- und Einhängen (Stufe 2) und vor dem Stromschalten (Stufe 3) prüft der Wächter, ob am Anschluss wirklich
  der erwartete Stick steckt. Bisher meldete er „an diesem Anschluss steckt ein anderes Gerät“ und setzte es trotzdem
  zurück — nach einem Umstecken traf das den Z-Wave-Stick oder eine Datenplatte.
- Stufe 3 schaltet keinen Verteiler mehr, an dem das System hängt, und nie den Wurzelverteiler. Das Systemgerät wird
  auch dann erkannt, wenn `/proc/mounts` nur `/dev/root` nennt.
- Dienst- und Containernamen werden geprüft, bevor sie an `sudo` gehen: `reboot.target`, Systemdienste des LoxBerry und
  Namen mit führendem `-` werden abgewiesen.
- Eine Heilung von Hand läuft über den Wächter, wenn er läuft, mit seinen Bremsen und seiner Historie — bisher konnte sie
  60 s später einen zweiten Neustart auslösen und die Historie überschreiben.
- Quittieren löscht die Erholungszeit nicht mehr.

**Mithörer (MQTT-Sticks).**
- Nach einem Neustart weiß er wieder, wann ein Thema zuletzt kam. Bisher begann er leer, und ein toter Stick wurde nie
  mehr geheilt, nur gemeldet.
- Zurückbehaltene und leere Nachrichten zählen nicht als Lebenszeichen. Die Vorlage „Zigbee2MQTT über MQTT“ hört deshalb
  auf `zigbee2mqtt/bridge/health` (Zigbee2MQTT meldet sich dort alle 10 Minuten) statt auf `bridge/state`, das nur bei
  einer Änderung kommt.
- Ein neues oder geändertes Thema wird ohne Neustart abonniert; der Reiter Test vergleicht die Abonnements mit der
  Konfiguration.

**MQTT.**
- Abgeräumt wird am Broker des Gateways, auch wenn der Mithörer einen eigenen Broker benutzt.
- Nach einem Wechsel des Präfixes oder wenn MQTT ausgeschaltet wird, werden die Themen unter dem alten Präfix abgeräumt.
- Es gehen nur Änderungen hinaus, der volle Satz beim Start und alle 30 Minuten.
- `warum` und `bemerkung` gehen nach der Erholung als `-` hinaus, statt stehen zu bleiben.
- Eine abgewiesene Anmeldung wird im Klartext gemeldet.

**Oberfläche.**
- Nach jedem Absenden wird umgeleitet; F5 wiederholt nichts mehr.
- Das Zurückspielen einer Sicherung prüft jeden Wert wie das Formular. Bisher wurde ein Token als Liste zum Wort
  `Array`, mit dem jeder im Netz quittieren konnte, und eine Geräteliste als Objekt legte Oberfläche und Endpunkt still.
  Nach dem Zurückspielen wird der Wächter nachgezogen.
- Zahlen werden nicht mehr still gerundet, das Broker-Kennwort wird nicht mehr verändert.
- Ein Speichern, das nicht gelingt, wird gemeldet, statt als Erfolg zu erscheinen.
- Bei voller Speicherkarte gehen die Einstellungen nicht mehr verloren: Geschrieben ist erst, was ganz geschrieben ist.
- PHP 8.5 meldet keine Verfallswarnung mehr.

**Installation.**
- Ein Update überschreibt die Zweitschrift nicht mehr mit einer kaputten Konfiguration.
- Eine Neuinstallation spielt keine Einstellungen und keinen Bestand einer früheren Installation mehr ein: Sie werden als
  `.alt` beiseitegelegt und genannt; die Deinstallation räumt sie ab.
- Konfiguration und Zweitschrift stehen immer auf 0600.
- Die Rechtedatei sagt ehrlich, was sie erlaubt: jede Einheit und jeden Container. Die Einschränkung auf sinnvolle Namen
  leistet das Plugin. `uhubctl` ohne Argumente ist nur noch zum Abfragen freigegeben.
- Fehler des Minutentakts stehen in `cron.err`.

## Neu in 1.0.7

**Die Deinstallation räumt den Broker ab.** Bis 1.0.6 blieben nach dem
Deinstallieren alle zurückbehaltenen Themen der Funkwacht im Broker stehen —
Zahl und Namen der Sticks, die Summen, die letzte Heilung —, und Loxone las sie
nach jedem Neustart von Broker oder Gateway weiter. Jetzt meldet sich die
Deinstallation mit denselben Zugangsdaten wie der Mithörer am Broker an,
löscht jedes behaltene Thema der Funkwacht unter dem eingestellten Präfix —
auch die gelöschter Sticks, gleich welche Nummer — und liest danach nach, ob
wirklich nichts mehr steht. Fremde Themen unter demselben Präfix bleiben
unberührt. Ist der Broker nicht erreichbar oder fehlt paho, gehen die
Löschbefehle über den UDP-Eingang des Gateways; das bestätigt nichts, und die
Deinstallation sagt es. Themen unter einem **früher** eingestellten Präfix
kennt sie nicht; die sind im Broker von Hand zu löschen.

**Eine geleerte Stick-Zeile hinterlässt keine Themen mehr.** Bisher standen
Name, Heilungen und letzte Heilung eines entfernten Sticks weiter
zurückbehalten im Broker. Ändert sich die Menge der eingerichteten Sticks,
löscht der Wächter im nächsten Durchgang die zurückbehaltenen Themen der
Nummern, die nicht mehr eingerichtet sind, direkt am Broker, und merkt es sich
erst, wenn das Nachlesen nichts mehr findet. Das geschieht nur bei
eingeschaltetem MQTT und laufendem Wächter.

**Die Oberfläche lädt nur ihre eigene Bibliothek.** Die Suchliste für
`fw_lib.php` in der Oberfläche und in der Live-Abfrage probierte bis 1.0.6 drei
Wege in jeder Lage; aus einem ausgepackten Archiv konnte sie so eine fremde
Bibliothek laden, installiert ohne eigene Bibliothek die eines anderen Plugins.
Jetzt gilt der Weg der installierten Lage nur installiert und der des Archivs
nur im Archiv. Dasselbe für die Sprachdateien (kein Rückfall mehr auf den
festen Ordner `funkwacht`, wenn diese Installation anders heißt) und für
`dienst.sh` und die Python-Werkzeuge, die die Oberfläche aufruft.

## Neu in 1.0.6

**Die LoxBerry-Wurzel wird gelesen, nicht mehr geraten.** Bis 1.0.5 rechneten
`bin/dienst.sh`, der Wächter, der Mithörer, die Oberfläche und alle vier
Hakenskripte die Wurzel aus einer festen Zahl von Ebenen über dem eigenen
Ablageort, oder sie suchten sie ohne `config/system/general.json`. In einem
Linux-Prüfstand gemessen (24.09.2026): in einem fremden Verzeichnisbaum ohne
`general.json` startete der Minutentakt den Wächter, `uninstall` löschte dort
fremde Dateien, `postinstall.sh` und `preupgrade.sh` legten dort Ordner an,
und `dienst.sh status` aus einem Prüfarchiv unter der Wurzel legte in der
laufenden Installation Ordner an. Jetzt gilt überall: `$LBHOMEDIR` (bei den
Hakenskripten das fünfte Argument des Installers) — und wenn es gesetzt ist,
nur dieses —, sonst die Suche nach einem Verzeichnis mit `config/plugins`,
`data/plugins` und `config/system/general.json`. Findet sich keine Wurzel,
geschieht nichts: eine Meldung, ein Rückgabewert ungleich 0, und
`dienst.sh status` antwortet dann mit 4 statt 3. Aus einem ausgepackten
Archiv startet und hält `dienst.sh` nichts an; mit `LBHOMEDIR` und
`LBPPLUGINDIR` verwaltet es den Dienst der Anlage. Der Ordnername fällt nicht
mehr auf den festen Namen `funkwacht` zurück — ausgenommen die Hakenskripte,
denen der Installer ihn ohnehin als drittes Argument mitgibt.

**`status` und `stop` legen nichts mehr an.** Daten- und Protokollordner
entstehen erst beim Start; nach dem Aufräumen einer Aktualisierung legte
bisher schon ein `status` den Datenordner wieder an.

**Die Upgrade-Marke gilt bis 300 Sekunden in der Zukunft** — die Uhr sprang
nach dem Anlegen zurück. Weiter voraus, älter als eine Stunde oder unlesbar
gilt sie nicht. Der Reiter *Test* zeigt dasselbe an.

**Urteile des Wächters gehen nicht mehr retained an den Broker.** `ok`,
`krank`, `alarm`, `gesperrt` und je Stick `ok`, `stufe`, `grund`, `grundnr`
und `warumnr` sagt der Wächter über seine Sticks und über sich selbst — ein
Funkstick meldet nie „ich bin gesund“. Zurückbehalten stünde nach einem
Absturz des Wächters „alle Sticks gesund“ für immer im Broker. Diese Themen
gehen jetzt flüchtig hinaus; zurückbehalten bleiben Einrichtung und Verlauf
(10 von 27 Themenstämmen, bisher 19). Die zurückbehaltenen Altwerte früherer
Fassungen räumt der Wächter einmal ab: direkt am Broker, mit leerer
Nutzlast; danach liest er nach und merkt es sich erst, wenn nichts mehr
zurückkommt. Der gültige Wert folgt im selben Durchgang. **Nach einem
Neustart von Broker oder Gateway fehlen diese Werte deshalb, bis der Wächter
das nächste Mal sendet.**

## Neu in 1.0.5

**Wer ein Signal bekommt, wird vorher geprüft — Argument für Argument.**
`bin/dienst.sh` erkannte den eigenen Dienst daran, dass *irgendeines* der
Argumente eines Prozesses auf `/funkwacht_dienst.py` endete. Das trifft auch
einen Prozess, der den Pfad nur nebenbei nennt. Am 18.09.2026 in einem
Linux-Prüfstand gemessen: ein fremder Prozess `python3 -c '…' <Dienstpfad>`,
dessen Nummer in `dienst.pid` stand, galt als Dienst — `status` meldete
`Waechter laeuft (PID 5978)`, und nach `stop` war er tot. Für den Mithörer
(`mithoerer.pid`, `fw_mqtt.py`) galt dasselbe.

Ein Treffer hat jetzt genau zwei Argumente: das erste ist ein Python, das
zweite ist genau der eigene Skriptpfad — bei relativem Start gegen das
Arbeitsverzeichnis *des Prozesses* aufgelöst, nicht gegen das eigene. Ein
Einmallauf (`--selbsttest`, `--einmal`, `--faehigkeit` …) trägt ein drittes
Argument und ist deshalb kein Dienst; `stop` fasst ihn nicht mehr an.

Daran hängen drei weitere Berichtigungen:

- **`stop` nimmt auch einen Dienst ohne PID-Datei mit.** Der Installer löscht
  `data/plugins/funkwacht/` bei jeder Aktualisierung, der Minutentakt kann in
  dieser Lücke einen zweiten Wächter starten. Gemessen: `stop` meldete
  „Funkwacht angehalten.“, und danach lief er weiter. Gesucht wird jetzt über
  `/proc`, eingegrenzt auf den Dienstbenutzer, und zusätzlich über die
  PID-Datei — die findet auch einen Dienst, der jemand anderem gehört.
- **`uninstall` prüft ebenfalls vor dem Signal.** Ist `bin/dienst.sh`
  vorhanden, räumt der Aufruf eine Zeile höher schon auf; fehlt es, stand
  dort bisher ein `kill -9` auf die blanke Nummer aus der PID-Datei. Mit
  unbrauchbarem `dienst.sh` gemessen: der fremde Prozess war tot.
- **Die Oberfläche sagt nicht mehr „läuft“, wenn ein Fremder läuft.**
  `fw_dienst_pid()` in `webfrontend/html/fw_lib.php` hielt jeden Prozess für
  den Dienst, dessen Befehlszeile den Dateinamen irgendwo trug. Sie schickt
  kein Signal, entscheidet aber, was nach „Dienst anhalten“ gemeldet wird.

`status` und `start` melden seitdem die **gefundenen** Prozessnummern statt
des Inhalts der PID-Datei, und `stop` sagt es, wenn doch etwas übrig bleibt.

**Der Minutentakt startet den Wächter nicht mehr mitten in ein Update.**
Zwischen dem Aufräumen durch den Installer und `postinstall.sh` liegt fast
eine Minute — am Gerät gemessen 03:31:32 bis 03:32:24. In dieser Lücke ist
`data/plugins/funkwacht/` gelöscht, und `cron/cron.01min` ruft trotzdem
`dienst.sh start`. Am 18.09.2026 im Linux-Prüfstand nachgestellt: der Wächter
lief an, schrieb `historie.json` mit leeren Zählern neu, und die Rettung in
`postinstall.sh` fand die Datei vor und übersprang sich. Aus 4711 geheilten
Sticks wurden 0. Im Wettlauf mit 200 Takten blieben am Ende **zwei** Wächter
laufen.

`preupgrade.sh` legt jetzt als Erstes `data/plugins/funkwacht.upgrade_laeuft`
mit der Unixzeit an — neben dem Datenordner, denn der Ordner selbst wird ja
gelöscht. Solange die Marke jünger als eine Stunde ist, startet `dienst.sh
start` nichts und endet trotzdem sauber. Älter, aus der Zukunft oder ohne
lesbare Uhrzeit: die Marke gilt nicht — eine abgebrochene Installation darf
den Wächter nicht für immer stilllegen. Lässt sich die *Systemuhr* nicht
lesen, fällt die Prüfung dagegen geschlossen aus: wer das Alter nicht messen
kann, startet nicht. `postinstall.sh` startet den Wächter mit einer
ausdrücklichen Ausnahme, `postupgrade.sh` räumt die Marke erst danach weg —
diese Reihenfolge ist gemessen, umgekehrt liefen zwei Dienste. `uninstall`
räumt die Marke ebenfalls weg.

Der Reiter *Test* beantwortet die Frage jetzt mit: die Selbstprüfung sagt, ob
eine Marke liegt und wie alt sie ist. Die Oberfläche wird **nicht** gesperrt:
dafür gibt es in dieser Linie keinen gemessenen Schaden, und eine Sperre ohne
Schaden nimmt dem Anwender nur die Seite.

Prüfstand samt Eichung: `Pruefung-Funkwacht-1.0.5/`.

## Neu in 1.0.4

**Die Deinstallation räumte nicht auf.** Der LoxBerry-Installer legt das
Deinstallationsskript unter `data/system/uninstall/funkwacht` ab und übergibt
ihm Ordnernamen und LoxBerry-Wurzel als Argumente. Das Skript leitete den
Ordnernamen aus seinem eigenen Ablageort ab und kam dort auf `system` statt
`funkwacht`. Folge: Wächter und Mithörer liefen nach dem Deinstallieren
weiter, und `funkwacht.backup.json` sowie `data/plugins/funkwacht.bestand`
blieben liegen. Ordnername und Wurzel kommen jetzt aus den Argumenten.
Gefunden am Govee-Plugin, dort am Gerät nachgerechnet.

## Neu in 1.0.3

Am LoxBerry durchgemessen (17.09.2026, installiert war 1.0.2). Behoben ist,
was dort gefunden wurde:

- **Die Heilrechte kommen jetzt wirklich an.** Bis 1.0.2 sollte
  `postinstall.sh` die Rechtedatei nach `/etc/sudoers.d/` legen — das Skript
  läuft aber als `loxberry` und durfte es nie. Am Gerät fehlte die Datei, der
  Reiter *Test* meldete `docker=nein uhubctl=nein tee=nein`, und geheilt wurde
  nichts außer einem Dienstneustart. Die Datei liegt jetzt als
  `sudoers/sudoers` im Archiv; LoxBerry legt sie bei der Installation selbst
  als root ab und räumt sie beim Deinstallieren wieder weg.
- **Eine abgewiesene Anmeldung am Broker nennt ihren Grund.** paho 2.x meldet
  falsche Zugangsdaten als Code 134, nicht 4 (am Gerät gemessen); der Mithörer
  schrieb „unbekannt (Code 134)". Beide Zählweisen stehen jetzt in der Tabelle.
- **Zustände gehen retained an den Broker** (Hausstandard): nach einem
  Neustart des Miniservers stehen sie sofort wieder da. Welche Themen
  retained sind, zeigt der Reiter *MQTT* in einer eigenen Spalte; das
  Lebenszeichen `ts` und alle Werte, die von selbst veralten, bleiben
  flüchtig.
- **Die Fassungsauskunft stimmt.** `faehigkeit.json` meldete am Gerät
  `"fassung": "1.0.0"` bei installierter 1.0.2; die Nummer kommt jetzt aus
  der Plugin-Datenbank des LoxBerry.
- **Kein `__pycache__` mehr im installierten Ordner**, und `preupgrade.sh`
  sagt, ob es einen laufenden Wächter angehalten hat.

## Neu in 1.0.2

- **Das Auswahlfeld zeichnet seinen Pfeil selbst.** Bis 1.0.1 kam er von der
  Oberfläche des LoxBerry. Am 05.09.2026 am Gerät gemessen (LoxBerry 4.0.0.15,
  `system/css/components.css`): deren Regel `.lb-content select`
  gibt es erst seit der neuen Oberfläche, und jede eigene Feldregel mit der
  Kurzform `background:` löscht sie wieder. Darauf soll sich eine
  Plugin-Oberfläche nicht verlassen (`Regeln/04`). Sonst ist an dieser
  Fassung nichts geändert.

## Wofür

Funksticks fallen selten laut aus. Sie hören auf zu antworten: der Dienst
läuft weiter, die Oberfläche sieht normal aus, und erst Tage später fällt
auf, dass kein Bewegungsmelder mehr meldet. Die Funkwacht sieht in festem
Takt nach, ob noch etwas ankommt — und wenn nicht, tut sie etwas dagegen.

## Woran sie ein Lebenszeichen abliest

| Art | Gemessen wird | Trennt |
|---|---|---|
| **Datei** | Änderungsdatum, wahlweise nur ein **Wachstum** der Datei | — |
| **MQTT** | Zeitpunkt der letzten Nachricht auf einem Thema | — |
| **HTTP** | antwortet eine Adresse (ohne Weiterleitungen zu folgen) | — |
| **USB** | hängt der Stick überhaupt noch am Bus | **Stick weg** von **Dienst hängt** |
| **seriell** | ist die Gerätedatei da (sie wird **nicht** geöffnet) | — |
| **systemd-Dienst** | läuft die Einheit, und wie oft ist sie neu gestartet | flatternder Dienst |
| **Docker** | läuft der Container, was sagt sein Healthcheck | flatternder Container |
| **Bluetooth** | ist der Adapter angemeldet | — |

**Je Stick lassen sich zwei davon verknüpfen.** „USB vorhanden **und** MQTT
frisch" trennt sauber zwischen den beiden Fehlerbildern — und erlaubt, gleich
die richtige Stufe zu ziehen statt bei 1 anzufangen.

Beim Wachstum lohnt ein Blick: manche Dienste fassen ihre Protokolldatei auch
dann an, wenn sie nichts mehr zu melden haben. Dann ist das Änderungsdatum
frisch und der Stick trotzdem tot.

Und der Neustartzähler von systemd oder Docker ist der einzige Wert, der einen
Dienst verrät, den das System alle drei Minuten neu startet: nach dem
Änderungsdatum seines Protokolls sieht der kerngesund aus.

Die Art „Docker" braucht Docker und den Zugriff darauf; beides richtet das
LoxBerry-Plugin [Docker NG](https://github.com/timanders22/LoxBerry-Plugin-Docker-NG)
ein. Fehlt Docker oder der Zugriff, sagt es der Reiter *Einstellungen* —
getrennt nach „fehlt" und „kein Zugriff". Die Funkwacht legt selbst keine
Container an.

## Was sie nicht tut

**Sie öffnet niemals selbst eine serielle Schnittstelle.** Eine solche
Schnittstelle kann nur ein Programm gleichzeitig halten. Ein Wächter, der
`/dev/ttyUSB0` öffnet, um nachzusehen, ob der Stick lebt, nimmt sie
Zigbee2MQTT weg und erzeugt genau den Ausfall, den er verhindern soll.

**Sie fasst kein Gerät an, auf dem das System liegt.** In jedem Durchlauf
werden `/proc/mounts` und `/sys/block/*` gelesen. Wer von einer USB-SSD
startet — und das tun viele LoxBerry-Installationen —, wäre sonst einen
Tippfehler von einem abgehängten Wurzeldateisystem entfernt. Der Reiter *Test*
zeigt diese Geräte in der USB-Liste **sichtbar gesperrt**, nicht erst später
abgelehnt.

**Sie setzt keinen Anschluss ohne Kennung zurück.** Stufe 2 und 3 verlangen
die erwartete USB-Kennung (etwa `1a86:55d4`): die Oberfläche nimmt eine
solche Zeile ohne Kennung nicht an, und der Wächter lehnt diese Stufen ohne
Kennung ab. Sonst träfe ein USB-Reset auch ein fremdes Gerät, das jemand in
denselben Anschluss gesteckt hat. Ein Verteiler, an dem der Wächter Stufe 3
ablehnen würde (etwa der Wurzelverteiler oder einer, an dem die Systemplatte
hängt), wird schon beim Speichern genannt.

**Sie heilt nicht, wenn noch nie ein Lebenszeichen kam.** „Seit langem stumm"
und „noch nie gehört" sind zwei verschiedene Zustände. Der zweite ist fast
immer ein Eintragungsfehler, und ein USB-Reset wäre darauf die falsche
Antwort.

**Der Endpunkt hat keinen Heilbefehl, und er legt nichts an.** Das
Wortzeichen steht in der Adresse und ist damit im Netz sichtbar; für eine
Auskunft reicht das, für einen Hebel, der den USB-Bus zurücksetzt, nicht.

## Die drei Stufen — und was danach kommt

| Stufe | Mittel | Hilft bei |
|---|---|---|
| 1 | `systemctl restart` / `docker restart` | hängender Dienst, gesunder Stick |
| 2 | unbind/bind über `/sys/bus/usb/drivers/usb` | festgefahrener Stick |
| 3 | `uhubctl` nimmt dem Anschluss den Strom | abgestürzter Stick |

Übersprungen wird jede Stufe, für die nichts eingetragen ist. **Die
Reihenfolge ist einstellbar:** bei manchen Aufbauten bringt ein Dienstneustart
nichts, solange der Stick selbst festgefahren ist — dort ist 2-1-3 richtig.

**Nach Stufe 2 oder 3 kommt der Dienstneustart gleich hinterher.** Ein
unbind/bind lässt den Dienst sonst mit einem toten Dateideskriptor zurück: der
Stick ist da, aber Zigbee2MQTT redet nicht mehr mit ihm.

**Und danach wird nachgemessen.** Nach der Erholungszeit prüft der Wächter, ob
der Stick wirklich zurück ist, und zählt das Ergebnis **je Stufe**. Damit
beantwortet das Plugin die Frage, die es vorher offenließ: wirkt das Heilen
überhaupt? Die Antwort steht im Reiter *Test* — „Stufe 1 half 12 von 14 Mal,
Stufe 2 nie".

### Stufe 3 verspricht mehr, als die meisten Verteiler halten

Portstrom schalten kann nur ein Verteiler mit *per-port power switching*.
**Der eingebaute Verteiler des Raspberry Pi 4 kann es nicht.** Der Reiter
*Test* misst nach und nennt genau die Verteiler, die es wirklich können.

## Sechs Bremsen, und jede beantwortet eine andere Frage

| Bremse | Frage |
|---|---|
| **Erholung** | Ist nach einem Versuch überhaupt schon etwas zu erwarten? |
| **Abstand** | Wie lange mindestens zwischen zwei Versuchen? |
| **Versuche je Tag** | Wann ist Schluss mit dem Versuchen? |
| **Anlaufschonzeit** | Ist das System gerade erst hochgefahren? |
| **Ruhefenster** | Darf um diese Uhrzeit etwas neu gestartet werden? |
| **Wartung** | Steht gerade jemand am Gerät? |

Die Wartung geht **von selbst wieder aus** — ein Schalter, den jemand von Hand
setzt, wird vergessen. Dazu kommt ein globaler „nur melden"-Schalter für einen
Umbau; der bleibt, bis ihn jemand zurücknimmt, und die Oberfläche sagt das
oben in einem Kasten.

## Was nach Loxone geht

Zwei Wege, beide gleichzeitig nutzbar: MQTT über das LoxBerry-Gateway und eine
Adresse, die der Miniserver abfragt. **Beide tragen dieselben Werte** — mit
einer Ausnahme mit Grund: über MQTT geht statt des Alters der **Zeitstempel**
hinaus, denn ein Alter wäre beim Senden immer null.

Je Stick dreizehn Eingänge, dazu zehn Summenwerte. Der Reiter *Einbindung in
Loxone* enthält beide Vorlagen zum Einlesen und die **kompletten
Baustein-Listen** der drei Seiten zum Nachbauen. Fertig verbunden stehen die Bausteine auf den
Seiten „Funkwacht“, „Funkwacht Sticks“ und „Funkwacht Steuerung“ im [LoxBerry-Plugins Musterprojekt](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt),
einer gemeinsamen Projektdatei mit allen Plugin-Seiten und Vorlagen.

**Die Nummer eines Sticks ist seine Zeilennummer.** Zeile 3 heißt in Loxone
immer `G3…`, auch wenn Zeile 1 und 2 leer sind — eine geleerte Zeile behält
ihren Platz.

Am nützlichsten ist `HEIL7T`: die Heilversuche der letzten sieben
Tage. Steigt die Zahl über Wochen langsam an, ist ein Stick am Ende seiner
Kräfte, lange bevor er ganz ausfällt. Gehen `VERSUCHE` und `HEILUNGEN` weit
auseinander, wirkt das Heilen nicht — dann hilft kein weiterer Neustart,
sondern ein Blick auf die Rechte.

### Zwei Befehle darf Loxone schicken

`quittieren` setzt Bremse und Eskalationsstand zurück — nützlich, wenn ein
Stick auf „Tagesgrenze" steht und jemand nachgesehen hat. `wartung` hält das
Heilen für eine Weile an. Beide **schalten am Gerät nichts**; das eine erlaubt
dem Wächter wieder zu urteilen, das andere hält ihn an. Dazu beantwortet der
Endpunkt `?selftest=1`, ohne etwas auszulösen.

Dieselbe Wartungsdauer innerhalb von 60 Sekunden wird nicht erneut
beauftragt; die Antwort trägt dann `UNVERAENDERT=1` (ein flatternder
Loxone-Ausgang verlängerte sonst die Wartung im Sekundentakt). Eine andere
Dauer gilt sofort. `quittieren` ist ein Taster und wird nicht gebremst. Eine
Dauer oder Nummer, die keine ist, wird mit 400 abgewiesen — nicht
zurechtgebogen.

## Einrichten, ohne zu raten

Der Reiter *Test* listet auf Knopfdruck die **USB-Geräte** dieses Rechners —
mit Kennung, Hersteller, Produkt, Verteiler, Anschluss und Gerätedatei, und
mit sichtbarer Sperre für die Systemgeräte. Dazu die **systemd-Dienste**, die
nach Funk aussehen, und die **Docker-Container**.

Im Reiter *Einstellungen* füllt ein Klick eine Zeile mit **fertigen
Vorschlagswerten** für die bekannten Fälle. Diese Pfade sind Vorschläge aus
der Erfahrung, keine Messwerte — deshalb steht neben jeder Zeile ein Knopf
**„Jetzt messen"**, der genau diese eine Zeile misst und das Ergebnis sofort
zeigt. Die Vorlage „Zigbee2MQTT über MQTT" (Thema `bridge/health`, 1500 s)
meldet zunächst **nur**: Heilen ist ausgeschaltet und wird erst nach einer
Woche Beobachtung von Hand eingeschaltet; der Dienst steht schon eingetragen.

Beim Speichern wird nichts still zurechtgebogen. Ein Anführungszeichen, ein
leeres Zahlfeld, ein Wert außerhalb der Auswahl oder ein leeres MQTT-Thema
wird beanstandet; dann wird **nichts** gespeichert, das Feld ist markiert,
und die eingetippten Werte stehen wieder im Formular. Still bleiben nur
Leerraum am Rand und das Kleinschreiben des Themas. „Einstellungen
herunterladen" warnt gelb, wenn eine gespeicherte Einstellung das eigene
Zurückspielen nicht bestünde, und liefert die Datei trotzdem.

Und weil man das Heilen sonst nur durch einen echten Ausfall prüfen kann, gibt
es zwei Wege: **„Was würde jetzt geschehen?"** druckt je Stick das Urteil und
den vollständigen Befehl aus, ohne etwas zu tun — und ein **Heilversuch von
Hand**, der wirklich schaltet und danach nachmisst.

## Melden, wenn niemand hinsieht

Beim **Wechsel** des Befundes — und mit Entwarnung — geht eine Meldung ins
LoxBerry-Benachrichtigungszentrum und wahlweise an SignalBot. Eine Meldung je
Minute wäre keine Meldung, sondern Rauschen. Keine Meldung kommt kurz nach
einem Start (frühestens nach fünf Minuten, und erst, wenn der Stick seitdem
länger als „Stumm bis“ schweigt), während der Wartung und für einen Stick ohne
den Haken *beobachten*. Die Erholung nach einem Heilversuch ist keine
Entwarnung. Der Healthcheck zählt dieselben Störungen, die gemeldet sind.

Der Reiter *Logdateien* führt außerdem eine **Ereignisliste** mit Zeitpunkten
und ein **Balkenbild der Heilversuche je Tag** über dreißig Tage. Die
Tagesdateien liegen unter `data/` und überstehen einen Neustart.

**Und sie überstehen auch ein Update — aber nicht von selbst.** Der Installer
von LoxBerry räumt `data/plugins/<ordner>/` bei **jeder** Aktualisierung
vollständig ab; gemessen an `sbin/plugininstall.pl`, wo `purge_installation`
nicht nur im Deinstallations-, sondern auch im Upgrade-Zweig steht. Deshalb
legt `preupgrade.sh` Zähler und Verlauf vorher **neben** den Ordner, nach
`data/plugins/<ordner>.bestand`, und `postinstall.sh` holt sie zurück. Der
Punkt im Namen ist kein Zufall: ein `rm -rf <ordner>/` trifft den Nachbarn
nicht. Die Selbstprüfung fragt vorher nach, ob das gelingen wird — statt es
beim nächsten Update zu erfahren.

## Der MQTT-Mithörer

Die Art „MQTT" braucht jemanden, der die Zeitstempel je Thema mitschreibt.
Das tut `bin/fw_mqtt.py`, ein eigener kleiner Prozess: er verbindet sich mit
dem Broker, abonniert die eingetragenen Themen und merkt sich, **dass** etwas
ankam — den Inhalt wertet er nicht aus.

Er kommt **ohne fremde Bibliothek** aus. `paho-mqtt` gibt es auf einem
LoxBerry nicht zwingend, was nicht in `dpkg/apt` steht ist nicht zugesichert,
und PEP 668 verbietet ein systemweites `pip3 install`. Das gebrauchte Stück
von MQTT 3.1.1 ist klein: verbinden, abonnieren, zuhören, am Leben bleiben.
Geschrieben wird auf dem Broker **nichts** — ein Wächter, der dort sendet,
kann den Broker stören, den er überwacht.

Die Zugangsdaten sind **leer richtig**: dann gelten die, die LoxBerry für
seinen Broker führt.

Ohne Verbindung zum Broker hört niemand zu: Ein Stick der Art „MQTT“ wird dann
nicht beurteilt, also weder gemeldet noch geheilt. Nach jeder neuen Verbindung
muss der Mithörer erst so lange zugehört haben, wie „Stumm bis“ angibt. Fehlt
die Verbindung länger als zehn Minuten, steht das im Healthcheck und im Reiter
*Test*.

## Rechte

Zum Heilen braucht der Wächter `sudo` für fünf Dinge: `systemctl restart`,
`docker restart`, `uhubctl` mit Argumenten, `uhubctl` ohne Argumente (das
zählt nur die Verteiler auf) und ein `tee` auf die beiden sysfs-Dateien. Die
Rechtedatei liegt als `sudoers/sudoers` im Archiv. LoxBerry kopiert sie bei
der Installation selbst, als root, nach `<LoxBerry>/system/sudoers/funkwacht`
— `/etc/sudoers.d` ist auf dem LoxBerry ein Verweis dorthin — und löscht sie
vor jedem Upgrade und beim Deinstallieren. `postinstall.sh` prüft danach mit
`visudo -c` und `sudo -n -l`, ob sie angekommen ist und greift.

Ohne diese Datei läuft das Plugin weiter und **meldet**, heilt aber nichts.
Der Reiter *Test* sagt es **je Befehl einzeln** — ein pauschales
`sudo -n true` beantwortet eine andere Frage.

Es gibt bewusst kein `sh -c` in der Befehlskette. Der USB-Pfad und die
Verteilerkennung werden gegen ein Muster geprüft und bei Abweichung
**abgewiesen**, nicht zurechtgebogen. Ebenso Dienstnamen: einer, der mit
Punkt, `@` oder Unterstrich beginnt, eine doppelte Endung wie
`.service.service` oder eine Vorlage ohne Instanz wird nicht angenommen. Jedes Formular der Oberfläche trägt ein
aus dem Wortzeichen abgeleitetes Merkmal, und ein Wachposten prüft es vor
allen Handlern.

**Vier Knöpfe verlangen ein Häkchen**, weil sich ihre Wirkung nicht
zurücknehmen lässt: ein neues Wortzeichen, das Verwerfen der Stufenstatistik,
das Leeren des Protokolls und das Zurückspielen einer Sicherung. Ohne Häkchen geschieht **nichts**, und
die Oberfläche sagt das auch — ein Knopf, der stumm nichts tut, wäre
schlimmer. Geprüft wird das Häkchen **vor** allem anderen; einen halb
zurückgespielten Zustand kann es damit nicht geben. Daneben steht jeweils,
was dabei **nicht** geschieht — die Angst vor dem Knopf ist sonst größer als
sein Schaden.

## Prüfstand

* Reiter *Test*, Knopf **Selbstprüfung** — neunzehn Fragen mit Haken, Kreuz
  oder „hier lässt sich nichts messen".
* `python3 bin/funkwacht_dienst.py --selbsttest` — 151 Fälle: Rechenkern,
  Retain je Thema, eigene Themen beim Abräumen, Fassungsquelle; ohne Netz
  und ohne Geräte.
* `python3 bin/funkwacht_dienst.py --themen` — jedes gesendete Thema mit
  seinem Retain-Wert.
* `python3 bin/fw_mqtt.py --selbsttest` — 29 Fälle: Themenvergleich,
  paho-Anbindung, Anmeldegründe in beiden Zählweisen.
* `python3 bin/fw_suche.py --selbsttest` — 17 Fälle der Suchhilfe.
* `python3 bin/funkwacht_dienst.py --trocken` — was würde jetzt geschehen?
  Wie `--heile` und `--einmal` nur im installierten Ordner oder mit
  `LBHOMEDIR` und `LBPPLUGINDIR`; ohne gelesene Wurzel tut es nichts.
* `python3 bin/funkwacht_dienst.py --heile 2:1` — Stick 2, Stufe 1, von Hand.
* `python3 bin/fw_mqtt.py --probe 10` — zehn Sekunden am Broker zuhören.
* `python3 bin/funkwacht_dienst.py --faehigkeit` — was dieses Gerät kann.

## Ordner

```
bin/            Rechenkern, Wächter, Mithörer, Suchhilfe, Meldebrücke,
                Fassungsauskunft, Startskript
sudoers/        die Rechtedatei — LoxBerry legt sie als root ab
cron/           Minutentakt — startet die Dienste, falls sie stehen
dpkg/apt        uhubctl und python3-paho-mqtt (installiert LoxBerry als root)
templates/      Sprachdateien und Hilfe
webfrontend/    html = Endpunkt für den Miniserver, htmlauth = Oberfläche
uninstall/      räumt die Sicherungen neben den Ordnern und die behaltenen
                MQTT-Themen weg
```

Beide Sprachdateien werden direkt gepflegt; jeder Schlüssel steht in beiden.
