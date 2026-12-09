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

namespace local_socialcert;

use local_socialcert\fixtures\customcert_dependency_trait;
use local_socialcert\fixtures\stub_ai_services_api;
use local_socialcert\fixtures\testable_ai_helper;
use local_socialcert\local\provider_limit;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/webservice/tests/helpers.php');
require_once(__DIR__ . '/fixtures/customcert_dependency_trait.php');

/**
 * The AI text generation external function fails closed while the provider request limit is off.
 *
 * The usage limit is the per plugin request limit of the Datacurso AI provider, which ships
 * disabled. Without it every authorized call would reach the AI service with no ceiling
 * (SOCIALCERT-SEC-002-RESIDUAL-002), so the function refuses to contact the client unless the
 * provider reports the request limit as active. The plugin keeps no counter of its own: it only
 * reads the state the provider already exposes.
 *
 * @package    local_socialcert
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_socialcert\external\ai_helper
 */
final class external_ai_helper_request_limit_test extends \externallib_advanced_testcase {
    use customcert_dependency_trait;

    /** @var int Consecutive calls of one student, above the former default quota of 10 per hour. */
    private const CALLS = 12;

    /**
     * Load the external function wired to a stubbed provider client.
     *
     * @return string Fully qualified name of the testable subclass.
     */
    private function load_helper(): string {
        global $CFG;

        $this->require_customcert();
        if (\core_component::get_component_directory('aiprovider_datacurso') === null) {
            $this->markTestSkipped('The aiprovider_datacurso plugin is not installed on this site.');
        }

        require_once($CFG->dirroot . '/local/socialcert/tests/fixtures/stub_ai_services_api.php');
        require_once($CFG->dirroot . '/local/socialcert/tests/fixtures/testable_ai_helper.php');
        testable_ai_helper::$client = new stub_ai_services_api();
        set_config('aiassistant_enabled', 1, 'local_socialcert');
        set_config('plugin_enabled_local_socialcert', '1', 'aiprovider_datacurso');

        return testable_ai_helper::class;
    }

    /**
     * Store the limits of the provider for this plugin.
     *
     * @param bool $request Whether the request limit is on.
     * @param bool $credit Whether the credit limit is on.
     * @return void
     */
    private function set_limits(bool $request, bool $credit): void {
        set_config('ratelimit_local_socialcert_requests_enable', (int) $request, 'aiprovider_datacurso');
        set_config('ratelimit_local_socialcert_requests_limit', 10, 'aiprovider_datacurso');
        set_config(
            'ratelimit_local_socialcert_requests_window',
            json_encode(['value' => 1, 'unit' => 'hours']),
            'aiprovider_datacurso'
        );
        set_config('ratelimit_local_socialcert_enable', (int) $credit, 'aiprovider_datacurso');
        set_config('ratelimit_local_socialcert_limit', 100, 'aiprovider_datacurso');
        set_config(
            'ratelimit_local_socialcert_window',
            json_encode(['value' => 1, 'unit' => 'hours']),
            'aiprovider_datacurso'
        );
    }

    /**
     * Build a certificate activity and a student who has the certificate issued.
     *
     * @return \stdClass Object with cmid and student.
     */
    private function create_fixture(): \stdClass {
        global $DB;

        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $customcert = $generator->create_module('customcert', ['course' => $course->id]);
        $student = $generator->create_user();
        $generator->enrol_user($student->id, $course->id, 'student');
        $DB->insert_record('customcert_issues', (object) [
            'userid' => $student->id,
            'customcertid' => $customcert->id,
            'code' => 'CODE' . $student->id,
            'emailed' => 0,
            'timecreated' => time(),
        ]);

        return (object) ['cmid' => (int) $customcert->cmid, 'student' => $student];
    }

    /**
     * Data provider: the provider states in which generation is refused.
     *
     * @return array[] Label => [request limit on, credit limit on, expected state].
     */
    public static function unprotected_states_provider(): array {
        return [
            'request limit off, no limit at all' => [false, false, provider_limit::STATE_UNPROTECTED],
            'request limit off, credit limit only' => [false, true, provider_limit::STATE_CREDIT_ONLY],
        ];
    }

    /**
     * Without the request limit the call is refused before the provider client is contacted.
     *
     * @dataProvider unprotected_states_provider
     * @param bool $request Whether the request limit is on.
     * @param bool $credit Whether the credit limit is on.
     * @param string $state State the provider must report for the scenario.
     */
    public function test_call_is_rejected_before_the_client_without_the_request_limit(
        bool $request,
        bool $credit,
        string $state
    ): void {
        $this->resetAfterTest();
        $helper = $this->load_helper();
        $fixture = $this->create_fixture();
        $this->set_limits($request, $credit);
        $this->assertSame($state, provider_limit::get_state()['state']);
        $this->setUser($fixture->student);

        $sink = $this->redirectEvents();
        $result = $helper::execute($fixture->cmid);
        $events = $sink->get_events();
        $sink->close();
        $this->resetDebugging();

        $this->assertFalse($result['ok']);
        $this->assertArrayNotHasKey('json', $result);
        $this->assertSame('airequestlimitrequired', $result['errorcode']);
        $this->assertSame(get_string('airequestlimitrequired', 'local_socialcert'), $result['message']);
        $this->assertSame([], testable_ai_helper::$client->requests, 'The AI client must never be contacted.');
        $this->assertCount(0, $events, 'A refused call generates nothing, so nothing is logged.');
    }

    /**
     * The message for the learner does not leak configuration details.
     */
    public function test_rejection_message_is_plain_for_the_learner(): void {
        $this->resetAfterTest();
        $helper = $this->load_helper();
        $fixture = $this->create_fixture();
        $this->set_limits(false, false);
        $this->setUser($fixture->student);

        $result = $helper::execute($fixture->cmid);
        $this->resetDebugging();

        $this->assertStringNotContainsString('aiprovider_datacurso', $result['message']);
        $this->assertStringNotContainsString('plugin_settings', $result['message']);
    }

    /**
     * With the request limit active every authorized call reaches the provider, with no local counter.
     */
    public function test_every_authorized_call_reaches_the_provider_when_the_request_limit_is_active(): void {
        $this->resetAfterTest();
        $helper = $this->load_helper();
        $fixture = $this->create_fixture();
        $this->set_limits(true, false);
        $this->assertSame(provider_limit::STATE_PROTECTED, provider_limit::get_state()['state']);
        $this->setUser($fixture->student);

        $sink = $this->redirectEvents();
        for ($i = 1; $i <= self::CALLS; $i++) {
            $result = $helper::execute($fixture->cmid);
            $this->assertArrayHasKey('json', $result, "Call {$i} must reach the provider and return its payload.");
            $this->assertArrayNotHasKey('errorcode', $result, "Call {$i} must not be refused by the plugin.");
        }

        $this->assertCount(
            self::CALLS,
            testable_ai_helper::$client->requests,
            'Every call must produce one request to the provider client.'
        );

        $generated = array_filter(
            $sink->get_events(),
            static fn(\core\event\base $event): bool => $event instanceof \local_socialcert\event\ai_text_generated
        );
        $this->assertCount(self::CALLS, $generated, 'Every generation the provider answered is logged, and only those.');
        $sink->close();
        $this->assertDebuggingNotCalled();
    }

    /**
     * The plugin does not ship a usage limit setting nor the messages of a local counter.
     */
    public function test_the_plugin_declares_no_local_limit(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = get_string_manager();
        foreach (['airatelimit', 'airatelimit_desc', 'error_ratelimit_busy', 'error_ratelimit_exceeded'] as $identifier) {
            $this->assertFalse(
                $manager->string_exists($identifier, 'local_socialcert'),
                "The string '{$identifier}' belongs to the removed local limit."
            );
        }
    }
}
