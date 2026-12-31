Qué necesita cada versión de OpenServBus para funcionar y con qué se ha probado.

## Requisitos versión 4.06

⚠️ **OpenServBus no funciona con PostgreSQL**: sus tablas no se pueden crear. Se midió en la 4.05, y la 4.06 no lo cambia. Usa MariaDB o MySQL.

| Necesita | Tipo | Mínimo | Probado con |
|---|---|---|---|
| Core de FacturaScripts | obligatoria | 2026 | de la 2026 a la 2026.95 (2026, 2026.1, 2026.2, 2026.3, 2026.4, 2026.5, 2026.6, 2026.65, 2026.7, 2026.71, 2026.72, 2026.8, 2026.85, 2026.9 y 2026.95) |
| PHP | obligatoria | 8.0 (8.1 desde FacturaScripts 2026.3) | 8.0, 8.1, 8.2, 8.3, 8.4 y 8.5 |
| MariaDB o MySQL | obligatoria | sin registro | MariaDB 10.11; MySQL, sin registro |
| CSVimport | opcional, para importar repostajes | sin registro; necesita PHP 8.1 | 6.41 |
| BuscadorAcumulado | opcional, para la búsqueda acumulada en los listados | 2.64 | 2.66 |

FacturaScripts comprueba que los plugins obligatorios estén activos, pero no su versión: los mínimos de otros plugins y las dependencias opcionales los documentamos nosotros.

Qué cambia respecto a la 4.05:

- En una instalación nueva, la tabla de fichajes se crea aunque no se hayan usado antes los medios de identificación. Los requisitos son los mismos.

## Requisitos versión 4.05

Los mismos que la 4.06, probados con las mismas versiones.

⚠️ En una instalación nueva, si no se han usado antes los medios de identificación, el listado de fichajes puede fallar porque su tabla no llega a crearse: instala la **4.06**.

## Requisitos versiones 4.0 a 4.04

| Necesita | Tipo | Mínimo | Probado con |
|---|---|---|---|
| Core de FacturaScripts | obligatoria | 2026 | sin registro |
| PHP | obligatoria | 8.0 | sin registro |

Qué cambia respecto a la 3.53:

- El mínimo sube a **FacturaScripts 2026**, porque el plugin usa los modelos `JoinModel`, que llegaron en esa versión.
