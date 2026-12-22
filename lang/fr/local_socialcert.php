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

$string['ai_actioncall'] = 'Créez en un clic un message professionnel pour votre publication LinkedIn';
$string['ai_field_heading'] = 'Texte de la publication';
$string['aiassistant_enabled'] = 'Activer l’assistant IA';
$string['aiassistant_enabled_desc'] = 'Affiche la carte IA qui rédige la publication LinkedIn. Si elle est désactivée, seule l’option Partager sur LinkedIn est affichée. Chaque génération consomme des crédits IA de la licence. Les services IA de Datacurso limitent par défaut chaque utilisateur à 5 requêtes IA par heure pour ce plugin. Un administrateur peut seulement définir une limite plus stricte, sur la page de réglages du plugin du fournisseur IA Datacurso.';
$string['aiassistantdisabled'] = 'L’assistant IA est désactivé sur ce site.';
$string['ailogoalt'] = 'Logo de Datacurso';
$string['airegionlabel'] = 'Assistant IA pour rédiger votre publication';
$string['airesponsebtn'] = 'Activer l’IA';
$string['avatarlabel'] = 'Photo de profil de {$a}';
$string['buttonlabelshare'] = 'Partager sur LinkedIn';
$string['certerror'] = "Vous devez avoir un certificat délivré avant de pouvoir le partager sur LinkedIn.";
$string['certerrordownload'] = 'Obtenez d’abord votre certificat : téléchargez-le depuis cette page pour pouvoir le partager sur LinkedIn.';
$string['certerrornoorg'] = 'Le partage sur LinkedIn n’est pas encore disponible : l’administrateur du site doit configurer l’ID d’organisation.';
$string['certificate_url'] = 'Lien';
$string['certificateimage'] = 'certificate.png';
$string['checkproviderratelimit'] = 'Limite d’utilisation de l’assistant de Partager le certificat avec l’IA';
$string['checkproviderratelimit_assistantoff'] = 'L’assistant IA est désactivé : aucune génération ne peut consommer de crédits IA.';
$string['checkproviderratelimit_creditonly'] = 'L’assistant IA est activé et seule la limite de crédits s’applique à ce plugin : les requêtes simultanées d’un même utilisateur peuvent la dépasser. Le fournisseur IA Datacurso installé ne dispose pas de la limite de requêtes appliquée par le service : mettez-le à jour vers la version 1.10.3 ou ultérieure.';
$string['checkproviderratelimit_details'] = 'Partager le certificat avec l’IA ne compte pas lui-même les requêtes : les services IA de Datacurso les comptent, avec une limite par défaut de 5 requêtes par utilisateur et par heure qui reste en vigueur même si elle est désactivée dans Moodle. Un administrateur peut seulement définir une limite plus stricte sur la page de réglages du fournisseur. Chaque génération de l’assistant IA consomme des crédits de la licence du fournisseur. Ce contrôle ne fait qu’informer : il ne bloque jamais l’assistant.';
$string['checkproviderratelimit_error'] = 'L’assistant IA est activé et aucune limite d’utilisation ne s’applique à ce plugin : les crédits IA peuvent être consommés sans limite. Le fournisseur IA Datacurso installé ne dispose pas de la limite de requêtes appliquée par le service : mettez-le à jour vers la version 1.10.3 ou ultérieure.';
$string['copyarticlebuttontext'] = 'Copier l’article LinkedIn';
$string['copyconfirmation'] = 'Copié ✔';
$string['copyfailed'] = 'Impossible de copier le texte : votre navigateur a bloqué l’accès au presse-papiers. Sélectionnez le texte et copiez-le manuellement.';
$string['copytextlabel'] = 'Copier le texte généré';
$string['description'] = 'Permet à l’utilisateur de partager son certificat directement sur LinkedIn.';
$string['errorcredits'] = 'Crédits d’IA insuffisants. Veuillez visiter <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Gérer les crédits</a> dans la boutique Datacurso pour allouer ou acheter davantage de crédits. Ou contactez votre administrateur.';
$string['errorgeneric'] = 'Une erreur est survenue lors de la génération du contenu. Veuillez réessayer plus tard.';
$string['errorlicense'] = 'Votre licence n’est pas autorisée à effectuer cette requête. Veuillez gérer vos licences et crédits dans <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Gérer les crédits</a> dans la boutique Datacurso.';
$string['errorproviderdisabled'] = 'L’assistant IA n’est pas disponible, car le fournisseur d’IA Datacurso est désactivé sur ce site. Veuillez contacter l’administrateur du site.';
$string['eventaitextgenerated'] = 'Texte de publication généré par l’IA';
$string['eventcertificateshared'] = 'Certificat partagé sur un réseau social';
$string['generating'] = 'Génération en cours…';
$string['invalidcmid'] = 'L’identifiant d’activité de la requête n’est pas valide.';
$string['invalidsocialmedia'] = 'Le réseau social demandé n’est pas pris en charge par l’assistant.';
$string['linkcertbuttontext'] = 'Partager sur LinkedIn';
$string['linktext'] = 'Lien du certificat';
$string['nocertificateissued'] = 'Vous devez disposer d’un certificat délivré dans cette activité avant de pouvoir générer un texte de publication.';
$string['noissue'] = 'Vous n’avez pas encore reçu de certificat pour ce cours.';
$string['notacertificateactivity'] = 'L’activité demandée n’est pas un certificat personnalisé.';
$string['nothingtoshare'] = 'Il n’y a encore rien à partager pour ce certificat.';
$string['organizationid'] = 'ID d’organisation LinkedIn';
$string['organizationid_desc'] = 'Identifiant numérique de l’entreprise/organisation utilisé par LinkedIn Add-to-Profile. Laissez vide pour désactiver jusqu’à ce que la configuration soit terminée.';
$string['organizationname'] = 'Nom de l’organisation LinkedIn';
$string['organizationname_desc'] = 'Nom de l’organisation à afficher sur LinkedIn. Doit correspondre exactement à celui utilisé sur LinkedIn. Laissez vide pour désactiver jusqu’à la configuration.';
$string['pluginname'] = 'Partager le certificat avec l’IA';
$string['popupblocked'] = 'Activez les fenêtres pop-up pour continuer.';
$string['privacy:metadata'] = 'Le plugin Share Certificate AI ne stocke aucune donnée personnelle dans la base de données du site. Il envoie des données à des services externes, déclarés ci-dessous, dont le pseudonyme que le Datacurso AI Provider utilise à la place de l\'identifiant de l\'utilisateur.';
$string['privacy:metadata:aiservice'] = 'Données du certificat et du cours envoyées au service d’IA de Datacurso pour rédiger le texte de la publication. Data Curso LLC traite ces données pour le compte du site, selon ses conditions de traitement des données, via le Datacurso AI Provider. Le service ne conserve pas le texte de la demande ; la conservation chez le fournisseur externe du modèle de langage suit ses propres conditions. Ce qui est conservé est lié au pseudonyme de l’utilisateur : les compteurs des limites jusqu’à la fin de leur fenêtre, les requêtes sans signature valide pendant 90 jours et le détail de consommation, qui perd le pseudonyme à 90 jours et est supprimé à 400 jours. Le Datacurso AI Provider efface et exporte ces enregistrements via l’API de confidentialité de Moodle. Le registre de crédits de la boutique de licences est conservé tant que la licence existe ; son accès ou son effacement se demande au support de Datacurso sur https://shop.datacurso.com. Le pseudonyme de l’utilisateur est le même que celui que le Datacurso AI Provider utilise pour tous les plugins d’IA de Datacurso ; les demandes d’accès et d’effacement identifient donc l’utilisateur par ce même pseudonyme.';
$string['privacy:metadata:aiservice:certname'] = 'Le nom du certificat au sujet duquel la publication est rédigée.';
$string['privacy:metadata:aiservice:coursename'] = 'Le nom du cours auquel appartient le certificat.';
$string['privacy:metadata:aiservice:lang'] = 'La langue de l’utilisateur qui demande la génération, afin de rédiger le texte dans cette langue.';
$string['privacy:metadata:aiservice:organizationname'] = 'Le nom de l’organisation émettrice configuré par l’administrateur du site.';
$string['privacy:metadata:aiservice:sitedata'] = 'L’identifiant du site et l’URL du site utilisés pour autoriser la requête.';
$string['privacy:metadata:aiservice:socialmedia'] = 'Le réseau social pour lequel la publication est rédigée, choisi par l’utilisateur.';
$string['privacy:metadata:aiservice:userid'] = 'Un pseudonyme de l\'utilisateur qui demande la génération, propre à ce site et dérivé de son identifiant. Le Datacurso AI Provider le met à la place de l\'identifiant d\'utilisateur Moodle avant que la demande ne quitte le site, de sorte que l\'identifiant réel n\'est jamais envoyé. C\'est le même pseudonyme que le Datacurso AI Provider utilise pour tous les plugins d\'IA de Datacurso.';
$string['privacy:metadata:linkedin'] = 'Données de la certification envoyées à LinkedIn lorsque l\'utilisateur partage le certificat sur son profil. Les données ne transitent que lorsque l\'utilisateur ouvre le lien de partage, et LinkedIn devient responsable de ce que l\'utilisateur ajoute à son profil. LinkedIn les conserve tant que l\'utilisateur les garde sur son profil, selon sa politique de confidentialité, et l\'utilisateur peut les retirer à tout moment. Les demandes d\'accès ou d\'effacement s\'adressent à LinkedIn selon sa politique de confidentialité sur https://www.linkedin.com/legal/privacy-policy.';
$string['privacy:metadata:linkedin:certificationname'] = 'Le nom de la certification ajoutée au profil LinkedIn.';
$string['privacy:metadata:linkedin:credentialcode'] = 'Le code de la certification délivrée.';
$string['privacy:metadata:linkedin:expirationdate'] = 'Le mois et l’année d’expiration du certificat, lorsqu’il a une date d’expiration.';
$string['privacy:metadata:linkedin:issuedate'] = 'Le mois et l’année de délivrance du certificat.';
$string['privacy:metadata:linkedin:organizationid'] = 'L’identifiant numérique de l’organisation LinkedIn configuré par l’administrateur du site.';
$string['privacy:metadata:linkedin:verificationlink'] = 'Le lien public de vérification du certificat.';
$string['providerlimit_active'] = 'Le fournisseur IA Datacurso limite ce plugin à {$a->limit} crédits par utilisateur et par période de {$a->window}.';
$string['providerlimit_assistantoff'] = 'L’assistant IA est désactivé : aucune génération ne peut consommer de crédits IA. Lorsqu’il est activé, les services IA de Datacurso limitent par défaut chaque utilisateur à 5 requêtes par heure.';
$string['providerlimit_configure'] = 'Configurer la limite d’utilisation du fournisseur';
$string['providerlimit_creditonly'] = 'La limite de crédits ne compte les crédits qu’une fois que l’IA a répondu : plusieurs requêtes envoyées en même temps par un même utilisateur peuvent donc toutes être acceptées et la dépasser. Le fournisseur IA Datacurso installé ne dispose pas de la limite de requêtes, que le service compte avant de générer : mettez-le à jour vers la version 1.10.3 ou ultérieure.';
$string['providerlimit_creditonly_title'] = 'Les requêtes simultanées peuvent dépasser la limite de crédits';
$string['providerlimit_missing'] = 'Le fournisseur IA Datacurso installé ne dispose pas de la limite de requêtes appliquée par le service. Chaque génération consomme des crédits IA de la licence et un utilisateur disposant d’un certificat délivré peut appeler directement et de façon répétée le service web de génération. Mettez à jour le fournisseur vers la version 1.10.3 ou ultérieure.';
$string['providerlimit_missing_title'] = 'Les crédits IA ne sont pas protégés';
$string['providerlimit_notice'] = 'Limite d’utilisation de l’assistant IA';
$string['providerlimit_requests_active'] = 'Les services IA de Datacurso limitent ce plugin à {$a->limit} requêtes par utilisateur par période de {$a->window}. Chaque requête est comptée avant toute génération.';
$string['sharecompleted'] = 'Partage LinkedIn terminé.';
$string['shareinstruction'] = 'Félicitez-vous ! Cliquez ci-dessous pour mettre en avant votre certificat sur LinkedIn et partager votre réussite avec votre réseau :';
$string['sharenowavailable'] = 'Votre certificat a été délivré ; vous pouvez donc le partager sur LinkedIn.';
$string['sharesubtitle'] = 'Nous publierons un lien vérifiable vers votre certificat.';
$string['sharetitle'] = 'Partagez votre réussite sur LinkedIn';
$string['socialcert:useaiassistant'] = 'Utiliser l’assistant IA pour rédiger le texte de la publication';
$string['socialcert:viewsharepanel'] = 'Consulter le panneau de partage du certificat sur les réseaux sociaux';
$string['verifywarning'] = 'La vérification des certificats est désactivée ; le lien publié sur LinkedIn ne sera donc pas vérifiable par des tiers.';
$string['whatsharelabel'] = 'Que partageons-nous ?';
