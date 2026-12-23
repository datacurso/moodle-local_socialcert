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

use local_socialcert\fixtures\provider_limits;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/provider_limits.php');

/**
 * Tests for the reader of the provider request limit.
 *
 * @package    local_socialcert
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_socialcert\local\provider_limit
 */
final class provider_limit_test extends \advanced_testcase {
    /**
     * Skip when the provider the class reads is not installed on this site.
     *
     * @return void
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        if (\core_component::get_component_directory('aiprovider_datacurso') === null) {
            $this->markTestSkipped('The aiprovider_datacurso plugin is not installed on this site.');
        }
    }

    /**
     * Store the request limit of the provider for this plugin.
     *
     * @param int $enabled 1 to enable the limit, 0 to disable it.
     * @param int $limit Requests allowed per window.
     * @param int $value Length of the window.
     * @param string $unit Unit of the window.
     * @return void
     */
    private function set_request_limit(int $enabled, int $limit, int $value, string $unit): void {
        provider_limits::set('ratelimit_local_socialcert_requests_enable', $enabled);
        provider_limits::set('ratelimit_local_socialcert_requests_limit', $limit);
        provider_limits::set('ratelimit_local_socialcert_requests_window_value', $value);
        provider_limits::set('ratelimit_local_socialcert_requests_window_unit', $unit);
    }

    /**
     * The configuration page is the settings page of this plugin in the provider, where its credit limit and its
     * request limit are, whether or not the site has an enabled Datacurso instance.
     */
    public function test_configuration_url_is_the_plugin_settings_page(): void {
        $expected = '/ai/provider/datacurso/admin/plugin_settings.php';

        $url = provider_limit::get_configuration_url();
        $this->assertStringEndsWith($expected, $url->get_path());
        $this->assertSame('local_socialcert', $url->get_param('component'));

        provider_limits::set('ratelimit_local_socialcert_requests_enable', 0);
        $url = provider_limit::get_configuration_url();
        $this->assertStringEndsWith($expected, $url->get_path());
        $this->assertSame('local_socialcert', $url->get_param('component'));
        $this->assertNull($url->get_param('id'));
    }

    /**
     * An enabled request limit is returned with its window converted to seconds.
     *
     * @dataProvider window_provider
     * @param int $value Length of the window.
     * @param string $unit Unit of the window.
     * @param int $seconds Expected seconds.
     */
    public function test_request_limit_is_returned_when_enabled(int $value, string $unit, int $seconds): void {
        $this->set_request_limit(1, 4, $value, $unit);

        $this->assertSame(['limit' => 4, 'windowseconds' => $seconds], provider_limit::get_request_limit());
    }

    /**
     * Windows of every unit the provider accepts.
     *
     * @return array
     */
    public static function window_provider(): array {
        return [
            'minutes' => [90, 'minutes', 5400],
            'hours' => [2, 'hours', 7200],
            'days' => [1, 'days', 86400],
        ];
    }

    /**
     * The services ignore a limit switched off in Moodle, or one looser than the default, and apply the default.
     *
     * @dataProvider ignored_limit_provider
     * @param int $enabled 1 when the limit is on in Moodle.
     * @param int $limit Requests per window stored in Moodle.
     * @param int $value Length of the window.
     * @param string $unit Unit of the window.
     */
    public function test_the_default_is_reported_when_the_services_ignore_the_stored_limit(
        int $enabled,
        int $limit,
        int $value,
        string $unit
    ): void {
        $this->set_request_limit($enabled, $limit, $value, $unit);

        $this->assertSame(['limit' => 5, 'windowseconds' => HOURSECS], provider_limit::get_request_limit());
    }

    /**
     * Stored limits the services do not accept.
     *
     * @return array
     */
    public static function ignored_limit_provider(): array {
        return [
            'switched off' => [0, 3, 2, 'hours'],
            'more requests than the default' => [1, 20, 1, 'hours'],
            'shorter window than the default' => [1, 5, 30, 'minutes'],
            'fewer requests in a shorter window' => [1, 2, 10, 'minutes'],
        ];
    }

    /**
     * The state follows the limits that apply; without a request limit the provider is too old to have one.
     *
     * @dataProvider state_provider
     * @param bool $assistant Whether the assistant can spend credits.
     * @param array|null $request Request limit that applies.
     * @param array|null $credit Credit limit that applies.
     * @param string $expected Expected state.
     */
    public function test_state_of_the_limits(bool $assistant, ?array $request, ?array $credit, string $expected): void {
        $this->assertSame($expected, provider_limit::state_of($assistant, $request, $credit));
    }

    /**
     * Combinations of limits and the state of each one.
     *
     * @return array
     */
    public static function state_provider(): array {
        $limit = ['limit' => 5, 'windowseconds' => 3600];
        return [
            'assistant off' => [false, $limit, $limit, provider_limit::STATE_ASSISTANT_OFF],
            'request limit' => [true, $limit, null, provider_limit::STATE_PROTECTED],
            'both limits' => [true, $limit, $limit, provider_limit::STATE_PROTECTED],
            'provider without request limit, credit limit on' => [true, null, $limit, provider_limit::STATE_CREDIT_ONLY],
            'provider without request limit, no credit limit' => [true, null, null, provider_limit::STATE_UNPROTECTED],
        ];
    }

    /**
     * Nothing stored at all counts as the documented default, which is on: 5 requests per hour.
     */
    public function test_request_limit_is_the_default_when_nothing_is_stored(): void {

        $this->assertSame(['limit' => 5, 'windowseconds' => HOURSECS], provider_limit::get_request_limit());
    }

    /**
     * The request limit and the credit limit are independent: a credit limit does not change the request limit,
     * which stays in force when it is switched off in Moodle.
     */
    public function test_credit_limit_does_not_change_the_request_limit(): void {
        provider_limits::set('ratelimit_local_socialcert_enable', 1);
        provider_limits::set('ratelimit_local_socialcert_limit', 3);
        provider_limits::set('ratelimit_local_socialcert_requests_enable', 0);

        $this->assertSame(5, provider_limit::get_request_limit()['limit']);
        $this->assertNotNull(provider_limit::get());
    }
}
