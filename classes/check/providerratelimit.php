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

use core\check\check;
use core\check\result;
use local_socialcert\local\provider_limit;

/**
 * Security check: the AI assistant must not be able to spend credits without a usage limit.
 *
 * The plugin applies no usage limit of its own: the services enforce the request limit (5 per user per
 * hour by default), also when it is switched off in Moodle, so the check informs and never blocks.
 * While the assistant is on it reports OK when that limit applies. When the Datacurso AI provider is too
 * old to have it, it reports a warning if the credit limit is on (simultaneous requests can exceed it,
 * because the credits are counted after the AI answers) and an error if it is not. It is listed in
 * Site administration > Reports > Security checks through lib.php.
 *
 * @package    local_socialcert
 * @copyright  2026 Datacurso
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class providerratelimit extends check {
    /**
     * Name of the check in the report.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('checkproviderratelimit', 'local_socialcert');
    }

    /**
     * Link to the provider page where the limits of this plugin are enabled.
     *
     * @return \action_link|null
     */
    public function get_action_link(): ?\action_link {
        return new \action_link(
            provider_limit::get_configuration_url(),
            get_string('providerlimit_configure', 'local_socialcert')
        );
    }

    /**
     * Result of the check.
     *
     * @return result
     */
    public function get_result(): result {
        $details = get_string('checkproviderratelimit_details', 'local_socialcert');
        $limits = provider_limit::get_state();
        $state = $limits['state'];

        if ($state === provider_limit::STATE_ASSISTANT_OFF) {
            return new result(result::OK, get_string('checkproviderratelimit_assistantoff', 'local_socialcert'), $details);
        }
        if ($state === provider_limit::STATE_UNPROTECTED) {
            return new result(result::ERROR, get_string('checkproviderratelimit_error', 'local_socialcert'), $details);
        }
        if ($state === provider_limit::STATE_CREDIT_ONLY) {
            return new result(result::WARNING, get_string('checkproviderratelimit_creditonly', 'local_socialcert'), $details);
        }

        return new result(result::OK, $this->describe_limits($limits), $details);
    }

    /**
     * Summary that names the request limit and, when it is on too, the credit limit.
     *
     * @param array $limits Result of provider_limit::get_state() in the protected state.
     * @return string
     */
    private function describe_limits(array $limits): string {
        $summary = get_string(
            'providerlimit_requests_active',
            'local_socialcert',
            provider_limit::describe($limits['request'])
        );
        if ($limits['credit'] === null) {
            return $summary;
        }

        $credit = get_string('providerlimit_active', 'local_socialcert', provider_limit::describe($limits['credit']));
        return $summary . ' ' . $credit;
    }
}
