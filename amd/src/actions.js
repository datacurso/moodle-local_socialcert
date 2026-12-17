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
 * @package
 * @copyright   2025 Manuel Bojaca <manuel@buendata.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Local SocialCert — frontend helpers.
 *
 * Responsibilities:
 * - Lightweight event delegation utility for click actions.
 * - Handlers for: opening external links, copying generated text, and AI “typewriter” effect.
 * - Triggering the AI request and streaming the response into the DOM.
 * - Public API: { init, register, runAiHandler, typewriter }.
 *
 * Notes:
 * - This module is loaded via $PAGE->requires->js_call_amd('local_socialcert/actions', 'init').
 * - The HTML is rendered by the Mustache template and provides the data-* hooks.
 * - The assistant card is the local_socialcert/ai_card template. When the state web service
 *   reports the assistant as newly available, this module renders that very same template through
 *   core/templates, so the markup of the card has a single source of truth and is never rebuilt
 *   here. Everything else (opening the card included) is delegated on the panel root, so it works
 *   the same for the card rendered by the server and for the card added afterwards.
 *
 * Security model for the AI card output:
 * - Remote content (the AI service reply and any provider supplied message) is ALWAYS inserted
 *   as text nodes. It never reaches innerHTML, so markup in it cannot create elements and cannot
 *   register event handlers.
 * - Plugin owned messages (the credits / license / generic lang strings, which legitimately carry
 *   a link to the Datacurso shop) travel through a separate rendering path that rebuilds the DOM
 *   from an allowlist: text nodes plus <a> elements with an http(s) href. Nothing else survives.
 * - The two paths are selected by the ORIGIN of the string, never by sniffing its content.
 */

import {get_string as getString} from 'core/str';
import Ajax from 'core/ajax';
import Templates from 'core/templates';

/* ============================================================================
 * Action registry
 * ==========================================================================*/

/**
 * Action registry mapping: actionName -> handler(event, element).
 * Handlers are registered once in {@link init} and invoked via delegation.
 * @type {Map<string, Function>}
 */
const registry = new Map();

/* ============================================================================
 * Event delegation
 * ==========================================================================*/

/**
 * Simple event delegation helper.
 * Listens on a root element and, when the event target or an ancestor matches
 * the selector, calls the provided handler with the matched element.
 *
 * @param {HTMLElement} root   Root container where the listener is attached.
 * @param {string} selector    CSS selector to match using Element.closest().
 * @param {string} type        Event type (e.g., "click").
 * @param {(ev: Event, el: HTMLElement) => void} handler  Callback invoked with the event and the matched element.
 * @returns {void}
 */
function on(root, selector, type, handler) {
  root.addEventListener(type, (ev) => {
    const origin = /** @type {Element} */(ev.target instanceof Element ? ev.target : root);
    const target = origin.closest(selector);
    if (!target || !root.contains(target)) {
      return;
    }
    handler(ev, /** @type {HTMLElement} */(target));
  });
}

/* ============================================================================
 * Button labels (localised)
 * ==========================================================================*/

/**
 * Monotonic token per button, used to discard stale asynchronous label updates.
 * @type {WeakMap<HTMLElement, number>}
 */
const labelTokens = new WeakMap();

/**
 * Bumps and returns the label token of a button.
 *
 * @param {HTMLElement} btn Button being relabelled.
 * @returns {number} The new token value.
 */
function nextLabelToken(btn) {
  const token = (labelTokens.get(btn) || 0) + 1;
  labelTokens.set(btn, token);
  return token;
}

/**
 * Replaces a button label with a localised local_socialcert string.
 *
 * get_string() returns a promise, so it must be awaited: assigning the promise itself to
 * textContent would print "[object Promise]". A token guard discards a late resolution when a
 * newer label change was requested in the meantime.
 *
 * @param {HTMLElement} btn Button whose label must be replaced.
 * @param {string} key Lang string key inside the local_socialcert component.
 * @returns {Promise<void>} Resolves once the label has been applied or discarded.
 */
async function setButtonLabel(btn, key) {
  const token = nextLabelToken(btn);
  let label;

  try {
    label = await getString(key, 'local_socialcert');
  } catch (e) {
    // Keep the current label when the string cannot be fetched.
    return;
  }

  if (labelTokens.get(btn) !== token) {
    return;
  }

  btn.textContent = label;
}

/**
 * Restores a previously captured plain text label, cancelling any pending async label update.
 *
 * @param {HTMLElement} btn Button whose label must be restored.
 * @param {string} label Label captured before the asynchronous work started.
 * @returns {void}
 */
function restoreButtonLabel(btn, label) {
  nextLabelToken(btn);
  btn.textContent = label;
}

/* ============================================================================
 * Handlers: open link / copy to clipboard
 * ==========================================================================*/

/**
 * Selector of the panel root, used to reach its live region from a delegated element.
 * @type {string}
 */
const PANEL_ROOT_SELECTOR = '.local-socialcert';

/**
 * Tells whether the handle returned by window.open() belongs to a window the user can actually see.
 *
 * A pop-up blocker either returns null or returns a handle that is already unusable, so both the
 * missing handle and the handle that cannot report its own state are treated as a block. Nothing
 * else can be inspected, because the opened window belongs to another origin.
 *
 * @param {?Window} popup Value returned by window.open().
 * @returns {boolean} True when the window was blocked.
 */
function isPopupBlocked(popup) {
  if (!popup) {
    return true;
  }

  try {
    if (typeof popup.closed === 'undefined' || popup.closed) {
      return true;
    }
  } catch (e) {
    // A handle that throws while being read is not a window the user can use.
    return true;
  }

  return false;
}

/**
 * Records in the platform logs that the user shared the credential of the certificate.
 *
 * The share happens entirely in the browser (a new window with the LinkedIn add-to-profile form),
 * so the server is never part of that navigation and this request is the only thing that can leave
 * a trace of the action. It is a write function of its own instead of the state function, which is
 * a read function called on every return to the page and would therefore record shares that never
 * happened.
 *
 * The request is fire and forget on purpose: the credential is already on its way to LinkedIn, so a
 * failure to write the log entry must never disturb the user.
 *
 * @param {?HTMLElement} root Panel root element, which carries the course module id.
 * @returns {void}
 */
function logShare(root) {
  const cmid = Number(root && root.dataset ? root.dataset.cmid : 0) || 0;

  if (cmid <= 0) {
    return;
  }

  Ajax.call([{
    methodname: 'local_socialcert_log_share',
    args: {cmid: cmid},
  }])[0].catch(() => {
    // Nothing to recover from: the share is not undone because its log entry could not be written.
  });
}

/**
 * Opens a link in a new tab (using element href or data-url), reports the result of the share in the
 * live region of the panel and briefly sets aria-busy for feedback.
 *
 * A successful open of the share call to action is also recorded in the logs of the platform, which
 * is the only moment the server can learn that the credential has been published.
 *
 * @param {MouseEvent} ev
 * @param {HTMLElement} el Element with an href or data-url attribute.
 * @returns {void}
 */
function handleOpenLink(ev, el) {

  ev.preventDefault();

  el.setAttribute('aria-busy', 'true');

  const url = el.getAttribute('href') || el.dataset.url;

  if (url) {
    // 'noopener' is deliberately NOT passed as a window feature: browsers return null whenever it
    // is present, so every share would look blocked and the confirmation could never be shown.
    // The opener reference is severed right after the window is obtained instead, which gives the
    // same isolation while keeping the handle that tells a real block apart from a share.
    const popup = window.open(url, '_blank');

    if (isPopupBlocked(popup)) {
      announce(el.closest(PANEL_ROOT_SELECTOR), 'popupblocked');
    } else {
      try {
        popup.opener = null;
      } catch (e) {
        // A window already navigated to another origin can refuse the assignment; nothing to do.
      }

      const root = el.closest(PANEL_ROOT_SELECTOR);

      announce(root, 'sharecompleted');

      // Only the share call to action publishes a credential, so no other open-link element of the
      // panel is ever recorded as a share.
      if (el.matches(SHARE_BUTTON_SELECTOR)) {
        logShare(root);
      }
    }
  }

  setTimeout(() => el.removeAttribute('aria-busy'), 300);
}

/**
 * Selector of the copy button rendered by the Mustache template.
 * @type {string}
 */
const COPY_BUTTON_SELECTOR = '[data-action="copy-html"]';

/**
 * Character used as the transient "copied" confirmation mark.
 * @type {string}
 */
const COPY_CONFIRMATION_MARK = '✔';

/**
 * Shows a transient confirmation mark inside the copy button and then restores its
 * original children (the icon markup) untouched.
 *
 * The previous implementation stored innerHTML and restored it through textContent, which
 * would have printed the raw SVG source. Detaching and re-attaching the real nodes keeps the
 * icon intact and avoids any HTML string round-trip.
 *
 * @param {HTMLElement} btn Copy button to decorate.
 * @param {number} [delayMs] How long the confirmation stays visible, in milliseconds.
 * @returns {void}
 */
function showCopyConfirmation(btn, delayMs) {
  const originalChildren = document.createDocumentFragment();
  while (btn.firstChild) {
    originalChildren.appendChild(btn.firstChild);
  }

  btn.textContent = COPY_CONFIRMATION_MARK;

  setTimeout(() => {
    btn.textContent = '';
    btn.appendChild(originalChildren);
  }, delayMs || 1200);
}

/**
 * Copies the content of a target node to the clipboard.
 * - data-target: selector pointing to the container (e.g., "#ai-response").
 * - data-copy: "text" (default) or "html".
 *   - In both modes, temporary caret spans (.lsc-caret) are removed before copying.
 *
 * @param {MouseEvent} _ev
 * @param {HTMLElement} el Button element with data-target (and optional data-copy).
 * @returns {void}
 */
async function handleCopyHtml(_ev, el) {
  const sel = el.dataset.target || '';
  const node = sel ? document.querySelector(sel) : null;
  if (!node) {
    return;
  }

  const clone = node.cloneNode(true);
  const carets = clone.querySelectorAll('.lsc-caret');
  carets.forEach(c => c.remove());

  const mode = (el.dataset.copy === 'html') ? 'html' : 'text';
  const content = (mode === 'html')
    ? clone.innerHTML
    : (clone.innerText || clone.textContent || '');

  // The Clipboard API is missing outside secure contexts, which is a failure the user must hear too.
  if (!navigator.clipboard) {
    announce(el.closest(PANEL_ROOT_SELECTOR), 'copyfailed');
    return;
  }

  navigator.clipboard.writeText(content)
    .then(() => {

      // The delegated element IS the copy button, so looking for a descendant never matched it.
      const btn = el.matches(COPY_BUTTON_SELECTOR)
        ? el
        : el.querySelector(COPY_BUTTON_SELECTOR);

      if (!btn) {
 return;
}

      showCopyConfirmation(btn);
      return;
    })
    .catch(() => {
      // Clipboard permission denied or unavailable: tell the user, so the click is not silently lost.
      announce(el.closest(PANEL_ROOT_SELECTOR), 'copyfailed');
    });
}

/* ============================================================================
 * Typewriter (stream mock) utilities
 * ==========================================================================*/

/**
 * Inserts a visual caret at the end of the target element and returns it.
 * Used to simulate live typing.
 *
 * @param {HTMLElement} el Target container where the caret is appended.
 * @returns {HTMLSpanElement} The inserted <span> with class "lsc-caret".
 */
function addCaret(el) {
  const caret = document.createElement('span');
  caret.className = 'lsc-caret';
  caret.textContent = ' ';
  el.appendChild(caret);
  return caret;
}

/**
 * Removes the visual caret (if present) from a given element.
 *
 * @param {HTMLElement} el Container to clean up.
 * @returns {void}
 */
function removeCaret(el) {
  const caret = el.querySelector('.lsc-caret');
  if (caret) {
 caret.remove();
}
}


/**
 * Error codes of the AI provider that mean the licence has no AI credits left.
 *
 * They are the exception codes thrown by aiprovider_datacurso, which the
 * local_socialcert_get_ai_response web service forwards untouched in its errorcode field.
 * @type {string[]}
 */
const CREDITS_ERROR_CODES = ['notenoughtokens'];

/**
 * Error codes of the AI provider whose message is written for the learner and is shown as it comes.
 *
 * They are the codes of the refusals of the request limit of the services (rate limit with the retry time, request
 * already running, license over its site limit, request counter unavailable, signature not accepted).
 * @type {string[]}
 */
const PROVIDER_MESSAGE_ERRORCODES = [
  'error_ratelimit_exceeded',
  'error_request_in_progress',
  'request_site_limit_reached',
  'request_limit_unavailable',
  'request_signature_invalid',
];

/**
 * Error codes of the AI provider that mean the licence is not allowed to generate.
 *
 * 'forbidden' (unknown rejection of the licence) and 'invalidlicensekey' (expired or invalid key)
 * join 'license_not_allowed' because their own messages talk about the licence and point at the
 * credits manager of the shop, which is exactly what the licence message of the panel says.
 * 'licensekey_missing' (no key configured in the provider) is a licence problem as well, and the
 * shop is where the key is obtained, so it gets the same message instead of the generic one.
 * @type {string[]}
 */
const LICENSE_ERROR_CODES = ['license_not_allowed', 'forbidden', 'invalidlicensekey', 'licensekey_missing'];

/**
 * Maps an error reported by the backend to a plugin lang key.
 *
 * Classification is done by the error CODE, never by the message: the provider already localises
 * its message to the language of the user, so matching English literals against it only ever
 * worked with the interface in English and every other language fell back to the generic error.
 *
 * The text comparison is kept afterwards ONLY as a backup, for the case where the provider reports
 * no code at all. It cannot make the result worse: a translated message simply matches nothing and
 * the generic key is returned, exactly as before.
 *
 * @param {string} errorcode - Moodle exception code forwarded by the web service (may be empty).
 * @param {string} message - Error text returned by the service, already localised (may include HTML).
 * @param {string[]} errors - Array of lang keys in the order:
 *   [0] = key for insufficient credits (e.g., "errorcredits"),
 *   [1] = key for not-allowed license (e.g., "errorlicense"),
 *   [2] = generic key (e.g., "errorgeneric").
 * @returns {string} The corresponding lang key.
 */
function mapErrorToLangKey(errorcode, message, errors) {
  const code = String(errorcode || '').trim();

  if (CREDITS_ERROR_CODES.indexOf(code) !== -1) {
    return errors[0];
  }

  if (LICENSE_ERROR_CODES.indexOf(code) !== -1) {
    return errors[1];
  }

  const msg = String(message || '').toLowerCase();

  if (msg.includes('insufficient ai credits')) {
    return errors[0];
  }

  if (
    msg.includes('your license is not allowed') ||
    msg.includes('manage credits')
  ) {
    return errors[1];
  }

  return errors[2];
}

/**
 * Tracks active streams per target so we can stop/replace them.
 * @type {WeakMap<HTMLElement, {stop: Function}>}
 */
const streams = new WeakMap();

/* ============================================================================
 * Safe rendering of plugin owned messages
 * ==========================================================================*/

/**
 * URL protocols accepted for links rendered from plugin owned messages.
 * @type {string[]}
 */
const ALLOWED_LINK_PROTOCOLS = ['http:', 'https:'];

/**
 * Elements whose whole subtree is discarded while rebuilding a plugin owned message.
 * Their text content is intentionally NOT preserved.
 * @type {string[]}
 */
const DISCARDED_ELEMENTS = ['SCRIPT', 'STYLE', 'TEMPLATE', 'IFRAME', 'OBJECT', 'EMBED', 'NOSCRIPT'];

/**
 * Builds a brand new anchor for a link found in a plugin owned message.
 *
 * Only the href is carried over, and only when it resolves to an http(s) URL. Every other
 * attribute of the parsed anchor (including any event handler) is dropped, because the returned
 * element is created from scratch instead of being imported from the parsed tree.
 *
 * @param {Element} source Anchor element coming from the inert parsed document.
 * @returns {HTMLElement} A new <a> element, or a plain <span> when the href is not allowed.
 */
function buildSafeAnchor(source) {
  const href = source.getAttribute('href') || '';
  let url = null;

  try {
    url = new URL(href, window.location.href);
  } catch (e) {
    url = null;
  }

  if (!url || ALLOWED_LINK_PROTOCOLS.indexOf(url.protocol) === -1) {
    return document.createElement('span');
  }

  const anchor = document.createElement('a');
  anchor.setAttribute('href', url.href);
  anchor.setAttribute('target', '_blank');
  anchor.setAttribute('rel', 'noopener noreferrer');

  return anchor;
}

/**
 * Copies an inert node tree into a live destination keeping only an allowlist of nodes.
 *
 * Text nodes are recreated with document.createTextNode(). Anchors are recreated by
 * {@link buildSafeAnchor}. Any other element is skipped and only its textual content is kept,
 * except for the elements listed in {@link DISCARDED_ELEMENTS}, which are dropped entirely.
 * No node from the parsed document is ever adopted into the live document.
 *
 * @param {Node} source Node belonging to the inert parsed document.
 * @param {Node} destination Live node (element or fragment) receiving the rebuilt copy.
 * @returns {void}
 */
function appendAllowedNodes(source, destination) {
  Array.prototype.forEach.call(source.childNodes, (child) => {
    if (child.nodeType === Node.TEXT_NODE) {
      destination.appendChild(document.createTextNode(child.nodeValue));
      return;
    }

    if (child.nodeType !== Node.ELEMENT_NODE) {
      return;
    }

    const tag = String(child.tagName || '').toUpperCase();

    if (DISCARDED_ELEMENTS.indexOf(tag) !== -1) {
      return;
    }

    if (tag === 'A' && child.namespaceURI === 'http://www.w3.org/1999/xhtml') {
      const anchor = buildSafeAnchor(child);
      appendAllowedNodes(child, anchor);
      destination.appendChild(anchor);
      return;
    }

    if (tag === 'BR') {
      destination.appendChild(document.createElement('br'));
      return;
    }

    // Unknown element: keep its readable content, throw the element away.
    appendAllowedNodes(child, destination);
  });
}

/**
 * Renders a plugin owned message (a local_socialcert lang string) into an element.
 *
 * This path exists so the credits and license errors keep their clickable link to the shop.
 * It MUST only ever receive strings produced by this plugin; remote content goes through
 * {@link typewriter}, which is text only.
 *
 * The message is parsed with DOMParser into an inert document (no browsing context, so no
 * script runs and no resource is fetched there) and then rebuilt node by node from the
 * allowlist, so the live DOM only receives nodes created by this module.
 *
 * @param {HTMLElement} el Target element that receives the message.
 * @param {string} message Plugin owned message, possibly containing a single <a> link.
 * @returns {void}
 */
function renderPluginMessage(el, message) {
  const parsed = new DOMParser().parseFromString(String(message || ''), 'text/html');
  const fragment = document.createDocumentFragment();

  appendAllowedNodes(parsed.body, fragment);

  el.textContent = '';
  el.appendChild(fragment);
}

/**
 * Streams text into an element in "char" or "word" units with a configurable delay.
 *
 * The text is always inserted as TEXT, never as HTML: every unit is appended with
 * insertAdjacentText(), so markup contained in the value is displayed literally and can never
 * create elements nor register event handlers. This is the only path used for remote content.
 *
 * @param {HTMLElement} el   Target element to receive the text.
 * @param {string} text      Full text to stream. Treated as untrusted plain text.
 * @param {'char'|'word'} mode Unit size used while streaming.
 * @param {number} speedMs   Interval between units (ms).
 * @returns {{stop: Function, done: Promise<void>}} Control handle with a stop() method and a completion promise.
 */
export function typewriter(el, text, mode, speedMs) {
  const source = (text === null || text === undefined) ? '' : String(text);
  const caret = addCaret(el);
  const units = mode === 'char' ? source.split('') : source.split(/\s+/);
  let i = 0;
  let stopped = false;
  el.textContent = '';
  el.appendChild(caret);

  const done = new Promise((resolve) => {
    const timer = setInterval(() => {
      if (stopped) {
        clearInterval(timer);
        removeCaret(el);
        resolve();
        return;
      }
      if (i >= units.length) {
        clearInterval(timer);
        removeCaret(el);
        resolve();
        return;
      }
      const chunk = units[i++];
      caret.insertAdjacentText('beforebegin', mode === 'word' ? (chunk + ' ') : chunk);
    }, Math.max(10, speedMs || 30));
    streams.set(el, {stop: () => {
 stopped = true;
}});
  });

  return {stop() {
 const s = streams.get(el); if (s) {
 s.stop(); streams.delete(el);
}
}, done};
}

/* ============================================================================
 * AI request
 * ==========================================================================*/

/**
 * Fetches an AI-generated response for the certificate of the user in session using the
 * `local_socialcert_get_ai_response` web service.
 *
 * The browser only names the activity and the social network: the inputs of the prompt
 * (certificate, course and organization names) are computed by the server from the activity and
 * the user in session, so nothing shown in the card travels back in the request.
 *
 * @function ai_response
 * @async
 * @param {string} socialmedia Target social network, lower case (e.g., "linkedin").
 * @param {string[]} errorarray - Array of lang keys in the order:
 * @param {number} cmid - Course module ID.
 * @returns {Promise<{fulltext: string, done: boolean, plugintext: boolean}>} Resolves to the text to display,
 *   whether the generation succeeded, and whether the text is a plugin owned message (plugintext) or
 *   remote content that must be rendered as plain text.
 * @throws {SyntaxError} If the backend JSON is invalid.
 * @throws {Error} If the AJAX call fails (also reported via Notification.exception).
 *
 * @example
 * ai_response("linkedin", [creditsKey, licenseKey, genericKey], 42)
 *   .then(reply => console.log("AI reply:", reply))
 *   .catch(err => console.error("AI error:", err));
 */
function ai_response(socialmedia, errorarray, cmid) {

  return new Promise((resolve) => {
    Ajax.call([{
      methodname: 'local_socialcert_get_ai_response',
      args: {
        cmid: cmid,
        socialmedia: socialmedia,
      },
    }])[0].then((response) => {
      if (response.json) {
        const parsed = JSON.parse(response.json);
        // Remote content: rendered as plain text only.
        return resolve({fulltext: parsed.reply, done: true, plugintext: false});
      } else {
        // The provider already returns a clear, localized message for the rate limit (with the retry
        // time), for a request that is still running, for a license over its site limit, for an
        // unavailable request counter and for a refused signature, so show it as-is instead of the
        // generic fallback. It still comes from the remote provider, so it is rendered as plain text.
        const providermessage = PROVIDER_MESSAGE_ERRORCODES.includes(response.errorcode);
        if (providermessage && response.message) {
          return resolve({fulltext: response.message, done: false, plugintext: false});
        }
        // A disabled provider comes with the plugin's own message for the learner (contact the
        // site administrator), which says more than the generic fallback.
        if (response.errorcode === 'providerdisabled' && response.message) {
          return resolve({fulltext: response.message, done: false, plugintext: true});
        }
        // Plugin owned lang string (credits / license / generic): may contain the shop link.
        const errormsg = mapErrorToLangKey(response.errorcode, response.message, errorarray);
        return resolve({fulltext: errormsg, done: false, plugintext: true});
      }
    }).catch(() => {
      return resolve({fulltext: errorarray[2], done: false, plugintext: true});
    });
  });
}

/* ============================================================================
 * Action: run AI
 * ==========================================================================*/

/**
 * Class used by Moodle to fold an element away (display: none), applied to the loading skeleton.
 * @type {string}
 */
const HIDDEN_CLASS = 'hidden';

/**
 * Selector of the wrapper that holds one assistant card, used to scope the lookups of its parts.
 * @type {string}
 */
const AI_WRAP_SELECTOR = '.lsc-response-wrap';

/**
 * Selector of the loading skeleton of the assistant card.
 * @type {string}
 */
const AI_SKELETON_SELECTOR = '.skeleton-card';

/**
 * Selector of the container of the copy button of the assistant card.
 * @type {string}
 */
const AI_COPY_CONTAINER_SELECTOR = '.bd-message__cn-copy';

/**
 * Finds a part of the assistant card the button belongs to.
 *
 * The lookup is scoped to the card of the pressed button, and only falls back to the DOM id the
 * template writes when the expected structure is not there, so a page rendering more than one
 * panel never drives the progress of the wrong card.
 *
 * @param {HTMLElement} btn Assistant button that was pressed.
 * @param {string} selector Selector of the part inside the card.
 * @param {string} fallbackid DOM id the template gives to that part.
 * @returns {?HTMLElement} The element, or null when the card does not expose it.
 */
function findCardElement(btn, selector, fallbackid) {
  const wrap = btn.closest(AI_WRAP_SELECTOR);
  const scoped = wrap ? wrap.querySelector(selector) : null;

  return scoped || document.getElementById(fallbackid);
}

/**
 * Shows the progress of a generation: the loading skeleton plus the spinner of the button.
 *
 * The skeleton is shown on EVERY generation. It used to be hidden when the first answer arrived and
 * never restored, so from the second press on nothing told the user that the request was running.
 *
 * The spinner state is the one styles.css draws with the loading ring of the button
 * (.ai-bar__button[aria-busy="true"]), which was never applied by this module.
 *
 * @param {HTMLElement} btn Assistant button that was pressed.
 * @param {?HTMLElement} loader Loading skeleton of the card.
 * @returns {void}
 */
function startAiProgress(btn, loader) {
  btn.setAttribute('aria-busy', 'true');

  if (!loader) {
    return;
  }

  loader.classList.remove(HIDDEN_CLASS);
  loader.setAttribute('aria-busy', 'true');
}

/**
 * Folds the loading skeleton away, right before the answer starts being written.
 *
 * @param {?HTMLElement} loader Loading skeleton of the card.
 * @returns {void}
 */
function hideAiSkeleton(loader) {
  if (!loader) {
    return;
  }

  loader.classList.add(HIDDEN_CLASS);
  loader.setAttribute('aria-busy', 'false');
}

/**
 * Stops the spinner of the assistant button, both when the generation ends and when it fails.
 *
 * @param {HTMLElement} btn Assistant button that was pressed.
 * @returns {void}
 */
function stopAiSpinner(btn) {
  btn.removeAttribute('aria-busy');
}

/**
 * Starts/stops the “AI” streaming flow.
 * Reads data attributes from the trigger button:
 *  - data-target: CSS selector for the output node.
 *  - data-mode: "char" | "word" (streaming unit).
 *  - data-speed: interval in ms.
 *
 * Also manages a loader, ARIA states, and reveals the Copy button when done.
 *
 * @param {number} cmid
 * @returns {(ev: MouseEvent, btn: HTMLElement) => void}
 */
export function runAiHandler(cmid) {
  return function(ev, btn) {
    ev.preventDefault();
    const sel = btn.dataset.target;
    let target = null;
    if (sel) {
      target = document.querySelector(sel);
    } else {
      const wrap = btn.closest(AI_WRAP_SELECTOR);
      target = wrap ? wrap.querySelector('.lsc-response') : null;
    }
    if (!target) {
 return;
}

    const loader = findCardElement(btn, AI_SKELETON_SELECTOR, 'ai-card');
    const copyBtn = findCardElement(btn, AI_COPY_CONTAINER_SELECTOR, 'copyBtn');

    if (streams.has(target)) {
      const s = streams.get(target);
      if (s && s.stop) {
 s.stop();
}
      btn.disabled = false;
      stopAiSpinner(btn);
      hideAiSkeleton(loader);
      setButtonLabel(btn, 'airesponsebtn');
      return;
    }

    const mode = (btn.dataset.mode === 'char') ? 'char' : 'word';
    const speed = parseInt(btn.dataset.speed || '40', 10);
    // The server validates the network against its allowlist of lower case identifiers.
    const socialmedia = (btn.dataset.socialmedia || 'linkedin').toLowerCase();
    const original = btn.textContent;
    btn.disabled = true;
    setButtonLabel(btn, 'generating');
    target.setAttribute('aria-busy', 'true');
    target.setAttribute('role', 'status');

    // Visible progress of THIS generation: skeleton restored and spinner of the button started.
    startAiProgress(btn, loader);

    const errorLicense = btn.dataset.errorlicense;
    const errorCredits = btn.dataset.errorcredits;
    const errorGeneric = btn.dataset.errorgeneric;
    const errorarray = [
      errorCredits,
      errorLicense,
      errorGeneric
    ];
    let streamtext = '';
    // True only when the text to display is a lang string owned by this plugin.
    let plugintext = false;

    if (copyBtn) {
      copyBtn.hidden = true;
    }

    ai_response(socialmedia, errorarray, cmid).then((response) => {
      streamtext = response.fulltext;
      plugintext = response.plugintext === true;
      if (response.done && copyBtn) {
 copyBtn.hidden = false;
}
      return;
    }).catch(() => {
      streamtext = errorGeneric;
      plugintext = true;
    }).finally(() => {
      // The answer is about to be written, so the waiting signal is folded away again.
      hideAiSkeleton(loader);

      if (plugintext) {
        // Plugin owned message: rebuilt from the allowlist so its shop link stays clickable.
        renderPluginMessage(target, streamtext);
        btn.disabled = false;
        stopAiSpinner(btn);
        restoreButtonLabel(btn, original);
        target.removeAttribute('aria-busy');
        streams.delete(target);
        return;
      }

      // Remote content: streamed as plain text, never as HTML.
      const stream = typewriter(target, streamtext, mode, speed);
      stream.done.then(() => {
        btn.disabled = false;
        stopAiSpinner(btn);
        restoreButtonLabel(btn, original);
        target.removeAttribute('aria-busy');
        streams.delete(target);
        return;
      }).catch(() => {
        // The completion promise never rejects; nothing to recover from.
      });
    });
  };
}


/* ============================================================================
 * AI assistant card
 * ==========================================================================*/

/**
 * Selector of the button that starts a generation, rendered by the card template.
 * @type {string}
 */
const AI_TRIGGER_SELECTOR = '[data-action="run-ai"]';

/**
 * Selector of the assistant card, used to know whether it already exists in the panel.
 * @type {string}
 */
const AI_CARD_SELECTOR = '[data-ai-composer]';

/**
 * Name of the template that owns the markup of the assistant card.
 * @type {string}
 */
const AI_CARD_TEMPLATE = 'local_socialcert/ai_card';

/**
 * Expands the assistant card the first time its button is pressed.
 *
 * This used to be an inline script inside the Mustache template, which bound a listener to the
 * button found at DOMContentLoaded and therefore never reached a card added to the page later.
 * Reacting to the delegated click on the panel root makes the behaviour identical for the card
 * rendered by the server and for the one rendered in the browser, and keeps the template free of
 * inline JavaScript as Moodle requires.
 *
 * The open state itself is the guard against opening twice: the card is only ever expanded, so a
 * bar already carrying the is-open class has nothing left to do.
 *
 * @param {HTMLElement} button Assistant button that was pressed.
 * @returns {void}
 */
function expandAiComposer(button) {
  const bar = button.closest('.ai-bar');
  if (!bar || bar.classList.contains('is-open')) {
    return;
  }

  const panel = bar.querySelector('.ai-bar__panel');
  if (!panel) {
    return;
  }

  bar.classList.add('is-open');

  // The panel grows from a height of 0, so the transition needs an explicit target height. Once
  // it is over the height becomes automatic, so the generated text can make the card grow.
  panel.style.height = panel.scrollHeight + 'px';
  panel.addEventListener('transitionend', () => {
    panel.style.height = 'auto';
    panel.removeAttribute('aria-hidden');
  }, {once: true});

  bar.scrollIntoView({behavior: 'smooth', block: 'start'});
}

/**
 * Adds the assistant card to the panel once the web service reports the assistant as available.
 *
 * The card is rendered from its own template with the context the server returns, so no markup is
 * duplicated here and no server value is ever assigned as HTML by this module.
 *
 * Nothing is rendered while the state does not report the assistant as available: the card may
 * never be offered without an issued certificate, and the generation is revalidated server side
 * anyway by local_socialcert_get_ai_response.
 *
 * @param {HTMLElement} root Panel root element.
 * @param {{enableai: boolean, aicard: Object}} state State reported by the web service.
 * @returns {Promise<void>} Resolves once the card has been added or discarded.
 */
async function renderAiCard(root, state) {
  if (state.enableai !== true || !state.aicard || root.querySelector(AI_CARD_SELECTOR)) {
    return;
  }

  let rendered = null;

  try {
    rendered = await Templates.renderForPromise(AI_CARD_TEMPLATE, state.aicard);
  } catch (e) {
    // The panel keeps working without the assistant; the next return to the page retries.
    return;
  }

  // The rendering is asynchronous, so the card could have been added in the meantime.
  if (root.querySelector(AI_CARD_SELECTOR)) {
    return;
  }

  Templates.appendNodeContents(root, rendered.html, rendered.js);
}

/* ============================================================================
 * Share panel state refresh
 * ==========================================================================*/

/**
 * Selector of the share call to action rendered by the Mustache template.
 * @type {string}
 */
const SHARE_BUTTON_SELECTOR = '.lsc-cta';

/**
 * Minimum delay between two state requests, in milliseconds.
 *
 * pageshow and visibilitychange can fire back to back for a single return to the page, so the
 * interval collapses them into one request.
 * @type {number}
 */
const REFRESH_MIN_INTERVAL_MS = 1000;

/**
 * True while a state request is in flight, so no second request is issued in parallel.
 * @type {boolean}
 */
let refreshing = false;

/**
 * Timestamp (ms) of the last state request issued by this module.
 * @type {number}
 */
let lastRefresh = 0;

/**
 * Whether the share button is currently rendered in its disabled state.
 *
 * @param {HTMLElement} button Share call to action.
 * @returns {boolean} True when the button cannot open the LinkedIn form.
 */
function isShareDisabled(button) {
  return button.classList.contains('disabled');
}

/**
 * Writes a localised message in the live region of the panel.
 *
 * The region already exists in the template, so screen readers announce the change of state
 * without moving the focus.
 *
 * @param {?HTMLElement} root Panel root element, when the caller could reach it.
 * @param {string} key Lang string key inside the local_socialcert component.
 * @returns {Promise<void>} Resolves once the message has been written or discarded.
 */
async function announce(root, key) {
  if (!root) {
    return;
  }

  const live = root.querySelector('.lsc-live');
  if (!live) {
    return;
  }

  try {
    live.textContent = await getString(key, 'local_socialcert');
  } catch (e) {
    // Nothing to announce when the string cannot be fetched.
  }
}

/**
 * Turns the disabled panel into the enabled one using the state reported by the web service.
 *
 * Every value coming from the server is applied as an attribute or as text, never as HTML, so a
 * value can neither create elements nor register event handlers.
 *
 * @param {HTMLElement} root Panel root element.
 * @param {HTMLElement} button Share call to action.
 * @param {{shareurl: string, network: string, verifywarning: string}} state State reported by the web service.
 * @returns {void}
 */
function enableSharePanel(root, button, state) {
  button.setAttribute('href', state.shareurl);
  button.setAttribute('target', '_blank');
  button.setAttribute('rel', 'noopener noreferrer');
  button.classList.remove('disabled');
  button.removeAttribute('aria-disabled');
  button.removeAttribute('tabindex');

  // The social network attribute is what gives the button the palette of the network.
  if (state.network) {
    root.setAttribute('data-network', state.network);
  }

  const error = root.querySelector('.lsc-error-message');
  if (error) {
    error.remove();
  }

  showVerifyWarning(root, state.verifywarning);
}

/**
 * Renders the verification warning of the enabled panel, when the server reports one.
 *
 * The message is a lang string of the plugin and is inserted as text, exactly where the template
 * renders it on the server: right before the live region of the panel.
 *
 * @param {HTMLElement} root Panel root element.
 * @param {string} message Warning reported by the web service, empty when there is nothing to warn.
 * @returns {void}
 */
function showVerifyWarning(root, message) {
  if (!message || root.querySelector('.lsc-warning-message')) {
    return;
  }

  const live = root.querySelector('.lsc-live');
  if (!live || !live.parentNode) {
    return;
  }

  const warning = document.createElement('div');
  warning.className = 'lsc-warning-message';
  warning.setAttribute('role', 'status');
  warning.textContent = message;

  live.parentNode.insertBefore(warning, live);
}

/**
 * Replaces the notice of the disabled panel with the one for a missing LinkedIn organization ID.
 *
 * It is the same lang string main_panel::export_for_template() picks once the issue exists, so the
 * panel refreshed in the browser says exactly what a reload would say.
 *
 * @param {HTMLElement} root Panel root element.
 * @returns {Promise<void>} Resolves once the notice has been replaced or discarded.
 */
async function showNoOrganizationNotice(root) {
  const notice = root.querySelector('.lsc-error-message');
  if (!notice) {
    return;
  }

  try {
    notice.textContent = await getString('certerrornoorg', 'local_socialcert');
  } catch (e) {
    // Keep the current notice when the string cannot be fetched.
  }
}

/**
 * Re-reads the state of the panel and enables it once the certificate has been issued.
 *
 * mod_customcert only records the issue when the certificate is downloaded, and the panel was
 * rendered before that happened, so the page restored from the browser cache still shows the
 * disabled button. Asking the server again is the only way to know without a manual reload.
 *
 * The assistant card is added in the same pass: it demands the very same issue, so it is missing
 * from the restored HTML for exactly the same reason, and the state reports the context needed to
 * render its template.
 *
 * @param {HTMLElement} root Panel root element.
 * @param {number} cmid Course module ID of the certificate activity.
 * @returns {Promise<void>} Resolves once the state has been applied or discarded.
 */
async function refreshShareState(root, cmid) {
  const button = root.querySelector(SHARE_BUTTON_SELECTOR);

  // Nothing to refresh while the panel is already enabled, and never two requests at once.
  if (!button || !isShareDisabled(button) || refreshing) {
    return;
  }

  if ((Date.now() - lastRefresh) < REFRESH_MIN_INTERVAL_MS) {
    return;
  }

  refreshing = true;
  lastRefresh = Date.now();

  let state = null;

  try {
    state = await Ajax.call([{
      methodname: 'local_socialcert_get_share_state',
      args: {cmid: cmid},
    }])[0];
  } catch (e) {
    // The panel keeps the disabled state the server rendered; the next return to the page retries.
    return;
  } finally {
    refreshing = false;
  }

  if (!state) {
    return;
  }

  // The assistant only depends on the issue and on the global setting, so its card is added even
  // when the share action itself must stay disabled because no organization ID is configured.
  await renderAiCard(root, state);

  // Without the issue the notice rendered by the server is still the right one.
  if (state.hasissue !== true) {
    return;
  }

  // An empty share URL with the issue recorded means the LinkedIn organization ID is not
  // configured: the panel must stay disabled and no share link may be invented in the browser, but
  // the notice still asks for the download, so it is switched to the one the server would render.
  if (!state.shareurl) {
    await showNoOrganizationNotice(root);
    return;
  }

  if (!isShareDisabled(button)) {
    return;
  }

  enableSharePanel(root, button, state);
  await announce(root, 'sharenowavailable');
}

/**
 * Listens for the moments where the panel can have become stale and refreshes it.
 *
 * - pageshow covers the return from the certificate PDF, including the restoration from the
 *   back/forward cache, where the browser reuses the HTML rendered before the issue existed.
 * - visibilitychange covers the forced download delivery, where the user never navigates and the
 *   tab simply becomes visible again.
 *
 * @param {HTMLElement} root Panel root element.
 * @param {number} cmid Course module ID of the certificate activity.
 * @returns {void}
 */
function watchShareState(root, cmid) {
  window.addEventListener('pageshow', (event) => {
    // A page restored from the back/forward cache is HTML produced before the issue existed, so
    // its state is always checked: the interval of a previous check must not discard it. A normal
    // load is checked too, but only while the panel is disabled, which refreshShareState() guards.
    if (event.persisted) {
      lastRefresh = 0;
    }

    refreshShareState(root, cmid);
  });

  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') {
      refreshShareState(root, cmid);
    }
  });

  // The module can be initialised after the load event, so the first check is done here too.
  refreshShareState(root, cmid);
}

/* ============================================================================
 * Public API
 * ==========================================================================*/

/**
 * Registers an action handler that can be invoked via data-action="name".
 *
 * @param {string} name
 * @param {(ev: Event, el: HTMLElement) => void} fn
 * @returns {void}
 */
export function register(name, fn) {
 registry.set(name, fn);
}

/**
 * Entry point: registers base actions, sets up click delegation and watches the panel state.
 * Called once when the AMD module is loaded.
 * @param {number} cmid Course module ID of the certificate activity the panel belongs to.
 * @returns {void}
 */
export function init(cmid) {
  const root = document.querySelector('.local-socialcert');
  if (!root) {
    return;
  }

  register('open-link', handleOpenLink);
  register('copy-html', handleCopyHtml);
  register('run-ai', runAiHandler(cmid));

  // The card is expanded before the generation starts, exactly as the inline script of the
  // template did, and through delegation so a card added later behaves the same way.
  on(root, AI_TRIGGER_SELECTOR, 'click', (ev, el) => expandAiComposer(el));

  on(root, '[data-action]', 'click', (ev, el) => {
    const action = el.dataset.action;
    const fn = registry.get(action);
    if (fn) {
      fn(ev, el);
    }
  });

  // Watched last, so the delegated listeners are already in place for a card that the very first
  // state check could add to the panel.
  const activityid = Number(cmid) || Number(root.dataset.cmid || 0);
  if (activityid > 0) {
    watchShareState(root, activityid);
  }
}
