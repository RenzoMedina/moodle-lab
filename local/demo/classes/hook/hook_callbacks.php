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

namespace local_demo\hook;

class hook_callbacks {
    public static function extend_course_nav(\core\hook\navigation\secondary_extend $hook): void {
        // Obtiene el contexto del curso y la vista secundaria de navegación.
        global $PAGE;
        // Obtiene la vista secundaria de navegación y el contexto del curso.
        $secondaryview = $hook->get_secondaryview();
        
        $context = $PAGE->context;
        // Revisa si el contexto es de curso y si el usuario tiene la capacidad para ver el plugin.
        if ($context->contextlevel != CONTEXT_COURSE) {
            return;
        }
        // Revisa si el usuario tiene la capacidad para ver el plugin.
        if (!has_capability('local/demo:view', $context)) {
            return;
        }
        // Crea un nodo de navegación para el plugin y lo agrega a la vista secundaria.
        $url = new \moodle_url('/local/demo/index.php', ['courseid' => $context->instanceid]);
        // Crea un nodo de navegación para el plugin y lo agrega a la vista secundaria.
        $node = \navigation_node::create(
            get_string('pluginname', 'local_demo'),
            $url,
            \navigation_node::TYPE_CUSTOM,
            null,
            'local_demo',
            new \pix_icon('i/import', '')
        );
        // Agrega el nodo a la vista secundaria.
        $secondaryview->add_node($node); 
    }

    public static function extend_course_nav_primary(\core\hook\navigation\primary_extend $hook): void {
        global $PAGE;
        $primaryview = $hook->get_primaryview();
        $context = $PAGE->context;

        if ($context->contextlevel != CONTEXT_COURSE) {
            return;
        }

        if (!has_capability('local/demo:view', $context)) {
            return;
        }

        $url = new \moodle_url('/local/demo/index.php', ['courseid' => $context->instanceid]);

        $node = \navigation_node::create(
            get_string('pluginname', 'local_demo'),
            $url,
            \navigation_node::TYPE_CUSTOM,
            null,
            'local_demo',
            new \pix_icon('i/import', '')
        );

        $primaryview->add_node($node); 
    }
}