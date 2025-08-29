<?php
// Conexión a la base de datos
include 'conexion.php'; // Asegúrate de que este archivo contiene la configuración correcta

$fecha = $_POST['txt_dia_modificar'];
$dateTime = new DateTime($fecha);
$fechaModificada = $dateTime->format('d-m-Y');

$hora = $_POST['txt_hora_modificar'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar si se recibió el ID de la cita
    if (isset($_POST['delete_cita_id']) && !empty($_POST['delete_cita_id'])) {
        $citaId = intval($_POST['delete_cita_id']); // Convertir a entero para mayor seguridad

        // Preparar la consulta SQL para eliminar la cita
        $sql = "DELETE FROM psicologa_reserva WHERE id = ?";
        $stmt = $conn->prepare($sql);

        // Verificar si la preparación fue exitosa
        if ($stmt) {
            // Enlazar parámetros y ejecutar
            $stmt->bind_param("i", $citaId);
            if ($stmt->execute()) {
                // Verificar si se eliminó alguna fila
                if ($stmt->affected_rows > 0) {

                    echo "<!DOCTYPE html>
                    <html lang='es'>
                        <head>
                            <meta charset='utf-8' />
                        </head>
                        <body>
                            <script>
                                alert('Hora eliminada con éxito'); window.location='../eliminar.php' 
                            </script>
                        </body>
                    </html>";
                } else {
                    echo "<!DOCTYPE html>
                    <html lang='es'>
                        <head>
                            <meta charset='utf-8' />
                        </head>
                        <body>
                            <script>
                                alert('No se encontró ninguna cita con el ID proporcionado.'); window.location='../eliminar.php' 
                            </script>
                        </body>
                    </html>";
                }
            } else {
                echo "Error al ejecutar la consulta: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error al preparar la consulta: " . $conn->error;
        }
    } else {
        echo "ID de cita no proporcionado.";
    }
} else {
    echo "Solicitud no válida.";
}

// Cerrar conexión
$conn->close();
