# Changelog

Cambios de la línea de versiones que mantiene Okodex sobre este plugin, con un tag anotado por
versión en el repo. **Empieza en la 4.05**: las anteriores (hasta la `v4.04`) están en los tags y en
el historial, no aquí — se escribe de aquí en adelante en vez de reconstruir hacia atrás, que sería
inventar.

Va en fichero propio y no en el `README.md` porque éste viene del proyecto original: una sección
nuestra ahí chocaría con cada actualización de aguas arriba.

## [4.06] — 2026-12-31

### Corregido

- **La tabla de fichajes se crea en una instalación nueva.**
  `employee_attendance_managements` tiene una clave ajena a `identification_means`, pero el
  `install()` del modelo **no preparaba esa tabla**: si nadie había usado antes los medios de
  identificación, el motor rechazaba el `CREATE TABLE` y el listado de fichajes fallaba. Una
  instalación donde la tabla ya existe no nota nada.

### Interno

- Test que **retira las dos tablas y comprueba que se crean**. Se niega a retirarlas si tienen
  datos o si no puede leerlas, que es lo que lo hace seguro de ejecutar en una instalación con uso.

## Requisitos versión 4.06

Va aquí y no en el `README.md` por el mismo motivo que el changelog: ese fichero viene del
proyecto original y una sección nuestra chocaría con cada actualización de aguas arriba.

| Necesita | Tipo | Mínimo | Probado con |
|---|---|---|---|
| Core de FacturaScripts | obligatoria | 2026 | 15 versiones: 2026, 2026.1, 2026.2, 2026.3, 2026.4, 2026.5, 2026.6, 2026.65, 2026.7, 2026.71, 2026.72, 2026.8, 2026.85, 2026.9 y 2026.95 |
| PHP | obligatoria | 8.0; **8.1 desde el core 2026.3**, que lo pide el core | 8.0.30, 8.1.34, 8.2.35, 8.3.36, 8.4.27 y 8.5.12 |
| MariaDB o MySQL | obligatoria | sin registro | MariaDB 10.11.18. MySQL, **sin registro** |
| **PostgreSQL** | — | — | **NO FUNCIONA**: ver debajo |
| CSVimport | opcional | sin registro; pide PHP 8.1 | 6.41 |
| BuscadorAcumulado | opcional | 2.64 | 2.66 |

«Probado con» dice sólo lo que se midió, y donde pone **sin registro** es que el dato no se tomó,
no que dé igual. FacturaScripts comprueba que los plugins obligatorios estén activos, pero no su
versión: los mínimos de otros plugins y las dependencias opcionales los documentamos nosotros.

**PostgreSQL no funciona, y no es que no se haya probado.** Medido sobre la **v4.05** en las 15
versiones del core, con PostgreSQL 13.23: **el esquema no llega a crearse**, por dos causas
—`drivers` y `helpers` repiten nombre de restricción, y `service_regular_periods` lleva un `DESC`
dentro de un `UNIQUE`—. **Este hotfix no lo toca** y su arreglo va en un plan aparte. Se dice aquí
porque la diferencia importa: no hay una cobertura pendiente, hay un motor en el que el plugin no
arranca, y con él no arranca nada de lo que lo requiera.

**HumanResources no es un requisito.** La convivencia se comprueba con sus tablas ya creadas
—2.15, sobre el core 2026.3—; en base virgen no se pudo probar, por un fallo suyo.

> **El mínimo de core es 2026, y no 2026.8.** `check-min-version.py` señala la 2026.8 por
> `setModelValues()`, pero ese método es de `ManualTemplateClass`, que es de **CSVimport** y no del
> core. Queda escrito para que nadie lo «corrija» dentro de tres meses creyendo que es un descuido.

## [4.05] — 2026-10-18

### Corregido

- **Dar de alta un empleado ya no lanza una consulta SQL rota.** Al comprobar si el empleado es
  conductor se concatenaba su `idemployee` en el `WHERE`, y en un alta ese id **todavía no existe**:
  la consulta salía incompleta y el motor la rechazaba en **cada alta**, dejando un error de base de
  datos en el registro. Pasaba desapercibido porque el guardado seguía adelante igual. Ahora, sin
  id, no se consulta nada —ningún conductor puede apuntar a un empleado que aún no existe, así que
  la respuesta se sabe sin preguntar— y, con id, va como entero en vez de concatenado.

- **El código de empleado y el código de vehículo se validan con la longitud de su columna.**
  `employees_open.cod_employee` y `vehicles.cod_vehicle` son `varchar(6)`, pero la validación del
  modelo aceptaba hasta 10 caracteres: un código de 7 a 10 pasaba el control y lo rechazaba después
  la base de datos con un «Data too long», o sea un error de motor en lugar del aviso del propio
  modelo. Ahora la validación y el mensaje anuncian el máximo real, 6. El código de servicio
  (`ServiceRegular`, `ServiceAssembly`) **no cambia**: su columna es `varchar(20)` y el límite de 10
  ya cabe.

**Comprobado antes de etiquetar, por quien publica**, con el runner del entorno de test de esta
copia: los cinco escenarios en verde —`main` 15, `with-buscadoracumulado` 8, `with-csvimport` 3,
`with-csvimport-buscadoracumulado` 4 y `with-humanresources` 5—, **35 tests, 187 aserciones y 0
fallos**.
