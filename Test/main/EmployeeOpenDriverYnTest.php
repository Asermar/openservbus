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

use FacturaScripts\Core\Base\MiniLog;
use FacturaScripts\Plugins\OpenServBus\Model\Driver;
use FacturaScripts\Plugins\OpenServBus\Model\EmployeeOpen;
use FacturaScripts\Test\Traits\LogErrorsTrait;
use PHPUnit\Framework\TestCase;

/**
 * @description
 * ## Marca de conductor del empleado
 *
 * `EmployeeOpen::test()` recalcula `driver_yn` preguntando si hay algún conductor que apunte
 * al empleado. En un alta el empleado todavía no tiene id, y la consulta no puede lanzarse con
 * un id vacío: el motor la rechazaría en cada alta y dejaría un error de base de datos.
 */
final class EmployeeOpenDriverYnTest extends TestCase
{
    use LogErrorsTrait;

    /** @var Driver|null */
    private $driver;

    /** @var EmployeeOpen|null */
    private $employee;

    /**
     * @description
     * Dar de alta un empleado no registra ningún error de base de datos y lo deja sin marca
     * de conductor.
     */
    public function testAltaSinErrorDeSqlYSinMarcaDeConductor(): void
    {
        MiniLog::clear();

        $this->employee = $this->nuevoEmpleado('test-alta-empleado');
        $this->assertTrue($this->employee->save());

        $this->assertEmpty(MiniLog::read('database', ['critical', 'error']));
        $this->assertSame(0, $this->consultasAConductores(), 'sin id no hay conductor que buscar');

        $releido = new EmployeeOpen();
        $this->assertTrue($releido->load($this->employee->idemployee));
        $this->assertEquals(0, (int)$releido->driver_yn);
    }

    /**
     * @description
     * Con un conductor enlazado a un empleado existente, guardar el empleado lo marca como
     * conductor.
     */
    public function testEmpleadoConConductorQuedaMarcado(): void
    {
        $this->employee = $this->nuevoEmpleado('test-empleado-conductor');
        $this->assertTrue($this->employee->save());

        $this->driver = new Driver();
        $this->driver->idemployee = $this->employee->idemployee;
        $this->assertTrue($this->driver->save());

        MiniLog::clear();

        $empleado = new EmployeeOpen();
        $this->assertTrue($empleado->load($this->employee->idemployee));
        $this->assertTrue($empleado->save());
        $this->assertEmpty(MiniLog::read('database', ['critical', 'error']));
        // control positivo: con id la consulta sí se lanza y el registro la recoge
        $this->assertGreaterThan(0, $this->consultasAConductores());

        $releido = new EmployeeOpen();
        $this->assertTrue($releido->load($this->employee->idemployee));
        $this->assertEquals(1, (int)$releido->driver_yn);
    }

    private function consultasAConductores(): int
    {
        $total = 0;
        foreach (MiniLog::read('database', ['debug']) as $item) {
            if (false !== stripos($item['message'], 'FROM drivers  WHERE drivers.idemployee')) {
                $total++;
            }
        }
        return $total;
    }

    private function nuevoEmpleado(string $nombre): EmployeeOpen
    {
        $employee = new EmployeeOpen();
        $employee->nombre = $nombre;
        $employee->cod_employee = 'T' . mt_rand(10000, 99999);
        $employee->cifnif = '00000000T';
        $employee->num_seg_social = '000000000000';
        return $employee;
    }

    protected function tearDown(): void
    {
        if ($this->driver && $this->driver->exists()) {
            $this->driver->delete();
        }
        if ($this->employee && $this->employee->exists()) {
            $this->employee->delete();
        }
        $this->driver = null;
        $this->employee = null;

        $this->logErrors();
    }
}
