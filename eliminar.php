<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Shortcut Icon" type="image/x-icon" href="images/logo.ico" />
    <meta name="description"
        content="Psicóloga especializada en terapia individual y de pareja. Aborda problemas de ansiedad, depresión, estrés, fobias, etc.">
    <title>Pía Cruz Dote | Psicóloga clínica</title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <script src="https://code.jquery.com/jquery-3.4.1.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .custom-hr {
            border: 0;
            height: 3px;
            background: #6d28d9;
        }

        .hover-move {
            transition: transform 0.3s ease;
        }

        .hover-move:hover {
            transform: translateY(-5px);
        }
    </style>
    <script>
        function mostrarPalabra(palabra) {
            const miOracion = document.getElementById(palabra).value;
            const palabras = miOracion.split(" ");

            for (let i = 0; i < palabras.length; i++) {
                palabras[i] = palabras[i][0].toUpperCase() + palabras[i].substr(1);
            }

            document.getElementById(palabra).value = palabras.join(" ");
        }
        var FnRut = {
            // Valida el rut con su cadena completa "XXXXXXXX-X"
            validaRut: function (rutCompleto) {
                rutCompleto = rutCompleto.replace("‐", "-");
                if (!/^[0-9]+[-|‐]{1}[0-9kK]{1}$/.test(rutCompleto))
                    return false;
                var tmp = rutCompleto.split('-');
                var digv = tmp[1];
                var rut = tmp[0];
                if (digv == 'K') digv = 'k';

                return (FnRut.dv(rut) == digv);
            },
            dv: function (T) {
                var M = 0, S = 1;
                for (; T; T = Math.floor(T / 10))
                    S = (S + T % 10 * (9 - M++ % 6)) % 11;
                return S ? S - 1 : 'k';
            }
        }

        $(document).ready(function () {
            $("#txt_rut_modificar").blur(function () {
                var rut = $("#txt_rut_modificar").val();

                if (rut === "") {
                    $("#msgerrorRut").html(""); // No mostrar ningún mensaje si está vacío
                    document.getElementById('txt_rut_modificar').style.backgroundColor = "";
                } else if (FnRut.validaRut(rut)) {
                    $("#msgerrorRut").html("&#10004;&#65039; El Rut es válido");
                    document.getElementById('txt_rut_modificar').style.backgroundColor = "";
                } else {
                    $("#msgerrorRut").html("&#10006;&#65039; El Rut no es válido");
                    alert("El Rut no es válido");
                    document.getElementById('txt_rut_modificar').value = "";
                    document.getElementById('txt_rut_modificar').style.backgroundColor = "#ffcccc";
                }
            });

            $("#txt_rut_modificar").focus(function () {
                document.getElementById('txt_rut_modificar').style.backgroundColor = "";
            });
        });

        var FnCorreo = {
            // Valida el correo electrónico
            validaCorreo: function (correo) {
                // Expresión regular para validar el formato del correo electrónico
                var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return regex.test(correo);
            }
        }

        $(document).ready(function () {
            $("#txt_email_modificar").blur(function () {
                if (FnCorreo.validaCorreo($("#txt_email_modificar").val())) {
                    $("#msgerrorCorreo").html("&#10004;&#65039; El Correo es válido");
                    document.getElementById('txt_email_modificar').style.backgroundColor = "";
                } else {
                    $("#msgerrorCorreo").html("&#10006;&#65039; El Correo no es válido");
                    alert("El Correo no es válido");
                    document.getElementById('txt_email_modificar').value = "";
                    document.getElementById('txt_email_modificar').style.backgroundColor = "#ffcccc";

                }
            });

            $("#txt_email_modificar").focus(function () {
                document.getElementById('txt_email_modificar').style.backgroundColor = "";
            });
        });
    </script>
</head>

<body>
    <div class="btn">
        <span class="fas fa-bars"></span>
    </div>
    <nav class="sidebar">
        <div class="logo">
            <img src="images/logoPiaCruz.jpg" alt="Logo Pia Cruz" />
        </div>
        <ul>
            <li><a href='horario.php'>Ver calendario</a></li>
            <li><a href='bloqueoHoras.php'>Bloqueo de horas</a></li>
            <li><a href='agendar.php'>Agendar</a></li>
            <li><a href='reagendar.php'>Reagendar</a></li>
            <li><a href='eliminar.php'>Eliminar</a></li>
            <li><a href='backup.php'>Backup</a></li>
            <hr class="custom-hr">
            <li><a href="index.php">Inicio</a></li>
            <li><a href="index.php#sobre_mi">Sobre mí</a></li>
            <li>
                <a href="index.php#metodologia" class="btn-primero">Metodología<span
                        class="fas fa-caret-down primero"></span></a>
                <ul class="mostrar-primero">
                    <li><a href="index.php#pas1">Paso 1: Agenda tu primera consulta</a></li>
                    <li><a href="index.php#pas2">Paso 2: Creamos un plan de trabajo</a></li>
                    <li>
                        <a href="index.php#pas3">Paso 3: Agendamiento de las próximas sesiones</a>
                    </li>
                </ul>
            </li>
            <li><a href="index.php#consultas" style="pointer-events: none; color: gray;">Agendar Consulta Presencial</a>
            </li>
            <li><a href="index.php#consultas">Agendar Consulta Online</a></li>
            <li><a href="index.php#pre11">Terapia Floral</a></li>
            <li>
                <a href="index.php#informacion" class="btn-segundo">Información para ti<span
                        class="fas fa-caret-down segundo"></span></a>
                <ul class="mostrar-segundo">
                    <li><a href="index.php#pre1">¿La primera sesión es gratis?</a></li>
                    <li>
                        <a href="index.php#pre2">¿Para qué me ayuda tomar una terapia psicológica?</a>
                    </li>
                    <li>
                        <a href="index.php#pre3">¿Mejor tomar una terapia con Psicólogo o Psiquiatra?</a>
                    </li>
                    <li><a href="index.php#pre4">¿Cuántas sesiones dura una terapia?</a></li>
                    <li>
                        <a href="index.php#pre5">¿Es mejor elegir una sesión presencial u online?</a>
                    </li>
                    <li>
                        <a href="index.php#pre6">¿A través de qué medios puedo pagar mi sesión psicológica?</a>
                    </li>
                    <li>
                        <a href="index.php#pre7">¿Las boletas de atención pueden ser reembolsables en todas las
                            ISAPRES?</a>
                    </li>
                    <li><a href="index.php#pre8">¿Es posible reagendar una consulta?</a></li>
                    <li><a href="index.php#pre9">¿Puedo cancelar una consulta?</a></li>
                    <li><a href="index.php#pre10">¿Qué es la terapia holística?</a></li>
                    <li>
                        <a href="index.php#pre11">¿En qué consiste La terapia con flores de Bach?</a>
                    </li>
                    <li>
                        <a href="index.php#pre12">¿Puedo agendar una sesión para Flores de Bach?</a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <section class="about-us">
        <div class="about">
            <div class="text">
                <h1>Eliminar Consulta</h1>
                <hr style="border: 0; height: 3px; background: #6d28d9;">
                <div id="modificar_consulta">
                    <br />
                    <div class="recordatorio" style="margin-top: 15px">
                        <h5>Eliminar Consulta</h5>
                        <form id="modifyForm" action="php/main_modificar_consulta.php" method="post">
                            <div class="row">
                                <div class="col-sx-12 col-sm-12">
                                    <label>Seleccione su reserva agendada</label><br>
                                    <select id="select_cita" name="select_cita" required
                                        style="border: 1px solid #b5b5b5; width: 100%; border-radius: 10px; padding: 5px;box-shadow: 10px 10px 5px #d6c4fd;">
                                        <option value="" style="display: none">
                                            Selecciona una cita
                                        </option>
                                        <!-- Opciones generadas dinámicamente desde el servidor -->
                                    </select>
                                </div>
                                <div class="col-sx-12 col-sm-12">
                                    <label>Tipo de Consulta</label><br>
                                    <select id="txt_tipo_modificar" name="txt_tipo_modificar" required
                                        style="border: 1px solid #b5b5b5; width: 100%; border-radius: 10px; padding: 5px;box-shadow: 10px 10px 5px #d6c4fd;" />
                                    <option value="" style="display: none">
                                        Selecciona un tipo de consulta
                                    </option>
                                    <option value="Presencial">
                                        Consulta Presencial
                                    </option>
                                    <option value="Online">
                                        Consulta Online
                                    </option>
                                    </select>
                                </div>
                                <div class="col-sx-12 col-sm-6">
                                    <label>RUT <span>12345678-K</span>&nbsp;&nbsp;&nbsp;<span
                                            id="msgerrorRut"></span></label><br>
                                    <input type="text" id="txt_rut_modificar" name="txt_rut_modificar" required
                                        style="border: 1px solid #b5b5b5; width: 100%; border-radius: 10px; padding: 5px;box-shadow: 10px 10px 5px #d6c4fd;" />
                                </div>
                                <div class="col-sx-12 col-sm-6">
                                    <label>Nombre y apellido</label><br>
                                    <input type="text" id="txt_nombre_modificar" name="txt_nombre_modificar" required
                                        onchange="mostrarPalabra('txt_nombre_modificar');"
                                        style="border: 1px solid #b5b5b5; width: 100%; border-radius: 10px; padding: 5px;box-shadow: 10px 10px 5px #d6c4fd;" />
                                </div>
                                <div class="col-sx-12 col-sm-6">
                                    <label>Email <span>nombre@mail.com</span>&nbsp;&nbsp;&nbsp;<span
                                            id="msgerrorCorreo"></span></label><br>
                                    <input type="email" id="txt_email_modificar" name="txt_email_modificar" required
                                        style="border: 1px solid #b5b5b5; width: 100%; border-radius: 10px; padding: 5px;box-shadow: 10px 10px 5px #d6c4fd;" />
                                </div>
                                <div class="col-sx-12 col-sm-6">
                                    <label>Teléfono <span>+56987654321</span></label><br>
                                    <input type="tel" id="txt_telefono_modificar" name="txt_telefono_modificar" required
                                        style="border: 1px solid #b5b5b5; width: 100%; border-radius: 10px; padding: 5px;box-shadow: 10px 10px 5px #d6c4fd;" />
                                </div>
                                <div class="col-sx-12 col-sm-12">
                                    <label>Motivo de Consulta</label><br>
                                    <select id="txt_motivo_modificar" name="txt_motivo_modificar" required
                                        style="border: 1px solid #b5b5b5; width: 100%; border-radius: 10px; padding: 5px;box-shadow: 10px 10px 5px #d6c4fd;">
                                        <option value="" style="display: none">
                                            Selecciona un motivo
                                        </option>
                                        <option value="Primera Sesión de Evaluación Individual">
                                            Primera Sesión de Evaluación (Terapia Individual)
                                        </option>
                                        <option value="Primera Sesión de Evaluación Terapia de Pareja">
                                            Primera Sesión de Evaluación (Terapia de Pareja)
                                        </option>
                                        <option value="Terapia Individual">Terapia Individual</option>
                                        <option value="Terapia de Pareja">Terapia de Pareja</option>
                                        <option value="Terapia Floral">Terapia Floral</option>
                                    </select>
                                </div>
                                <div class="col-sx-12 col-sm-6">
                                    <label>Dia</label><br>
                                    <input type="text" id="txt_dia_modificar" name="txt_dia_modificar" required
                                        style="border: 1px solid #b5b5b5; width: 100%; border-radius: 10px; padding: 5px;box-shadow: 10px 10px 5px #d6c4fd;" />
                                </div>
                                <div class="col-sx-12 col-sm-6">
                                    <label>Hora</label><br>
                                    <input type="text" id="txt_hora_modificar" name="txt_hora_modificar" required
                                        style="border: 1px solid #b5b5b5; width: 100%; border-radius: 10px; padding: 5px;box-shadow: 10px 10px 5px #d6c4fd;" />
                                </div>

                                <div class="col-sx-12 col-sm-12">

                                    <script>
                                        document.getElementById('txt_date_modificar').addEventListener('focus', function () {
                                            this.showPicker();
                                        });
                                    </script>

                                </div>
                            </div>


                        </form>
                        <br />
                        <form id="deleteForm" action="php/delete_cita.php" method="post">
                            <input type="hidden" id="delete_cita_id" name="delete_cita_id">
                            <button class="hover-move boton" id="deleteButton" type="button" onclick="confirmDelete()">
                                <i class="zmdi">&#128465;&#65039;</i> &nbsp;&nbsp; Eliminar Cita
                            </button>
                        </form>
                    </div>
                    <br><br>
                    <footer>
                        <div style="text-align: center; padding: 10px; background-color: #f1f1f1;">
                            <p>&copy; <span id="currentYear"></span> Facundo Gonzalez Vivo. Todos los derechos
                                reservados.
                            </p>
                            <p>Diseñado y programado por <a href="http://www.facundogonzalezvivo.cl"
                                    target="_blank">Facundo
                                    Gonzalez
                                    Vivo</a> <img src="images/facundo.jpg" alt="Logo"
                                    style="width: 30px; border-radius: 5px;" />
                            </p>
                        </div>
                    </footer>

                    <script>
                        document.getElementById('currentYear').textContent = new Date().getFullYear();
                    </script>
                    <script>
                        function confirmDelete() {
                            const selectedCita = document.getElementById('select_cita').value;
                            if (!selectedCita) {
                                alert("Por favor, selecciona una cita para eliminar.");
                                return;
                            }

                            const confirmation = confirm("¿Estás seguro de que deseas eliminar esta cita?");
                            if (confirmation) {
                                document.getElementById('delete_cita_id').value = selectedCita;
                                document.getElementById('deleteForm').submit();
                            }
                        }

                        fetch('php/get_occupied_slots.php')
                            .then(response => response.json())
                            .then(data => {
                                occupiedSlots = data;
                            })
                            .catch(error => console.error('Error fetching occupied slots:', error));
                        // Función para convertir la fecha de yyyy-mm-dd a dd-mm-yyyy
                        function formatDate(isoDate) {
                            const [year, month, day] = isoDate.split('-');
                            return `${day}-${month}-${year}`;
                        }

                        // Cargar citas agendadas del servidor y llenar el select
                        fetch('php/get_agendadas.php')
                            .then(response => response.json())
                            .then(data => {
                                // Ordenar las citas por fecha y luego por hora
                                data.sort((a, b) => {
                                    const dateA = new Date(`${a.dia} ${a.hora}`);
                                    const dateB = new Date(`${b.dia} ${b.hora}`);
                                    return dateA - dateB;
                                });

                                const selectCita = document.getElementById('select_cita');
                                data.forEach(cita => {
                                    const option = document.createElement('option');
                                    option.value = cita.id;
                                    option.textContent = `${formatDate(cita.dia)} - ${cita.hora}`;
                                    selectCita.appendChild(option);
                                });
                            })
                            .catch(error => console.error('Error fetching agendadas:', error));

                        // Llenar formulario con datos de cita seleccionada
                        document.getElementById('select_cita').addEventListener('change', function () {
                            const citaId = this.value;
                            if (citaId) {
                                fetch(`php/get_cita.php?id=${citaId}`)
                                    .then(response => response.json())
                                    .then(data => {
                                        document.getElementById('txt_nombre_modificar').value = data.nombre;
                                        document.getElementById('txt_tipo_modificar').value = data.consulta;
                                        document.getElementById('txt_rut_modificar').value = data.rut;
                                        document.getElementById('txt_email_modificar').value = data.email;
                                        document.getElementById('txt_telefono_modificar').value = data.telefono;
                                        document.getElementById('txt_motivo_modificar').value = data.motivo;
                                        document.getElementById('txt_dia_modificar').value = data.dia;
                                        document.getElementById('txt_hora_modificar').value = data.hora;
                                    })
                                    .catch(error => console.error('Error fetching cita:', error));
                            }
                        });

                    </script>

                </div>
            </div>
        </div>
    </section>
    <script src="js/app.js"></script>

</body>

</html>