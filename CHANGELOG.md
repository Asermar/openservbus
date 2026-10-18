# Changelog

Cambios de la línea de versiones que mantiene Okodex sobre este plugin, con un tag anotado por
versión en el repo. **Empieza en la 4.05**: las anteriores (hasta la `v4.04`) están en los tags y en
el historial, no aquí — se escribe de aquí en adelante en vez de reconstruir hacia atrás, que sería
inventar.

Va en fichero propio y no en el `README.md` porque éste viene del proyecto original: una sección
nuestra ahí chocaría con cada actualización de aguas arriba.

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
