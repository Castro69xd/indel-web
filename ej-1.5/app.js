const btn       = document.getElementById('btn-buscar');
const input     = document.getElementById('input-nombre');
const resultado = document.getElementById('resultado');

// Ejecutar búsqueda por defecto al cargar la página
buscarPokemon('charizard');

btn.addEventListener('click', () => buscarPokemon(input.value.trim().toLowerCase()));

// Permitir buscar también presionando Enter en el teclado
input.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') buscarPokemon(input.value.trim().toLowerCase());
});

async function buscarPokemon(nombre) {
  if (!nombre) return;

  resultado.innerHTML = '<p class="loading">Cargando...</p>';

  try {
    const resp = await fetch(`https://pokeapi.co/api/v2/pokemon/${nombre}`);

    if (!resp.ok) {
      throw new Error('Pokémon no encontrado');
    }

    const data = await resp.json();
    mostrar(data);
  } catch (err) {
    resultado.innerHTML = `<p class="error">❌ ${err.message}</p>`;
  }
}

function mostrar(p) {
  // Reducimos el array de estadísticas a un objeto plano fácil de leer
  const stats = p.stats.reduce((acc, s) => ({ ...acc, [s.stat.name]: s.base_stat }), {});
  
  // Mapeamos los tipos para crear contenedores HTML independientes (badges)
  const tiposHTML = p.types.map(t => {
    // Si el tipo es fire o flying usa su clase, si es otro usa 'default'
    const claseTipo = ['fire', 'flying'].includes(t.type.name) ? t.type.name : 'default';
    return `<span class="badge ${claseTipo}">${t.type.name}</span>`;
  }).join('');

  // Si es tipo fuego le ponemos el emoji de flama como en la foto, si no, uno de estrella por defecto
  const esFuego = p.types.some(t => t.type.name === 'fire');
  const iconoVisual = esFuego ? '🔥' : '⭐';

  resultado.innerHTML = `
    <article class="poke-card">
      <div class="poke-foto-contenedor">
        ${iconoVisual}
      </div>
      
      <div class="poke-info">
        <h2>${p.name}</h2>
        
        <div class="poke-tipos">
          ${tiposHTML}
        </div>
        
        <div class="poke-stats">
          <p><strong>HP:</strong> ${stats.hp || 0}</p>
          <p><strong>ATK:</strong> ${stats.attack || 0}</p>
          <p><strong>DEF:</strong> ${stats.defense || 0}</p>
          <p><strong>SPD:</strong> ${stats.speed || 0}</p>
          
          <div class="poke-dimensiones">
            <p><strong>Peso:</strong> ${p.weight / 10} kg</p>
            <p><strong>Altura:</strong> ${p.height / 10} m</p>
          </div>
        </div>
      </div>
    </article>
  `;
}