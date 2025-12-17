<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
</head>
<body>

<h1>Panel de estaciones</h1>

<template id="tpl-estacion">
  <button>
    <strong class="apodo"></strong><br>
    <span class="ubicacion"></span><br>
    Visitas: <span class="visitas"></span>
  </button>
</template>

<div id="lista"></div>

<script>
async function cargar() {
  const res = await fetch("https://mattprofe.com.ar/proyectos/app-estacion/");
  const data = await res.json();

  const tpl = document.querySelector("#tpl-estacion");
  const lista = document.querySelector("#lista");

  data.forEach(est => {
    const clone = tpl.content.cloneNode(true);
    clone.querySelector(".apodo").textContent = est.apodo;
    clone.querySelector(".ubicacion").textContent = est.ubicacion;
    clone.querySelector(".visitas").textContent = est.visitas;

    clone.querySelector("button").onclick = () => {
      location.href = "detalle/" + est.chipid;
    };

    lista.appendChild(clone);
  });
}

cargar();
</script>
</body>
</html>