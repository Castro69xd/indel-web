// Fuente de verdad
const materias = [];

// Referencias al HTML
const form = document.getElementById("form-materia");
const tbody = document.querySelector("tbody");
const resultado = document.getElementById("resultado");
const estado = document.getElementById("estado");

// Cuando se envía el formulario
form.addEventListener("submit", function(e){

    e.preventDefault();

    const datos = new FormData(form);

    const nombre = datos.get("nombre");
    const nota = parseFloat(datos.get("nota"));
    const peso = parseFloat(datos.get("peso"));

    agregarMateria(nombre, nota, peso);

});

// Agregar una materia al arreglo
function agregarMateria(nombre, nota, peso){

    // Validar que la nota esté entre 0 y 10
    if(nota < 0 || nota > 10){
        alert("La nota debe estar entre 0 y 10.");
        return;
    }

    // Calcular el total de pesos actuales
    const totalPeso = materias.reduce((suma, materia) => suma + materia.peso, 0);

    // Validar que no pase de 100%
    if(totalPeso + peso > 100){
        alert("La suma de los pesos no puede ser mayor a 100%.");
        return;
    }

    // Agregar la materia al arreglo
    materias.push({
        nombre,
        nota,
        peso
    });

    // Limpiar el formulario
    form.reset();

    // Actualizar la tabla
    renderizar();
}

// Mostrar las materias en la tabla
function renderizar(){

    tbody.innerHTML = "";

    materias.forEach((materia, indice) => {

        tbody.innerHTML += `
            <tr>
                <td>${materia.nombre}</td>
                <td>${materia.nota.toFixed(1)}</td>
                <td>${materia.peso}%</td>
                <td>
                    <button class="eliminar" onclick="eliminar(${indice})">
                        ✕
                    </button>
                </td>
            </tr>
        `;

    });

    actualizarPromedio();

}

// Calcular el promedio ponderado
function actualizarPromedio() {

    if (materias.length === 0) {
        resultado.textContent = "0.00";
        estado.textContent = "Sin calcular";
        return;
    }

    const sumaPeso = materias.reduce((total, materia) => total + materia.peso, 0);

    const sumaNotas = materias.reduce((total, materia) => total + (materia.nota * materia.peso), 0);

    const promedio = sumaNotas / sumaPeso;

    resultado.textContent = promedio.toFixed(2);

    if (promedio >= 6) {
        estado.textContent = "✓ APROBADO";
        estado.style.color = "white";
    } else {
        estado.textContent = "✗ REPROBADO";
        estado.style.color = "yellow";
    }
}
// Eliminar una materia
window.eliminar = function(indice) {

    materias.splice(indice, 1);

    renderizar();

}