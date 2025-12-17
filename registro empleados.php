<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Control de Acceso</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }

        .tabs {
            display: flex;
            background: #f5f5f5;
            border-bottom: 2px solid #ddd;
        }

        .tab {
            flex: 1;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            background: #f5f5f5;
            border: none;
            font-size: 16px;
            transition: all 0.3s;
        }

        .tab:hover {
            background: #e0e0e0;
        }

        .tab.active {
            background: white;
            border-bottom: 3px solid #667eea;
            font-weight: bold;
            color: #667eea;
        }

        .content {
            padding: 30px;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            margin-right: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-info {
            background: #3b82f6;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #667eea;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-in {
            background: #d1fae5;
            color: #065f46;
        }

        .status-out {
            background: #fee2e2;
            color: #991b1b;
        }

        .card {
            background: #f9fafb;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 2em;
            margin-bottom: 5px;
        }

        .stat-card p {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏢 Sistema de Control de Acceso</h1>
            <p>Gestión de Empleados e Invitados</p>
        </div>

        <div class="tabs">
            <button class="tab active" onclick="showTab('registro')">📝 Registro</button>
            <button class="tab" onclick="showTab('empleados')">👥 Empleados</button>
            <button class="tab" onclick="showTab('invitados')">🎫 Invitados</button>
            <button class="tab" onclick="showTab('reportes')">📊 Reportes</button>
        </div>

        <div class="content">
            <!-- Tab Registro -->
            <div id="registro" class="tab-content active">
                <div class="grid">
                    <div class="card">
                        <h2>👤 Registro de Empleado</h2>
                        <form id="empleadoForm">
                            <div class="form-group">
                                <label>Nombre Completo:</label>
                                <input type="text" id="empNombre" required>
                            </div>
                            <div class="form-group">
                                <label>ID Empleado:</label>
                                <input type="text" id="empId" required>
                            </div>
                            <div class="form-group">
                                <label>Acción:</label>
                                <select id="empAccion">
                                    <option value="entrada">Entrada</option>
                                    <option value="salida">Salida</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Registrar</button>
                        </form>
                    </div>

                    <div class="card">
                        <h2>🎫 Registro de Invitado</h2>
                        <form id="invitadoForm">
                            <div class="form-group">
                                <label>Nombre del Invitado:</label>
                                <input type="text" id="invNombre" required>
                            </div>
                            <div class="form-group">
                                <label>Documento:</label>
                                <input type="text" id="invDoc" required>
                            </div>
                            <div class="form-group">
                                <label>Motivo de Visita:</label>
                                <input type="text" id="invMotivo" required>
                            </div>
                            <div class="form-group">
                                <label>Acción:</label>
                                <select id="invAccion">
                                    <option value="entrada">Entrada</option>
                                    <option value="salida">Salida</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success">Registrar Invitado</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tab Empleados -->
            <div id="empleados" class="tab-content">
                <h2>👥 Registro de Empleados</h2>
                <div id="alertEmpleados" class="alert"></div>
                <table id="tablaEmpleados">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Acción</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <!-- Tab Invitados -->
            <div id="invitados" class="tab-content">
                <h2>🎫 Registro de Invitados</h2>
                <div id="alertInvitados" class="alert"></div>
                <table id="tablaInvitados">
                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Nombre</th>
                            <th>Motivo</th>
                            <th>Acción</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <!-- Tab Reportes -->
            <div id="reportes" class="tab-content">
                <h2>📊 Reportes y Estadísticas</h2>
                
                <div class="card">
                    <h3>Consultar Horas Trabajadas</h3>
                    <div class="form-group">
                        <label>ID Empleado:</label>
                        <input type="text" id="reporteEmpId">
                    </div>
                    <div class="form-group">
                        <label>Fecha:</label>
                        <input type="date" id="reporteFecha">
                    </div>
                    <button onclick="generarReporte()" class="btn btn-info">Generar Reporte</button>
                </div>

                <div id="resultadoReporte"></div>

                <div class="grid" style="margin-top: 30px;">
                    <div class="stat-card">
                        <h3 id="totalEmpleados">0</h3>
                        <p>Empleados Registrados Hoy</p>
                    </div>
                    <div class="stat-card">
                        <h3 id="totalInvitados">0</h3>
                        <p>Invitados Registrados Hoy</p>
                    </div>
                    <div class="stat-card">
                        <h3 id="dentroActual">0</h3>
                        <p>Personas Dentro</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Inicializar datos en localStorage
        if (!localStorage.getItem('empleadosRegistros')) {
            localStorage.setItem('empleadosRegistros', JSON.stringify([]));
        }
        if (!localStorage.getItem('invitadosRegistros')) {
            localStorage.setItem('invitadosRegistros', JSON.stringify([]));
        }

        // Funciones de navegación
        function showTab(tabName) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById(tabName).classList.add('active');
            
            if (tabName === 'empleados') cargarTablaEmpleados();
            if (tabName === 'invitados') cargarTablaInvitados();
            if (tabName === 'reportes') actualizarEstadisticas();
        }

        // Registro de Empleado
        document.getElementById('empleadoForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const registro = {
                id: document.getElementById('empId').value,
                nombre: document.getElementById('empNombre').value,
                accion: document.getElementById('empAccion').value,
                fecha: new Date().toLocaleDateString('es-CO'),
                hora: new Date().toLocaleTimeString('es-CO'),
                timestamp: new Date().getTime()
            };
            
            const registros = JSON.parse(localStorage.getItem('empleadosRegistros'));
            registros.push(registro);
            localStorage.setItem('empleadosRegistros', JSON.stringify(registros));
            
            mostrarAlerta('alertEmpleados', 'Registro exitoso de ' + registro.nombre, 'success');
            this.reset();
            cargarTablaEmpleados();
        });

        // Registro de Invitado
        document.getElementById('invitadoForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const registro = {
                documento: document.getElementById('invDoc').value,
                nombre: document.getElementById('invNombre').value,
                motivo: document.getElementById('invMotivo').value,
                accion: document.getElementById('invAccion').value,
                fecha: new Date().toLocaleDateString('es-CO'),
                hora: new Date().toLocaleTimeString('es-CO'),
                timestamp: new Date().getTime()
            };
            
            const registros = JSON.parse(localStorage.getItem('invitadosRegistros'));
            registros.push(registro);
            localStorage.setItem('invitadosRegistros', JSON.stringify(registros));
            
            mostrarAlerta('alertInvitados', 'Invitado registrado: ' + registro.nombre, 'success');
            this.reset();
            cargarTablaInvitados();
        });

        // Cargar tabla de empleados
        function cargarTablaEmpleados() {
            const registros = JSON.parse(localStorage.getItem('empleadosRegistros'));
            const tbody = document.querySelector('#tablaEmpleados tbody');
            tbody.innerHTML = '';
            
            registros.reverse().forEach(reg => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${reg.id}</td>
                    <td>${reg.nombre}</td>
                    <td>${reg.accion.toUpperCase()}</td>
                    <td>${reg.fecha}</td>
                    <td>${reg.hora}</td>
                    <td><span class="status status-${reg.accion === 'entrada' ? 'in' : 'out'}">${reg.accion === 'entrada' ? 'DENTRO' : 'FUERA'}</span></td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Cargar tabla de invitados
        function cargarTablaInvitados() {
            const registros = JSON.parse(localStorage.getItem('invitadosRegistros'));
            const tbody = document.querySelector('#tablaInvitados tbody');
            tbody.innerHTML = '';
            
            registros.reverse().forEach(reg => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${reg.documento}</td>
                    <td>${reg.nombre}</td>
                    <td>${reg.motivo}</td>
                    <td>${reg.accion.toUpperCase()}</td>
                    <td>${reg.fecha}</td>
                    <td>${reg.hora}</td>
                    <td><span class="status status-${reg.accion === 'entrada' ? 'in' : 'out'}">${reg.accion === 'entrada' ? 'DENTRO' : 'FUERA'}</span></td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Generar reporte de horas trabajadas
        function generarReporte() {
            const empId = document.getElementById('reporteEmpId').value;
            const fecha = document.getElementById('reporteFecha').value;
            
            if (!empId || !fecha) {
                alert('Por favor complete todos los campos');
                return;
            }
            
            const registros = JSON.parse(localStorage.getItem('empleadosRegistros'));
            const fechaBusqueda = new Date(fecha).toLocaleDateString('es-CO');
            
            const registrosDia = registros.filter(r => 
                r.id === empId && r.fecha === fechaBusqueda
            );
            
            if (registrosDia.length === 0) {
                document.getElementById('resultadoReporte').innerHTML = 
                    '<div class="alert alert-error" style="display:block;">No se encontraron registros para esta fecha</div>';
                return;
            }
            
            // Calcular horas trabajadas
            let entradas = registrosDia.filter(r => r.accion === 'entrada');
            let salidas = registrosDia.filter(r => r.accion === 'salida');
            
            let totalMinutos = 0;
            for (let i = 0; i < Math.min(entradas.length, salidas.length); i++) {
                const entrada = new Date(`${entradas[i].fecha} ${entradas[i].hora}`);
                const salida = new Date(`${salidas[i].fecha} ${salidas[i].hora}`);
                totalMinutos += (salida - entrada) / 60000;
            }
            
            const horas = Math.floor(totalMinutos / 60);
            const minutos = Math.floor(totalMinutos % 60);
            
            document.getElementById('resultadoReporte').innerHTML = `
                <div class="card" style="margin-top: 20px;">
                    <h3>Reporte de ${registrosDia[0].nombre}</h3>
                    <p><strong>Fecha:</strong> ${fechaBusqueda}</p>
                    <p><strong>Total de registros:</strong> ${registrosDia.length}</p>
                    <p><strong>Entradas:</strong> ${entradas.length}</p>
                    <p><strong>Salidas:</strong> ${salidas.length}</p>
                    <p><strong>Tiempo total dentro:</strong> ${horas} horas y ${minutos} minutos</p>
                    
                    <h4 style="margin-top: 20px;">Detalle de Registros:</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Acción</th>
                                <th>Hora</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${registrosDia.map(r => `
                                <tr>
                                    <td>${r.accion.toUpperCase()}</td>
                                    <td>${r.hora}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            `;
        }

        // Actualizar estadísticas
        function actualizarEstadisticas() {
            const hoy = new Date().toLocaleDateString('es-CO');
            const empleados = JSON.parse(localStorage.getItem('empleadosRegistros'));
            const invitados = JSON.parse(localStorage.getItem('invitadosRegistros'));
            
            const empHoy = empleados.filter(e => e.fecha === hoy);
            const invHoy = invitados.filter(i => i.fecha === hoy);
            
            // Calcular personas dentro
            let dentroEmp = 0;
            const empIds = [...new Set(empHoy.map(e => e.id))];
            empIds.forEach(id => {
                const regs = empHoy.filter(e => e.id === id);
                const ultimo = regs[regs.length - 1];
                if (ultimo.accion === 'entrada') dentroEmp++;
            });
            
            let dentroInv = 0;
            const invDocs = [...new Set(invHoy.map(i => i.documento))];
            invDocs.forEach(doc => {
                const regs = invHoy.filter(i => i.documento === doc);
                const ultimo = regs[regs.length - 1];
                if (ultimo.accion === 'entrada') dentroInv++;
            });
            
            document.getElementById('totalEmpleados').textContent = empIds.length;
            document.getElementById('totalInvitados').textContent = invDocs.length;
            document.getElementById('dentroActual').textContent = dentroEmp + dentroInv;
        }

        // Mostrar alertas
        function mostrarAlerta(id, mensaje, tipo) {
            const alert = document.getElementById(id);
            alert.className = `alert alert-${tipo === 'success' ? 'success' : 'error'}`;
            alert.textContent = mensaje;
            alert.style.display = 'block';
            
            setTimeout(() => {
                alert.style.display = 'none';
            }, 3000);
        }

        // Inicializar fecha de hoy en el reporte
        document.getElementById('reporteFecha').valueAsDate = new Date();
    </script>
</body>
</html>