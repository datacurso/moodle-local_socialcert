<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Plugin version and other meta-data are defined here.
 *
 * @package     local_socialcert
 * @copyright   2025 Manuel Bojaca <manuel@buendata.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['ai_actioncall'] = 'Erstelle mit einem Klick einen professionellen Text für deinen LinkedIn-Beitrag';
$string['ai_field_heading'] = 'Beitragstext';
$string['aiassistant_enabled'] = 'KI-Assistenten aktivieren';
$string['aiassistant_enabled_desc'] = 'Zeigt die KI-Karte an, die den LinkedIn-Beitrag verfasst. Wenn deaktiviert, wird nur die Option Auf LinkedIn teilen angezeigt. Jede Generierung verbraucht KI-Guthaben der Lizenz. Die KI-Dienste von Datacurso begrenzen jeden Nutzer für dieses Plugin standardmäßig auf 5 KI-Anfragen pro Stunde. Ein Administrator kann auf der Plugin-Einstellungsseite des Datacurso KI-Providers nur ein strengeres Limit festlegen.';
$string['aiassistantdisabled'] = 'Der KI-Assistent ist auf dieser Website deaktiviert.';
$string['ailogoalt'] = 'Datacurso-Logo';
$string['airegionlabel'] = 'KI-Assistent zum Verfassen deines Beitrags';
$string['airesponsebtn'] = 'KI aktivieren';
$string['avatarlabel'] = 'Profilbild von {$a}';
$string['buttonlabelshare'] = 'Auf LinkedIn teilen';
$string['certerror'] = "Sie benötigen ein ausgestelltes Zertifikat, bevor Sie es auf LinkedIn teilen können.";
$string['certerrordownload'] = 'Hole dir zuerst dein Zertifikat: Lade es auf dieser Seite herunter, um es auf LinkedIn teilen zu können.';
$string['certerrornoorg'] = 'Das Teilen auf LinkedIn ist noch nicht verfügbar: Die Administration der Website muss die Organisations-ID konfigurieren.';
$string['certificate_url'] = 'Link';
$string['certificateimage'] = 'certificate.png';
$string['checkproviderratelimit'] = 'Nutzungslimit des Assistenten von Zertifikat mit KI teilen';
$string['checkproviderratelimit_assistantoff'] = 'Der KI-Assistent ist deaktiviert, daher kann keine Generierung KI-Guthaben verbrauchen.';
$string['checkproviderratelimit_creditonly'] = 'Der KI-Assistent ist aktiviert und für dieses Plugin gilt nur das Guthabenlimit: gleichzeitige Anfragen eines Nutzers können es überschreiten. Der installierte Datacurso KI-Provider hat das vom Dienst durchgesetzte Anfragelimit nicht: Aktualisieren Sie ihn auf 1.10.3 oder höher.';
$string['checkproviderratelimit_details'] = 'Zertifikat mit KI teilen zählt Anfragen nicht selbst: Das übernehmen die KI-Dienste von Datacurso, mit einem Standardlimit von 5 Anfragen pro Nutzer und Stunde, das auch dann gilt, wenn es in Moodle deaktiviert wird. Ein Administrator kann auf der Einstellungsseite des Providers nur ein strengeres Limit festlegen. Jede Generierung des KI-Assistenten verbraucht Guthaben der Provider-Lizenz. Diese Prüfung informiert nur: Sie blockiert den Assistenten nie.';
$string['checkproviderratelimit_error'] = 'Der KI-Assistent ist aktiviert und für dieses Plugin gilt kein Nutzungslimit: KI-Guthaben kann unbegrenzt verbraucht werden. Der installierte Datacurso KI-Provider hat das vom Dienst durchgesetzte Anfragelimit nicht: Aktualisieren Sie ihn auf 1.10.3 oder höher.';
$string['copyarticlebuttontext'] = 'LinkedIn-Beitrag kopieren';
$string['copyconfirmation'] = 'Kopiert ✔';
$string['copyfailed'] = 'Der Text konnte nicht kopiert werden: Dein Browser hat den Zugriff auf die Zwischenablage blockiert. Markiere den Text und kopiere ihn manuell.';
$string['copytextlabel'] = 'Den erstellten Text kopieren';
$string['description'] = 'Ermöglicht es dem Benutzer, sein Zertifikat direkt auf LinkedIn zu teilen.';
$string['errorcredits'] = 'Unzureichende KI-Guthaben. Bitte besuchen Sie <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Guthaben verwalten</a> im Datacurso Shop, um weitere Guthaben zuzuweisen oder zu kaufen. Oder kontaktieren Sie Ihre Administratorin/Ihren Administrator.';
$string['errorgeneric'] = 'Beim Generieren des Inhalts ist ein Fehler aufgetreten. Bitte versuche es später erneut.';
$string['errorlicense'] = 'Ihre Lizenz ist nicht berechtigt, diese Anfrage auszuführen. Bitte verwalten Sie Ihre Lizenzen und Guthaben unter <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Guthaben verwalten</a> im Datacurso Shop.';
$string['errorproviderdisabled'] = 'Der KI-Assistent ist nicht verfügbar, weil der Datacurso-KI-Anbieter auf dieser Website deaktiviert ist. Bitte wenden Sie sich an die Administration der Website.';
$string['eventaitextgenerated'] = 'Beitragstext mit KI erstellt';
$string['eventcertificateshared'] = 'Zertifikat in einem sozialen Netzwerk geteilt';
$string['generating'] = 'Wird erstellt…';
$string['invalidcmid'] = 'Die Aktivitätskennung der Anfrage ist nicht gültig.';
$string['invalidsocialmedia'] = 'Das angeforderte soziale Netzwerk wird vom Assistenten nicht unterstützt.';
$string['linkcertbuttontext'] = 'Auf LinkedIn teilen';
$string['linktext'] = 'Zertifikatslink';
$string['nocertificateissued'] = 'Du benötigst ein ausgestelltes Zertifikat in dieser Aktivität, bevor du einen Beitragstext erstellen kannst.';
$string['noissue'] = 'Du hast noch kein Zertifikat für diesen Kurs erhalten.';
$string['notacertificateactivity'] = 'Die angeforderte Aktivität ist kein individuelles Zertifikat.';
$string['nothingtoshare'] = 'Für dieses Zertifikat gibt es noch nichts zu teilen.';
$string['organizationid'] = 'LinkedIn-Organisations-ID';
$string['organizationid_desc'] = 'Numerische ID der Firma/Organisation, die von LinkedIn Add-to-Profile verwendet wird. Leer lassen, um die Funktion zu deaktivieren, bis sie konfiguriert ist.';
$string['organizationname'] = 'Name der LinkedIn-Organisation';
$string['organizationname_desc'] = 'Name der Organisation, wie sie auf LinkedIn angezeigt wird. Muss exakt übereinstimmen. Leer lassen, um die Funktion zu deaktivieren, bis sie konfiguriert ist.';
$string['pluginname'] = 'Zertifikat mit KI teilen';
$string['popupblocked'] = 'Bitte Pop-ups aktivieren, um fortzufahren.';
$string['privacy:metadata'] = 'Das Share Certificate AI-Plugin speichert keine personenbezogenen Daten in der Datenbank der Website. Es sendet Daten an externe Dienste, die unten deklariert sind, darunter das Pseudonym, das der Datacurso AI Provider anstelle der Nutzerkennung verwendet.';
$string['privacy:metadata:aiservice'] = 'Zertifikats- und Kursdaten, die an den KI-Dienst von Datacurso gesendet werden, um den Text des Beitrags zu verfassen. Data Curso LLC verarbeitet diese Daten im Auftrag der Website gemäß ihren Datenverarbeitungsbedingungen über den Datacurso AI Provider. Der Dienst speichert den Text der Anfrage nicht; die Aufbewahrung beim externen Anbieter des Sprachmodells richtet sich nach dessen eigenen Bedingungen. Gespeichert wird Folgendes, verknüpft mit dem Pseudonym des Nutzers: die Limitzähler bis zum Ende ihres Zeitfensters, Anfragen ohne gültige Signatur 90 Tage und die Verbrauchsdetails, die nach 90 Tagen das Pseudonym verlieren und nach 400 Tagen gelöscht werden. Der Datacurso AI Provider löscht und exportiert diese Datensätze über die Datenschutz-API von Moodle. Das Guthabenverzeichnis des Lizenzshops wird aufbewahrt, solange die Lizenz besteht; Auskunft oder Löschung wird beim Datacurso-Support unter https://shop.datacurso.com beantragt. Das Pseudonym des Nutzers ist dasselbe, das der Datacurso AI Provider für alle KI-Plugins von Datacurso verwendet; Anfragen auf Auskunft und Löschung identifizieren den Nutzer daher über dieses Pseudonym.';
$string['privacy:metadata:aiservice:certname'] = 'Der Name des Zertifikats, über das der Beitrag verfasst wird.';
$string['privacy:metadata:aiservice:coursename'] = 'Der Name des Kurses, zu dem das Zertifikat gehört.';
$string['privacy:metadata:aiservice:lang'] = 'Die Sprache des Nutzers, der die Generierung anfordert, damit der Text in dieser Sprache verfasst wird.';
$string['privacy:metadata:aiservice:organizationname'] = 'Der Name der ausstellenden Organisation, der von der Administration der Website konfiguriert wurde.';
$string['privacy:metadata:aiservice:sitedata'] = 'Die Kennung der Website und die Website-URL, die zur Autorisierung der Anfrage verwendet werden.';
$string['privacy:metadata:aiservice:socialmedia'] = 'Das vom Nutzer gewählte soziale Netzwerk, für das der Beitrag verfasst wird.';
$string['privacy:metadata:aiservice:userid'] = 'Ein Pseudonym des Nutzers, der die Generierung anfordert, eigen für diese Website und aus seiner Kennung abgeleitet. Der Datacurso AI Provider setzt es an die Stelle der Moodle-Nutzerkennung, bevor die Anfrage die Website verlässt, sodass die echte Kennung nie gesendet wird. Es ist dasselbe Pseudonym, das der Datacurso AI Provider für alle KI-Plugins von Datacurso verwendet.';
$string['privacy:metadata:linkedin'] = 'Daten des Nachweises, die an LinkedIn gesendet werden, wenn der Nutzer das Zertifikat in seinem Profil teilt. Die Daten werden nur übertragen, wenn der Nutzer den Teilen-Link öffnet, und LinkedIn wird zum Verantwortlichen für das, was der Nutzer seinem Profil hinzufügt. LinkedIn bewahrt sie auf, solange der Nutzer sie im Profil behält, gemäß seiner Datenschutzrichtlinie, und der Nutzer kann sie jederzeit entfernen. Anfragen auf Auskunft oder Löschung richten sich an LinkedIn gemäß seiner Datenschutzrichtlinie unter https://www.linkedin.com/legal/privacy-policy.';
$string['privacy:metadata:linkedin:certificationname'] = 'Der Name der Zertifizierung, die dem LinkedIn-Profil hinzugefügt wird.';
$string['privacy:metadata:linkedin:credentialcode'] = 'Der Nachweiscode der Zertifikatsausstellung.';
$string['privacy:metadata:linkedin:expirationdate'] = 'Monat und Jahr, in dem das Zertifikat abläuft, sofern es ein Ablaufdatum hat.';
$string['privacy:metadata:linkedin:issuedate'] = 'Monat und Jahr der Ausstellung des Zertifikats.';
$string['privacy:metadata:linkedin:organizationid'] = 'Die numerische LinkedIn-Organisations-ID, die von der Administration der Website konfiguriert wurde.';
$string['privacy:metadata:linkedin:verificationlink'] = 'Der öffentliche Verifizierungslink des Zertifikats.';
$string['providerlimit_active'] = 'Der Datacurso KI-Provider begrenzt dieses Plugin auf {$a->limit} Guthabenpunkte pro Nutzer je {$a->window}.';
$string['providerlimit_assistantoff'] = 'Der KI-Assistent ist deaktiviert, daher kann keine Generierung KI-Guthaben verbrauchen. Wenn er aktiviert ist, begrenzen die KI-Dienste von Datacurso jeden Nutzer standardmäßig auf 5 Anfragen pro Stunde.';
$string['providerlimit_configure'] = 'Nutzungslimit des Providers konfigurieren';
$string['providerlimit_creditonly'] = 'Das Guthabenlimit zählt das Guthaben erst, nachdem die KI geantwortet hat. Mehrere gleichzeitig gesendete Anfragen eines Nutzers können daher alle angenommen werden und das Limit überschreiten. Der installierte Datacurso KI-Provider hat das Anfragelimit nicht, das der Dienst vor der Generierung zählt: Aktualisieren Sie ihn auf 1.10.3 oder höher.';
$string['providerlimit_creditonly_title'] = 'Gleichzeitige Anfragen können das Guthabenlimit überschreiten';
$string['providerlimit_missing'] = 'Der installierte Datacurso KI-Provider hat das vom Dienst durchgesetzte Anfragelimit nicht. Jede Generierung verbraucht KI-Guthaben der Lizenz, und ein Nutzer mit ausgestelltem Zertifikat kann den Webservice zur Generierung direkt und wiederholt aufrufen. Aktualisieren Sie den Provider auf 1.10.3 oder höher.';
$string['providerlimit_missing_title'] = 'Das KI-Guthaben ist nicht geschützt';
$string['providerlimit_notice'] = 'Nutzungslimit des KI-Assistenten';
$string['providerlimit_requests_active'] = 'Die KI-Dienste von Datacurso begrenzen dieses Plugin auf {$a->limit} Anfragen pro Nutzer je {$a->window}. Jede Anfrage wird gezählt, bevor etwas generiert wird.';
$string['sharecompleted'] = 'Das Teilen auf LinkedIn wurde abgeschlossen.';
$string['shareinstruction'] = 'Feiere deinen Erfolg! Klicke unten, um dein Zertifikat auf LinkedIn zu präsentieren und dein Netzwerk an deinem Erfolg teilhaben zu lassen:';
$string['sharenowavailable'] = 'Dein Zertifikat wurde ausgestellt, du kannst es nun auf LinkedIn teilen.';
$string['sharesubtitle'] = 'Wir veröffentlichen einen verifizierbaren Link zu deinem Zertifikat.';
$string['sharetitle'] = 'Teile deinen Erfolg auf LinkedIn';
$string['socialcert:useaiassistant'] = 'Den KI-Assistenten zum Verfassen des Beitragstexts verwenden';
$string['socialcert:viewsharepanel'] = 'Den Bereich zum Teilen des Zertifikats in sozialen Netzwerken ansehen';
$string['verifywarning'] = 'Die Zertifikatsverifizierung ist deaktiviert, daher wird der auf LinkedIn veröffentlichte Link für Dritte nicht überprüfbar sein.';
$string['whatsharelabel'] = 'Was wird geteilt?';
