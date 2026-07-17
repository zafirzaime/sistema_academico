<script>
const API_CURSOS = '/api/cursos';
const API_DOCENTES_LISTA = '/api/docentes';
let modalCurso;

document.addEventListener('DOMContentLoaded', function () {
    modalCurso = new bootstrap.Modal(document.getElementById('cursoModal'));
    cargarDocentesSelect();
    cargarCursos();

    document.getElementById('formCurso').addEventListener('submit', guardarCurso);
});

function cargarDocentesSelect() {
    fetch(API_DOCENTES_LISTA)
        .then(response => response.json())
        .then(docentes => {
            const select = document.getElementById('docenteIdCurso');
            select.innerHTML = '<option value="">Selecciona un docente</option>';

            docentes.forEach(docente => {
                select.innerHTML += `<option value="${docente.id}">${docente.nombre} ${docente.apellido}</option>`;
            });
        })
        .catch(error => console.error('Error al cargar docentes:', error));
}

function cargarCursos() {
    fetch(API_CURSOS)
        .then(response => response.json())
        .then(cursos => {
            const tbody = document.getElementById('tablaCursos');
            tbody.innerHTML = '';

            cursos.forEach(curso => {
                const nombreDocente = curso.docente ? `${curso.docente.nombre} ${curso.docente.apellido}` : 'Sin asignar';

                tbody.innerHTML += `
                    <tr>
                        <td>${curso.id}</td>
                        <td>${curso.nombre}</td>
                        <td>${curso.codigo}</td>
                        <td>${curso.creditos}</td>
                        <td>${curso.horas}</td>
                        <td>${nombreDocente}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editarCurso(${curso.id})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarCurso(${curso.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        })
        .catch(error => console.error('Error al cargar cursos:', error));
}

function nuevoCurso() {
    document.getElementById('modalTituloCurso').innerText = 'Nuevo Curso';
    document.getElementById('formCurso').reset();
    document.getElementById('cursoId').value = '';
}

function editarCurso(id) {
    fetch(`${API_CURSOS}/${id}`)
        .then(response => response.json())
        .then(curso => {
            document.getElementById('modalTituloCurso').innerText = 'Editar Curso';
            document.getElementById('cursoId').value = curso.id;
            document.getElementById('nombreCurso').value = curso.nombre;
            document.getElementById('codigoCurso').value = curso.codigo;
            document.getElementById('creditosCurso').value = curso.creditos;
            document.getElementById('horasCurso').value = curso.horas;
            document.getElementById('docenteIdCurso').value = curso.docente_id;

            modalCurso.show();
        })
        .catch(error => console.error('Error al cargar curso:', error));
}

function guardarCurso(e) {
    e.preventDefault();

    const id = document.getElementById('cursoId').value;
    const datos = {
        nombre: document.getElementById('nombreCurso').value,
        codigo: document.getElementById('codigoCurso').value,
        creditos: parseInt(document.getElementById('creditosCurso').value),
        horas: parseInt(document.getElementById('horasCurso').value),
        docente_id: parseInt(document.getElementById('docenteIdCurso').value),
    };

    const url = id ? `${API_CURSOS}/${id}` : API_CURSOS;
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
            modalCurso.hide();
            cargarCursos();
        })
        .catch(error => {
            console.error('Error al guardar curso:', error);
            alert('Ocurrió un error al guardar el curso. Revisa los datos.');
        });
}

function eliminarCurso(id) {
    if (!confirm('¿Estás seguro de eliminar este curso?')) return;

    fetch(`${API_CURSOS}/${id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
        },
    })
        .then(response => {
            if (!response.ok) throw new Error('Error al eliminar');
            cargarCursos();
        })
        .catch(error => console.error('Error al eliminar curso:', error));
}
</script>