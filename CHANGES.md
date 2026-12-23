## [2.0.3] - 2026-12-23

**Compatibility note:** This version is compatible from **Moodle 5.0** to **Moodle 5.3**.

Brings release 1.1.12 of the Moodle 4.5 line to the Moodle 5.0 to 5.3 line.

Request limit v2, privacy fixes and clearer messages when the AI usage limit is reached. The AI provider now words the refusals in plain language and tells the moment to try again as "today at 9:03 PM", "tomorrow at 8:00 AM" or "on Monday 21 December at 8:00 AM", in the time zone and language of the user, without the year.

### 🐞 Fixed

- The settings notice, the security check, the description of the assistant switch and the README no longer say that the request limit can be turned off or that it is counted in Moodle (SOCIALCERT-SEC-002-RESIDUAL-002). The AI service keeps its default of 5 requests per user per hour in force when the limit is switched off or loosened in Moodle, and the notice and the check now name the limit that really applies. With a Datacurso AI Provider earlier than 2.5.1 they ask to update it. In the seven language packs (`tests/local/provider_limit_test.php`, `tests/check/providerratelimit_test.php`, `tests/plugin_compliance_test.php`)
- The privacy declaration of the Datacurso AI service states the periods the services apply and that the Datacurso AI Provider erases and exports the records through the Privacy API (SOCIALCERT-PRIV-002-RESIDUAL-001). It no longer gives a period for the logs of the language model provider, which cannot be verified. In the seven language packs (`tests/privacy_provider_test.php`)
- The privacy declaration of the Datacurso AI service matches what is sent: it no longer says that the time zone is sent (the AI Provider adds it only on routes this plugin does not use) and it declares the user language and the chosen social network, in every language pack (`tests/external_ai_helper_test.php`)

### 🔧 Changed

- The refusal of an unavailable request counter reaches the panel under the code `request_limit_unavailable` (the provider raises it as a generic HTTP error), so the learner sees the provider message instead of the generic error (`external_ai_helper_test::test_request_counter_unavailable_reaches_the_panel_with_its_code_and_message`)
- The assistant panel shows the message of the AI Provider as it comes for the refusals of the request limit it did not list before: license over its site limit, request counter unavailable and signature not accepted. Before, the learner saw the generic error.
- The request limit is no longer counted in Moodle: the Datacurso services count it in one single counter and the plugin only reads the limit the provider registers (`provider_limit::get_request_limit()`), so the security check and the settings notice keep working with the provider that removes the local counter.
- The AI assistant relies on the request limit of the Datacurso AI Provider, which is now on by default with a documented value of 5 requests per user per hour (SOCIALCERT-SEC-002-RESIDUAL-002). A site that never configured the limit does not get an error: the default applies, and an administrator can only make it stricter on the provider settings page of this plugin. The settings notice and the security check only inform and never block the assistant; their texts and the README state the default. New tests cover that an unconfigured site is not refused and that request N+1 of one user is refused before the AI client is contacted, with the retry time (`tests/external_ai_helper_request_limit_test.php`)
- SOCIALCERT-PRIV-002: the privacy reason no longer says that the plugin stores no personal data without qualification; it states that nothing is stored in the site database and that the pseudonym used by the Datacurso AI Provider is sent to the external service. The declaration of the Datacurso AI service and of its user identifier now state that this is the same pseudonym the Datacurso AI Provider uses for every Datacurso AI plugin and that access and erasure requests identify the user through it. Translated in the seven language packs (`tests/privacy_provider_test.php`)

- Requires `aiprovider_datacurso` 2026121801 (release 2.5.1).

## [2.0.2] - 2026-12-01

**Compatibility note:** This version is compatible from **Moodle 5.0** to **Moodle 5.3**.

### 🔧 Changed

- When the Datacurso AI provider is disabled, the assistant card tells the learner that the AI assistant is not available because the provider is disabled on the site and asks them to contact the site administrator, instead of the generic "try again later" message. The web service `local_socialcert_get_ai_response` returns the new string `errorproviderdisabled` with the code `providerdisabled`, also when the provider reports that no enabled instance exists (`instance_disabled`), translated in the seven language packs (`tests/external_ai_helper_test.php`)

## [2.0.1] - 2026-11-30

**Compatibility note:** This version is compatible from **Moodle 5.0** to **Moodle 5.3**.

### 🔧 Changed

- The 1.1.9 and 1.1.10 changes of the Moodle 4.5 line are brought to the Moodle 5.0–5.3 line
- The settings notice **Usage limit of the AI assistant** and the security check **Usage limit of the Share Certificate AI assistant** report the per user request limit of the Datacurso AI Provider as well as its credit limit. While the assistant is on: green (OK) when the request limit is on, naming both limits when both are on; amber (warning) when only the credit limit is on, because simultaneous requests can exceed it; red (error) when neither is on. The strings are translated in the seven language packs (`tests/plugin_compliance_test.php`, `tests/check/providerratelimit_test.php`)
- The links of the notice and of the check point to the settings page of this plugin in the provider (`/ai/provider/datacurso/admin/plugin_settings.php?component=local_socialcert`), as on the Moodle 4.5 line. It has the credit limit and the request limit; the provider keeps their values in its instance config on Moodle 5.x, and this plugin still reads them through the provider API, so the notice and the check keep reporting the same state. The limits are read from the enabled provider instance, so they no longer fail on Moodle 5.x, where the provider needs its instance to read the credit limit
- Requires `aiprovider_datacurso` 2026113000, the version of the provider's Moodle 5.0–5.3 line (2.4.0) that adds the request limit
- SOCIALCERT-PRIV-002: the privacy declaration of each external destination now states who is responsible for the data, how long it is kept and the channel to ask for access or erasure, in the seven language packs. Datacurso AI service: Data Curso LLC processes the data on behalf of the site; the service does not store the request text, its logs are deleted on every service update, the language model provider keeps logs for about 55 days and does not train on them, and the credit consumption linked to the user pseudonym is kept while the site license exists; access and erasure through Datacurso support. LinkedIn: LinkedIn is the controller of what the user adds to the profile and keeps it while the user keeps it there; access and erasure through the LinkedIn privacy policy (`tests/privacy_provider_test.php`)
- The user identifier declared for the Datacurso AI service is the site-scoped pseudonym that the Datacurso AI Provider sends in place of the Moodle user ID, no longer described as the numeric user identifier

### 🛡️ Fixed

- SOCIALCERT-SEC-002-RESIDUAL-001: simultaneous requests of one student could exceed the credit limit, because the remote service counts credits only after the AI answers. The provider now enforces a per user request limit in Moodle, under a lock, before the request leaves; this plugin reads it through `provider_limit::get_request_limit()` (`tests/local/provider_limit_test.php`) and asks the administrator to enable it. The plugin still applies no limit of its own (`tests/external_ai_helper_no_local_limit_test.php`)

## [2.0.0] - 2026-11-12

**Compatibility note:** This version is compatible from **Moodle 5.0** to **Moodle 5.3**.

### 🔧 Changed

- The 1.1.6, 1.1.7 and 1.1.8 changes of the Moodle 4.5 line are brought to the Moodle 5.0–5.3 line
- Require aiprovider_datacurso 2026110900, from the provider's Moodle 5.0–5.3 line
- `$plugin->supported` narrowed to `[500, 503]` and `$plugin->requires` raised to Moodle 5.0, because Moodle 4.5 is served by `MOODLE_405_STABLE` and Workplace 4.5 by `WORKPLACE_405_STABLE`
- README prerequisites list Moodle 5.0 to 5.3
- Continuous integration runs on Jenkins only, against Moodle 5.3 (mariadb)

## [1.1.8] - 2026-11-11

**Compatibility note:** This version is compatible from **Moodle 4.5** to **Moodle 5.3**.

This version removes the local usage limit of the AI assistant that 1.1.7 added for SOCIALCERT-SEC-002. The usage limit is the per plugin limit of the Datacurso AI Provider, which the provider enforces per user for every plugin that depends on it and which an administrator must enable; the plugin now reports, in its settings page and in the security checks of the site, whether that limit is on.

### 🚀 Added

- Notice **Usage limit of the AI assistant** in the plugin settings page, right above the **Enable AI assistant** switch: red, with a button to the provider configuration, while the assistant is on and the per plugin usage limit of the Datacurso AI Provider is off for this plugin; green with the limit and its window while both are on; an informational note while the assistant is off. It reads the provider state on every load of the page (`tests/plugin_compliance_test.php`)
- Security check **Usage limit of the Share Certificate AI assistant** in Site administration > Reports > Security checks: error while the assistant is on and the provider limit is off, OK otherwise, with a link to the provider configuration (`tests/check/providerratelimit_test.php`)

### 🔧 Changed

- The description of the **Enable AI assistant** setting names the credit cost of each generation and the dependency on the provider usage limit, in the seven language packs

### 🗑️ Removed

- SOCIALCERT-SEC-002: the per user hourly limit of the web service `local_socialcert_get_ai_response` added in 1.1.7. Every call that passes the business checks of the function reaches the provider; the setting **AI requests limit per user per hour** (`airatelimit`) is removed from the settings page and deleted from the stored configuration on upgrade, together with the strings `airatelimit`, `airatelimit_desc`, `error_ratelimit_busy` and `error_ratelimit_exceeded`. A test pins that consecutive calls of one user are not refused by the plugin (`tests/external_ai_helper_no_local_limit_test.php`); the limit test of 1.1.7 is deleted. The message of the provider limit is still shown in the assistant card
- The `.github` directory, with the GitHub Actions CI workflow: continuous integration runs on Jenkins, the only status check required to merge into `main`. The workflow guard test (`tests/ci/workflow_security_test.php`) stays and skips its file checks while no workflow exists

## [1.1.7] - 2026-11-09

**Compatibility note:** This version is compatible from **Moodle 4.5** to **Moodle 5.3**.

This version closes the three findings of the Mindfree security report MFR-ZN624XJAL27LCFWPNQQYCB6T on version 1.1.4; versions 1.1.5 and 1.1.6 shipped before these fixes and do not include them. Each entry names the finding it closes and the automated test that backs it.

### 🚀 Added

- New setting **AI requests limit per user per hour** (`airatelimit`, default 10), with its description in the seven language packs and in the README

### 🔧 Changed

- The PHPUnit test of a missing provider licence key asserts the error code of the provider instead of its localized text, which changed in aiprovider_datacurso 1.6.4 (`tests/external_ai_helper_test.php`)

### 🔒 Security

- SOCIALCERT-SEC-001: remove the GitHub Actions workflow `moodle-release.yml`, which inserted the manually typed tag name into a shell step that had the moodle.org publishing token at hand. A guard test now fails if any workflow directly interpolates untrusted input into a `run` or `script` step, or exposes that token again; its docblock lists the indirect forms it does not cover (`tests/ci/workflow_security_test.php`). Publishing to the moodle.org directory becomes a manual step, described in `RELEASING.md`
- SOCIALCERT-SEC-002: the web service `local_socialcert_get_ai_response` spends one unit of a per user hourly quota, taken from the Moodle AI rate limiter under a per user lock, after every business check passes and before the provider is contacted. Calls over the limit are refused with `error_ratelimit_exceeded` and a message that names the limit; a call that cannot take the lock is refused with `error_ratelimit_busy` without spending the quota, which the assistant card shows as its generic "try again later" message (`tests/external_ai_helper_ratelimit_test.php`)

### 🐞 Fixed

- SOCIALCERT-PRIV-001: the privacy metadata of the LinkedIn destination now declares the expiration date that the "Add to profile" link carries when the certificate expires. A test builds the link with and without an expiration date and checks that every parameter it carries is declared with its language string (`tests/privacy_provider_test.php`)

## [1.1.6] - 2026-11-06

### 🔧 Changed

- Disable the whole plugin when it is disabled in the Datacurso AI provider (Site administration > AI > Datacurso plugins list): the share panel is not rendered and the web services (share state, share log and AI generation) reject every call with the provider message, which links an administrator to the provider plugins list
- Move the former "Enable AI to suggest post text" switch (`enableai`) to the Datacurso AI provider, which copies its value as the state of the whole plugin; the setting and its strings are removed from the plugin and the setting is deleted on upgrade
- Add the "Enable AI assistant" setting (`aiassistant_enabled`, on by default and switched on by the upgrade, so existing sites keep the assistant) to the plugin settings page: turning it off hides the AI card that writes the LinkedIn post, keeps the Share on LinkedIn option and makes the AI generation web service refuse with the new `aiassistantdisabled` error before contacting the AI service. It replaces the former `aidisabled` error, whose string is removed
- Require aiprovider_datacurso 2026110400

## [1.1.5] - 2026-11-04

**Compatibility note:** This version is compatible from **Moodle 4.5** to **Moodle 5.3**.

### 🔧 Changed

- Extend the supported range to Moodle 5.3

### 🐞 Fixed

- Read the time spent in the course through `\mod_customcert\service\certificate_time_service` when it exists, instead of `certificate::get_course_time()`, deprecated by mod_customcert for Moodle 5.2 and later; older releases keep using the static method (#11)
- Tell the user in the panel live region when copying the generated text fails, instead of failing silently (#13)
- Replace the "Get your certificate first" notice with the missing organization ID notice when the certificate is issued while the page is open and the LinkedIn organization ID is not configured (#14)
- Show the license message with the link to the Datacurso shop when the AI provider reports a missing license key (`licensekey_missing`), instead of the generic error (#15)

## [1.1.4] - 2026-10-02

**Compatibility note:** This version is compatible from **Moodle 4.5** to **Moodle 5.2**.

### 🔧 Changed

- Extend the supported range to Moodle 5.2
- Skip the PHPUnit tests that build a certificate activity with an explicit message when mod_customcert is not installed, instead of failing inside the data generator

### 🔒 Security

- Sanitize the error responses of the local_socialcert_get_ai_response web service: only the localized messages of the plugin and of the Datacurso AI provider reach the browser, every other failure (including PHP errors) is answered with the generic message of the plugin and kept in the developer debugging output
- Compute the inputs of the AI prompt (certificate, course and organization names) on the server, from the same source the assistant card renders, and accept only the social networks of an allowlist. The signature of the web service changes: the `body` parameter is removed and `socialmedia` is added (optional, defaults to `linkedin`); the function is now declared as a write function

## [1.1.3] - 2026-07-30

**Compatibility note:** This version is compatible from **Moodle 4.5** to **Moodle 5.2**.

### 🚀 Added

- Enable the share panel by itself once the certificate has been issued, so the student no longer has to reload the page after downloading it
- Render the AI assistant card as soon as the certificate is issued, so it no longer needs a manual page reload to appear either
- Add the local_socialcert_get_share_state web service, which reports the state of the panel for the user in session without creating any certificate issue, including the context of the assistant card while the assistant is really available
- Announce the newly available share action in the live region of the panel
- Add the local/socialcert:viewsharepanel and local/socialcert:useaiassistant capabilities, both at activity level and allowed by default only for the student archetype, so the share panel and the AI assistant can be restricted by role without changing who reaches them today
- Record the share of a credential and every successful AI generation in the logs of the platform, through the new certificate_shared and ai_text_generated events
- Add the local_socialcert_log_share web service, the write function the panel calls when it opens the LinkedIn window, which revalidates that the credential really was shareable before recording the event

### 🐞 Fixed

- Declare the privacy provider under the plugin namespace and publish the metadata of the data sent to the Datacurso AI service and to LinkedIn
- Stop building the LinkedIn share URL with a hardcoded fallback organization ID, so no credential is published attributed to a third party organization
- Require an issued certificate before offering the AI assistant in the panel
- Warn in the panel when the certificate verification settings prevent third parties from verifying the published link
- Revalidate the AI global setting, the certificate issue and the activity type in the web service before contacting the AI service
- Deliver the provider error code to the panel intact by declaring it as plain text instead of alphanumeric text
- Validate the page type before reading the course module in the footer callback, so no page of the site emits debugging notices
- Rename the misnamed French language file so the French pack loads
- Insert the AI response as text instead of markup, and rebuild the plugin messages from an allowed node list, so no remote content can run code in the browser
- Use the translatable string while the assistant is generating, and show the copy confirmation of the copy button
- Show the share panel only to users who can receive the certificate of the activity, so teachers and managers no longer get it in its error state below the issues report
- Keep the panel out of the intermediate pages of the activity, namely the required time notice and the issue deletion confirmation
- Name the action that enables the sharing in the notice shown while no certificate has been issued, and point at the missing organization ID of the site when the certificate is already issued, instead of showing the same text for both situations
- Stop double escaping the ampersand of certificate and course names, so the value that travels to LinkedIn and to the AI service is the readable text
- Show the real profile picture of the user in the post preview, and keep the generic silhouette only as the fallback
- Export the accessible names of the assistant and copy buttons, and turn the labels hardcoded in Spanish inside the templates into language strings
- Rewrite the Portuguese language pack, which carried most of its texts in French, including the title and the subtitle of the panel, the share button, the call to action of the assistant and the generic error message
- Complete the German, French, Portuguese, Indonesian and Russian packs, which were missing the strings added by the latest versions: the notices of the two disabled states, the verification warning, the availability announcement, the rejection messages of the service, the accessible names of the assistant, the names of the events, the names of the capabilities and the privacy metadata
- Declare the generic error message of the Russian pack under its real key, errorgeneric, instead of the unused error_generating_resource, and add the missing enableai and enableai_desc settings texts
- Add the missing ai_actioncall call to action of the Indonesian pack, and the missing copyarticlebuttontext and linktext strings of the Spanish pack
- Translate the English text left in Spanish in the noissue string of the English pack
- Translate the name of the plugin in the six languages that repeated the English name
- Drop the stylesheet callback registered against a hook class that does not exist in Moodle 4.5, and scope every rule of styles.css under the root class of the panel
- Send the expiry date of the credential to LinkedIn when the certificate carries an expiry element

### 🔧 Changed

- Move the AI assistant card to its own local_socialcert/ai_card template, rendered by the server and by the browser from the same single source of truth
- Move the expansion of the assistant card from an inline script in the template to the AMD module, delegated on the panel root
- Migrate the AI external function to the current external API namespace, so its tests no longer need process isolation

## [1.1.1] - 2026-04-23

### 🚀 Added

- Add LinkedIn Docs reference for organization ID (003e148)

### 🐞 Fixed

- Update verification URL in README and main_panel to use correct endpoint (962d67f)