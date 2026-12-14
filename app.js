const boton = document.getElementById("btnCargar");
const contenedor = document.getElementById("videojuegos");
const estado = document.getElementById("estado");

boton.addEventListener("click", cargarVideojuegos);


async function cargarVideojuegos() {

    estado.textContent = "Cargando videojuegos...";
    estado.className = "cargando";
    contenedor.innerHTML = "";

    try {

        const respuesta = await fetch("videojuegos.php");

        if (!respuesta.ok) {
            throw new Error("Error al consultar");
        }

        const juegos = await respuesta.json();

        juegos.forEach(juego => {

            const tarjeta = document.createElement("article");
            tarjeta.className = "tarjeta";

            tarjeta.innerHTML = `
                <h3>🎮 ${juego.nombre}</h3>
                <p>Plataforma: ${juego.plataforma}</p>
                <p>Precio: $${juego.precio.toLocaleString("es-CO")}</p>
                <button>Ver detalle</button>
            `;

            tarjeta.querySelector("button").addEventListener("click", () => {
                verDetalle(juego.id);
            });

            contenedor.appendChild(tarjeta);

        });

        estado.textContent = `Se encontraron ${juegos.length} videojuegos`;
        estado.className = "exito";

    } catch (error) {

        estado.textContent = error.message;
        estado.className = "error";

    }
}



async function verDetalle(id) {

    estado.textContent = "Consultando videojuego...";
    estado.className = "cargando";

    try {

        const respuesta = await fetch(`videojuegos.php?id=${id}`);
        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.mensaje);
        }

        const juego = datos.videojuego;

        alert(
            `Nombre: ${juego.nombre}\n` +
            `Plataforma: ${juego.plataforma}\n` +
            `Precio: $${juego.precio}`
        );

        estado.textContent = "Videojuego encontrado correctamente";
        estado.className = "exito";

    } catch (error) {

        estado.textContent = error.message;
        estado.className = "error";

    }
}



const formulario = document.getElementById("formJuego");
const respuestaPost = document.getElementById("respuestaPost");

formulario.addEventListener("submit", async (evento) => {

    evento.preventDefault();

    const nuevoJuego = {
        nombre: document.getElementById("nombre").value.trim(),
        plataforma: document.getElementById("plataforma").value.trim(),
        precio: Number(document.getElementById("precio").value)
    };

    respuestaPost.textContent = "Enviando videojuego...";
    respuestaPost.className = "cargando";

    try {

        const respuesta = await fetch("videojuegos.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(nuevoJuego)

        });

        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.mensaje);
        }

        respuestaPost.textContent = datos.mensaje;
        respuestaPost.className = "exito";

        formulario.reset();

       
        await cargarVideojuegos();

    } catch (error) {

        respuestaPost.textContent = error.message;
        respuestaPost.className = "error";

    }

});
