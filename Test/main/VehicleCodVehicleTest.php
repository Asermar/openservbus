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
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\OpenServBus\Model\Vehicle;
use FacturaScripts\Test\Traits\DefaultSettingsTrait;
use FacturaScripts\Test\Traits\LogErrorsTrait;
use PHPUnit\Framework\TestCase;

/**
 * @description
 * ## Longitud del código de vehículo
 *
 * `vehicles.cod_vehicle` es `varchar(6)`. `Vehicle::test()` tiene que rechazar un código más
 * largo con su propio mensaje, en vez de dejarlo llegar al INSERT y que sea la base de datos
 * quien lo rechace con «Data too long».
 */
final class VehicleCodVehicleTest extends TestCase
{
    use DefaultSettingsTrait;
    use LogErrorsTrait;

    /** @var Vehicle|null */
    private $vehicle;

    public static function setUpBeforeClass(): void
    {
        // el vehículo exige empresa o colaborador
        self::setDefaultSettings();
    }

    /**
     * @description
     * Un código de 7 caracteres lo rechaza `test()` con `invalid-alphanumeric-code` y máximo 6,
     * sin error de base de datos y sin llegar a insertar.
     */
    public function testCodigoDeSieteCaracteresLoRechazaTest(): void
    {
        $this->vehicle = $this->nuevoVehiculo('V' . mt_rand(100000, 999999));
        $this->assertSame(7, strlen($this->vehicle->cod_vehicle));

        MiniLog::clear();
        $this->assertFalse($this->vehicle->save());

        $errores = MiniLog::read('', ['critical', 'error']);
        $this->assertCount(1, $errores);
        $this->assertSame('invalid-alphanumeric-code', $errores[0]['original']);
        $this->assertSame('6', $errores[0]['context']['%max%']);

        foreach (MiniLog::read('database', ['debug']) as $item) {
            $this->assertStringNotContainsStringIgnoringCase('INSERT INTO `vehicles`', $item['message']);
        }
    }

    /**
     * @description
     * Un código de 6 caracteres, el máximo de la columna, se guarda.
     */
    public function testCodigoDeSeisCaracteresSeGuarda(): void
    {
        $this->vehicle = $this->nuevoVehiculo('V' . mt_rand(10000, 99999));
        $this->assertSame(6, strlen($this->vehicle->cod_vehicle));

        MiniLog::clear();
        $this->assertTrue($this->vehicle->save());
        $this->assertEmpty(MiniLog::read('', ['critical', 'error']));

        // control positivo: el registro de consultas sí recoge el INSERT
        $insertado = false;
        foreach (MiniLog::read('database', ['debug']) as $item) {
            if (false !== stripos($item['message'], 'INSERT INTO `vehicles`')) {
                $insertado = true;
            }
        }
        $this->assertTrue($insertado);
    }

    private function nuevoVehiculo(string $codigo): Vehicle
    {
        $vehicle = new Vehicle();
        $vehicle->cod_vehicle = $codigo;
        $vehicle->idempresa = Tools::settings('default', 'idempresa');
        $vehicle->matricula = 'TEST-' . $codigo;
        $vehicle->nombre = 'test-cod-vehicle';
        return $vehicle;
    }

    protected function tearDown(): void
    {
        if ($this->vehicle && $this->vehicle->exists()) {
            $this->vehicle->delete();
        }
        $this->vehicle = null;

        $this->logErrors();
    }
}
