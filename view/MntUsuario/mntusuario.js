var tabla;

function init() {

    // Conectar el formulario de usuarios
    $("#usuario_form").on("submit", function(e) {
        guardaryeditar(e);
    });

}

// Inicializar DataTable
$(document).ready(function() {

    tabla = $('#usuario_data').DataTable({

        "processing": true,
        "serverSide": false,

        "ajax": {
            url: '../../controller/usuario.php?op=listar',
            type: "GET",
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },

        "destroy": true,
        "responsive": true,
        "info": true,
        "pageLength": 10,
        "order": [[0, "asc"],],

        "language": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            "sInfo": "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando un total de 0 registros",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sSearch": "Buscar:",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            }
        }

    });

});

// Guardar o editar usuario
function guardaryeditar(e) {

    e.preventDefault();

    var formData = new FormData($("#usuario_form")[0]);

    $.ajax({

        url: "../../controller/usuario.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",

        success: function(datos) {

            if (datos.status === "success") {

                $('#usuario_form')[0].reset();
                $("#modalmantenimiento").modal('hide');

                $('#usuario_data').DataTable().ajax.reload();

                Swal.fire(
                    'Correcto',
                    datos.message,
                    'success'
                );

            } else {

                Swal.fire(
                    'Atención',
                    datos.message || 'No se pudo guardar el usuario.',
                    'warning'
                );

            }

        },

        error: function(xhr, status, error) {

    console.log("Estado:", status);
    console.log("Error:", error);
    console.log("Respuesta PHP:", xhr.responseText);

    Swal.fire(
        'Error al guardar',
        'Revisa la consola del navegador para conocer el problema.',
        'error'
    );
}

    });

}

// Mostrar datos para editar
function editar(user_id) {

    $.ajax({
        url: "../../controller/usuario.php?op=mostrar",
        type: "POST",
        data: {user_id: user_id},
        dataType: "json",

        success: function(data) {

            if (data.status === "error") {
                Swal.fire('Atención', data.message, 'warning');
                return;
            }

            $('#user_id').val(data.user_id);
            $('#user_nom').val(data.user_nom);
            $('#user_usuario').val(data.user_usuario);

            // La contraseña se deja vacía para conservarla al actualizar.
            $('#user_contra').val('');

            $('#mdltitulo').html('Editar Usuario');
            $('#modalmantenimiento').modal('show');
        },

        error: function(xhr) {
            console.log(xhr.responseText);
            Swal.fire('Error', 'No fue posible cargar el usuario.', 'error');
        }
    });

}

// Eliminar usuario
function eliminar(user_id) {

    Swal.fire({

        title: 'CRUD',
        text: "¿Desea eliminar este registro?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí',
        cancelButtonText: 'No',
        reverseButtons: true

    }).then((result) => {

        if (result.isConfirmed) {

            $.post(
                "../../controller/usuario.php?op=eliminar",
                {user_id: user_id},
                function(data) {

                    $('#usuario_data').DataTable().ajax.reload();

                    Swal.fire(
                        'Eliminado',
                        'El usuario fue eliminado correctamente.',
                        'success'
                    );

                }
            );

        }

    });

}

// Botón Nuevo Registro
$(document).on("click", "#btnNuevo", function() {

    $('#usuario_form')[0].reset();
    $('#user_id').val('');

    $('#mdltitulo').html('Nuevo Registro');

    $('#modalmantenimiento').modal('show');

});

// Ejecutar inicialización
init();
