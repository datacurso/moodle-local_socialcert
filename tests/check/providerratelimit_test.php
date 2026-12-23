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

namespace local_socialcert\check;

use core\check\result;
use local_socialcert\fixtures\provider_limits;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/provider_limits.php');

/**
 * Tests for the security check that reports the usage limit of the AI assistant.
 *
 * Since 1.1.8 the plugin applies no usage limit of its own: the limit is the per plugin limit of
 * the Datacurso AI provider, which the services enforce even when it is switched off in Moodle. The check makes the
 * limit that applies visible in Site administration > Reports > Security checks.
 *
 * @package    local_socialcert
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_socialcert\check\providerratelimit
 */
final class providerratelimit_test extends \advanced_testcase {
    /**
     * Skip when the provider the check reads is not installed on this site.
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
     * Store the per plugin limit of the provider for this plugin.
     *
     * @param int $enabled 1 to enable the limit, 0 to disable it.
     * @param int $limit Credits allowed per window.
     * @param int $hours Length of the window in hours.
     * @return void
     */
    private function set_provider_limit(int $enabled, int $limit = 3, int $hours = 1): void {
        provider_limits::set('ratelimit_local_socialcert_enable', $enabled);
        provider_limits::set('ratelimit_local_socialcert_limit', $limit);
        provider_limits::set('ratelimit_local_socialcert_window_value', $hours);
        provider_limits::set('ratelimit_local_socialcert_window_unit', 'hours');
    }

    /**
     * Store the request limit of the provider for this plugin.
     *
     * @param int $enabled 1 to enable the limit, 0 to disable it.
     * @param int $limit Requests allowed per window.
     * @param int $minutes Length of the window in minutes.
     * @return void
     */
    private function set_request_limit(int $enabled, int $limit = 5, int $minutes = 30): void {
        provider_limits::set('ratelimit_local_socialcert_requests_enable', $enabled);
        provider_limits::set('ratelimit_local_socialcert_requests_limit', $limit);
        provider_limits::set('ratelimit_local_socialcert_requests_window_value', $minutes);
        provider_limits::set('ratelimit_local_socialcert_requests_window_unit', 'minutes');
    }

    /**
     * The plugin registers the check in the security report of the site.
     */
    public function test_the_check_is_listed_among_the_security_checks(): void {
        $ours = array_values(array_filter(
            \core\check\manager::get_security_checks(),
            static fn(\core\check\check $check): bool => $check instanceof providerratelimit
        ));

        $this->assertCount(1, $ours, 'The plugin must register exactly one security check.');
        $this->assertSame('local_socialcert', $ours[0]->get_component());
        $this->assertNotEmpty($ours[0]->get_name());
    }

    /**
     * Assistant on and both limits switched off in Moodle: OK, the summary names the default the services apply.
     */
    public function test_ok_with_the_default_when_the_limits_are_switched_off_in_moodle(): void {
        set_config('aiassistant_enabled', 1, 'local_socialcert');
        $this->set_provider_limit(0);
        // The services ignore the switch and keep applying their default.
        $this->set_request_limit(0);

        $check = new providerratelimit();
        $result = $check->get_result();

        $this->assertSame(result::OK, $result->get_status());
        $this->assertStringContainsString('5', $result->get_summary());
        $this->assertStringContainsString(format_time(HOURSECS), $result->get_summary());
        $this->assertNotEmpty($result->get_details());

        $link = $check->get_action_link();
        $this->assertInstanceOf(\action_link::class, $link);
        $this->assertStringContainsString('/ai/provider/datacurso/admin/plugin_settings.php', $link->url->out(false));
        $this->assertSame('local_socialcert', $link->url->get_param('component'));
    }

    /**
     * A credit limit that the provider cannot apply (zero credits) counts as none and does not change the result.
     */
    public function test_ok_when_the_credit_limit_is_enabled_with_zero_credits(): void {
        set_config('aiassistant_enabled', 1, 'local_socialcert');
        $this->set_provider_limit(1, 0);
        // The services ignore the switch and keep applying their default.
        $this->set_request_limit(0);

        $this->assertSame(result::OK, (new providerratelimit())->get_result()->get_status());
    }

    /**
     * Only the credit limit on in Moodle: OK, both the default request limit and the credit limit apply.
     */
    public function test_ok_when_only_the_credit_limit_is_on_in_moodle(): void {
        set_config('aiassistant_enabled', 1, 'local_socialcert');
        $this->set_provider_limit(1, 3, 2);
        $this->set_request_limit(0);

        $result = (new providerratelimit())->get_result();

        $this->assertSame(result::OK, $result->get_status());
        $this->assertStringContainsString(format_time(HOURSECS), $result->get_summary());
        $this->assertStringContainsString(format_time(2 * HOURSECS), $result->get_summary());
        $this->assertNotEmpty($result->get_details());
    }

    /**
     * Assistant on and the request limit on: OK, the summary names the request limit and its window.
     */
    public function test_ok_when_the_request_limit_is_on(): void {
        set_config('aiassistant_enabled', 1, 'local_socialcert');
        $this->set_provider_limit(0);
        $this->set_request_limit(1, 4, 120);

        $result = (new providerratelimit())->get_result();

        $this->assertSame(result::OK, $result->get_status());
        $this->assertStringContainsString('4', $result->get_summary());
        $this->assertStringContainsString(format_time(120 * MINSECS), $result->get_summary());
    }

    /**
     * Both limits on: OK, the summary names both limits.
     */
    public function test_ok_naming_both_limits_when_both_are_on(): void {
        set_config('aiassistant_enabled', 1, 'local_socialcert');
        $this->set_provider_limit(1, 3, 3);
        $this->set_request_limit(1, 4, 120);

        $result = (new providerratelimit())->get_result();

        $this->assertSame(result::OK, $result->get_status());
        $this->assertStringContainsString(format_time(3 * HOURSECS), $result->get_summary());
        $this->assertStringContainsString(format_time(120 * MINSECS), $result->get_summary());
    }

    /**
     * A site that never stored the assistant switch has it on (the plugin's own rule), so the check
     * must not read an unset value as "off": the summary names the limit.
     */
    public function test_the_limit_is_named_when_the_assistant_setting_was_never_stored(): void {
        unset_config('aiassistant_enabled', 'local_socialcert');
        $this->set_provider_limit(0);
        // The services ignore the switch and keep applying their default.
        $this->set_request_limit(0);

        $result = (new providerratelimit())->get_result();
        $this->assertSame(result::OK, $result->get_status());
        $this->assertStringContainsString(format_time(HOURSECS), $result->get_summary());
    }

    /**
     * The provider disabled the whole plugin: no generation can happen, whatever the switch says.
     */
    public function test_ok_when_the_provider_disabled_the_plugin(): void {
        set_config('aiassistant_enabled', 1, 'local_socialcert');
        set_config('plugin_enabled_local_socialcert', 0, 'aiprovider_datacurso');
        $this->set_provider_limit(0);

        $this->assertSame(result::OK, (new providerratelimit())->get_result()->get_status());
    }

    /**
     * Assistant off: no generation can spend credits, whatever the provider limit is.
     */
    public function test_ok_when_the_assistant_is_off(): void {
        set_config('aiassistant_enabled', 0, 'local_socialcert');
        $this->set_provider_limit(0);

        $result = (new providerratelimit())->get_result();

        $this->assertSame(result::OK, $result->get_status());
        $this->assertNotEmpty($result->get_summary());
    }
}
