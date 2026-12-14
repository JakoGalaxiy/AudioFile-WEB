<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - AudioFile</title>
    
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2.0">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2.0">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; }
        body {
            background-color: #13161F;
            color: #FFFFFF;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        /* Sidebar Administrador */
        .admin-sidebar {
            width: 260px;
            background-color: #1A1F2C;
            border-right: 1px solid rgba(44, 228, 245, 0.1);
            display: flex;
            flex-direction: column;
            padding: 20px 15px;
            flex-shrink: 0;
        }
        .admin-brand {
            font-size: 20px;
            font-weight: bold;
            color: #2CE4F5;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            padding-left: 10px;
        }
        .sidebar-section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6A7B92;
            margin: 15px 0 10px 10px;
        }
        .admin-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .admin-menu-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: #A0AEC0;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s;
            cursor: pointer;
        }
        .admin-menu-item a:hover {
            color: #FFFFFF;
            background-color: rgba(30, 36, 51, 0.8);
        }
        .admin-menu-item.active a {
            color: #13161F;
            background: linear-gradient(to right, #2CE4F5, #67F4CE);
            font-weight: bold;
        }
        /* Área de Contenido Principal */
        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }
        /* Header Superior Admin */
        .admin-header {
            background-color: #1E2433;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(44, 228, 245, 0.1);
        }
        .admin-header-title {
            font-size: 20px;
            font-weight: 700;
        }
        .admin-user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #2CE4F5;
            color: #13161F;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        /* Vistas / Secciones */
        .content-section {
            padding: 30px 40px;
            display: none;
        }
        .content-section.active {
            display: block;
        }
        /* Barra de Herramientas y Tablas */
        .section-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }
        .search-box {
            background-color: #151924;
            border: 1px solid rgba(44, 228, 245, 0.2);
            border-radius: 8px;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 320px;
        }
        .search-box input {
            background: transparent;
            border: none;
            color: #FFF;
            outline: none;
            width: 100%;
            font-size: 13px;
        }
        .btn-action-primary {
            background: linear-gradient(to right, #2CE4F5, #67F4CE);
            color: #13161F;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: opacity 0.2s;
        }
        .btn-action-primary:hover { opacity: 0.9; }
        /* Estilos de Tabla */
        .data-table-wrapper {
            background-color: #1E2433;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        table.data-table th {
            background-color: #151924;
            color: #6A7B92;
            padding: 16px 20px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        table.data-table td {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: #E2E8F0;
        }
        table.data-table tr:hover {
            background-color: rgba(37, 45, 66, 0.5);
        }
        /* Badges de Estado */
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }
        .badge-pending {
            background-color: rgba(255, 193, 7, 0.15);
            color: #FFC107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }
        .badge-approved {
            background-color: rgba(44, 228, 245, 0.15);
            color: #2CE4F5;
            border: 1px solid rgba(44, 228, 245, 0.3);
        }
        .badge-rejected {
            background-color: rgba(255, 75, 75, 0.15);
            color: #FF4B4B;
            border: 1px solid rgba(255, 75, 75, 0.3);
        }
        /* Botones de Acción de Fila */
        .btn-table-action {
            background: transparent;
            border: 1px solid transparent;
            cursor: pointer;
            font-size: 13px;
            padding: 6px 10px;
            border-radius: 6px;
            transition: all 0.2s;
            margin-right: 5px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-approve { 
            color: #67F4CE; 
            border-color: rgba(103, 244, 206, 0.3);
            background-color: rgba(103, 244, 206, 0.08);
        }
        .btn-approve:hover { 
            background-color: rgba(103, 244, 206, 0.2); 
        }
        .btn-reject { 
            color: #FF4B4B; 
            border-color: rgba(255, 75, 75, 0.3);
            background-color: rgba(255, 75, 75, 0.08);
        }
        .btn-reject:hover { 
            background-color: rgba(255, 75, 75, 0.2); 
        }
        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .filter-btn {
            background-color: transparent;
            color: #6A7B92;
            border: 1px solid #6A7B92;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .filter-btn.active {
            background: rgba(44, 228, 245, 0.15);
            color: #2CE4F5;
            border-color: rgba(44, 228, 245, 0.4);
        }
        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.75);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }
        .modal-card {
            background-color: #1E2433;
            border-radius: 12px;
            width: 100%;
            max-width: 480px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border: 1px solid rgba(44, 228, 245, 0.2);
        }
        .modal-card h3 {
            margin-top: 0;
            font-size: 20px; color: #FFF;
        }
        .modal-card textarea {
            width: 100%;
            background-color: #151924;
            border: 1px solid rgba(44, 228, 245, 0.2);
            border-radius: 8px;
            color: #FFF;
            padding: 12px;
            font-family: inherit;
            resize: vertical;
            min-height: 100px;
            outline: none;
            margin: 15px 0;
            box-sizing: border-box;
        }
        .modal-card textarea:focus {
            border-color: #2CE4F5;
        }
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }
        .btn-secondary {
            background-color: transparent;
            color: #A0AEC0;
            border: 1px solid #A0AEC0;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        .badge-count {
            background-color: #FFC107;
            color: #13161F;
            font-size: 11px;
            font-weight: bold;
            padding: 2px 7px;
            border-radius: 10px;
            margin-left: auto;
        }
        .modal-input-group {
            background-color: #151924;
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 0 14px;
            margin-bottom: 14px;
            border: 1px solid rgba(44, 228, 245, 0.15);
            transition: border-color 0.25s ease;
        }
        .modal-input-group:focus-within { border-color: #2CE4F5; }
        .modal-input-group i { color: #6A7B92; margin-right: 10px; width: 16px; text-align: center; }
        .modal-input-group input, .modal-input-group select {
            background: transparent;
            border: none;
            color: #FFFFFF;
            padding: 12px 0;
            width: 100%;
            font-size: 13px;
            outline: none;
        }
        .modal-input-group select option { background-color: #151924; color: #FFFFFF; }
        .modal-error {
            background-color: rgba(255, 75, 75, 0.12);
            border: 1px solid rgba(255, 75, 75, 0.35);
            color: #FF4B4B;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 14px;
            display: none;
        }
        .btn-edit {
            color: #2CE4F5;
            border-color: rgba(44, 228, 245, 0.3);
            background-color: rgba(44, 228, 245, 0.08);
        }
        .btn-edit:hover { background-color: rgba(44, 228, 245, 0.2); }
    </style>
</head>
<body>

    <!-- 1. Menú Lateral (Sidebar) -->
    <aside class="admin-sidebar">
        <a href="{{ route('home') }}" class="admin-brand">
            <i class="fa-solid fa-compact-disc"></i>AudioFile <span style="font-size:11px; background:rgba(44,228,245,0.2); padding:2px 6px; border-radius:4px;">ADMIN</span>
        </a>

        <div class="sidebar-section-title">Gestión de Contenido</div>
        <ul class="admin-menu">
            <li class="admin-menu-item active" onclick="switchSection('songs-section', this)">
                <a><i class="fa-solid fa-music"></i> Canciones</a>
            </li>
            <li class="admin-menu-item" onclick="switchSection('albums-section', this)">
                <a><i class="fa-solid fa-record-vinyl"></i> Álbumes</a>
            </li>
            <li class="admin-menu-item" onclick="switchSection('artists-section', this)">
                <a><i class="fa-solid fa-user-astronaut"></i> Artistas</a>
            </li>
        </ul>

        <div class="sidebar-section-title">Usuarios & Solicitudes</div>
        <ul class="admin-menu">
            <li class="admin-menu-item" onclick="switchSection('requests-section', this)">
                <a>
                    <i class="fa-solid fa-user-clock"></i> Solicitudes Artista
                    <span id="requests-counter-badge" class="badge-count" style="display: none;">0</span>
                </a>
            </li>
            <li class="admin-menu-item" onclick="switchSection('users-section', this)">
                <a><i class="fa-solid fa-users"></i> Oyentes</a>
            </li>
            <li class="admin-menu-item" onclick="switchSection('admins-section', this)">
                <a><i class="fa-solid fa-user-shield"></i> Administradores</a>
            </li>
        </ul>
    </aside>

    <!-- 2. Área Principal de Trabajo -->
    <main class="admin-main">
        <header class="admin-header">
            <div class="admin-header-title" id="page-title">Gestión de Canciones</div>
            <div class="admin-user-profile">
                <div class="admin-avatar" id="admin-avatar-char">A</div>
                <div style="display:flex; flex-direction:column;">
                    <span id="admin-username-display" style="font-size:14px; font-weight:bold;">Admin</span>
                    <span style="font-size:11px; color:#6A7B92;">Administrador</span>
                </div>
            </div>
        </header>

        <!-- Seccion: Canciones -->
        <section id="songs-section" class="content-section active">
            <div class="section-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass" style="color:#6A7B92;"></i>
                    <input type="text" placeholder="Buscar canción por título...">
                </div>
                <button class="btn-action-primary"><i class="fa-solid fa-plus"></i> Nueva Canción</button>
            </div>

            <div class="data-table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Álbum</th>
                            <th>Duración</th>
                            <th>Reproducciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="songs-table-body">
                        <!-- Carga dinámica vía JS -->
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Seccion: Solicitudes de Artista -->
        <section id="requests-section" class="content-section">
            <div class="section-toolbar" style="flex-direction: column; align-items: flex-start;">
                <div class="filter-tabs">
                    <button class="filter-btn active" onclick="filterRequests('pending', this)">Pendientes</button>
                    <button class="filter-btn" onclick="filterRequests('verified', this)">Aceptados</button>
                    <button class="filter-btn" onclick="filterRequests('rejected', this)">Rechazados</button>
                    <button class="filter-btn" onclick="filterRequests('all', this)">Todos</button>
                </div>
                <div style="display: flex; justify-content: space-between; width: 100%; gap: 15px;">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass" style="color:#6A7B92;"></i>
                        <input type="text" id="requests-search-input" placeholder="Buscar por usuario o nombre...">
                    </div>
                    <button class="btn-action-primary" onclick="loadArtistRequests()">
                        <i class="fa-solid fa-rotate-right"></i> Actualizar
                    </button>
                </div>
            </div>

            <div class="data-table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Correo</th>
                            <th>Nombre Artístico Solicitado</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="requests-table-body">
                        <!-- Carga dinámica vía JS -->
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Seccion: Álbumes -->
        <section id="albums-section" class="content-section">
            <div class="section-toolbar">
                <button class="btn-action-primary"><i class="fa-solid fa-plus"></i> Crear Álbum</button>
            </div>
            <div class="data-table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Título Álbum</th>
                            <th>Artista</th>
                            <th>Año</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="albums-table-body"></tbody>
                </table>
            </div>
        </section>

        <!-- Sección: Artistas (role_id = 2 o perfiles sin reclamar) -->
        <section id="artists-section" class="content-section">
            <div class="section-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass" style="color:#6A7B92;"></i>
                    <input type="text" id="artists-search-input" placeholder="Buscar artista por nombre artístico...">
                </div>
                <button class="btn-action-primary" onclick="openArtistModal()">
                    <i class="fa-solid fa-plus"></i> Nuevo Artista
                </button>
            </div>
            <div class="data-table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nombre Artístico</th>
                            <th>Usuario Asociado</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="artists-table-body"></tbody>
                </table>
            </div>
        </section>

        <!-- Sección: Oyentes (role_id = 1) -->
        <section id="users-section" class="content-section">
            <div class="section-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass" style="color:#6A7B92;"></i>
                    <input type="text" id="listeners-search-input" placeholder="Buscar oyente por usuario o correo...">
                </div>
                <button class="btn-action-primary" onclick="openUserModal(1)">
                    <i class="fa-solid fa-user-plus"></i> Nuevo Oyente
                </button>
            </div>
            <div class="data-table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body"></tbody>
                </table>
            </div>
        </section>

        <!-- Sección: Administradores (role_id = 3) -->
        <section id="admins-section" class="content-section">
            <div class="section-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass" style="color:#6A7B92;"></i>
                    <input type="text" id="admins-search-input" placeholder="Buscar administrador por usuario o correo...">
                </div>
                <button class="btn-action-primary" onclick="openUserModal(3)">
                    <i class="fa-solid fa-user-shield"></i> Nuevo Administrador
                </button>
            </div>
            <div class="data-table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="admins-table-body"></tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- Modal de Justificación de Rechazo -->
    <div class="modal-overlay" id="reject-modal">
        <div class="modal-card">
            <h3>Motivo de Rechazo de Solicitud</h3>
            <p style="font-size:13px; color:#6A7B92;">Indica el motivo por el cual se rechaza la solicitud del usuario. Esta respuesta será visible en su perfil.</p>
            <textarea id="reject-reason-input" placeholder="Ej: El nombre artístico infringe derechos de autor o los datos están incompletos..."></textarea>
            <div class="modal-actions">
                <button class="btn-secondary" onclick="closeRejectModal()">Cancelar</button>
                <button class="btn-action-primary" id="confirm-reject-btn" style="background:#FF4B4B; color:#FFF;" onclick="confirmRejection()">Confirmar Rechazo</button>
            </div>
        </div>
    </div>

    <!-- Modal Crear / Editar Usuario (Oyente / Admin) -->
    <div class="modal-overlay" id="user-modal">
        <div class="modal-card">
            <h3 id="user-modal-title">Crear Usuario</h3>
            <p style="font-size:12px; color:#6A7B92; margin-top:4px; margin-bottom:16px;" id="user-modal-subtitle">
                Completa los datos para registrar la cuenta.
            </p>
            <div id="user-modal-error" class="modal-error"></div>

            <form id="user-crud-form">
                <input type="hidden" id="user-form-id">
                <input type="hidden" id="user-form-role">

                <div class="modal-input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="user-form-username" placeholder="Nombre de usuario" required>
                </div>

                <div class="modal-input-group">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="user-form-email" placeholder="Correo electrónico" required>
                </div>

                <div class="modal-input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="user-form-password" placeholder="Contraseña (mín. 8 caracteres)">
                </div>

                <div class="modal-input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="user-form-password-confirm" placeholder="Confirmar contraseña">
                </div>

                <div class="modal-actions" style="margin-top: 18px;">
                    <button type="button" class="btn-secondary" onclick="closeUserModal()">Cancelar</button>
                    <button type="submit" class="btn-action-primary" id="user-form-submit">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Crear / Editar Artista (Solo stage_name para reclamar) -->
    <div class="modal-overlay" id="artist-modal">
        <div class="modal-card">
            <h3 id="artist-modal-title">Crear Perfil de Artista</h3>
            <p style="font-size:12px; color:#6A7B92; margin-top:4px; margin-bottom:16px;">
                Solo ingresa el nombre artístico. El perfil quedará disponible para que un usuario pueda reclamarlo y subir sus canciones.
            </p>
            <div id="artist-modal-error" class="modal-error"></div>

            <form id="artist-crud-form">
                <input type="hidden" id="artist-form-id">

                <div class="modal-input-group">
                    <i class="fa-solid fa-microphone-lines"></i>
                    <input type="text" id="artist-form-stage-name" placeholder="Nombre artístico" required>
                </div>

                <div class="modal-actions" style="margin-top: 18px;">
                    <button type="button" class="btn-secondary" onclick="closeArtistModal()">Cancelar</button>
                    <button type="submit" class="btn-action-primary" id="artist-form-submit">Guardar Artista</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const API_BASE_URL = "{{ env('API_URL', 'http://localhost:8000/api') }}";
        let selectedRequestId = null;
        let allRequests = [];

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Verificación de Acceso de Administrador
        document.addEventListener("DOMContentLoaded", () => {
            const token = localStorage.getItem('auth_token');
            const userData = JSON.parse(localStorage.getItem('user_data') || '{}');

            if (!token || userData.role_id !== 3) {
                window.location.href = "{{ route('login') }}";
                return;
            }

            // Mostrar nombre del Admin en Header
            const adminName = userData.username || 'Admin';
            document.getElementById('admin-username-display').textContent = adminName;
            document.getElementById('admin-avatar-char').textContent = adminName.charAt(0).toUpperCase();

            // Cargar datos iniciales
            loadArtistRequests();

            // Filtro de búsqueda en tiempo real
            const searchInput = document.getElementById('requests-search-input');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const term = e.target.value.toLowerCase().trim();
                    if (!term) {
                        renderRequestsTable(allRequests);
                        return;
                    }
                    const filtered = allRequests.filter(req => {
                        const username = (req.user?.username || '').toLowerCase();
                        const email = (req.user?.email || '').toLowerCase();
                        const stage = (req.stage_name || '').toLowerCase();
                        return username.includes(term) || email.includes(term) || stage.includes(term);
                    });
                    renderRequestsTable(filtered);
                });
            }

            // Cerrar modal al hacer clic fuera del contenido
            const modal = document.getElementById('reject-modal');
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeRejectModal();
                }
            });
        });

        // Alternar Secciones del Sidebar
        function switchSection(sectionId, element) {
            document.querySelectorAll('.content-section').forEach(sec => sec.classList.remove('active'));
            document.querySelectorAll('.admin-menu-item').forEach(item => item.classList.remove('active'));

            document.getElementById(sectionId).classList.add('active');
            if (element) element.classList.add('active');

            // Actualizar Título
            const titles = {
                'songs-section': 'Gestión de Canciones',
                'albums-section': 'Gestión de Álbumes',
                'artists-section': 'Perfiles de Artistas',
                'requests-section': 'Solicitudes de Artistas Pendientes',
                'users-section': 'Gestión de Usuarios (Oyentes)',
                'admins-section': 'Gestión de Administradores'
            };
            document.getElementById('page-title').textContent = titles[sectionId] || 'Panel de Administración';

            // Cargar los datos correspondientes al cambiar de pestaña
            if (sectionId === 'requests-section') loadArtistRequests();
            if (sectionId === 'users-section') loadUsersByRole(1);
            if (sectionId === 'admins-section') loadUsersByRole(3);
            if (sectionId === 'artists-section') loadAdminArtists();
        }

        let currentStatusFilter = 'pending';

        function filterRequests(status, buttonEl) {
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            if (buttonEl) buttonEl.classList.add('active');
            
            // Al hacer clic, pedimos al servidor exactamente los datos de esa pestaña
            loadArtistRequests(status);
        }

        async function loadArtistRequests(status = currentStatusFilter) {
            currentStatusFilter = status;
            const token = localStorage.getItem('auth_token');
            const tbody = document.getElementById('requests-table-body');
            tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:#6A7B92; padding:30px;"><i class="fa-solid fa-spinner fa-spin"></i> Cargando solicitudes...</td></tr>`;

            try {
                // Se envía el parámetro ?status= al backend
                const response = await fetch(`${API_BASE_URL}/admin/artist-requests?status=${status}`, {
                    headers: { 
                        'Authorization': `Bearer ${token}`, 
                        'Accept': 'application/json' 
                    }
                });

                if (!response.ok) throw new Error('Error al cargar las solicitudes');

                const result = await response.json();
                allRequests = result.data || (Array.isArray(result) ? result : []);

                // Actualizar el globo notificador solo si estamos visualizando las pendientes
                if (status === 'pending') {
                    const badge = document.getElementById('requests-counter-badge');
                    if (badge) {
                        badge.style.display = allRequests.length > 0 ? 'inline-block' : 'none';
                        badge.textContent = allRequests.length;
                    }
                }

                renderRequestsTable(allRequests);
            } catch (err) {
                tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:#FF4B4B; padding:30px;"><i class="fa-solid fa-triangle-exclamation"></i> Error al conectar con el servidor.</td></tr>`;
            }
        }

        function renderRequestsTable(requests) {
            const tbody = document.getElementById('requests-table-body');
            tbody.innerHTML = '';

            if (!Array.isArray(requests) || requests.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:#6A7B92; padding:35px;"><i class="fa-regular fa-folder-open" style="font-size:24px; margin-bottom:10px; display:block;"></i>No hay solicitudes en esta categoría.</td></tr>`;
                return;
            }

            requests.forEach(req => {
                const username = req.user?.username || 'Usuario no encontrado';
                const email = req.user?.email || 'N/A';
                const stageName = req.stage_name || 'N/A';
                const status = req.verification_status;
                
                let badgeHtml = '';
                let actionsHtml = '';

                if (status === 'pending') {
                    badgeHtml = `<span class="badge badge-pending"><i class="fa-regular fa-clock"></i> Pendiente</span>`;
                    actionsHtml = `
                        <button class="btn-table-action btn-approve" onclick="approveRequest('${req.id}')" title="Aprobar solicitud"><i class="fa-solid fa-check"></i> Aprobar</button>
                        <button class="btn-table-action btn-reject" onclick="openRejectModal('${req.id}')" title="Rechazar solicitud"><i class="fa-solid fa-xmark"></i> Rechazar</button>
                    `;
                } else if (status === 'verified') {
                    badgeHtml = `<span class="badge badge-approved" style="color: #67F4CE; background: rgba(103, 244, 206, 0.15); border-color: rgba(103, 244, 206, 0.3);"><i class="fa-solid fa-check"></i> Aceptado</span>`;
                    actionsHtml = `<span style="color:#6A7B92; font-size:12px;">Procesado</span>`;
                } else {
                    badgeHtml = `<span class="badge badge-rejected"><i class="fa-solid fa-xmark"></i> Rechazado</span>`;
                    actionsHtml = `<span style="color:#6A7B92; font-size:12px;" title="${req.rejection_reason || 'Rechazado'}">Ver motivo</span>`;
                }

                tbody.innerHTML += `
                    <tr>
                        <td><strong>${escapeHtml(username)}</strong></td>
                        <td>${escapeHtml(email)}</td>
                        <td><span style="color:#2CE4F5; font-weight:600;">${escapeHtml(stageName)}</span></td>
                        <td>${badgeHtml}</td>
                        <td>${actionsHtml}</td>
                    </tr>
                `;
            });
        }

        // Función para aprobar las solicitudes de artista
        async function approveRequest(requestId) {
            if (!confirm('¿Estás seguro de que deseas aprobar esta solicitud de artista?')) return;

            const token = localStorage.getItem('auth_token');

            try {
                const response = await fetch(`${API_BASE_URL}/admin/artist-requests/${requestId}/approve`, {
                    method: 'PUT',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    alert('Solicitud aprobada correctamente. El usuario ahora tiene rol de Artista.');
                    loadArtistRequests();
                } else {
                    alert(data.message || 'Error al aprobar la solicitud.');
                }
            } catch (error) {
                console.error("Error al aprobar:", error);
                alert('Error de conexión al aprobar la solicitud.');
            }
        }

        // Modal de rechazo
        function openRejectModal(requestId) {
            selectedRequestId = requestId;
            document.getElementById('reject-reason-input').value = '';
            document.getElementById('reject-modal').style.display = 'flex';
            document.getElementById('reject-reason-input').focus();
        }

        function closeRejectModal() {
            selectedRequestId = null;
            document.getElementById('reject-modal').style.display = 'none';
        }

        async function confirmRejection() {
            if (!selectedRequestId) return;
            const reason = document.getElementById('reject-reason-input').value.trim();
            if (!reason) {
                alert('Por favor indica un motivo de rechazo.');
                return;
            }

            const token = localStorage.getItem('auth_token');
            const confirmBtn = document.getElementById('confirm-reject-btn');
            const originalText = confirmBtn.textContent;
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Procesando...';

            try {
                const response = await fetch(`${API_BASE_URL}/admin/artist-requests/${selectedRequestId}/reject`, {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({ rejection_reason: reason })
                });

                const data = await response.json();

                if (response.ok) {
                    alert('Solicitud rechazada exitosamente.');
                    closeRejectModal();
                    loadArtistRequests();
                } else {
                    alert(data.message || 'Error al rechazar la solicitud.');
                }
            } catch (error) {
                console.error("Error al rechazar:", error);
                alert('Error de conexión al rechazar la solicitud.');
            } finally {
                confirmBtn.disabled = false;
                confirmBtn.textContent = originalText;
            }
        }

        let cachedUsersByRole = { 1: [], 3: [] };
        let cachedAdminArtists = [];

        // --- CONSULTAR USUARIOS POR ROL (1 = Oyente, 3 = Admin) ---
        async function loadUsersByRole(roleId) {
            const token = localStorage.getItem('auth_token');
            const tbodyId = roleId === 3 ? 'admins-table-body' : 'users-table-body';
            const tbody = document.getElementById(tbodyId);
            tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; color:#6A7B92; padding:30px;"><i class="fa-solid fa-spinner fa-spin"></i> Cargando...</td></tr>`;

            try {
                const res = await fetch(`${API_BASE_URL}/admin/users?role_id=${roleId}`, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                const result = await res.json();
                const list = result.data || [];
                cachedUsersByRole[roleId] = list;
                renderUsersTable(roleId, list);
            } catch (err) {
                tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; color:#FF4B4B; padding:30px;">Error al cargar usuarios.</td></tr>`;
            }
        }

        function renderUsersTable(roleId, list) {
            const tbodyId = roleId === 3 ? 'admins-table-body' : 'users-table-body';
            const tbody = document.getElementById(tbodyId);
            const currentUser = JSON.parse(localStorage.getItem('user_data') || '{}');

            if (!list.length) {
                tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; color:#6A7B92; padding:30px;">No hay usuarios registrados en esta categoría.</td></tr>`;
                return;
            }

            tbody.innerHTML = list.map(u => {
                const date = u.created_at ? new Date(u.created_at).toLocaleDateString('es-ES') : 'N/A';
                const isSelf = String(currentUser.id) === String(u.id);
                return `
                    <tr>
                        <td><strong>${escapeHtml(u.username)}</strong> ${isSelf ? '<span class="badge badge-approved" style="margin-left:6px;">Tú</span>' : ''}</td>
                        <td>${escapeHtml(u.email)}</td>
                        <td>${escapeHtml(date)}</td>
                        <td>
                            <button class="btn-table-action btn-edit" onclick="openUserModal(${roleId}, '${u.id}')">
                                <i class="fa-solid fa-pen"></i> Editar
                            </button>
                            ${!isSelf ? `
                            <button class="btn-table-action btn-reject" onclick="deleteUser('${u.id}', ${roleId})">
                                <i class="fa-solid fa-trash"></i> Eliminar
                            </button>` : ''}
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function openUserModal(roleId, userId = null) {
            const modal = document.getElementById('user-modal');
            const errBox = document.getElementById('user-modal-error');
            errBox.style.display = 'none';

            document.getElementById('user-form-id').value = userId || '';
            document.getElementById('user-form-role').value = roleId;
            document.getElementById('user-form-password').value = '';
            document.getElementById('user-form-password-confirm').value = '';

            const roleLabel = roleId === 3 ? 'Administrador' : 'Oyente';
            const passInput = document.getElementById('user-form-password');
            const passConfirm = document.getElementById('user-form-password-confirm');

            if (userId) {
                const user = (cachedUsersByRole[roleId] || []).find(u => String(u.id) === String(userId));
                document.getElementById('user-modal-title').textContent = `Editar ${roleLabel}`;
                document.getElementById('user-modal-subtitle').textContent = 'Deja la contraseña vacía si no deseas cambiarla.';
                document.getElementById('user-form-username').value = user ? user.username : '';
                document.getElementById('user-form-email').value = user ? user.email : '';
                passInput.required = false;
                passConfirm.required = false;
            } else {
                document.getElementById('user-modal-title').textContent = `Nuevo ${roleLabel}`;
                document.getElementById('user-modal-subtitle').textContent = `Registra una nueva cuenta con rol de ${roleLabel}.`;
                document.getElementById('user-form-username').value = '';
                document.getElementById('user-form-email').value = '';
                passInput.required = true;
                passConfirm.required = true;
            }

            modal.style.display = 'flex';
        }

        function closeUserModal() {
            document.getElementById('user-modal').style.display = 'none';
        }

        document.getElementById('user-crud-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const token = localStorage.getItem('auth_token');
            const errBox = document.getElementById('user-modal-error');
            const submitBtn = document.getElementById('user-form-submit');
            errBox.style.display = 'none';

            const userId = document.getElementById('user-form-id').value;
            const roleId = parseInt(document.getElementById('user-form-role').value, 10);
            const payload = {
                username: document.getElementById('user-form-username').value.trim(),
                email: document.getElementById('user-form-email').value.trim(),
                role_id: roleId
            };

            const password = document.getElementById('user-form-password').value;
            const passwordConfirm = document.getElementById('user-form-password-confirm').value;

            if (password || !userId) {
                if (password !== passwordConfirm) {
                    errBox.textContent = 'Las contraseñas no coinciden.';
                    errBox.style.display = 'block';
                    return;
                }
                payload.password = password;
                payload.password_confirmation = passwordConfirm;
            }

            submitBtn.disabled = true;
            try {
                const url = userId ? `${API_BASE_URL}/admin/users/${userId}` : `${API_BASE_URL}/admin/users`;
                const method = userId ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method,
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();

                if (!res.ok) {
                    const firstErr = result.errors ? Object.values(result.errors)[0][0] : (result.message || 'Error al guardar.');
                    errBox.textContent = firstErr;
                    errBox.style.display = 'block';
                    return;
                }

                closeUserModal();
                loadUsersByRole(roleId);
            } catch (err) {
                errBox.textContent = 'Error de conexión con la API.';
                errBox.style.display = 'block';
            } finally {
                submitBtn.disabled = false;
            }
        });

        async function deleteUser(userId, roleId) {
            if (!confirm('¿Seguro que deseas eliminar este usuario permanentemente?')) return;
            const token = localStorage.getItem('auth_token');
            try {
                const res = await fetch(`${API_BASE_URL}/admin/users/${userId}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                const result = await res.json();
                if (!res.ok) {
                    alert(result.message || 'No se pudo eliminar el usuario.');
                    return;
                }
                loadUsersByRole(roleId);
            } catch (err) {
                alert('Error de conexión al eliminar usuario.');
            }
        }

        // --- GESTIÓN DE ARTISTAS (SOLO stage_name) ---
        async function loadAdminArtists() {
            const token = localStorage.getItem('auth_token');
            const tbody = document.getElementById('artists-table-body');
            tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; color:#6A7B92; padding:30px;"><i class="fa-solid fa-spinner fa-spin"></i> Cargando artistas...</td></tr>`;

            try {
                const res = await fetch(`${API_BASE_URL}/admin/artists`, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                const result = await res.json();

                if (!res.ok) {
                    throw new Error(result.message || `Error HTTP ${res.status}`);
                }

                cachedAdminArtists = Array.isArray(result.data) ? result.data : [];
                renderAdminArtistsTable(cachedAdminArtists);
            } catch (err) {
                console.error('Error en loadAdminArtists:', err);
                tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; color:#FF4B4B; padding:30px;">Error: ${escapeHtml(err.message)}</td></tr>`;
            }
        }

        function renderAdminArtistsTable(list) {
            const tbody = document.getElementById('artists-table-body');
            if (!list.length) {
                tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; color:#6A7B92; padding:30px;">No hay artistas registrados.</td></tr>`;
                return;
            }

            tbody.innerHTML = list.map(a => {
                const claimed = a.user_id || a.user;
                const userCol = claimed
                    ? `<span>${escapeHtml(a.user?.username || 'Reclamado')}</span>`
                    : `<span class="badge badge-pending">Sin reclamar</span>`;
                const statusBadge = a.verification_status === 'verified'
                    ? `<span class="badge badge-approved">Verificado</span>`
                    : `<span class="badge badge-pending">${escapeHtml(a.verification_status || 'Pendiente')}</span>`;

                return `
                    <tr>
                        <td><strong style="color:#2CE4F5;">${escapeHtml(a.stage_name)}</strong></td>
                        <td>${userCol}</td>
                        <td>${statusBadge}</td>
                        <td>
                            <button class="btn-table-action btn-edit" onclick="openArtistModal('${a.id}')">
                                <i class="fa-solid fa-pen"></i> Editar
                            </button>
                            <button class="btn-table-action btn-reject" onclick="deleteArtist('${a.id}')">
                                <i class="fa-solid fa-trash"></i> Eliminar
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function openArtistModal(artistId = null) {
            const modal = document.getElementById('artist-modal');
            const errBox = document.getElementById('artist-modal-error');
            errBox.style.display = 'none';

            document.getElementById('artist-form-id').value = artistId || '';
            if (artistId) {
                const artist = cachedAdminArtists.find(a => String(a.id) === String(artistId));
                document.getElementById('artist-modal-title').textContent = 'Editar Artista';
                document.getElementById('artist-form-stage-name').value = artist ? artist.stage_name : '';
            } else {
                document.getElementById('artist-modal-title').textContent = 'Crear Perfil de Artista';
                document.getElementById('artist-form-stage-name').value = '';
            }
            modal.style.display = 'flex';
            document.getElementById('artist-form-stage-name').focus();
        }

        function closeArtistModal() {
            document.getElementById('artist-modal').style.display = 'none';
        }

        document.getElementById('artist-crud-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const token = localStorage.getItem('auth_token');
            const errBox = document.getElementById('artist-modal-error');
            const submitBtn = document.getElementById('artist-form-submit');
            errBox.style.display = 'none';

            const artistId = document.getElementById('artist-form-id').value;
            const stageName = document.getElementById('artist-form-stage-name').value.trim();

            submitBtn.disabled = true;
            try {
                const url = artistId ? `${API_BASE_URL}/admin/artists/${artistId}` : `${API_BASE_URL}/admin/artists`;
                const method = artistId ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method,
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ stage_name: stageName })
                });
                const result = await res.json();

                if (!res.ok) {
                    const firstErr = result.errors ? Object.values(result.errors)[0][0] : (result.message || 'Error al guardar artista.');
                    errBox.textContent = firstErr;
                    errBox.style.display = 'block';
                    return;
                }

                closeArtistModal();
                loadAdminArtists();
            } catch (err) {
                errBox.textContent = 'Error de conexión con la API.';
                errBox.style.display = 'block';
            } finally {
                submitBtn.disabled = false;
            }
        });

        async function deleteArtist(artistId) {
            if (!confirm('¿Seguro que deseas eliminar este perfil de artista?')) return;
            const token = localStorage.getItem('auth_token');
            try {
                const res = await fetch(`${API_BASE_URL}/admin/artists/${artistId}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                if (res.ok) loadAdminArtists();
                else alert('No se pudo eliminar el artista.');
            } catch (err) {
                alert('Error de conexión al eliminar artista.');
            }
        }

        // --- FILTROS DE BÚSQUEDA EN TIEMPO REAL ---
        document.getElementById('listeners-search-input')?.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase().trim();
            const filtered = (cachedUsersByRole[1] || []).filter(u =>
                (u.username || '').toLowerCase().includes(term) || (u.email || '').toLowerCase().includes(term)
            );
            renderUsersTable(1, filtered);
        });

        document.getElementById('admins-search-input')?.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase().trim();
            const filtered = (cachedUsersByRole[3] || []).filter(u =>
                (u.username || '').toLowerCase().includes(term) || (u.email || '').toLowerCase().includes(term)
            );
            renderUsersTable(3, filtered);
        });

        document.getElementById('artists-search-input')?.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase().trim();
            const filtered = cachedAdminArtists.filter(a =>
                (a.stage_name || '').toLowerCase().includes(term)
            );
            renderAdminArtistsTable(filtered);
        });
    </script>
</body>
</html>
