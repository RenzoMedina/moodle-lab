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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.
//
// local_demo is free software distributed under the GPL license.

namespace local_demo\privacy;

use core_privacy\local\metadata\null_provider;

/**
 * Privacy provider for local_demo.
 *
 * Por defecto se declara que el plugin NO almacena datos personales
 * (null_provider). Si en el futuro tu plugin guarda datos de usuarios,
 * debes cambiar esta clase para implementar
 * \core_privacy\local\metadata\provider y
 * \core_privacy\local\request\plugin\provider,
 * describiendo qué datos guardas y cómo exportarlos/borrarlos.
 *
 * @package    local_demo
 * @copyright  2026 Renzo Medina <medinast30@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements null_provider {

    /**
     * Get the language string identifier with the component's language
     * file to explain why this plugin stores no data.
     *
     * @return string
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
