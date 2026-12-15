-- PruebaTecnica
-- Parte 2 - SQL
-- Motor de base de datos: MySQL

-- 1. Total facturado por cliente durante el año 2026.

SELECT c.nombre, SUM(f.total) AS total_facturado
FROM clientes c
INNER JOIN facturas f ON c.id = f.cliente_id
WHERE f.fecha >= '2026-01-01' AND f.fecha < '2027-01-01'
GROUP BY c.id, c.nombre
ORDER BY total_facturado DESC;

-- Se filtran las facturas del año 2026, se suman sus totales por cliente
-- y se organizan de mayor a menor.


-- 2. Clientes que nunca han tenido una factura.

SELECT c.id, c.nombre, c.nit, c.ciudad
FROM clientes c
LEFT JOIN facturas f ON c.id = f.cliente_id
WHERE f.id IS NULL;

-- LEFT JOIN permite obtener todos los clientes, incluso los que no tienen
-- facturas. Con IS NULL se seleccionan únicamente estos últimos.


-- 3. Facturas con saldo pendiente.

SELECT f.numero, c.nombre, f.total,
       COALESCE(SUM(p.monto), 0) AS valor_pagado,
       f.total - COALESCE(SUM(p.monto), 0) AS saldo
FROM facturas f
INNER JOIN clientes c ON f.cliente_id = c.id
LEFT JOIN pagos p ON f.id = p.factura_id
GROUP BY f.id, f.numero, c.nombre, f.total
HAVING saldo > 0;

-- Se suman los pagos de cada factura y ese valor se resta del total.
-- COALESCE devuelve 0 cuando la factura no tiene pagos, para que también
-- aparezcan las facturas sin ningún pago. HAVING filtra los saldos pendientes.


-- 4. NIT que aparecen más de una vez y cantidad de veces que aparecen.

SELECT nit, COUNT(*) AS cantidad
FROM clientes
WHERE nit IS NOT NULL
GROUP BY nit
HAVING COUNT(*) > 1;

-- Se agrupan los clientes por NIT y se cuenta cuántas veces se repite cada uno.
-- No se cuentan los NIT nulos, ya que no representan un NIT registrado.
