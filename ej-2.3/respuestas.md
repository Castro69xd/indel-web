# Respuestas · Ej 2.3

## ¿Por qué nunca se guardan contraseñas en texto plano?

Porque si la base de datos llega a filtrarse (por un hackeo, un backup mal
protegido, un error de configuración, etc.), cualquiera que acceda a esa
tabla vería directamente la contraseña real de cada usuario. Eso es grave por
dos razones: primero, esa persona podría entrar a la cuenta de ese usuario en
tu sistema; segundo, la mayoría de personas reutiliza contraseñas en varios
sitios, así que esa misma contraseña filtrada podría usarse para entrar a su
correo, sus redes sociales o su banco. Guardar solo un **hash** de la
contraseña evita este riesgo: aunque roben la tabla completa, no obtienen la
contraseña original, solo una cadena que no se puede revertir directamente.

## ¿Qué hace bcrypt diferente?

`password_hash()` en PHP usa por defecto el algoritmo **bcrypt**, que tiene dos
características clave frente a un hash simple como MD5 o SHA-1:

1. **Es lento a propósito.** Un hash normal (MD5, SHA-1) se calcula en
   microsegundos, lo que permite a un atacante probar miles de millones de
   contraseñas por segundo con fuerza bruta. Bcrypt está diseñado para tardar
   más tiempo en calcularse (unos cientos de milisegundos), lo que hace que
   probar todas las combinaciones posibles sea extremadamente lento y costoso.

2. **Incluye un "salt" aleatorio automáticamente.** Cada vez que se hashea una
   contraseña, bcrypt agrega un valor aleatorio distinto antes de calcular el
   hash. Esto significa que dos usuarios con la misma contraseña ("12345678")
   terminan con hashes completamente diferentes en la base de datos, evitando
   que un atacante use tablas precalculadas (rainbow tables) para revertir el
   hash rápidamente.

`password_verify($pwd, $hash)` se encarga de comparar la contraseña ingresada
contra el hash guardado, usando el mismo salt que se generó al crear ese hash,
sin que el desarrollador tenga que manejar esa lógica manualmente.

## Resumen

- **Texto plano:** una filtración expone las contraseñas reales de todos los usuarios.
- **Hash con bcrypt:** una filtración solo expone cadenas irreversibles, únicas por usuario y costosas de atacar por fuerza bruta.
