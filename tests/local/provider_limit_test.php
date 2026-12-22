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
        set_config('ratelimit_local_socialcert_requests_enable', $enabled, 'aiprovider_datacurso');
        set_config('ratelimit_local_socialcert_requests_limit', $limit, 'aiprovider_datacurso');
        set_config(
            'ratelimit_local_socialcert_requests_window',
            json_encode(['value' => $value, 'unit' => $unit]),
            'aiprovider_datacurso'
        );
    }

    /**
     * The configuration page is the plugin settings page of this plugin in the provider.
     */
    public function test_configuration_url_is_the_plugin_settings_page(): void {
        $url = provider_limit::get_configuration_url();

        $this->assertStringEndsWith('/ai/provider/datacurso/admin/plugin_settings.php', $url->get_path());
        $this->assertSame('local_socialcert', $url->get_param('component'));
        $this->assertNull($url->get_param('tab'));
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
        $this->set_request_limit(1, 6, $value, $unit);

        $this->assertSame(['limit' => 6, 'windowseconds' => $seconds], provider_limit::get_request_limit());
    }

    /**
     * Windows of every unit the provider accepts.
     *
     * @return array
     */
    public static function window_provider(): array {
        return [
            'minutes' => [30, 'minutes', 1800],
            'hours' => [2, 'hours', 7200],
            'days' => [1, 'days', 86400],
        ];
    }

    /**
     * A disabled request limit is reported as none, even with a limit and a window stored.
     */
    public function test_request_limit_is_null_when_disabled(): void {
        $this->set_request_limit(0, 6, 1, 'hours');

        $this->assertNull(provider_limit::get_request_limit());
    }

    /**
     * Nothing stored at all counts as the documented default, which is on: 5 requests per hour.
     */
    public function test_request_limit_is_the_default_when_nothing_is_stored(): void {
        unset_config('ratelimit_local_socialcert_requests_enable', 'aiprovider_datacurso');
        unset_config('ratelimit_local_socialcert_requests_limit', 'aiprovider_datacurso');
        unset_config('ratelimit_local_socialcert_requests_window', 'aiprovider_datacurso');

        $this->assertSame(['limit' => 5, 'windowseconds' => HOURSECS], provider_limit::get_request_limit());
    }

    /**
     * The request limit and the credit limit are independent: a credit limit does not change the request limit, and
     * an explicit off of the request limit stays off.
     */
    public function test_credit_limit_does_not_change_the_request_limit(): void {
        set_config('ratelimit_local_socialcert_enable', 1, 'aiprovider_datacurso');
        set_config('ratelimit_local_socialcert_limit', 3, 'aiprovider_datacurso');
        set_config('ratelimit_local_socialcert_requests_enable', 0, 'aiprovider_datacurso');

        $this->assertNull(provider_limit::get_request_limit());
        $this->assertNotNull(provider_limit::get());
    }
}
