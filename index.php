<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SECOAI - Instituto Tecnológico de León</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        itl: { blue: '#1B396A', dark: '#12284b', deep: '#0B1324', card: '#13203B', gold: '#F59E0B' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .input-itl {
            width: 100%; border-radius: 0.5rem; padding: 0.65rem 0.85rem; font-size: 0.875rem;
            border: 1px solid #CBD5E1; transition: all 0.2s; background-color: #FFFFFF; color: #0F172A;
        }
        .dark .input-itl { background-color: #0B1324; border-color: #334155; color: #F8FAFC; }
        .input-itl:focus { outline: none; border-color: #1B396A; box-shadow: 0 0 0 3px rgba(27, 57, 106, 0.15); }
        .dark .input-itl:focus { border-color: #F59E0B; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2); }
        .section-tag {
            display: inline-block; background-color: #DBEAFE; color: #1B396A;
            font-size: 0.72rem; font-weight: 700; padding: 0.2rem 0.65rem; border-radius: 0.35rem; margin-bottom: 0.5rem;
        }
        .dark .section-tag { background-color: rgba(245, 158, 11, 0.18); color: #FBBF24; }
        @media print {
            body * { visibility: hidden; }
            #areaImpresionPDF, #areaImpresionPDF * { visibility: visible; }
            #areaImpresionPDF { position: fixed; left: 0; top: 0; width: 100%; background: #FFFFFF !important; color: #000000 !important; padding: 20px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="h-full bg-[#F1F5F9] dark:bg-[#0B1324] text-slate-800 dark:text-slate-100">

    <div id="loginScreen" class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-[#1B396A] via-[#12284b] to-[#0B1324]">
        <div class="w-full max-w-md bg-white dark:bg-[#13203B] rounded-2xl shadow-2xl overflow-hidden border border-white/10">
            <div class="bg-[#1B396A] p-6 text-center border-b-4 border-amber-500">
                <div class="w-14 h-14 mx-auto bg-white/10 rounded-2xl flex items-center justify-center text-amber-400 mb-3">
                    <i data-lucide="shield-check" class="w-8 h-8"></i>
                </div>
                <h1 class="text-xl font-extrabold text-white tracking-tight">SECOAI &bull; ITL</h1>
                <p class="text-xs text-blue-200 mt-0.5">Sistema de Control de Acceso Institucional</p>
            </div>

            <form onsubmit="handleLogin(event)" class="p-6 space-y-4">
                <div class="text-center mb-2">
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Bienvenido</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Por favor ingrese sus credenciales institucionales</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">Usuario *</label>
                    <input type="text" id="loginUser" value="admin" required class="input-itl" placeholder="Usuario o matrícula">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">Contraseña *</label>
                    <input type="password" id="loginPass" value="123456" required class="input-itl" placeholder="••••••••">
                </div>

                <div class="bg-slate-50 dark:bg-[#0B1324] p-3 rounded-xl border border-slate-200 dark:border-slate-800 text-[11px] space-y-1">
                    <p class="font-bold text-[#1B396A] dark:text-amber-400">Perfiles rápidos de demostración (clave: 123456):</p>
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        <button type="button" onclick="setLoginRole('admin')" class="px-2.5 py-1 rounded bg-[#eef3f9] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-semibold">Administrador</button>
                        <button type="button" onclick="setLoginRole('guardia')" class="px-2.5 py-1 rounded bg-[#eef3f9] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-semibold">Guardia Caseta</button>
                        <button type="button" onclick="setLoginRole('24240952')" class="px-2.5 py-1 rounded bg-[#eef3f9] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-semibold">Alumno</button>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#1B396A] hover:bg-[#12284b] text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4 text-amber-400"></i> Iniciar Sesión
                </button>
            </form>
            <div class="px-6 py-3 bg-slate-50 dark:bg-[#0E182D] border-t border-slate-100 dark:border-slate-800 text-center text-[11px] text-slate-400">
                2026 - Instituto Tecnológico de León &bull; SECOAI
            </div>
        </div>
    </div>

    <div id="appLayout" class="hidden min-h-screen flex flex-col">
        <header class="h-14 bg-[#1B396A] text-white px-4 flex items-center justify-between shadow-md z-30 sticky top-0 no-print">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="p-2 rounded-lg hover:bg-white/10 lg:hidden">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="flex items-center gap-2">
                    <span class="font-extrabold tracking-wide text-base">SECOAI <span class="text-amber-400">ITL</span></span>
                    <span id="badgeModuloActivo" class="hidden sm:inline-block ml-3 px-3 py-1 bg-amber-500 text-slate-950 font-extrabold text-xs uppercase rounded">
                        PANEL PRINCIPAL
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span id="liveClock" class="hidden md:inline-block font-mono text-xs text-blue-200">--:--:--</span>
                
                <div class="flex items-center gap-2 bg-white/10 px-3 py-1.5 rounded-xl text-xs">
                    <i data-lucide="user-circle" class="w-4 h-4 text-amber-400"></i>
                    <div class="hidden sm:block leading-tight">
                        <p id="headerUserName" class="font-bold">Usuario</p>
                        <p id="headerUserRole" class="text-[10px] text-amber-300">Rol</p>
                    </div>
                </div>

                <button type="button" onclick="toggleDarkMode()" title="Cambiar Tema"
                    class="p-2 rounded-xl bg-white/10 hover:bg-white/20 transition">
                    <i data-lucide="sun" class="w-4 h-4 hidden dark:block text-amber-400"></i>
                    <i data-lucide="moon" class="w-4 h-4 block dark:hidden"></i>
                </button>

                <button type="button" onclick="handleLogout()"
                    class="px-3 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center gap-1.5 transition">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> <span class="hidden sm:inline">Cerrar sesión</span>
                </button>
            </div>
        </header>

        <div class="flex-1 flex relative">
            <aside id="sidebar" class="w-64 bg-white dark:bg-[#13203B] border-r border-slate-200 dark:border-slate-800 flex-shrink-0 flex flex-col justify-between fixed lg:static inset-y-14 left-0 z-20 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 no-print">
                <nav id="sidebarNav" class="p-3 space-y-1 overflow-y-auto"></nav>
                <div class="p-4 border-t border-slate-100 dark:border-slate-800 text-[11px] text-slate-400">
                    <p class="font-bold text-[#1B396A] dark:text-amber-400">SECOAI ITL</p>
                    <p>Campus 1 &bull; León, Gto.</p>
                </div>
            </aside>

            <main class="flex-1 p-4 md:p-6 overflow-x-hidden space-y-6">

                <section id="modCaseta" class="module-view hidden space-y-5">
                    <div class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <span class="section-tag">CONTROL DE ACCESO INSTITUCIONAL</span>
                            <h2 class="text-xl font-extrabold text-[#1B396A] dark:text-white">Supervisión de Entradas y Salidas</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Monitoreo en tiempo real de comunidad estudiantil, personal y visitantes.</p>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                            <div class="px-3 py-2 rounded-xl bg-slate-50 dark:bg-[#0B1324] border border-slate-200 dark:border-slate-800">
                                <p id="kpiPeatonal" class="text-lg font-extrabold text-[#1B396A] dark:text-amber-400 font-mono">0</p>
                                <p class="text-[10px] font-bold text-slate-500">Accesos Hoy</p>
                            </div>
                            <div class="px-3 py-2 rounded-xl bg-slate-50 dark:bg-[#0B1324] border border-slate-200 dark:border-slate-800">
                                <p id="kpiInvitados" class="text-lg font-extrabold text-emerald-600 font-mono">0</p>
                                <p class="text-[10px] font-bold text-slate-500">Visitas Activas</p>
                            </div>
                            <div class="px-3 py-2 rounded-xl bg-slate-50 dark:bg-[#0B1324] border border-slate-200 dark:border-slate-800">
                                <p id="kpiGafetes" class="text-lg font-extrabold text-amber-600 font-mono">0</p>
                                <p class="text-[10px] font-bold text-slate-500">Gafetes Activos</p>
                            </div>
                            <div class="px-3 py-2 rounded-xl bg-slate-50 dark:bg-[#0B1324] border border-slate-200 dark:border-slate-800">
                                <p id="kpiVehiculos" class="text-lg font-extrabold text-blue-600 dark:text-blue-400 font-mono">0</p>
                                <p class="text-[10px] font-bold text-slate-500">Autos Hoy</p>
                            </div>
                        </div>
                    </div>

                    <div id="gridOperacionCaseta" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <div id="bloqueRehileteGuardia" class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                            <span class="section-tag">CONTROL DE REHILETE / CREDENCIAL</span>
                            <form onsubmit="escanearPeatonal(event)" class="space-y-4 mt-1">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">Número de Control / ID Único o Código de Barras *</label>
                                    <div class="flex gap-2">
                                        <input type="text" id="inputCodigoPeatonal" required maxlength="25" placeholder="INGRESE O ESCANEE CÓDIGO" class="input-itl font-mono font-bold uppercase">
                                        <button type="submit" class="px-5 py-2.5 bg-[#1B396A] dark:bg-amber-500 text-white dark:text-slate-950 font-extrabold rounded-xl text-xs shadow hover:opacity-95 transition">
                                            Verificar
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div id="resultadoTorniquete" class="hidden mt-4 p-4 rounded-xl border"></div>
                        </div>

                        <div id="tarjetaVisitantesActivos" class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                            <div class="flex items-center justify-between mb-3">
                                <span class="section-tag">VISITANTES ACTIVOS EN PLANTEL</span>
                                <button type="button" onclick="navegar('modVisitas', 'VISITAS Y GAFETES')" class="text-xs font-bold text-[#1B396A] dark:text-amber-400 hover:underline">+ Nuevo Pase</button>
                            </div>
                            <div id="casetaInvitadosList" class="space-y-2 max-h-64 overflow-y-auto">
                                <p class="text-xs text-slate-400 text-center py-6">No hay visitantes externos dentro del campus.</p>
                            </div>
                        </div>
                    </div>

                    <div id="bloqueControlEstatusAdmin" class="hidden bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                        <span class="section-tag">CONTROL DE ESTATUS DE ENTRADA / SALIDA (ADMINISTRADOR)</span>
                        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800 mt-2">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-[#DBEAFE] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-bold uppercase">
                                    <tr>
                                        <th class="p-3">ID Único</th>
                                        <th class="p-3">Titular</th>
                                        <th class="p-3">Entrada</th>
                                        <th class="p-3">Salida</th>
                                        <th class="p-3">Corroborado Por</th>
                                        <th class="p-3 text-center">Estatus Actual</th>
                                        <th class="p-3 text-center">Modificar Estatus</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaBitacoraAdminBody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="modPadron" class="module-view hidden space-y-4">
                    <div class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                        <div class="flex flex-col md:flex-row justify-between gap-3 mb-4">
                            <div class="flex-1">
                                <input type="text" id="buscarPadron" onkeyup="filtrarTabla('buscarPadron', 'tablaPadronBody')" placeholder="Filtrar por ID único, nombre, rol, carrera o departamento..." class="input-itl">
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <label class="cursor-pointer px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-2 transition">
                                    <i data-lucide="upload" class="w-4 h-4"></i> Carga Masiva CSV
                                    <input type="file" accept=".csv" onchange="subirCSV(event)" class="hidden">
                                </label>
                                <button type="button" onclick="abrirModalPersona()" class="px-4 py-2.5 rounded-xl bg-[#1B396A] dark:bg-amber-500 text-white dark:text-slate-950 text-xs font-extrabold flex items-center gap-2 shadow transition">
                                    <i data-lucide="plus" class="w-4 h-4"></i> Nuevo Registro
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-[#DBEAFE] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-bold uppercase">
                                    <tr>
                                        <th class="p-3">ID Único</th>
                                        <th class="p-3">Código Barras</th>
                                        <th class="p-3">Nombre Completo</th>
                                        <th class="p-3">Rol</th>
                                        <th class="p-3">Carrera / Departamento</th>
                                        <th class="p-3 text-center">Credencial</th>
                                        <th class="p-3 text-center">Estatus</th>
                                        <th class="p-3 text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaPadronBody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="modVisitas" class="module-view hidden space-y-4">
                    <div id="alertaPaseGenerado" class="hidden bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-300 dark:border-emerald-500/40 rounded-2xl p-4 shadow-sm">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div class="space-y-1 text-xs">
                                <span class="px-2.5 py-0.5 rounded bg-emerald-600 text-white font-extrabold uppercase text-[10px]">INVITADO ACTIVO EN PLANTEL</span>
                                <h3 id="resPaseNombre" class="text-base font-extrabold text-emerald-950 dark:text-white">-</h3>
                                <p id="resPaseDetalle" class="text-emerald-800 dark:text-emerald-200 font-medium">-</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button id="btnSalidaPaseReciente" type="button" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow flex items-center gap-1.5">
                                    <i data-lucide="log-out" class="w-4 h-4"></i> Dar Salida Ahora
                                </button>
                                <button type="button" onclick="document.getElementById('alertaPaseGenerado').classList.add('hidden')" class="p-2 rounded-xl bg-white/60 dark:bg-slate-800 text-xs font-bold">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                        <div class="flex flex-col md:flex-row justify-between gap-3 mb-4">
                            <div class="flex-1">
                                <input type="text" id="buscarVisitas" onkeyup="filtrarTabla('buscarVisitas', 'tablaVisitasBody')" placeholder="Filtrar visitantes por folio, nombre, identificación o departamento..." class="input-itl">
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="abrirModalGafetes()" class="px-4 py-2.5 rounded-xl bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-xs font-bold flex items-center gap-2 transition">
                                    <i data-lucide="badge-check" class="w-4 h-4 text-[#1B396A] dark:text-amber-400"></i> Pool Gafetes Rotativos
                                </button>
                                <button type="button" onclick="abrirModalVisita()" class="px-4 py-2.5 rounded-xl bg-[#1B396A] dark:bg-amber-500 text-white dark:text-slate-950 text-xs font-extrabold flex items-center gap-2 shadow transition">
                                    <i data-lucide="plus" class="w-4 h-4"></i> Nuevo Pase de Visita
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-[#DBEAFE] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-bold uppercase">
                                    <tr>
                                        <th class="p-3">Folio Pase</th>
                                        <th class="p-3">Nombre del Visitante</th>
                                        <th class="p-3">Identificación</th>
                                        <th class="p-3">Departamento / Motivo</th>
                                        <th class="p-3">Entrada</th>
                                        <th class="p-3">Salida</th>
                                        <th class="p-3 text-center">Estatus</th>
                                        <th class="p-3 text-center">Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaVisitasBody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="modUsuarios" class="module-view hidden space-y-4">
                    <div class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                        <div class="flex flex-col md:flex-row justify-between gap-3 mb-4">
                            <div class="flex-1">
                                <input type="text" id="buscarUsuarios" onkeyup="filtrarTabla('buscarUsuarios', 'tablaUsuariosBody')" placeholder="Filtrar cuentas de acceso por nombre, usuario o rol..." class="input-itl">
                            </div>
                            <button type="button" onclick="abrirModalUsuario()" class="px-4 py-2.5 rounded-xl bg-[#1B396A] dark:bg-amber-500 text-white dark:text-slate-950 text-xs font-extrabold flex items-center gap-2 shadow transition">
                                <i data-lucide="user-plus" class="w-4 h-4"></i> Alta de Cuenta / Rol
                            </button>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-[#DBEAFE] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-bold uppercase">
                                    <tr>
                                        <th class="p-3">Nombre</th>
                                        <th class="p-3">Usuario</th>
                                        <th class="p-3">Rol Asignado</th>
                                        <th class="p-3">ID Vinculado</th>
                                        <th class="p-3 text-center">Estatus</th>
                                        <th class="p-3 text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaUsuariosBody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="modVehicular" class="module-view hidden space-y-5">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <div class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                            <span class="section-tag">LECTURA VEHICULAR EN CASETA (LPR)</span>
                            <form onsubmit="simularLPR(event)" class="space-y-3 mt-1">
                                <div class="flex gap-2">
                                    <input type="text" id="lprPlacaInput" required maxlength="10" oninput="limpiarInputPlaca(this)" placeholder="Placa (Ej. GTO-458-A)" class="input-itl font-mono font-bold uppercase">
                                    <select id="lprMovimiento" class="input-itl w-36">
                                        <option value="ENTRADA">ENTRADA</option>
                                        <option value="SALIDA">SALIDA</option>
                                    </select>
                                    <button type="submit" class="px-4 py-2.5 bg-amber-500 text-slate-950 font-extrabold rounded-xl text-xs">Registrar</button>
                                </div>
                                <div id="resultadoLPR" class="hidden p-3 rounded-xl text-xs font-bold"></div>
                            </form>

                            <h3 class="text-xs font-bold uppercase text-slate-400 mt-5 mb-2">Bitácora Vehicular Reciente</h3>
                            <div id="listaBitacoraLPR" class="divide-y divide-slate-100 dark:divide-slate-800 text-xs max-h-56 overflow-y-auto"></div>
                        </div>

                        <div class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                            <span class="section-tag">VINCULAR PLACA VEHICULAR</span>
                            <form onsubmit="registrarVehiculo(event)" class="space-y-3 mt-1">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold mb-1">Tipo de Titular *</label>
                                        <select id="vehTipoTitular" onchange="toggleCamposTitularVehiculo()" class="input-itl">
                                            <option value="INSTITUCIONAL">Pertenece a la Institución</option>
                                            <option value="INVITADO">Invitado / Externo</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold mb-1">Número de Placa (Máx. 10) *</label>
                                        <input type="text" id="vehPlaca" required maxlength="10" oninput="limpiarInputPlaca(this)" placeholder="Ej. GUA-123-X" class="input-itl font-mono uppercase">
                                    </div>
                                </div>

                                <div id="bloqueTitularInstitucional" class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold mb-1">ID / Matrícula Institucional *</label>
                                        <input type="text" id="vehIdInstitucional" maxlength="20" placeholder="Ej. ALM-24240952" class="input-itl font-mono uppercase">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold mb-1">Nombre del Titular Institucional *</label>
                                        <input type="text" id="vehNombreInstitucional" maxlength="60" oninput="limpiarInputLetras(this)" placeholder="Nombre completo" class="input-itl uppercase">
                                    </div>
                                </div>

                                <div id="bloqueTitularInvitado" class="hidden grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold mb-1">Nombre del Invitado (Máx. 30 letras) *</label>
                                        <input type="text" id="vehNombreInvitado" maxlength="30" oninput="limpiarInputLetras(this)" class="input-itl uppercase" placeholder="Nombre del conductor">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold mb-1">Identificación Oficial *</label>
                                        <select id="vehIdInvitado" class="input-itl">
                                            <option value="INE">INE</option>
                                            <option value="Pasaporte">Pasaporte</option>
                                            <option value="Licencia de Conducir">Licencia de Conducir</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold mb-1">Marca *</label>
                                        <select id="vehMarca" onchange="toggleOtroInput('vehMarca', 'vehMarcaOtra')" class="input-itl">
                                            <option value="Nissan">Nissan</option>
                                            <option value="Chevrolet">Chevrolet</option>
                                            <option value="Volkswagen">Volkswagen</option>
                                            <option value="Toyota">Toyota</option>
                                            <option value="Honda">Honda</option>
                                            <option value="Mazda">Mazda</option>
                                            <option value="Kia">Kia</option>
                                            <option value="Hyundai">Hyundai</option>
                                            <option value="Ford">Ford</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                        <input type="text" id="vehMarcaOtra" maxlength="20" oninput="limpiarInputLetras(this)" placeholder="Especifique marca" class="hidden input-itl mt-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold mb-1">Modelo / Año *</label>
                                        <input type="text" id="vehModelo" required maxlength="25" placeholder="Ej. Versa 2023" class="input-itl">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold mb-1">Color *</label>
                                        <select id="vehColor" onchange="toggleOtroInput('vehColor', 'vehColorOtro')" class="input-itl">
                                            <option value="Blanco">Blanco</option>
                                            <option value="Negro">Negro</option>
                                            <option value="Gris">Gris</option>
                                            <option value="Plata">Plata</option>
                                            <option value="Rojo">Rojo</option>
                                            <option value="Azul">Azul</option>
                                            <option value="Verde">Verde</option>
                                            <option value="Café">Café</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                        <input type="text" id="vehColorOtro" maxlength="20" oninput="limpiarInputLetras(this)" placeholder="Especifique color" class="hidden input-itl mt-1.5 text-xs">
                                    </div>
                                </div>

                                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#1B396A] text-white font-bold text-xs shadow">Registrar Placa Vehicular</button>
                            </form>

                            <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800 mt-4">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-[#DBEAFE] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-bold">
                                        <tr><th class="p-2">Placa</th><th class="p-2">Titular</th><th class="p-2">Vehículo</th></tr>
                                    </thead>
                                    <tbody id="tablaVehiculosBody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="modPortalAlumno" class="module-view hidden space-y-5">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                        <div class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800 space-y-4">
                            <span class="section-tag">MI CREDENCIAL DIGITAL (SOLO CONSULTA)</span>
                            <div class="p-4 rounded-2xl bg-gradient-to-br from-[#1B396A] to-[#12284b] text-white space-y-2 border-b-4 border-amber-500">
                                <p class="text-[10px] uppercase tracking-wider text-blue-200">Instituto Tecnológico de León</p>
                                <h3 id="aluNombre" class="text-base font-extrabold">-</h3>
                                <p id="aluMatricula" class="font-mono text-amber-400 font-bold text-sm">-</p>
                                <p id="aluCarrera" class="text-xs text-blue-100">-</p>
                                <div class="pt-2 border-t border-white/15 flex justify-between items-center text-[11px]">
                                    <span id="aluCodigoBarras" class="font-mono">-</span>
                                    <span id="aluEstatus" class="px-2 py-0.5 rounded bg-emerald-500 text-slate-950 font-extrabold">VIGENTE</span>
                                </div>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                Presenta tu código de barras o ID único en la caseta de vigilancia para que el guardia registre tu entrada y salida.
                            </p>
                        </div>

                        <div class="lg:col-span-2 space-y-5">
                            <div class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                                <span class="section-tag">MIS VEHÍCULOS REGISTRADOS</span>
                                <div id="aluVehiculosList" class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-1"></div>
                            </div>

                            <div class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                                <span class="section-tag">HISTORIAL DE DÍAS Y HORARIOS DE ACCESO</span>
                                <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800 mt-1">
                                    <table class="w-full text-left text-xs">
                                        <thead class="bg-[#DBEAFE] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-bold">
                                            <tr>
                                                <th class="p-2.5">Fecha y Hora Entrada</th>
                                                <th class="p-2.5">Fecha y Hora Salida</th>
                                                <th class="p-2.5">Estatus</th>
                                            </tr>
                                        </thead>
                                        <tbody id="aluHistorialBody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="modReportes" class="module-view hidden space-y-4">
                    <div id="areaImpresionPDF" class="bg-white dark:bg-[#13203B] rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div>
                                <span class="section-tag">REPORTE DE ACCESOS Y AUDITORÍA</span>
                                <h2 class="text-base font-extrabold text-[#1B396A] dark:text-white">Bitácora Consolidada del Plantel - Instituto Tecnológico de León</h2>
                            </div>
                            <div class="flex flex-wrap gap-2 no-print">
                                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center gap-1.5 shadow">
                                    <i data-lucide="file-text" class="w-4 h-4"></i> Ver / Imprimir PDF
                                </button>
                                <button type="button" onclick="exportarTablaExcel()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow">
                                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Exportar Excel
                                </button>
                                <a href="api_acceso.php?action=respaldo_bd" class="px-4 py-2 rounded-xl bg-[#1B396A] hover:bg-[#12284b] text-white text-xs font-bold flex items-center gap-1.5 shadow">
                                    <i data-lucide="database-backup" class="w-4 h-4 text-amber-400"></i> Respaldo SQL
                                </a>
                            </div>
                        </div>

                        <div class="mb-3 no-print">
                            <input type="text" id="buscarReporte" onkeyup="filtrarTabla('buscarReporte', 'tablaReportesBody')" placeholder="Filtrar por categoría, folio, nombre o guardia que corroboró..." class="input-itl">
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
                            <table id="tablaReportes" class="w-full text-left text-xs">
                                <thead class="bg-[#DBEAFE] dark:bg-[#1B396A] text-[#1B396A] dark:text-white font-bold uppercase">
                                    <tr>
                                        <th class="p-3">Categoría</th>
                                        <th class="p-3">Folio / ID</th>
                                        <th class="p-3">Nombre</th>
                                        <th class="p-3">Detalle</th>
                                        <th class="p-3">Entrada</th>
                                        <th class="p-3">Salida</th>
                                        <th class="p-3">Corroboró</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaReportesBody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

            </main>
        </div>
    </div>

    <div id="modalPersona" class="hidden fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 no-print">
        <div class="bg-white dark:bg-[#13203B] rounded-2xl max-w-lg w-full shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-700">
            <div class="bg-[#1B396A] px-5 py-3.5 text-white font-bold flex justify-between items-center">
                <span>Registro en Padrón Institucional</span>
                <button type="button" onclick="cerrarModalPersona()"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="guardarPersona(event)" class="p-5 space-y-4">
                <input type="hidden" id="persId">
                <div>
                    <span class="section-tag">Información General</span>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Rol Institucional *</label>
                            <select id="persRol" onchange="actualizarPrefijoYCatalogoRol()" class="input-itl">
                                <option value="Alumno">Alumno</option>
                                <option value="Docente">Docente</option>
                                <option value="Administrativo">Administrativo</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">ID Único *</label>
                            <input type="text" id="persIdentificador" maxlength="20" oninput="sincronizarCodigoBarras()" required class="input-itl font-mono font-bold uppercase" placeholder="ALM-22240016">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1">Nombre Completo *</label>
                    <input type="text" id="persNombre" maxlength="80" oninput="limpiarInputLetras(this)" required class="input-itl uppercase" placeholder="APELLIDOS Y NOMBRE(S)">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label id="labelCarreraDepto" class="block text-xs font-bold mb-1">Carrera *</label>
                        <select id="persCarrera" required class="input-itl"></select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Código de Barras Credencial *</label>
                        <input type="text" id="persCodigoBarras" readonly required class="input-itl font-mono bg-slate-100 dark:bg-[#080E1A] text-slate-500">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" onclick="cerrarModalPersona()" class="px-4 py-2 rounded-xl bg-slate-200 dark:bg-slate-800 text-xs font-bold">Salir sin guardar</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#1B396A] dark:bg-amber-500 text-white dark:text-slate-950 text-xs font-extrabold shadow">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalVisita" class="hidden fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 no-print">
        <div class="bg-white dark:bg-[#13203B] rounded-2xl max-w-lg w-full shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-700">
            <div class="bg-[#1B396A] px-5 py-3.5 text-white font-bold flex justify-between items-center">
                <span>Nuevo Pase Temporal de Visitante</span>
                <button type="button" onclick="cerrarModalVisita()"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="registrarVisita(event)" class="p-5 space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nombre del Visitante (Máx. 30 letras) *</label>
                        <input type="text" id="visitaNombre" required maxlength="30" oninput="limpiarInputLetras(this)" class="input-itl uppercase" placeholder="Solo letras">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Identificación Oficial *</label>
                        <select id="visitaIdDoc" required class="input-itl">
                            <option value="INE">INE</option>
                            <option value="Pasaporte">Pasaporte</option>
                            <option value="Licencia de Conducir">Licencia de Conducir</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Departamento a Visitar *</label>
                        <select id="visitaDestino" required class="input-itl"></select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Motivo *</label>
                        <select id="visitaMotivo" required class="input-itl">
                            <option value="Trámite escolar">Trámite escolar</option>
                            <option value="Titulación">Titulación</option>
                            <option value="Proveedor">Proveedor</option>
                            <option value="Visita a docente">Visita a docente</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Referencia Corta (Máx. 15 caracteres)</label>
                    <input type="text" id="visitaDesc" maxlength="15" class="input-itl" placeholder="Ej. Edificio A">
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" onclick="cerrarModalVisita()" class="px-4 py-2 rounded-xl bg-slate-200 dark:bg-slate-800 text-xs font-bold">Cancelar</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#1B396A] dark:bg-amber-500 text-white dark:text-slate-950 text-xs font-extrabold shadow">Generar Pase Temporal</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalGafetes" class="hidden fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 no-print">
        <div class="bg-white dark:bg-[#13203B] rounded-2xl max-w-xl w-full shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-700">
            <div class="bg-[#1B396A] px-5 py-3.5 text-white font-bold flex justify-between items-center">
                <span>Pool de Gafetes Rotativos (Limpieza / Mantenimiento)</span>
                <button type="button" onclick="cerrarModalGafetes()"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-5">
                <div id="gridGafetes" class="grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
            </div>
        </div>
    </div>

    <div id="modalUsuario" class="hidden fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 no-print">
        <div class="bg-white dark:bg-[#13203B] rounded-2xl max-w-md w-full shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-700">
            <div class="bg-[#1B396A] px-5 py-3.5 text-white font-bold flex justify-between items-center">
                <span>Alta de Cuenta de Acceso por Rol</span>
                <button type="button" onclick="cerrarModalUsuario()"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="guardarUsuarioSistema(event)" class="p-5 space-y-3">
                <div>
                    <label class="block text-xs font-bold mb-1">Nombre Completo *</label>
                    <input type="text" id="usuNombre" maxlength="60" oninput="limpiarInputLetras(this)" required class="input-itl">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Usuario *</label>
                        <input type="text" id="usuUsername" maxlength="25" required class="input-itl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Contraseña *</label>
                        <input type="password" id="usuPassword" required value="123456" class="input-itl">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Rol de Acceso *</label>
                        <select id="usuRol" class="input-itl">
                            <option value="Guardia de Caseta">Guardia de Caseta</option>
                            <option value="Alumno">Alumno</option>
                            <option value="Administrador Principal">Administrador Principal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">ID Único (Si es Alumno)</label>
                        <input type="text" id="usuVinculo" maxlength="20" class="input-itl font-mono" placeholder="ALM-24240952">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" onclick="cerrarModalUsuario()" class="px-4 py-2 rounded-xl bg-slate-200 dark:bg-slate-800 text-xs font-bold">Cancelar</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#1B396A] dark:bg-amber-500 text-white dark:text-slate-950 text-xs font-extrabold shadow">Crear Cuenta</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const CARRERAS_ITL = [
            'Ingeniería en Sistemas Computacionales',
            'Ingeniería en Tecnologías de la Información y Comunicaciones',
            'Ingeniería Industrial',
            'Ingeniería Electromecánica',
            'Ingeniería Electrónica',
            'Ingeniería Mecatrónica',
            'Ingeniería en Gestión Empresarial',
            'Ingeniería en Logística'
        ];

        const DEPARTAMENTOS_ITL = [
            'Servicios Escolares',
            'Depto. Sistemas y Computación',
            'Depto. Ingeniería Industrial',
            'Depto. Metal-Mecánica',
            'Depto. Eléctrica y Electrónica',
            'Depto. Ciencias Económico-Administrativas',
            'Depto. Ciencias Básicas',
            'División de Estudios Profesionales',
            'Subdirección Académica',
            'Subdirección Administrativa',
            'Dirección General',
            'Centro de Información (Biblioteca)',
            'Recursos Financieros',
            'Recursos Humanos',
            'Gestión Tecnológica y Vinculación',
            'Centro de Cómputo'
        ];

        let sesionActual = null;

        function limpiarInputLetras(input) {
            input.value = input.value.replace(/[^a-zA-ZÁÉÍÓÚáéíóúÑñÜü\s]/g, '');
        }

        function limpiarInputPlaca(input) {
            input.value = input.value.toUpperCase().replace(/[^A-Z0-9\-]/g, '');
        }

        function llenarCatalogosDepartamentos() {
            document.getElementById('visitaDestino').innerHTML = DEPARTAMENTOS_ITL.map(d => `<option value="${d}">${d}</option>`).join('');
            actualizarPrefijoYCatalogoRol();
        }

        function actualizarPrefijoYCatalogoRol(mantenerValor = false) {
            const rol = document.getElementById('persRol').value;
            const inputId = document.getElementById('persIdentificador');
            const labelCat = document.getElementById('labelCarreraDepto');
            const selectCat = document.getElementById('persCarrera');

            const prefijos = { 'Alumno': 'ALM-', 'Docente': 'DOC-', 'Administrativo': 'ADM-' };
            const prefijo = prefijos[rol] || 'ALM-';

            if (!mantenerValor) {
                const actual = inputId.value.replace(/^(ALM-|DOC-|ADM-)/i, '');
                inputId.value = prefijo + actual;
            }

            if (rol === 'Alumno') {
                labelCat.textContent = 'Carrera *';
                selectCat.innerHTML = CARRERAS_ITL.map(c => `<option value="${c}">${c}</option>`).join('');
            } else {
                labelCat.textContent = 'Departamento *';
                selectCat.innerHTML = DEPARTAMENTOS_ITL.map(d => `<option value="${d}">${d}</option>`).join('');
            }

            sincronizarCodigoBarras();
        }

        function sincronizarCodigoBarras() {
            const inputId = document.getElementById('persIdentificador');
            inputId.value = inputId.value.toUpperCase().replace(/[^A-Z0-9\-]/g, '');
            const idVal = inputId.value.trim();
            document.getElementById('persCodigoBarras').value = idVal ? `ITL-${idVal}` : '';
        }

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('secoai_theme', isDark ? 'dark' : 'light');
            lucide.createIcons();
        }
        if (localStorage.getItem('secoai_theme') === 'dark') document.documentElement.classList.add('dark');

        setInterval(() => {
            document.getElementById('liveClock').textContent = new Date().toLocaleString('es-MX');
        }, 1000);

        function setLoginRole(u) {
            document.getElementById('loginUser').value = u;
            document.getElementById('loginPass').value = '123456';
        }

        function handleLogin(e) {
            e.preventDefault();
            const fd = new FormData();
            fd.append('action', 'login');
            fd.append('username', document.getElementById('loginUser').value);
            fd.append('password', document.getElementById('loginPass').value);

            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (!res.success) return alert(res.message);
                sesionActual = res.usuario;
                document.getElementById('headerUserName').textContent = res.usuario.nombre;
                document.getElementById('headerUserRole').textContent = res.usuario.rol;
                document.getElementById('loginScreen').classList.add('hidden');
                document.getElementById('appLayout').classList.remove('hidden');
                configurarMenuPorRol(res.usuario.rol);
            });
        }

        function configurarMenuPorRol(rol) {
            const nav = document.getElementById('sidebarNav');
            let items = [];

            if (rol === 'Administrador Principal') {
                items = [
                    { id: 'modCaseta', titulo: 'CONTROL DE BITÁCORAS', label: 'Control de Bitácoras', icon: 'layout-dashboard' },
                    { id: 'modPadron', titulo: 'PADRÓN INSTITUCIONAL', label: 'Padrón Institucional', icon: 'users' },
                    { id: 'modUsuarios', titulo: 'CUENTAS Y ROLES', label: 'Cuentas y Roles', icon: 'shield' },
                    { id: 'modVisitas', titulo: 'VISITAS Y GAFETES', label: 'Visitas y Gafetes', icon: 'ticket' },
                    { id: 'modVehicular', titulo: 'ESTACIONAMIENTO LPR', label: 'Estacionamiento LPR', icon: 'car' },
                    { id: 'modReportes', titulo: 'REPORTES PDF / EXCEL', label: 'Reportes PDF / Excel', icon: 'file-spreadsheet' }
                ];
                document.getElementById('bloqueRehileteGuardia').classList.add('hidden');
                document.getElementById('gridOperacionCaseta').className = 'grid grid-cols-1 gap-5';
                document.getElementById('bloqueControlEstatusAdmin').classList.remove('hidden');
            } else if (rol === 'Guardia de Caseta') {
                items = [
                    { id: 'modCaseta', titulo: 'CASETA DE VIGILANCIA', label: 'Rehilete Entradas / Salidas', icon: 'shield-check' },
                    { id: 'modVisitas', titulo: 'VISITAS Y GAFETES', label: 'Visitas y Gafetes', icon: 'ticket' },
                    { id: 'modVehicular', titulo: 'ESTACIONAMIENTO LPR', label: 'Estacionamiento LPR', icon: 'car' }
                ];
                document.getElementById('bloqueRehileteGuardia').classList.remove('hidden');
                document.getElementById('gridOperacionCaseta').className = 'grid grid-cols-1 lg:grid-cols-2 gap-5';
                document.getElementById('bloqueControlEstatusAdmin').classList.add('hidden');
            } else {
                items = [
                    { id: 'modPortalAlumno', titulo: 'MI PORTAL ESTUDIANTIL (CONSULTA)', label: 'Mi Credencial y Accesos', icon: 'graduation-cap' }
                ];
            }

            nav.innerHTML = items.map(i => `
                <button type="button" onclick="navegar('${i.id}', '${i.titulo}')"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold text-slate-700 dark:text-slate-200 hover:bg-[#eef3f9] dark:hover:bg-[#1B396A] transition">
                    <i data-lucide="${i.icon}" class="w-4 h-4 text-[#1B396A] dark:text-amber-400"></i> ${i.label}
                </button>
            `).join('');

            navegar(items[0].id, items[0].titulo);
        }

        function handleLogout() {
            const fd = new FormData();
            fd.append('action', 'logout');
            fetch('api_acceso.php', { method: 'POST', body: fd }).then(() => {
                sesionActual = null;
                document.getElementById('appLayout').classList.add('hidden');
                document.getElementById('loginScreen').classList.remove('hidden');
            });
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }

        function navegar(modId, titulo) {
            document.querySelectorAll('.module-view').forEach(v => v.classList.add('hidden'));
            document.getElementById(modId).classList.remove('hidden');
            document.getElementById('badgeModuloActivo').textContent = titulo;
            if (window.innerWidth < 1024) document.getElementById('sidebar').classList.add('-translate-x-full');
            cargarDatosSegunRol();
        }

        function cargarDatosSegunRol() {
            if (!sesionActual) return;
            if (sesionActual.rol === 'Alumno') {
                cargarPortalAlumno();
            } else {
                cargarResumen();
                cargarVisitas();
                cargarGafetes();
                cargarVehiculos();
                if (sesionActual.rol === 'Administrador Principal') {
                    cargarPadron();
                    cargarUsuariosSistema();
                }
            }
            lucide.createIcons();
        }

        function escanearPeatonal(e) {
            e.preventDefault();
            const fd = new FormData();
            fd.append('action', 'escanear_peatonal');
            fd.append('codigo', document.getElementById('inputCodigoPeatonal').value);

            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                const box = document.getElementById('resultadoTorniquete');
                box.classList.remove('hidden');
                document.getElementById('inputCodigoPeatonal').value = '';
                if (res.success) {
                    box.className = 'mt-4 p-4 rounded-xl border bg-emerald-50 dark:bg-emerald-500/15 border-emerald-300 text-emerald-900 dark:text-emerald-200 text-xs space-y-1';
                    box.innerHTML = `
                        <p class="font-extrabold text-sm">${res.torniquete}</p>
                        <p><strong>Titular:</strong> ${res.data.nombre} (${res.data.identificador})</p>
                        <p><strong>Perfil:</strong> ${res.data.rol} - ${res.data.detalle}</p>
                        <p><strong>Movimiento:</strong> ${res.data.movimiento} &bull; ${res.data.timestamp}</p>
                        <p><strong>Corroboró:</strong> ${res.data.corroborado_por}</p>
                    `;
                    cargarResumen();
                } else {
                    box.className = 'mt-4 p-4 rounded-xl border bg-rose-50 dark:bg-rose-500/15 border-rose-300 text-rose-900 dark:text-rose-200 text-xs font-bold';
                    box.textContent = res.message;
                }
            });
        }

        function cambiarEstatusBitacora(id, nuevoEstatus) {
            const fd = new FormData();
            fd.append('action', 'cambiar_estatus_bitacora');
            fd.append('id', id);
            fd.append('nuevo_estatus', nuevoEstatus);
            fetch('api_acceso.php', { method: 'POST', body: fd }).then(() => cargarResumen());
        }

        function cargarPortalAlumno() {
            fetch('api_acceso.php?action=portal_alumno').then(r => r.json()).then(res => {
                if (!res.success) return;
                const p = res.perfil;
                document.getElementById('aluNombre').textContent = p.nombre || sesionActual.nombre;
                document.getElementById('aluMatricula').textContent = 'ID Único: ' + (p.identificador || '-');
                document.getElementById('aluCarrera').textContent = p.carrera_depto || '-';
                document.getElementById('aluCodigoBarras').textContent = p.codigo_barras || '-';

                const est = document.getElementById('aluEstatus');
                const vigente = p.estado_activo == 1 && p.credencial_activa == 1;
                est.textContent = vigente ? 'VIGENTE' : 'INACTIVA';
                est.className = vigente
                    ? 'px-2 py-0.5 rounded bg-emerald-500 text-slate-950 font-extrabold'
                    : 'px-2 py-0.5 rounded bg-rose-500 text-white font-extrabold';

                document.getElementById('aluVehiculosList').innerHTML = res.vehiculos.length === 0
                    ? '<p class="text-xs text-slate-400">No tienes vehículos vinculados.</p>'
                    : res.vehiculos.map(v => `
                        <div class="p-3 rounded-xl bg-slate-50 dark:bg-[#0B1324] border border-slate-200 dark:border-slate-800 text-xs">
                            <p class="font-mono font-extrabold text-[#1B396A] dark:text-amber-400">${v.placa}</p>
                            <p class="font-semibold">${v.marca} ${v.modelo} (${v.color})</p>
                        </div>
                    `).join('');

                document.getElementById('aluHistorialBody').innerHTML = res.accesos.length === 0
                    ? '<tr><td colspan="3" class="p-3 text-center text-slate-400">Aún no cuentas con registros de acceso.</td></tr>'
                    : res.accesos.map(a => `
                        <tr>
                            <td class="p-2.5 font-mono">${a.fecha_entrada}</td>
                            <td class="p-2.5 font-mono">${a.fecha_salida || 'En plantel'}</td>
                            <td class="p-2.5"><span class="px-2 py-0.5 rounded font-bold ${a.estatus === 'DENTRO' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700'}">${a.estatus}</span></td>
                        </tr>
                    `).join('');
            });
        }

        function abrirModalPersona(p = null) {
            document.getElementById('persId').value = p ? p.id : '';
            document.getElementById('persRol').value = p ? p.rol : 'Alumno';
            document.getElementById('persIdentificador').value = p ? p.identificador : '';
            document.getElementById('persNombre').value = p ? p.nombre : '';
            actualizarPrefijoYCatalogoRol(Boolean(p));
            if (p) {
                document.getElementById('persCarrera').value = p.carrera_depto;
                document.getElementById('persCodigoBarras').value = p.codigo_barras;
            }
            document.getElementById('modalPersona').classList.remove('hidden');
        }

        function cerrarModalPersona() {
            document.getElementById('modalPersona').classList.add('hidden');
        }

        function guardarPersona(e) {
            e.preventDefault();
            const fd = new FormData();
            fd.append('action', 'guardar_persona');
            fd.append('id', document.getElementById('persId').value);
            fd.append('rol', document.getElementById('persRol').value);
            fd.append('identificador', document.getElementById('persIdentificador').value);
            fd.append('nombre', document.getElementById('persNombre').value);
            fd.append('carrera_depto', document.getElementById('persCarrera').value);
            fd.append('codigo_barras', document.getElementById('persCodigoBarras').value);

            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (!res.success) return alert(res.message);
                cerrarModalPersona();
                cargarPadron();
            });
        }

        function eliminarPersona(id, nombre, identificador) {
            if (!confirm(`¿Está seguro de eliminar permanentemente del padrón a ${nombre} (${identificador})?`)) return;
            const fd = new FormData();
            fd.append('action', 'eliminar_persona');
            fd.append('id', id);
            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (!res.success) return alert(res.message);
                cargarPadron();
                cargarUsuariosSistema();
                cargarVehiculos();
            });
        }

        function toggleEstatusPersona(id, campo) {
            const fd = new FormData();
            fd.append('action', 'toggle_estatus_persona');
            fd.append('id', id);
            fd.append('campo', campo);
            fetch('api_acceso.php', { method: 'POST', body: fd }).then(() => cargarPadron());
        }

        function subirCSV(e) {
            const file = e.target.files[0];
            if (!file) return;
            const fd = new FormData();
            fd.append('action', 'carga_masiva_csv');
            fd.append('archivo_csv', file);
            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                alert(res.success ? `Carga masiva completada: ${res.procesados} alumnos procesados.` : res.message);
                cargarPadron();
                cargarUsuariosSistema();
            });
        }

        function abrirModalUsuario() {
            document.getElementById('modalUsuario').classList.remove('hidden');
        }

        function cerrarModalUsuario() {
            document.getElementById('modalUsuario').classList.add('hidden');
        }

        function guardarUsuarioSistema(e) {
            e.preventDefault();
            const fd = new FormData();
            fd.append('action', 'guardar_usuario_sistema');
            fd.append('nombre', document.getElementById('usuNombre').value);
            fd.append('username', document.getElementById('usuUsername').value);
            fd.append('password', document.getElementById('usuPassword').value);
            fd.append('rol', document.getElementById('usuRol').value);
            fd.append('identificador_vinculado', document.getElementById('usuVinculo').value);

            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (!res.success) return alert(res.message);
                cerrarModalUsuario();
                e.target.reset();
                cargarUsuariosSistema();
            });
        }

        function toggleUsuarioSistema(id) {
            const fd = new FormData();
            fd.append('action', 'toggle_usuario_sistema');
            fd.append('id', id);
            fetch('api_acceso.php', { method: 'POST', body: fd }).then(() => cargarUsuariosSistema());
        }

        function eliminarUsuarioSistema(id, nombre) {
            if (!confirm(`¿Está seguro de eliminar la cuenta de usuario de ${nombre}?`)) return;
            const fd = new FormData();
            fd.append('action', 'eliminar_usuario_sistema');
            fd.append('id', id);
            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (!res.success) return alert(res.message);
                cargarUsuariosSistema();
            });
        }

        function abrirModalVisita() {
            document.getElementById('modalVisita').classList.remove('hidden');
        }

        function cerrarModalVisita() {
            document.getElementById('modalVisita').classList.add('hidden');
        }

        function abrirModalGafetes() {
            cargarGafetes();
            document.getElementById('modalGafetes').classList.remove('hidden');
        }

        function cerrarModalGafetes() {
            document.getElementById('modalGafetes').classList.add('hidden');
        }

        function registrarVisita(e) {
            e.preventDefault();
            const fd = new FormData();
            fd.append('action', 'registrar_invitado');
            fd.append('guest_name', document.getElementById('visitaNombre').value);
            fd.append('guest_id_doc', document.getElementById('visitaIdDoc').value);
            fd.append('guest_destination', document.getElementById('visitaDestino').value);
            fd.append('guest_reason', document.getElementById('visitaMotivo').value);
            fd.append('guest_description', document.getElementById('visitaDesc').value);

            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    cerrarModalVisita();
                    e.target.reset();

                    const inv = res.invitado;
                    document.getElementById('resPaseNombre').textContent = `${inv.nombre_visitante} (${inv.codigo_ticket})`;
                    document.getElementById('resPaseDetalle').textContent = `Identificación: ${inv.identificacion_visitante} | Destino: ${inv.destino} (${inv.motivo}) | Entrada: ${inv.fecha_entrada}`;
                    const btnSalida = document.getElementById('btnSalidaPaseReciente');
                    btnSalida.onclick = () => {
                        salidaVisita(inv.codigo_ticket);
                        document.getElementById('alertaPaseGenerado').classList.add('hidden');
                    };
                    document.getElementById('alertaPaseGenerado').classList.remove('hidden');

                    cargarVisitas();
                    cargarResumen();
                    lucide.createIcons();
                } else {
                    alert(res.message);
                }
            });
        }

        function cargarVisitas() {
            fetch('api_acceso.php?action=listar_visitas').then(r => r.json()).then(res => {
                document.getElementById('tablaVisitasBody').innerHTML = res.data.map(v => {
                    const activo = v.estatus === 'DENTRO';
                    return `
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="p-3 font-mono font-bold text-[#1B396A] dark:text-amber-400">${v.codigo_ticket}</td>
                            <td class="p-3 font-bold">${v.nombre_visitante}</td>
                            <td class="p-3 font-mono">${v.identificacion_visitante}</td>
                            <td class="p-3">${v.destino} <span class="text-slate-400">(${v.motivo})</span></td>
                            <td class="p-3 font-mono">${v.fecha_entrada}</td>
                            <td class="p-3 font-mono">${v.fecha_salida || '-'}</td>
                            <td class="p-3 text-center">
                                <span class="px-2 py-0.5 rounded font-bold ${activo ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700'}">
                                    ${activo ? 'ACTIVO' : 'FINALIZADO'}
                                </span>
                            </td>
                            <td class="p-3 text-center">
                                ${activo
                                    ? `<button onclick="salidaVisita('${v.codigo_ticket}')" class="px-3 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold">Dar Salida</button>`
                                    : `<span class="text-slate-400">Cerrado</span>`
                                }
                            </td>
                        </tr>
                    `;
                }).join('');
            });
        }

        function salidaVisita(ticket) {
            const fd = new FormData();
            fd.append('action', 'salida_invitado');
            fd.append('ticket_code', ticket);
            fetch('api_acceso.php', { method: 'POST', body: fd }).then(() => {
                cargarVisitas();
                cargarResumen();
            });
        }

        function asignarGafete(codigo) {
            const persona = prompt(`Asignar ${codigo} - Nombre del trabajador externo (solo letras, máx. 30):`);
            if (!persona) return;
            const empresa = prompt(`Empresa o área:`, 'Limpieza');
            const fd = new FormData();
            fd.append('action', 'asignar_gafete');
            fd.append('codigo_gafete', codigo);
            fd.append('asignado_a', persona);
            fd.append('empresa_area', empresa || 'Externo');
            fetch('api_acceso.php', { method: 'POST', body: fd }).then(() => { cargarGafetes(); cargarResumen(); });
        }

        function liberarGafete(codigo) {
            const fd = new FormData();
            fd.append('action', 'liberar_gafete');
            fd.append('codigo_gafete', codigo);
            fetch('api_acceso.php', { method: 'POST', body: fd }).then(() => { cargarGafetes(); cargarResumen(); });
        }

        function toggleCamposTitularVehiculo() {
            const tipo = document.getElementById('vehTipoTitular').value;
            document.getElementById('bloqueTitularInstitucional').classList.toggle('hidden', tipo !== 'INSTITUCIONAL');
            document.getElementById('bloqueTitularInvitado').classList.toggle('hidden', tipo !== 'INVITADO');
        }

        function toggleOtroInput(selectId, inputId) {
            const val = document.getElementById(selectId).value;
            const inp = document.getElementById(inputId);
            inp.classList.toggle('hidden', val !== 'Otro');
            inp.required = (val === 'Otro');
        }

        function registrarVehiculo(e) {
            e.preventDefault();
            const tipoTitular = document.getElementById('vehTipoTitular').value;
            const marcaSel = document.getElementById('vehMarca').value;
            const colorSel = document.getElementById('vehColor').value;

            const nombreFinal = tipoTitular === 'INSTITUCIONAL'
                ? document.getElementById('vehNombreInstitucional').value
                : document.getElementById('vehNombreInvitado').value;

            const fd = new FormData();
            fd.append('action', 'registrar_vehiculo');
            fd.append('tipo_titular', tipoTitular);
            fd.append('placa', document.getElementById('vehPlaca').value);
            fd.append('identificador_titular', document.getElementById('vehIdInstitucional').value);
            fd.append('nombre_titular', nombreFinal);
            fd.append('identificacion_invitado', document.getElementById('vehIdInvitado').value);
            fd.append('marca', marcaSel === 'Otro' ? document.getElementById('vehMarcaOtra').value : marcaSel);
            fd.append('modelo', document.getElementById('vehModelo').value);
            fd.append('color', colorSel === 'Otro' ? document.getElementById('vehColorOtro').value : colorSel);

            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (!res.success) return alert(res.message);
                e.target.reset();
                toggleCamposTitularVehiculo();
                cargarVehiculos();
            });
        }

        function simularLPR(e) {
            e.preventDefault();
            const inputPlaca = document.getElementById('lprPlacaInput');
            const fd = new FormData();
            fd.append('action', 'simular_camara_lpr');
            fd.append('placa', inputPlaca.value);
            fd.append('movimiento', document.getElementById('lprMovimiento').value);

            fetch('api_acceso.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                inputPlaca.value = '';
                const box = document.getElementById('resultadoLPR');
                box.classList.remove('hidden');
                box.className = res.success
                    ? 'p-3 rounded-xl text-xs font-bold bg-emerald-100 text-emerald-800'
                    : 'p-3 rounded-xl text-xs font-bold bg-rose-100 text-rose-800';
                box.textContent = res.message;
                cargarVehiculos();
                cargarResumen();
            });
        }

        function cargarPadron() {
            fetch('api_acceso.php?action=listar_padron').then(r => r.json()).then(res => {
                document.getElementById('tablaPadronBody').innerHTML = res.data.map(p => `
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                        <td class="p-3 font-mono font-bold">${p.identificador}</td>
                        <td class="p-3 font-mono text-slate-500">${p.codigo_barras}</td>
                        <td class="p-3 font-bold">${p.nombre}</td>
                        <td class="p-3">${p.rol}</td>
                        <td class="p-3">${p.carrera_depto}</td>
                        <td class="p-3 text-center">
                            <button onclick="toggleEstatusPersona(${p.id}, 'credencial')" class="px-2 py-0.5 rounded font-bold ${p.credencial_activa == 1 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'}">
                                ${p.credencial_activa == 1 ? 'VIGENTE' : 'INACTIVA'}
                            </button>
                        </td>
                        <td class="p-3 text-center">
                            <button onclick="toggleEstatusPersona(${p.id}, 'estado')" class="px-2 py-0.5 rounded font-bold ${p.estado_activo == 1 ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800'}">
                                ${p.estado_activo == 1 ? 'ACTIVO' : 'BAJA'}
                            </button>
                        </td>
                        <td class="p-3 text-center">
                            <div class="inline-flex items-center gap-1.5">
                                <button onclick='abrirModalPersona(${JSON.stringify(p)})' title="Editar registro" class="p-1.5 rounded bg-slate-200 dark:bg-slate-700 hover:bg-amber-500 hover:text-slate-950 transition">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>
                                <button onclick="eliminarPersona(${p.id}, '${p.nombre.replace(/'/g, "\\'")}', '${p.identificador}')" title="Eliminar registro" class="p-1.5 rounded bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-300 hover:bg-rose-600 hover:text-white transition">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
                lucide.createIcons();
            });
        }

        function cargarUsuariosSistema() {
            fetch('api_acceso.php?action=listar_usuarios_sistema').then(r => r.json()).then(res => {
                document.getElementById('tablaUsuariosBody').innerHTML = res.data.map(u => `
                    <tr>
                        <td class="p-3 font-bold">${u.nombre}</td>
                        <td class="p-3 font-mono">${u.username}</td>
                        <td class="p-3">${u.rol}</td>
                        <td class="p-3 font-mono">${u.identificador_vinculado || '-'}</td>
                        <td class="p-3 text-center"><span class="px-2 py-0.5 rounded font-bold ${u.estatus === 'ACTIVO' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'}">${u.estatus}</span></td>
                        <td class="p-3 text-center">
                            <div class="inline-flex items-center gap-1.5">
                                <button onclick="toggleUsuarioSistema(${u.id})" class="px-2.5 py-1 rounded bg-slate-200 dark:bg-slate-700 font-bold">Estatus</button>
                                <button onclick="eliminarUsuarioSistema(${u.id}, '${u.nombre.replace(/'/g, "\\'")}')" title="Eliminar usuario" class="p-1.5 rounded bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-300 hover:bg-rose-600 hover:text-white transition">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
                lucide.createIcons();
            });
        }

        function cargarGafetes() {
            fetch('api_acceso.php?action=listar_gafetes').then(r => r.json()).then(res => {
                document.getElementById('gridGafetes').innerHTML = res.data.map(g => {
                    const libre = g.estado === 'DISPONIBLE';
                    return `
                        <div class="p-3 rounded-xl border ${libre ? 'border-emerald-200 bg-emerald-50/50 dark:bg-emerald-500/10' : 'border-amber-300 bg-amber-50/50 dark:bg-amber-500/10'} flex items-center justify-between">
                            <div>
                                <span class="font-mono font-extrabold text-sm">${g.codigo_gafete}</span>
                                <p class="text-[11px] font-semibold ${libre ? 'text-emerald-700 dark:text-emerald-300' : 'text-amber-700 dark:text-amber-300'}">
                                    ${libre ? 'Disponible' : g.asignado_a + ' (' + g.empresa_area + ')'}
                                </p>
                            </div>
                            ${libre
                                ? `<button onclick="asignarGafete('${g.codigo_gafete}')" class="px-2.5 py-1.5 rounded-lg bg-[#1B396A] text-white text-[11px] font-bold">Asignar</button>`
                                : `<button onclick="liberarGafete('${g.codigo_gafete}')" class="px-2.5 py-1.5 rounded-lg bg-rose-600 text-white text-[11px] font-bold">Devolver</button>`
                            }
                        </div>
                    `;
                }).join('');
            });
        }

        function cargarVehiculos() {
            fetch('api_acceso.php?action=listar_vehiculos').then(r => r.json()).then(res => {
                document.getElementById('tablaVehiculosBody').innerHTML = res.vehiculos.map(v => `
                    <tr>
                        <td class="p-2 font-mono font-bold">${v.placa}</td>
                        <td class="p-2">${v.nombre_titular} <span class="text-[10px] text-slate-400">(${v.tipo_titular === 'INSTITUCIONAL' ? v.identificador_titular : v.identificacion_invitado})</span></td>
                        <td class="p-2">${v.marca} ${v.modelo} (${v.color})</td>
                    </tr>
                `).join('');

                document.getElementById('listaBitacoraLPR').innerHTML = res.bitacora.map(b => `
                    <div class="py-2 flex justify-between">
                        <span><strong class="font-mono">${b.placa}</strong> - ${b.titular} (${b.tipo_movimiento}) <em class="text-slate-400">[${b.corroborado_por}]</em></span>
                        <span class="font-mono text-slate-400">${b.fecha_hora}</span>
                    </div>
                `).join('');
            });
        }

        function cargarResumen() {
            fetch('api_acceso.php?action=obtener_resumen').then(r => r.json()).then(res => {
                document.getElementById('kpiPeatonal').textContent = res.stats.peatonal_hoy;
                document.getElementById('kpiInvitados').textContent = res.stats.invitados_dentro;
                document.getElementById('kpiGafetes').textContent = res.stats.gafetes_ocupados;
                document.getElementById('kpiVehiculos').textContent = res.stats.vehiculos_hoy;

                const list = document.getElementById('casetaInvitadosList');
                list.innerHTML = res.invitados_activos.length === 0
                    ? '<p class="text-xs text-slate-400 text-center py-6">No hay visitantes externos dentro del campus.</p>'
                    : res.invitados_activos.map(i => `
                        <div class="p-3 rounded-xl bg-slate-50 dark:bg-[#0B1324] border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <div>
                                <span class="font-mono text-[11px] font-bold text-amber-600">${i.codigo_ticket}</span>
                                <p class="text-xs font-bold">${i.nombre_visitante} <span class="text-[10px] text-slate-400">(${i.identificacion_visitante})</span></p>
                                <p class="text-[11px] text-slate-500">${i.destino} &bull; Corroboró: ${i.corroborado_por}</p>
                            </div>
                            <button onclick="salidaVisita('${i.codigo_ticket}')" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold">Dar Salida</button>
                        </div>
                    `).join('');

                document.getElementById('tablaBitacoraAdminBody').innerHTML = res.bitacora_hoy.map(b => `
                    <tr>
                        <td class="p-3 font-mono font-bold">${b.identificador}</td>
                        <td class="p-3 font-semibold">${b.nombre}</td>
                        <td class="p-3 font-mono">${b.fecha_entrada}</td>
                        <td class="p-3 font-mono">${b.fecha_salida || '-'}</td>
                        <td class="p-3">${b.corroborado_por}</td>
                        <td class="p-3 text-center">
                            <span class="px-2 py-0.5 rounded font-bold ${b.estatus === 'DENTRO' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700'}">${b.estatus}</span>
                        </td>
                        <td class="p-3 text-center">
                            <button onclick="cambiarEstatusBitacora(${b.id}, '${b.estatus === 'DENTRO' ? 'FUERA' : 'DENTRO'}')" class="px-2.5 py-1 rounded bg-[#1B396A] text-white text-[11px] font-bold">
                                Cambiar a ${b.estatus === 'DENTRO' ? 'FUERA' : 'DENTRO'}
                            </button>
                        </td>
                    </tr>
                `).join('');

                document.getElementById('tablaReportesBody').innerHTML = res.reportes.map(rep => `
                    <tr>
                        <td class="p-3 font-bold">${rep.categoria}</td>
                        <td class="p-3 font-mono">${rep.folio}</td>
                        <td class="p-3 font-semibold">${rep.nombre}</td>
                        <td class="p-3">${rep.detalle}</td>
                        <td class="p-3 font-mono">${rep.entrada}</td>
                        <td class="p-3 font-mono">${rep.salida}</td>
                        <td class="p-3">${rep.corroborado_por}</td>
                    </tr>
                `).join('');
            });
        }

        function filtrarTabla(inputId, tbodyId) {
            const filtro = document.getElementById(inputId).value.toLowerCase();
            document.querySelectorAll(`#${tbodyId} tr`).forEach(tr => {
                tr.style.display = tr.textContent.toLowerCase().includes(filtro) ? '' : 'none';
            });
        }

        function exportarTablaExcel() {
            let csv = [];
            document.querySelectorAll('#tablaReportes tr').forEach(row => {
                if (row.style.display === 'none') return;
                let cols = Array.from(row.querySelectorAll('th, td')).map(c => `"${c.innerText.replace(/"/g, '""')}"`);
                csv.push(cols.join(','));
            });
            const blob = new Blob(["\uFEFF" + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = `Reporte_SECOAI_ITL_${new Date().toISOString().slice(0,10)}.csv`;
            a.click();
        }

        window.onload = () => {
            llenarCatalogosDepartamentos();
            lucide.createIcons();
        };
    </script>
</body>
</html>