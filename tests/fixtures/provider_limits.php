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

namespace local_socialcert\fixtures;

/**
 * Test helper: on Moodle 5.x the limits of the Datacurso AI Provider live in the config of its provider instance.
 *
 * @package     local_socialcert
 * @category    test
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class provider_limits {
    /**
     * Set one key of the provider instance config, creating the enabled instance when the site has none.
     *
     * @param string $name Config key, for example ratelimit_local_socialcert_requests_enable.
     * @param mixed $value Value to store.
     * @return void
     */
    public static function set(string $name, mixed $value): void {
        global $DB;

        $manager = new \core_ai\manager($DB);
        $instance = \aiprovider_datacurso\local\limit_settings::get_provider_instance();
        if ($instance === null) {
            $manager->create_provider_instance(
                classname: \aiprovider_datacurso\provider::class,
                name: 'test',
                enabled: true,
                config: ['licensekey' => 'test-key', $name => $value],
            );
            return;
        }
        $manager->update_provider_instance(provider: $instance, config: [$name => $value] + $instance->config);
    }
}
