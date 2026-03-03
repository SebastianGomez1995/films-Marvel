document.addEventListener("DOMContentLoaded", function () {

    cargarPeliculas(1);

    function cargarPeliculas(pagina = 1, busqueda = "") {
        fetch("api/films.php?pagina=" + pagina + "&buscar=" + encodeURIComponent(busqueda))
            .then(response => response.text())
            .then(data => {
                document.getElementById("contenido").innerHTML = data;
            });
    }


    document.addEventListener("click", function (e) {

        if (e.target.closest("#btnAbrirAgregar")) {
            const form = document.getElementById("formPelicula");
            form.reset();
            document.getElementById("id").value = "";
            document.getElementById("btnGuardar").innerText = "Guardar";
        }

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

                    // Forzar apertura del modal si no abre por data-attributes
                    let modal = bootstrap.Modal.getOrCreateInstance(document.getElementById("miModal"));
                    modal.show();
                });
        }


        if (e.target.closest(".pagina-link")) {
            let pagina = e.target.closest(".pagina-link").dataset.pagina;
            let texto = document.getElementById("buscar").value.trim();
            cargarPeliculas(pagina, texto);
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
    });

    document.getElementById("btnBuscar").onclick = () => cargarPeliculas(1, document.getElementById("buscar").value.trim());
    document.getElementById("buscar").onkeyup = (e) => cargarPeliculas(1, e.target.value.trim());

    document.addEventListener("submit", function (e) {
        e.preventDefault();

        const formulario = e.target.closest("form");

        if (formulario && formulario.id === "formPelicula") {
            console.log("¡Formulario detectado correctamente!");

            let formData = new FormData(formulario);

            fetch("api/add_film.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === "ok") {
                        const modalElement = document.getElementById('miModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalElement);
                        if (modalInstance) modalInstance.hide();

                        alert(document.getElementById("id").value ? "¡Actualizado!" : "¡Guardado!");
                        cargarPeliculas(1);
                    } else {
                        alert("Error: " + data.message);
                    }
                })
                .catch(error => console.error("Error:", error));
        } else {
            console.warn("Submit ignorado. Origen real:", e.target);
        }
    });

    document.addEventListener("click", function (e) {
        const btnEliminar = e.target.closest(".btnEliminar");
        if (btnEliminar) {
            const id = btnEliminar.dataset.id;

            if (confirm("¿Estás seguro de que deseas eliminar esta película? Esta acción no se puede deshacer.")) {

                const formData = new FormData();
                formData.append("id", id);

                fetch("api/delete_film.php", {
                    method: "POST",
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === "ok") {
                            alert("Película eliminada correctamente");
                            cargarPeliculas(1);
                        } else {
                            alert("Error al eliminar: " + data.message);
                        }
                    })
                    .catch(error => console.error("Error:", error));
            }
        }


        if (e.target && e.target.id === "btnGuardar") {
            e.preventDefault();

            console.log("Clic detectado en btnGuardar");


            const idValue = document.getElementById("id").value;
            const formData = new FormData();

            formData.append("id", idValue);
            formData.append("title", document.getElementById("title").value);
            formData.append("duration", document.getElementById("duration").value);
            formData.append("summary", document.getElementById("summary").value);
            formData.append("image_url", document.getElementById("image_url").value);
            formData.append("date_", document.getElementById("date_").value);


            if (!document.getElementById("title").value) {
                alert("El título es obligatorio");
                return;
            }

            fetch("api/add_film.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    console.log("Respuesta servidor:", data);
                    if (data.status === "ok") {

                        const modalElement = document.getElementById('miModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
                        modalInstance.hide();


                        alert(idValue ? "¡Película actualizada!" : "¡Película agregada!");


                        cargarPeliculas(1);
                    } else {
                        alert("Error al guardar: " + (data.message || "Error desconocido"));
                    }
                })
                .catch(error => {
                    console.error("Error en Fetch:", error);
                    alert("No se pudo conectar con el servidor.");
                });
        }
    });
});