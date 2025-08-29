<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset='utf-8' />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Shortcut Icon" type="image/x-icon" href="images/logo.ico" />
    <meta name="description"
        content="Psicóloga especializada en terapia individual y de pareja. Aborda problemas de ansiedad, depresión, estrés, fobias, etc.">
    <title>Pía Cruz Dote | Psicóloga clínica</title>
    <link rel='stylesheet' href='css/style.css' />
    <link rel='stylesheet' href='css/bootstrap.min.css' />
    <script src='https://code.jquery.com/jquery-3.4.1.js' />
    </script>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css' />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

    <!-- links para exportar a excel -->
    <script src="https://unpkg.com/xlsx@0.16.9/dist/xlsx.full.min.js"></script>
    <script src="https://unpkg.com/file-saverjs@latest/FileSaver.min.js"></script>
    <script src="https://unpkg.com/tableexport@latest/dist/js/tableexport.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <style>
        .custom-hr {
            border: 0;
            height: 3px;
            /* Grosor de la línea */
            background: #6d28d9;
            /* Color de la línea */
        }

        .hover-move {
            transition: transform 0.3s ease;
        }

        .hover-move:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>
    <div class="btn">
        <span class="fas fa-bars"></span>
    </div>
    <nav class='sidebar'>
        <div class='logo'>
            <img src="images/logoPiaCruz.jpg" alt="Logo Pia Cruz" />
        </div>
        <ul>
            <li><a href='horario.php'>Ver calendario</a></li>
            <li><a href='bloqueoHoras.php'>Bloqueo de horas</a></li>
            <li><a href='agendar.php'>Agendar</a></li>
            <li><a href='reagendar.php'>Reagendar</a></li>
            <li><a href='backup.php'>Backup</a></li>
            <hr class="custom-hr">
            <li><a href='index.php'>Inicio</a></li>
            <li><a href='index.php#sobre_mi'>Sobre mí</a></li>
            <li>
                <a href='index.php#metodologia' class='btn-primero'>Metodología<span
                        class='fas fa-caret-down primero'></span></a>
                <ul class='mostrar-primero'>
                    <li><a href='index.php#pas1'>Paso 1: Agenda tu primera consulta</a></li>
                    <li><a href='index.php#pas2'>Paso 2: Creamos un plan de trabajo</a></li>
                    <li>
                        <a href='index.php#pas3'>Paso 3: Agendamiento de las próximas sesiones</a>
                    </li>
                </ul>
            </li>
            <li><a href="index.php#consultas" style="pointer-events: none; color: gray;">Agendar Consulta Presencial</a>
            </li>
            <li><a href='index.php#consultas'>Agendar Consulta Online</a></li>
            <li><a href="index.php#pre11">Terapia Floral</a></li>
            <li>
                <a href='index.php#informacion' class='btn-segundo'>Información para ti<span
                        class='fas fa-caret-down segundo'></span></a>
                <ul class='mostrar-segundo'>
                    <li><a href='index.php#pre1'>¿La primera sesión es gratis?</a></li>
                    <li>
                        <a href='index.php#pre2'>¿Para qué me ayuda tomar una terapia psicológica?</a>
                    </li>
                    <li>
                        <a href='index.php#pre3'>¿Mejor tomar una terapia con Psicólogo o Psiquiatra?</a>
                    </li>
                    <li><a href='index.php#pre4'>¿Cuántas sesiones dura una terapia?</a></li>
                    <li>
                        <a href='index.php#pre5'>¿Es mejor elegir una sesión presencial u online?</a>
                    </li>
                    <li>
                        <a href='index.php#pre6'>¿A través de qué medios puedo pagar mi sesión psicológica?</a>
                    </li>
                    <li>
                        <a href='index.php#pre7'>¿Las boletas de atención pueden ser reembolsables en todas las
                            ISAPRES?</a>
                    </li>
                    <li><a href='index.php#pre8'>¿Es posible reagendar una consulta?</a></li>
                    <li><a href='index.php#pre9'>¿Puedo cancelar una consulta?</a></li>
                    <li><a href='index.php#pre10'>¿Qué es la terapia holística?</a></li>
                    <li>
                        <a href='#index.phppre11'>¿En qué consiste La terapia con flores de Bach?</a>
                    </li>
                    <li>
                        <a href='#index.phppre12'>¿Puedo agendar una sesión para Flores de Bach?</a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <section class='about-us'>
        <div class='about'>
            <div class='text'>
                <div id='bloqueoHoras'>
                    <h2>Backup</h2>
                    <div class='recordatorio'>
                        <form id="bookingForm">
                            <h2 class="text-center all-tittles">Base de datos de respaldo</h2>

                            <div
                                style="overflow-x: auto; overflow-y: auto; height: 300px; margin-bottom: 30px; border: 1px solid black">
                                <table class="table table-border table-hover" id="tabla">
                                    <thead>
                                        <tr>
                                            <th style="width: 100px; text-align: center">Consulta</th>
                                            <th style="width: 100px; text-align: center">Rut</th>
                                            <th style="width: 100px; text-align: center">Nombre</th>
                                            <th style="width: 100px; text-align: center">Email</th>
                                            <th style="width: 100px; text-align: center">Teléfono</th>
                                            <th style="width: 100px; text-align: center">Motivo</th>
                                            <th style="width: 100px; text-align: center">Día</th>
                                            <th style="width: 100px; text-align: center">Hora</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include("php/conexion.php");
                                        $sql = "SELECT * FROM psicologa_reserva ORDER BY dia ASC, hora ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <tr>
                                                <td style="width: 100px; text-align: center">
                                                    <?php echo $columna['consulta']; ?>
                                                </td>
                                                <td style="width: 100px; text-align: center"><?php echo $columna['rut']; ?>
                                                </td>
                                                <td style="width: 100px; text-align: center">
                                                    <?php echo $columna['nombre']; ?>
                                                </td>
                                                <td style="width: 100px; text-align: center">
                                                    <?php echo $columna['email']; ?>
                                                </td>
                                                <td style="width: 100px; text-align: center">
                                                    <?php echo $columna['telefono']; ?>
                                                </td>
                                                <td style="width: 100px; text-align: center">
                                                    <?php echo $columna['motivo']; ?>
                                                </td>
                                                <td style="width: 100px; text-align: center"><?php echo $columna['dia']; ?>
                                                </td>
                                                <td style="width: 100px; text-align: center"><?php echo $columna['hora']; ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <button class="hover-move  boton" id="btnExportar">
                                <i class="zmdi">&#128229;</i> &nbsp;&nbsp; Descargar plantilla excel
                            </button>
                        </form>
                    </div>
                </div>

                <br><br>
                <footer>
                    <div style="text-align: center; padding: 10px; background-color: #f1f1f1;">
                        <p>&copy; <span id="currentYear"></span> Facundo Gonzalez Vivo. Todos los derechos reservados.
                        </p>
                        <p>Diseñado y programado por <a href="http://www.facundogonzalezvivo.cl" target="_blank">Facundo
                                Gonzalez
                                Vivo</a> <img src="images/facundo.jpg" alt="Logo"
                                style="width: 30px; border-radius: 5px;" />
                        </p>
                    </div>
                </footer>

                <script>
                    document.getElementById('currentYear').textContent = new Date().getFullYear();
                </script>
            </div>
        </div>
    </section>

    <script src='js/app.js'></script>

    <!-- script para exportar a excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.2/xlsx.full.min.js"></script>
    <script>
        const $btnExportar = document.querySelector("#btnExportar"),
            $tabla = document.querySelector("#tabla");

        $btnExportar.addEventListener("click", function () {
            // Obtener los datos de la tabla en formato de matriz bidimensional
            let data = [];
            let rows = $tabla.querySelectorAll("tr");

            rows.forEach((row, index) => {
                let rowData = [];
                row.querySelectorAll("th, td").forEach(cell => {
                    rowData.push(cell.textContent.trim());
                });
                data.push(rowData);
            });

            // Crear un libro de trabajo y una hoja de trabajo
            let wb = XLSX.utils.book_new();
            let ws = XLSX.utils.aoa_to_sheet(data);

            // Estilos para las celdas
            let headerStyle = {
                font: { bold: true, color: { rgb: "FFFFFF" } },
                fill: { fgColor: { rgb: "4F81BD" } }, // Fondo azul
                alignment: { horizontal: "center" }
            };

            let cellStyle = {
                font: { color: { rgb: "000000" } },
                alignment: { horizontal: "center", vertical: "center" },
                border: {
                    top: { style: "thin", color: { rgb: "000000" } },
                    bottom: { style: "thin", color: { rgb: "000000" } },
                    left: { style: "thin", color: { rgb: "000000" } },
                    right: { style: "thin", color: { rgb: "000000" } }
                }
            };

            // Aplicar estilos a las celdas
            let range = XLSX.utils.decode_range(ws["!ref"]);
            for (let R = range.s.r; R <= range.e.r; ++R) {
                for (let C = range.s.c; C <= range.e.c; ++C) {
                    let cell_address = { c: C, r: R };
                    let cell_ref = XLSX.utils.encode_cell(cell_address);

                    if (R === 0) {
                        ws[cell_ref].s = headerStyle; // Estilo para la primera fila (encabezado)
                    } else {
                        ws[cell_ref].s = cellStyle; // Estilo para las demás celdas
                    }
                }
            }

            // Ajustar el ancho de las columnas
            ws['!cols'] = [{ wpx: 100 }, { wpx: 150 }, { wpx: 150 }, { wpx: 200 }, { wpx: 150 }, { wpx: 200 }, { wpx: 100 }, { wpx: 100 }];

            // Añadir la hoja de trabajo al libro de trabajo
            XLSX.utils.book_append_sheet(wb, ws, "Reporte de reservas");

            // Generar el archivo y descargarlo
            XLSX.writeFile(wb, "Reporte_de_reservas.xlsx");
        });
    </script>


</body>

</html>