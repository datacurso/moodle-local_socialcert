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
 * provider. There are two: the credit limit, which an administrator enables on the plugin settings
 * page of the provider and the service enforces once the AI has answered, and the request limit,
 * which the Datacurso services always enforce in one single counter, so simultaneous requests of one
 * user cannot exceed it. The administrator can only make it stricter than its default. The settings
 * page and the security check read both through this class so they report the same state, taken from
 * the provider API.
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

    /** @var string The assistant is on and the request limit applies. */
    public const STATE_PROTECTED = 'protected';

    /** @var string The provider is too old to have the request limit and only the credit limit is on. */
    public const STATE_CREDIT_ONLY = 'creditonly';

    /** @var string The provider is too old to have the request limit and no credit limit is on. */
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
     * Returns the request limit that applies to this plugin, or null when the provider has none.
     *
     * The limit exists only in providers that register it with the services, which count it, so an older provider is
     * reported as "no request limit". The services accept the limit stored in Moodle only when it is at least as
     * strict as the default (not more requests and not a shorter window); a looser one, or the limit switched off,
     * leaves the default in force. The same rule is applied here, so the limit reported is the one enforced.
     *
     * @return array|null Requests per user (key limit) and window in seconds (key windowseconds), or null.
     */
    public static function get_request_limit(): ?array {
        $classes = [
            \aiprovider_datacurso\local\request_limit_defaults::class,
            \aiprovider_datacurso\local\limit_settings::class,
        ];
        foreach ($classes as $class) {
            if (!class_exists($class)) {
                return null;
            }
        }

        if (!\aiprovider_datacurso\local\request_limit_defaults::has_counter(self::SERVICE)) {
            return null;
        }

        $default = self::as_limit(\aiprovider_datacurso\local\request_limit_defaults::get(self::SERVICE));
        $settings = \aiprovider_datacurso\local\limit_settings::get_request_settings(self::SERVICE);
        $stored = self::as_limit($settings);
        $accepted = !empty($settings['enable'])
            && $stored['limit'] >= 1
            && $stored['limit'] <= $default['limit']
            && $stored['windowseconds'] >= $default['windowseconds'];

        return $accepted ? $stored : $default;
    }

    /**
     * Requests and window in seconds of a limit as the provider describes it.
     *
     * @param array $limit Limit with the keys limit, windowvalue and windowunit.
     * @return array Requests per user (key limit) and window in seconds (key windowseconds).
     */
    private static function as_limit(array $limit): array {
        return [
            'limit' => (int) $limit['limit'],
            'windowseconds' => \aiprovider_datacurso\local\limit_settings::window_seconds(
                (int) $limit['windowvalue'],
                (string) $limit['windowunit']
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

        return [
            'state' => self::state_of(self::is_assistant_on(), $request, $credit),
            'credit' => $credit,
            'request' => $request,
        ];
    }

    /**
     * State that corresponds to the limits that apply.
     *
     * @param bool $assistanton Whether the assistant can spend credits.
     * @param array|null $request Request limit that applies, or null when the provider has none.
     * @param array|null $credit Credit limit that applies, or null.
     * @return string One of the STATE_ constants.
     */
    public static function state_of(bool $assistanton, ?array $request, ?array $credit): string {
        if (!$assistanton) {
            return self::STATE_ASSISTANT_OFF;
        }
        if ($request !== null) {
            return self::STATE_PROTECTED;
        }

        return $credit !== null ? self::STATE_CREDIT_ONLY : self::STATE_UNPROTECTED;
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
     * The plugin settings page of the provider holds the credit limit and the request limit of this plugin. The
     * provider keeps their values in its instance config on Moodle 5.x, which is not this plugin's concern: it only
     * reads them through the provider API.
     *
     * @return \moodle_url
     */
    public static function get_configuration_url(): \moodle_url {
        return new \moodle_url('/ai/provider/datacurso/admin/plugin_settings.php', ['component' => self::SERVICE]);
    }
}
