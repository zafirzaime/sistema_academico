<script>
const API_DOCENTES = '/api/docentes';
let modalDocente;

document.addEventListener('DOMContentLoaded', function () {
    modalDocente = new bootstrap.Modal(document.getElementById('docenteModal'));
    cargarDocentes();

    document.getElementById('formDocente').addEventListener('submit', guardarDocente);
});

function cargarDocentes() {
    fetch(API_DOCENTES)
        .then(response => response.json())
        .then(docentes => {
            const tbody = document.getElementById('tablaDocentes');
            tbody.innerHTML = '';

            docentes.forEach(docente => {
                tbody.innerHTML += `
                    <tr>
                        <td>${docente.id}</td>
                        <td>${docente.nombre}</td>
                        <td>${docente.apellido}</td>
                        <td>${docente.especialidad}</td>
                        <td>${docente.email}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editarDocente(${docente.id})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarDocente(${docente.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        })
        .catch(error => console.error('Error al cargar docentes:', error));
}

function nuevoDocente() {
    document.getElementById('modalTitulo').innerText = 'Nuevo Docente';
    document.getElementById('formDocente').reset();
    document.getElementById('docenteId').value = '';
}

function editarDocente(id) {
    fetch(`${API_DOCENTES}/${id}`)
        .then(response => response.json())
        .then(docente => {
            document.getElementById('modalTitulo').innerText = 'Editar Docente';
            document.getElementById('docenteId').value = docente.id;
            document.getElementById('nombre').value = docente.nombre;
            document.getElementById('apellido').value = docente.apellido;
            document.getElementById('especialidad').value = docente.especialidad;
            document.getElementById('email').value = docente.email;

            modalDocente.show();
        })
        .catch(error => console.error('Error al cargar docente:', error));
}

function guardarDocente(e) {
    e.preventDefault();

    const id = document.getElementById('docenteId').value;
    const datos = {
        nombre: document.getElementById('nombre').value,
        apellido: document.getElementById('apellido').value,
        especialidad: document.getElementById('especialidad').value,
        email: document.getElementById('email').value,
    };

    const url = id ? `${API_DOCENTES}/${id}` : API_DOCENTES;
    const metodo = id ? 'PUT' : 'POST';

    fetch(url, {
        method: metodo,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify(datos),
    })
        .then(response => {
            if (!response.ok) throw new Error('Error al guardar');
            return response.json();
        })
        .then(() => {
            modalDocente.hide();
            cargarDocentes();
        })
        .catch(error => {
            console.error('Error al guardar docente:', error);
            alert('Ocurrió un error al guardar el docente. Revisa los datos.');
        });
}

function eliminarDocente(id) {
    if (!confirm('¿Estás seguro de eliminar este docente?')) return;

    fetch(`${API_DOCENTES}/${id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
        },
    })
        .then(response => {
            if (!response.ok) throw new Error('Error al eliminar');
            cargarDocentes();
        })
        .catch(error => console.error('Error al eliminar docente:', error));
}
</script>