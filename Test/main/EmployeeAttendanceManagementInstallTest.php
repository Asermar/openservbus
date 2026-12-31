<?php
/**
 * This file is part of OpenServBus plugin for FacturaScripts
 * Copyright (C) 2026 Oko Digital Experts, S.L.L. (Okodex)
 * @author Alexis Serafín <alexis@okodex.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public License
 * along with this program. If not, see http://www.gnu.org/licenses/.
 */

namespace FacturaScripts\Test\Plugins;

use FacturaScripts\Core\Base\DataBase;
use FacturaScripts\Core\DbUpdater;
use FacturaScripts\Plugins\OpenServBus\Model\EmployeeAttendanceManagement;
use FacturaScripts\Plugins\OpenServBus\Model\IdentificationMean;
use FacturaScripts\Test\Traits\LogErrorsTrait;
use PHPUnit\Framework\TestCase;

/**
 * @description
 * ## Creación de la tabla de fichajes en una instalación nueva
 *
 * `employee_attendance_managements` tiene una clave ajena a `identification_means`, así que el
 * modelo debe crear antes esa tabla. El test retira ambas tablas y deja el esquema como estaba.
 * Si alguna tiene datos, falla sin retirar nada.
 */
final class EmployeeAttendanceManagementInstallTest extends TestCase
{
    use LogErrorsTrait;

    /** En orden de retirada por la clave ajena. */
    private const TABLES = ['employee_attendance_managements', 'identification_means'];

    /** @var array|null tabla => si existía; null mientras no se pueda tocar el esquema */
    private $existing;

    /**
     * @description
     * Sin ninguna de las dos tablas, instanciar el modelo de fichajes crea ambas.
     */
    public function testInstalacionNuevaCreaLasTablas(): void
    {
        $db = new DataBase();
        $db->connect();

        foreach (self::TABLES as $table) {
            DbUpdater::dropTable($table);
        }
        DbUpdater::rebuild();

        foreach (self::TABLES as $table) {
            $this->assertFalse($db->tableExists($table), 'no se pudo retirar ' . $table);
        }

        new EmployeeAttendanceManagement();

        foreach (self::TABLES as $table) {
            $this->assertTrue($db->tableExists($table), 'no se ha creado ' . $table);
        }
    }

    protected function setUp(): void
    {
        $db = new DataBase();
        $db->connect();

        $existing = [];
        foreach (self::TABLES as $table) {
            $existing[$table] = $db->tableExists($table);
            if (false === $existing[$table]) {
                continue;
            }

            // DbQuery::count() devuelve 0 también si la consulta falla; un COUNT correcto siempre da una fila
            $rows = $db->select('SELECT COUNT(*) AS total FROM ' . $table);
            if (empty($rows)) {
                $this->fail('No se ha podido leer la tabla ' . $table . ': no se retira sin saber si tiene datos.');
            }
            if ((int)$rows[0]['total'] > 0) {
                $this->fail('La tabla ' . $table . ' tiene datos: este test la borraría. Usa una base vacía.');
            }
        }

        $this->existing = $existing;
    }

    protected function tearDown(): void
    {
        if (null !== $this->existing) {
            // el core marca como comprobada incluso la tabla que no pudo crear
            DbUpdater::rebuild();

            if ($this->existing['identification_means']) {
                new IdentificationMean();
            }
            if ($this->existing['employee_attendance_managements']) {
                new EmployeeAttendanceManagement();
            }

            foreach (self::TABLES as $table) {
                if (false === $this->existing[$table]) {
                    DbUpdater::dropTable($table);
                }
            }
            $this->existing = null;
        }

        $this->logErrors();
    }
}
