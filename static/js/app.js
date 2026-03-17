document.addEventListener("DOMContentLoaded", function () {

    cargarPeliculas(1);

    // --- FUNCIÓN PARA CARGAR CARTELERA ---
    function cargarPeliculas(pagina = 1, busqueda = "") {
        const tableHead = document.getElementById("tableHead");
        if (tableHead) {
            tableHead.innerHTML = `
                <tr>
                    <th>Nombre</th>
                    <th>Duración</th>
                    <th>Fecha</th>
                    <th>Detalles</th>
                    <th>Acciones</th>
                </tr>`;
        }

        fetch("api/films.php?pagina=" + pagina + "&buscar=" + encodeURIComponent(busqueda))
            .then(response => response.text())
            .then(data => {
                document.getElementById("contenido").innerHTML = data;
            });
    }

    // --- DELEGACIÓN DE CLICS GENERAL ---
    document.addEventListener("click", function (e) {
        
        // 1. NAVEGACIÓN: VOLVER A CARTELERA (Desde el menú lateral)
        if (e.target.closest("#menuCartelera")) {
            e.preventDefault();
            document.getElementById("mainTitle").innerText = "Cartelera Marvel";
            document.getElementById("searchContainer").classList.remove("d-none");
            document.getElementById("sectionActions").classList.remove("d-none");
            
            document.querySelectorAll(".nav-link").forEach(l => l.classList.remove("active"));
            document.getElementById("menuCartelera").classList.add("active");
            
            cargarPeliculas(1);
        }

        // 2. NAVEGACIÓN: IR A MIS PELÍCULAS (Desde el menú lateral)
        if (e.target.closest("#menuMisPeliculas")) {
            e.preventDefault();
            document.getElementById("mainTitle").innerText = "Mis Películas Vistas";
            document.getElementById("searchContainer").classList.add("d-none");
            document.getElementById("sectionActions").classList.add("d-none");

            document.querySelectorAll(".nav-link").forEach(l => l.classList.remove("active"));
            document.getElementById("menuMisPeliculas").classList.add("active");

            document.getElementById("tableHead").innerHTML = `
                <tr>
                    <th>Película</th>
                    <th>Fecha Vista</th>
                    <th>Nota</th>
                </tr>`;

            fetch("api/my_films.php")
                .then(res => res.text())
                .then(data => { document.getElementById("contenido").innerHTML = data; });
        }

        // 3. BOTÓN GUARDAR (Como es type="button", lo manejamos aquí)
        if (e.target && e.target.id === "btnGuardar") {
            const formulario = document.getElementById("formPelicula");
            const formData = new FormData(formulario);

            fetch("api/add_film.php", { method: "POST", body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.status === "ok") {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('miModal'));
                        if (modal) modal.hide();
                        alert(document.getElementById("id").value ? "¡Actualizado!" : "¡Guardado!");
                        cargarPeliculas(1);
                    } else {
                        alert("Error: " + data.message);
                    }
                });
        }

        // 4. MARCAR COMO VISTA
        const btnVista = e.target.closest(".btnVista");
        if (btnVista) {
            const id_film = btnVista.dataset.id;
            const score = prompt("¿Qué puntuación le das? (1-10)", "10");
            if (score !== null) {
                const formData = new FormData();
                formData.append("id_film", id_film);
                formData.append("score", score);
                fetch("api/mark_seen.php", { method: "POST", body: formData })
                    .then(res => res.json())
                    .then(data => {
                        alert(data.status === "ok" ? "¡Añadida a vistas!" : "Error: " + data.message);
                    });
            }
        }

        // 5. ABRIR MODAL AGREGAR
        if (e.target.closest("#btnAbrirAgregar")) {
            const form = document.getElementById("formPelicula");
            if (form) form.reset();
            document.getElementById("id").value = "";
            document.getElementById("btnGuardar").innerText = "Guardar";
        }
         if (e.target.closest(".btn-detalle")) {
            let id = e.target.closest(".btn-detalle").dataset.id;
            fetch("api/details.php?id=" + id)
                .then(res => res.json())
                .then(data => {
                    document.getElementById("detalleTitulo").textContent = data.title;
                    document.getElementById("detalleImagen").src = data.image_url;
                    document.getElementById("detalleResumen").textContent = data.summary;
                    new bootstrap.Modal(document.getElementById('detalleModal')).show();
                });
        }

        // 6. EDITAR
        if (e.target.closest(".btnEditar")) {
            let id = e.target.closest(".btnEditar").dataset.id;
            fetch("api/details.php?id=" + id)
                .then(res => res.json())
                .then(data => {
                    document.getElementById("id").value = data.id;
                    document.getElementById("title").value = data.title;
                    document.getElementById("duration").value = data.duration;
                    document.getElementById("date_").value = data.date_;
                    document.getElementById("summary").value = data.summary;
                    document.getElementById("image_url").value = data.image_url;
                    document.getElementById("btnGuardar").innerText = "Actualizar";
                    bootstrap.Modal.getOrCreateInstance(document.getElementById("miModal")).show();
                });
        }

        // 7. ELIMINAR
        if (e.target.closest(".btnEliminar")) {
            const id = e.target.closest(".btnEliminar").dataset.id;
            if (confirm("¿Eliminar película?")) {
                const fData = new FormData();
                fData.append("id", id);
                fetch("api/delete_film.php", { method: "POST", body: fData })
                    .then(res => res.json())
                    .then(data => { if (data.status === "ok") cargarPeliculas(1); });
            }
        }
    });

    // --- BUSCADOR ---
    document.getElementById("btnBuscar").onclick = () => cargarPeliculas(1, document.getElementById("buscar").value.trim());
    document.getElementById("buscar").onkeyup = (e) => cargarPeliculas(1, e.target.value.trim());

    // --- OTROS FORMULARIOS (Login/Registro - Estos sí suelen ser submit) ---
    document.addEventListener("submit", function (e) {
        if (e.target.id !== "formPelicula") {
            e.preventDefault();
            const url = e.target.id === "formLogin" ? "api/login.php" : "api/register.php";
            fetch(url, { method: "POST", body: new FormData(e.target) })
                .then(res => res.json())
                .then(data => {
                    if (data.status === "ok") location.reload();
                    else alert(data.message);
                });
        }
    });
});