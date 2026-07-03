# Respuestas · Ej 2.2

## ¿Qué es una sentencia preparada?

Una sentencia preparada es una consulta SQL que se envía a la base de datos en dos
pasos separados. Primero se manda la estructura de la consulta con espacios vacíos
marcados como `?` (por ejemplo `INSERT INTO productos (nombre, precio) VALUES (?, ?)`),
y la base de datos la "compila" sin conocer todavía los valores reales. Después,
en un segundo paso, se envían los valores por separado con `execute([...])` para que
ocupen esos espacios.

## ¿Por qué previene la inyección SQL?

Porque la base de datos nunca mezcla el texto de la consulta con los datos del
usuario: los valores siempre se tratan como datos puros, nunca como parte del
código SQL. Si un usuario escribe algo como `'; DROP TABLE productos; --` en un
campo de texto, ese contenido simplemente se guarda como una cadena de texto
literal (el nombre de un producto, por ejemplo), en lugar de ejecutarse como una
instrucción SQL adicional.

En cambio, si concatenáramos la variable directamente dentro del string de la
consulta (`"INSERT INTO productos VALUES ('$nombre', ...)"`), el contenido
malicioso pasaría a formar parte del comando SQL real, permitiendo que un atacante
altere, borre o robe información de la base de datos.

## Resumen

- **Sin sentencias preparadas:** el código SQL y los datos del usuario se mezclan → riesgo de inyección.
- **Con sentencias preparadas:** el SQL y los datos viajan por separado → los datos nunca se interpretan como código.
