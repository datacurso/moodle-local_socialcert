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

$string['ai_actioncall'] = 'Create a professional message for your LinkedIn post in one click';
$string['ai_field_heading'] = 'Post text';
$string['aiassistant_enabled'] = 'Enable AI assistant';
$string['aiassistant_enabled_desc'] = 'Shows the AI card that writes the LinkedIn post. When off, only the Share on LinkedIn option is shown. Every generation spends AI credits of the licence. The Datacurso AI services limit each user to 5 AI requests per hour for this plugin by default. An administrator can only set a stricter limit, on the plugin settings page of the Datacurso AI Provider.';
$string['aiassistantdisabled'] = 'The AI assistant is disabled on this site.';
$string['ailogoalt'] = 'Datacurso logo';
$string['airegionlabel'] = 'AI assistant to draft your post';
$string['airesponsebtn'] = 'Activate AI';
$string['avatarlabel'] = 'Profile picture of {$a}';
$string['buttonlabelshare']  = 'Share on LinkedIn';
$string['certerror'] = "You’ll need to have an issued certificate before you can share it on LinkedIn.";
$string['certerrordownload'] = 'Get your certificate first: download it from this page to enable sharing it on LinkedIn.';
$string['certerrornoorg'] = 'Sharing on LinkedIn is not available yet: the site administrator has to configure the organization ID.';
$string['certificate_url'] = 'Link';
$string['certificateimage'] = 'certificate.png';
$string['checkproviderratelimit'] = 'Usage limit of the Share Certificate AI assistant';
$string['checkproviderratelimit_assistantoff'] = 'The AI assistant is off, so no generation can spend AI credits.';
$string['checkproviderratelimit_creditonly'] = 'The AI assistant is on and only the credit limit applies to this plugin: simultaneous requests of one user can exceed it. The installed Datacurso AI Provider does not have the request limit enforced by the service: update it to 1.10.3 or later.';
$string['checkproviderratelimit_details'] = 'Share Certificate AI does not count requests itself: the Datacurso AI services count them, with a default limit of 5 requests per user per hour that stays in force even if it is switched off in Moodle. An administrator can only set a stricter limit on the provider settings page. Every generation of the AI assistant spends credits of the provider licence. This check only informs: it never blocks the assistant.';
$string['checkproviderratelimit_error'] = 'The AI assistant is on and no usage limit applies to this plugin: AI credits can be spent without limit. The installed Datacurso AI Provider does not have the request limit enforced by the service: update it to 1.10.3 or later.';
$string['copyarticlebuttontext'] = 'Copy LinkedIn article';
$string['copyconfirmation'] = 'Copied ✔';
$string['copyfailed'] = 'The text could not be copied: your browser blocked access to the clipboard. Select the text and copy it manually.';
$string['copytextlabel'] = 'Copy the generated text';
$string['description'] = 'Allows the user to share their certificate directly on LinkedIn.';
$string['errorcredits'] = 'Insufficient AI credits. Please visit <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Manage Credits</a> in the Datacurso Shop to allocate or purchase more credits. Or contact your administrator.';
$string['errorgeneric'] = 'An error occurred while generating the content. Please try again later.';
$string['errorlicense'] = 'Your license is not allowed to perform this request. Please manage your licenses and credits in <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Manage Credits</a> in the Datacurso Shop.';
$string['errorproviderdisabled'] = 'The AI assistant is not available because the Datacurso AI provider is disabled on this site. Please contact the site administrator.';
$string['eventaitextgenerated'] = 'AI post text generated';
$string['eventcertificateshared'] = 'Certificate shared on a social network';
$string['generating'] = 'Generating…';
$string['invalidcmid'] = 'The activity identifier of the request is not valid.';
$string['invalidsocialmedia'] = 'The requested social network is not supported by the assistant.';
$string['linkcertbuttontext'] = 'Share on LinkedIn';
$string['linktext'] = 'Certificate link';
$string['nocertificateissued'] = 'You need an issued certificate in this activity before you can generate a post text.';
$string['noissue'] = 'You do not have an issued certificate for this course yet.';
$string['notacertificateactivity'] = 'The requested activity is not a custom certificate.';
$string['nothingtoshare'] = 'There is nothing to share yet for this certificate.';
$string['organizationid'] = 'LinkedIn organization ID';
$string['organizationid_desc'] = 'Numeric company/organization ID used by LinkedIn Add-to-profile. Leave empty to disable until configured.';
$string['organizationname'] = 'LinkedIn organization name';
$string['organizationname_desc'] = 'Name of the organization to display in LinkedIn. Must match exactly as it appears on LinkedIn. Leave empty to disable until configured.';
$string['pluginname'] = 'Share Certificate AI';
$string['popupblocked'] = 'Enable pop-ups to continue.';
$string['privacy:metadata'] = 'The Share Certificate AI plugin does not store any personal data in the site database. It sends data to external services, declared below, which include the pseudonym that the Datacurso AI Provider uses in place of the user ID.';
$string['privacy:metadata:aiservice'] = 'Certificate and course data sent to the Datacurso AI service to draft the social post text. Data Curso LLC processes this data on behalf of the site, under its data processing terms, through the Datacurso AI Provider. The service does not store the text of the request; the retention of the external language model provider follows its own terms. What is kept is linked to the user pseudonym: the limit counters until their window ends, the requests without a valid signature for 90 days, and the consumption detail, which loses the pseudonym at 90 days and is deleted at 400 days. The Datacurso AI Provider erases and exports these records through the Moodle Privacy API. The credit ledger of the licence shop is kept while the licence exists; its access or erasure is requested from Datacurso support at https://shop.datacurso.com. The user pseudonym is the same one the Datacurso AI Provider uses for every Datacurso AI plugin, so access and erasure requests identify the user through that same pseudonym.';
$string['privacy:metadata:aiservice:certname'] = 'The name of the certificate the post is written about.';
$string['privacy:metadata:aiservice:coursename'] = 'The name of the course the certificate belongs to.';
$string['privacy:metadata:aiservice:lang'] = 'The language of the user requesting the generation, so the text is written in it.';
$string['privacy:metadata:aiservice:organizationname'] = 'The name of the issuing organization configured by the site administrator.';
$string['privacy:metadata:aiservice:sitedata'] = 'The site identifier and site URL used to authorise the request.';
$string['privacy:metadata:aiservice:socialmedia'] = 'The social network the post is written for, chosen by the user.';
$string['privacy:metadata:aiservice:userid'] = 'A pseudonymous, site-scoped token derived from the ID of the user requesting the generation. The Datacurso AI Provider puts it in place of the Moodle user ID before the request leaves the site, so the raw ID is never sent. It is the same pseudonym that the Datacurso AI Provider uses for every Datacurso AI plugin.';
$string['privacy:metadata:linkedin'] = 'Credential data sent to LinkedIn when the user shares the certificate on their profile. The data travels only when the user opens the share link, and LinkedIn becomes the controller of what the user adds to their profile. It is kept by LinkedIn while the user keeps it on the profile, under the LinkedIn privacy policy, and the user can remove it at any time. Requests for access or erasure go to LinkedIn through its privacy policy at https://www.linkedin.com/legal/privacy-policy.';
$string['privacy:metadata:linkedin:certificationname'] = 'The name of the certification added to the LinkedIn profile.';
$string['privacy:metadata:linkedin:credentialcode'] = 'The credential code of the certificate issue.';
$string['privacy:metadata:linkedin:expirationdate'] = 'The month and year the certificate expires, when it has an expiration date.';
$string['privacy:metadata:linkedin:issuedate'] = 'The month and year the certificate was issued.';
$string['privacy:metadata:linkedin:organizationid'] = 'The numeric LinkedIn organization identifier configured by the site administrator.';
$string['privacy:metadata:linkedin:verificationlink'] = 'The public verification link of the certificate.';
$string['providerlimit_active'] = 'The Datacurso AI Provider limits this plugin to {$a->limit} credits per user every {$a->window}.';
$string['providerlimit_assistantoff'] = 'The AI assistant is off, so no generation can spend AI credits. When it is on, the Datacurso AI services limit each user to 5 requests per hour by default.';
$string['providerlimit_configure'] = 'Configure the provider usage limit';
$string['providerlimit_creditonly'] = 'The credit limit counts credits only after the AI has answered, so several requests sent at the same time by one user can all be accepted and exceed it. The installed Datacurso AI Provider does not have the request limit, which the service counts before generating: update it to 1.10.3 or later.';
$string['providerlimit_creditonly_title'] = 'Simultaneous requests can exceed the credit limit';
$string['providerlimit_missing'] = 'The installed Datacurso AI Provider does not have the request limit enforced by the service. Every generation spends AI credits of the licence and a user with an issued certificate can call the generation web service directly and repeatedly. Update the provider to 1.10.3 or later.';
$string['providerlimit_missing_title'] = 'AI credits are not protected';
$string['providerlimit_notice'] = 'Usage limit of the AI assistant';
$string['providerlimit_requests_active'] = 'The Datacurso AI services limit this plugin to {$a->limit} requests per user every {$a->window}. Each request is counted before anything is generated.';
$string['sharecompleted'] = 'LinkedIn share completed.';
$string['shareinstruction'] = 'Celebrate your achievement! Click below to showcase your certificate on LinkedIn and let your network know about your success:';
$string['sharenowavailable'] = 'Your certificate has been issued, so you can now share it on LinkedIn.';
$string['sharesubtitle'] = 'We’ll post a verifiable link to your certificate.';
$string['sharetitle'] = 'Share your achievement on LinkedIn';
$string['socialcert:useaiassistant'] = 'Use the AI assistant to draft the text of the post';
$string['socialcert:viewsharepanel'] = 'View the panel to share the certificate on social networks';
$string['verifywarning'] = 'Certificate verification is disabled, so the link published on LinkedIn will not be verifiable by third parties.';
$string['whatsharelabel'] = 'What do we share?';
