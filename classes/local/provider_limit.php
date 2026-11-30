<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_socialcert\local;

/**
 * Reads the usage limit the Datacurso AI provider applies to this plugin.
 *
 * Since 1.1.8 the plugin applies no usage limit of its own: every generation of the AI assistant
 * spends credits of the provider licence, and the ceilings are the per plugin limits of the
 * provider, which an administrator enables in the provider instance form. There are
 * two: the credit limit, which the provider service enforces once the AI has answered, and the
 * request limit, which the provider enforces in Moodle under a lock before the request leaves, so
 * simultaneous requests of one user cannot exceed it. The settings page and the security check
 * read both through this class so they report the same state, taken from the provider API.
 *
 * @package    local_socialcert
 * @copyright  2026 Datacurso
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class provider_limit {
    /** @var string Service identifier of this plugin in the provider. */
    public const SERVICE = 'local_socialcert';

    /** @var string The assistant cannot spend credits, so no limit is needed. */
    public const STATE_ASSISTANT_OFF = 'assistantoff';

    /** @var string The assistant is on and the request limit is on. */
    public const STATE_PROTECTED = 'protected';

    /** @var string The assistant is on, only the credit limit is on: simultaneous requests can exceed it. */
    public const STATE_CREDIT_ONLY = 'creditonly';

    /** @var string The assistant is on and no limit is on. */
    public const STATE_UNPROTECTED = 'unprotected';

    /**
     * Returns the active limit of the provider for this plugin, or null when none applies.
     *
     * The provider answers with an empty header map when the limit is disabled, has no credits or
     * no window, or is otherwise unusable: every one of those cases means the credits are not
     * protected, so they are all reported as "no limit".
     *
     * @return array|null Credits per user (key limit) and window in seconds (key windowseconds), or null.
     */
    public static function get(): ?array {
        if (
            !class_exists(\aiprovider_datacurso\local\ratelimiter::class)
            || !method_exists(\aiprovider_datacurso\local\limit_settings::class, 'get_provider_instance')
        ) {
            return null;
        }

        // On Moodle 5.x the limits are kept in the config of the provider instance, so the limit is the one of the
        // enabled instance; without one nothing is limited.
        $instance = \aiprovider_datacurso\local\limit_settings::get_provider_instance();
        if ($instance === null) {
            return null;
        }

        $headers = (new \aiprovider_datacurso\local\ratelimiter($instance))->get_rate_limit_header_map(self::SERVICE);
        if (empty($headers['X-RateLimit-Limit']) || empty($headers['X-RateLimit-WindowSeconds'])) {
            return null;
        }

        return [
            'limit' => (int) $headers['X-RateLimit-Limit'],
            'windowseconds' => (int) $headers['X-RateLimit-WindowSeconds'],
        ];
    }

    /**
     * Returns the request limit the provider applies to this plugin, or null when none applies.
     *
     * The limit exists only in providers that count requests before sending them and only for the
     * services they support, so an older provider, an unsupported service and a disabled limit are
     * all reported as "no request limit".
     *
     * @return array|null Requests per user (key limit) and window in seconds (key windowseconds), or null.
     */
    public static function get_request_limit(): ?array {
        $classes = [
            \aiprovider_datacurso\local\request_limiter::class,
            \aiprovider_datacurso\local\limit_settings::class,
        ];
        foreach ($classes as $class) {
            if (!class_exists($class)) {
                return null;
            }
        }

        if (!\aiprovider_datacurso\local\request_limiter::is_supported(self::SERVICE)) {
            return null;
        }

        $settings = \aiprovider_datacurso\local\limit_settings::get_request_settings(self::SERVICE);
        if (empty($settings['enable']) || (int) $settings['limit'] < 1) {
            return null;
        }

        return [
            'limit' => (int) $settings['limit'],
            'windowseconds' => \aiprovider_datacurso\local\limit_settings::window_seconds(
                (int) $settings['windowvalue'],
                (string) $settings['windowunit']
            ),
        ];
    }

    /**
     * Reads the state of the limits in one place, so the settings notice and the security check agree.
     *
     * @return array Keys state (one of the STATE_ constants), credit (limit or null), request (limit or null).
     */
    public static function get_state(): array {
        $credit = self::get();
        $request = self::get_request_limit();

        $state = self::STATE_UNPROTECTED;
        if (!self::is_assistant_on()) {
            $state = self::STATE_ASSISTANT_OFF;
        } else if ($request !== null) {
            $state = self::STATE_PROTECTED;
        } else if ($credit !== null) {
            $state = self::STATE_CREDIT_ONLY;
        }

        return ['state' => $state, 'credit' => $credit, 'request' => $request];
    }

    /**
     * Tells whether the assistant can spend credits at all on this site.
     *
     * Two switches must be on: the plugin's own assistant switch, read through the same helper the
     * web service uses (an unset value counts as on), and the switch of the plugin in the provider.
     * Without the provider class nothing can be generated, so the answer is false.
     *
     * @return bool
     */
    public static function is_assistant_on(): bool {
        if (!class_exists(\aiprovider_datacurso\local\plugin_settings::class)) {
            return false;
        }

        return ai_assistant::is_enabled()
            && \aiprovider_datacurso\local\plugin_settings::is_enabled(self::SERVICE);
    }

    /**
     * Returns the limit as the placeholders of the strings that name it.
     *
     * @param array $limit An active limit as returned by get(), with the keys limit and windowseconds.
     * @return \stdClass Object with limit (int) and window (localized length, e.g. "1 hour").
     */
    public static function describe(array $limit): \stdClass {
        return (object) [
            'limit' => $limit['limit'],
            'window' => format_time($limit['windowseconds']),
        ];
    }

    /**
     * Page of the provider where an administrator enables the limits of this plugin.
     *
     * On Moodle 5.x the limits are fields of the provider instance form (Site administration > AI > AI providers >
     * Datacurso), so the link opens the form of the enabled instance, or the list of AI providers when the site has
     * no enabled instance of the Datacurso provider yet.
     *
     * @return \moodle_url
     */
    public static function get_configuration_url(): \moodle_url {
        $instance = null;
        if (method_exists(\aiprovider_datacurso\local\limit_settings::class, 'get_provider_instance')) {
            $instance = \aiprovider_datacurso\local\limit_settings::get_provider_instance();
        }
        if ($instance !== null) {
            return new \moodle_url('/ai/configure.php', ['id' => $instance->id]);
        }
        return new \moodle_url('/admin/settings.php', ['section' => 'aiprovider']);
    }
}
