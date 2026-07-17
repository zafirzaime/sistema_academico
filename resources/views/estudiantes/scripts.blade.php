<script>
const API_ESTUDIANTES = '/api/estudiantes';
let modalEstudiante;

document.addEventListener('DOMContentLoaded', function () {
    modalEstudiante = new bootstrap.Modal(document.getElementById('estudianteModal'));
    cargarEstudiantes();

    document.getElementById('formEstudiante').addEventListener('submit', guardarEstudiante);
});

function cargarEstudiantes() {
    fetch(API_ESTUDIANTES)
        .then(response => response.json())
        .then(estudiantes => {
            const tbody = document.getElementById('tablaEstudiantes');
            tbody.innerHTML = '';

            estudiantes.forEach(estudiante => {
                const cursos = estudiante.cursos && estudiante.cursos.length > 0
                    ? estudiante.cursos.map(c => c.nombre).join(', ')
                    : 'Ninguno';

                tbody.innerHTML += `
                    <tr>
                        <td>${estudiante.id}</td>
                        <td>${estudiante.nombre}</td>
                        <td>${estudiante.apellido}</td>
                        <td>${estudiante.codigo}</td>
                        <td>${estudiante.email}</td>
                        <td>${cursos}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editarEstudiante(${estudiante.id})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarEstudiante(${estudiante.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        })
        .catch(error => console.error('Error al cargar estudiantes:', error));
}

function nuevoEstudiante() {
    document.getElementById('modalTituloEstudiante').innerText = 'Nuevo Estudiante';
    document.getElementById('formEstudiante').reset();
    document.getElementById('estudianteId').value = '';
}

function editarEstudiante(id) {
    fetch(`${API_ESTUDIANTES}/${id}`)
        .then(response => response.json())
        .then(estudiante => {
            document.getElementById('modalTituloEstudiante').innerText = 'Editar Estudiante';
            document.getElementById('estudianteId').value = estudiante.id;
            document.getElementById('nombreEstudiante').value = estudiante.nombre;
            document.getElementById('apellidoEstudiante').value = estudiante.apellido;
            document.getElementById('codigoEstudiante').value = estudiante.codigo;
            document.getElementById('emailEstudiante').value = estudiante.email;

            modalEstudiante.show();
        })
        .catch(error => console.error('Error al cargar estudiante:', error));
}

function guardarEstudiante(e) {
    e.preventDefault();

    const id = document.getElementById('estudianteId').value;
    const datos = {
        nombre: document.getElementById('nombreEstudiante').value,
        apellido: document.getElementById('apellidoEstudiante').value,
        codigo: document.getElementById('codigoEstudiante').value,
        email: document.getElementById('emailEstudiante').value,
    };

    const url = id ? `${API_ESTUDIANTES}/${id}` : API_ESTUDIANTES;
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
            modalEstudiante.hide();
            cargarEstudiantes();
        })
        .catch(error => {
            console.error('Error al guardar estudiante:', error);
            alert('Ocurrió un error al guardar el estudiante. Revisa los datos.');
        });
}

function eliminarEstudiante(id) {
    if (!confirm('¿Estás seguro de eliminar este estudiante?')) return;

    fetch(`${API_ESTUDIANTES}/${id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
        },
    })
        .then(response => {
            if (!response.ok) throw new Error('Error al eliminar');
            cargarEstudiantes();
        })
        .catch(error => console.error('Error al eliminar estudiante:', error));
}
</script>