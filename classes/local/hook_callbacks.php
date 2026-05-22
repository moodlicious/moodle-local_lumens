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

namespace local_lumens\local;

use core\context\system;
use core\hook\output\after_standard_main_region_html_generation;
use local_lumens\output\flashlight;

/**
 * Plugin hook callbacks.
 *
 * @package     local_lumens
 * @copyright   2026 Felix Yeung
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Adds HTML for Lumens.
     *
     * @param after_standard_main_region_html_generation $hook
     */
    public static function after_standard_main_region_html_generation(
        after_standard_main_region_html_generation $hook,
    ): void {
        global $OUTPUT;

        if (!get_config('local_lumens', 'enabled')) {
            return;
        }

        if (!has_capability('local/lumens:use', system::instance())) {
            return;
        }

        $hook->add_html($OUTPUT->render(new flashlight()));
    }
}
