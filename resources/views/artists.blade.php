<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artistas - AudioFile</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2.0">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2.0">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; }
        body {
            background-color: #13161F;
            background-image: linear-gradient(rgba(19, 22, 31, 0.85), rgba(19, 22, 31, 0.95)),
                              url('https://images.unsplash.com/photo-1593307563902-6d14878b4088?q=80&w=2000');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #FFFFFF;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(30, 36, 51, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 100;
            width: 100%;
            height: 65px;
            flex-shrink: 0;
            border-bottom: 1px solid rgba(44, 228, 245, 0.1);
        }
        .nav-brand {
            font-size: 22px;
            font-weight: bold;
            color: #2CE4F5;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .nav-search {
            display: flex;
            align-items: center;
            background-color: rgba(21, 25, 36, 0.6);
            border: 1px solid rgba(44, 228, 245, 0.2);
            border-radius: 20px;
            padding: 6px 15px;
            width: 320px;
            transition: border-color 0.2s;
        }
        .nav-search:focus-within {
            border-color: #2CE4F5;
            background-color: rgba(21, 25, 36, 0.9);
        }
        .nav-search input {
            background: transparent;
            border: none;
            color: #FFFFFF;
            font-size: 13px;
            width: 100%;
            outline: none;
        }
        .nav-search input::placeholder { color: #6A7B92; }
        .nav-search button { background: transparent; border: none; color: #6A7B92; cursor: pointer; }
        .nav-links { display: flex; gap: 15px; align-items: center; }
        .nav-links a { color: #A0AEC0; text-decoration: none; font-size: 14px; font-weight: 600; padding: 5px 10px; transition: color 0.2s; }
        .nav-links a:hover { color: #FFFFFF; }
        .nav-btn-action {
            background: linear-gradient(to right, #2CE4F5, #67F4CE);
            color: #13161F !important;
            padding: 8px 16px !important;
            border-radius: 6px;
            font-weight: bold !important;
        }

        /* Avatar Dropdown */
        .profile-menu-container { position: relative; display: inline-block; }
        .profile-avatar-btn {
            background: transparent;
            border: 2px solid rgba(44, 228, 245, 0.4);
            border-radius: 50%;
            padding: 0;
            cursor: pointer;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .profile-avatar-img, .profile-avatar-placeholder {
            width: 100%; height: 100%; object-fit: cover;
            display: flex; align-items: center; justify-content: center;
            background-color: #2CE4F5; color: #13161F; font-weight: bold; font-size: 15px;
        }
        .profile-dropdown {
            display: none; position: absolute; right: 0; top: 120%;
            background-color: #1E2433; border: 1px solid rgba(44, 228, 245, 0.2);
            border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.4);
            min-width: 220px; z-index: 101; padding: 10px 0;
        }
        .profile-dropdown.show { display: block; }
        .profile-dropdown-header { padding: 8px 16px 10px; display: flex; align-items: center; gap: 10px; }
        .dropdown-avatar {
            width: 36px; height: 36px; border-radius: 50%; object-fit: cover;
            background-color: #2CE4F5; color: #13161F; display: flex;
            align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;
        }
        .dropdown-user-info { display: flex; flex-direction: column; overflow: hidden; }
        .dropdown-name { font-size: 13px; font-weight: bold; color: #FFFFFF; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .dropdown-email { font-size: 11px; color: #6A7B92; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .profile-dropdown hr { border: none; border-top: 1px solid rgba(255,255,255,0.1); margin: 4px 0; }
        .profile-dropdown a, .profile-dropdown button {
            display: block; width: 100%; padding: 8px 16px; color: #A0AEC0;
            text-decoration: none; font-size: 13px; background: none; border: none;
            text-align: left; cursor: pointer;
        }
        .profile-dropdown a:hover, .profile-dropdown button:hover { background-color: #252D42; color: #FFFFFF; }
        .logout-btn { color: #ff5c5c !important; }

        /* Layout */
        .app-body {
            display: flex;
            flex: 1;
            overflow: hidden;
            height: calc(100vh - 65px);
            background-color: rgba(19, 22, 31, 0.6);
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background-color: rgba(23, 28, 40, 0.9);
            backdrop-filter: blur(5px);
            border-right: 1px solid rgba(44, 228, 245, 0.1);
            display: flex;
            flex-direction: column;
            padding: 20px 15px;
            gap: 25px;
            overflow-y: auto;
            flex-shrink: 0;
        }
        .sidebar-group-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6A7B92;
            margin-bottom: 10px;
            padding-left: 10px;
        }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 4px; }
        .sidebar-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            color: #A0AEC0;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .sidebar-item a:hover { color: #FFFFFF; background-color: rgba(30, 36, 51, 0.8); }
        .sidebar-item.active a {
            color: #2CE4F5;
            background-color: rgba(44, 228, 245, 0.1);
            border-left: 3px solid #2CE4F5;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 30px 40px 60px;
        }
        .main-content::-webkit-scrollbar { width: 6px; }
        .main-content::-webkit-scrollbar-thumb { background-color: #1E2433; border-radius: 3px; }

        .artists-header { margin-bottom: 25px; }
        .artists-title {
            font-size: 28px;
            font-weight: bold;
            margin: 0 0 8px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .artists-subtitle { color: #6A7B92; font-size: 14px; margin: 0; }

        /* Grilla de Artistas */
        .artists-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(185px, 1fr));
            gap: 22px;
            margin-top: 20px;
        }

        .artist-card {
            background-color: rgba(30, 36, 51, 0.72);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(44, 228, 245, 0.15);
            border-radius: 12px;
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none;
            transition: transform 0.2s, border-color 0.2s, background-color 0.2s;
            position: relative;
        }
        .artist-card:hover {
            transform: translateY(-5px);
            border-color: rgba(44, 228, 245, 0.5);
            background-color: rgba(37, 45, 66, 0.9);
        }

        .artist-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 14px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.4);
            border: 2px solid rgba(44, 228, 245, 0.35);
            background-color: #151924;
        }
        .artist-avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-bottom: 14px;
            background: linear-gradient(135deg, rgba(44, 228, 245, 0.25), rgba(103, 244, 206, 0.2));
            border: 2px solid rgba(44, 228, 245, 0.4);
            color: #2CE4F5;
            font-size: 40px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 15px rgba(0,0,0,0.4);
        }

        .artist-card-name {
            font-size: 15px;
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 100%;
        }
        .artist-card-role {
            font-size: 12px;
            color: #A0AEC0;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .artist-card-albums {
            font-size: 11px;
            color: #2CE4F5;
            font-weight: 600;
        }

        .btn-card-play {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2CE4F5, #67F4CE);
            border: none;
            color: #13161F;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(44, 228, 245, 0.4);
            opacity: 0;
            transform: translateY(8px);
            transition: all 0.2s;
            position: absolute;
            bottom: 72px;
            right: 20px;
        }
        .artist-card:hover .btn-card-play {
            opacity: 1;
            transform: translateY(0);
        }

        .no-results, .loading-box {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px 20px;
            color: #6A7B92;
            font-size: 15px;
        }
        .no-results { display: none; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="nav-brand">
            <i class="fa-solid fa-compact-disc"></i> AudioFile
        </a>
        <div class="nav-search">
            <input type="text" id="artist-search-input" placeholder="Buscar artista..." autocomplete="off">
            <button type="button"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
        <div class="nav-links" id="nav-links-container">
            <a href="{{ route('home') }}">Inicio</a>
        </div>
    </nav>

    <!-- Layout Body -->
    <div class="app-body">

        <!-- Sidebar -->
        <aside class="sidebar">
            <div id="admin-sidebar-option" style="display: none;">
                <div class="sidebar-group-title">Administración</div>
                <ul class="sidebar-menu">
                    <li class="sidebar-item">
                        <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-screwdriver-wrench"></i> Dashboard ADMIN</a>
                    </li>
                </ul>
            </div>

            <div id="artist-access-container" style="display: none;">
                <div class="sidebar-group-title">Creador</div>
                <ul class="sidebar-menu">
                    <li class="sidebar-item">
                        <a href="/artist"><i class="fa-solid fa-microphone-lines"></i> Panel de Artista</a>
                    </li>
                </ul>
            </div>

            <div>
                <div class="sidebar-group-title">Menú Principal</div>
                <ul class="sidebar-menu">
                    <li class="sidebar-item">
                        <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Inicio</a>
                    </li>
                    <li class="sidebar-item">
                        <a href="{{ route('explore') }}"><i class="fa-solid fa-compass"></i> Explorar</a>
                    </li>
                </ul>
            </div>

            <div>
                <div class="sidebar-group-title">Tu Biblioteca</div>
                <ul class="sidebar-menu">
                    <li class="sidebar-item">
                        <a href="{{ route('favorites') }}"><i class="fa-solid fa-heart"></i> Favoritos</a>
                    </li>
                    <li class="sidebar-item active">
                        <a href="{{ route('artists') }}"><i class="fa-solid fa-user-gear"></i> Artistas</a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="artists-header">
                <h1 class="artists-title"><i class="fa-solid fa-user-gear" style="color: #2CE4F5;"></i> Artistas Destacados</h1>
                <p class="artists-subtitle">Explora los perfiles de artistas y descubre sus álbumes lanzados</p>
            </div>

            <!-- Catálogo de Artistas -->
            <div class="artists-grid" id="artists-grid">
                <div class="loading-box" id="artists-loading">
                    <i class="fa-solid fa-spinner fa-spin fa-2x" style="color: #2CE4F5; margin-bottom: 10px;"></i>
                    <div>Cargando artistas...</div>
                </div>
            </div>

            <div class="no-results" id="no-results-msg">
                <i class="fa-solid fa-user-slash" style="font-size: 30px; margin-bottom: 10px; display: block;"></i>
                No encontramos ningún artista que coincida con tu búsqueda.
            </div>
        </main>
    </div>

@include('partials.global-player')

    <script>
        const API_BASE_URL = "{{ env('API_URL', 'http://localhost:8000/api') }}";

        const resolveImageUrl = (url) => {
            if (!url) return '';
            if (url.startsWith('http://localhost/img/') || url.startsWith('http://localhost/storage/')) {
                return url.replace('http://localhost/', 'http://localhost:8000/');
            }
            if (url.startsWith('http://') || url.startsWith('https://')) return url;
            const cleanBase = API_BASE_URL.replace(/\/api\/?$/, '');
            return `${cleanBase}${url.startsWith('/') ? '' : '/'}${url}`;
        };

        const escapeHtml = (text) => {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = String(text);
            return div.innerHTML;
        };

        document.addEventListener("DOMContentLoaded", () => {
            setupNavbarAndSidebar();
            loadArtists();

            const searchInput = document.getElementById('artist-search-input');
            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    const term = e.target.value.toLowerCase().trim();
                    const artistCards = document.querySelectorAll('.artist-card');
                    const noResultsMsg = document.getElementById('no-results-msg');
                    let count = 0;

                    artistCards.forEach(card => {
                        const searchData = (card.getAttribute('data-name') || '').toLowerCase();
                        if (searchData.includes(term)) {
                            card.style.display = 'flex';
                            count++;
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    if (noResultsMsg) {
                        noResultsMsg.style.display = (count === 0 && artistCards.length > 0 && term !== '') ? 'block' : 'none';
                    }
                });
            }
        });

        async function loadArtists() {
            const grid = document.getElementById('artists-grid');
            const token = localStorage.getItem('auth_token');
            const headers = { 'Accept': 'application/json' };
            if (token && token !== 'undefined' && token !== 'null') {
                headers['Authorization'] = `Bearer ${token}`;
            }

            try {
                const res = await fetch(`${API_BASE_URL}/artists`, { headers });
                if (!res.ok) throw new Error('Error al obtener artistas');

                const result = await res.json();
                const artists = result.data || result || [];

                if (!Array.isArray(artists) || artists.length === 0) {
                    grid.innerHTML = `
                        <div class="loading-box">
                            <i class="fa-regular fa-folder-open" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                            Aún no hay artistas disponibles en la plataforma.
                        </div>`;
                    return;
                }

                grid.innerHTML = artists.map(artist => {
                    const stageName = artist.stage_name || 'Artista';
                    const albums = Array.isArray(artist.albums) ? artist.albums : [];
                    const albumCount = artist.albums_count ?? albums.length;
                    const firstCover = albums.length > 0 && albums[0].cover_url ? resolveImageUrl(albums[0].cover_url) : '';
                    const genresKeywords = albums.map(a => a.genre?.name || '').filter(Boolean).join(' ');
                    const searchAttr = `${stageName} ${genresKeywords}`.toLowerCase();
                    const profileUrl = `{{ url('/artist') }}/${encodeURIComponent(stageName)}`;
                    const albumText = albumCount === 1 ? '1 álbum lanzado' : `${albumCount} álbumes lanzados`;
                    const verifiedBadge = artist.verification_status === 'verified'
                        ? `<i class="fa-solid fa-circle-check" style="color:#2CE4F5;"></i> Artista verificado`
                        : `Artista`;

                    const avatarHtml = firstCover
                        ? `<img src="${escapeHtml(firstCover)}" alt="${escapeHtml(stageName)}" class="artist-avatar" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                           <div class="artist-avatar-placeholder" style="display:none;">${escapeHtml(stageName.charAt(0).toUpperCase())}</div>`
                        : `<div class="artist-avatar-placeholder">${escapeHtml(stageName.charAt(0).toUpperCase())}</div>`;

                    return `
                        <a href="${profileUrl}" class="artist-card" data-name="${escapeHtml(searchAttr)}">
                            ${avatarHtml}
                            <span class="artist-card-name">${escapeHtml(stageName)}</span>
                            <span class="artist-card-role">${verifiedBadge}</span>
                            <span class="artist-card-albums">${albumText}</span>
                            <span class="btn-card-play" title="Ver perfil"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    `;
                }).join('');
            } catch (err) {
                console.error('Error cargando artistas:', err);
                grid.innerHTML = `
                    <div class="loading-box" style="color:#FF4B4B;">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 28px; margin-bottom: 10px; display: block;"></i>
                        No se pudieron cargar los artistas desde la API.
                    </div>`;
            }
        }

        function setupNavbarAndSidebar() {
            const token = localStorage.getItem('auth_token');
            const isValidToken = token && token !== 'undefined' && token !== 'null';
            const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
            const navContainer = document.getElementById('nav-links-container');

            if (isValidToken && userData.role_id === 3) {
                const adminSidebar = document.getElementById('admin-sidebar-option');
                if (adminSidebar) adminSidebar.style.display = 'block';
            }
            if (isValidToken && userData.role_id === 2) {
                const artistAccess = document.getElementById('artist-access-container');
                if (artistAccess) artistAccess.style.display = 'block';
            }

            if (navContainer) {
                let htmlLinks = `<a href="{{ route('home') }}">Inicio</a>`;
                if (isValidToken) {
                    const profileName = userData.username || userData.name || 'Usuario';
                    const profileEmail = userData.email || '';
                    const avatarUrl = userData.avatar_url || userData.avatar;
                    const avatarContent = avatarUrl
                        ? `<img src="${escapeHtml(avatarUrl)}" class="profile-avatar-img" alt="Avatar">`
                        : `<div class="profile-avatar-placeholder">${escapeHtml(profileName.charAt(0).toUpperCase())}</div>`;
                    const dropdownAvatar = avatarUrl
                        ? `<img src="${escapeHtml(avatarUrl)}" class="dropdown-avatar" alt="Avatar">`
                        : `<div class="dropdown-avatar">${escapeHtml(profileName.charAt(0).toUpperCase())}</div>`;

                    htmlLinks += `
                        <div class="profile-menu-container">
                            <button type="button" class="profile-avatar-btn" onclick="toggleProfileMenu(event)" aria-label="Menú de usuario">
                                ${avatarContent}
                            </button>
                            <div class="profile-dropdown" id="profileDropdownMenu">
                                <div class="profile-dropdown-header">
                                    ${dropdownAvatar}
                                    <div class="dropdown-user-info">
                                        <span class="dropdown-name">${escapeHtml(profileName)}</span>
                                        <span class="dropdown-email">${escapeHtml(profileEmail)}</span>
                                    </div>
                                </div>
                                <hr>
                                <a href="{{ route('profile') }}">Ver Perfil</a>
                                <hr>
                                <button type="button" id="logout-btn" class="logout-btn">Cerrar sesión</button>
                            </div>
                        </div>
                    `;
                } else {
                    htmlLinks += `<a href="{{ route('login') }}">Iniciar sesión</a>`;
                    htmlLinks += `<a href="{{ route('register') }}" class="nav-btn-action">Regístrate</a>`;
                }
                navContainer.innerHTML = htmlLinks;

                const logoutBtn = document.getElementById('logout-btn');
                if (logoutBtn) {
                    logoutBtn.addEventListener('click', async () => {
                        if (!confirm("¿Seguro que quieres cerrar sesión?")) return;
                        try {
                            await fetch(`${API_BASE_URL}/logout`, {
                                method: 'POST',
                                headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token}` }
                            });
                        } catch (e) {} finally {
                            localStorage.removeItem('auth_token');
                            localStorage.removeItem('user_data');
                            window.location.href = "{{ route('login') }}";
                        }
                    });
                }
            }

            document.addEventListener('click', (event) => {
                const container = document.querySelector('.profile-menu-container');
                const dropdown = document.getElementById('profileDropdownMenu');
                if (container && dropdown && !container.contains(event.target)) {
                    dropdown.classList.remove('show');
                }
            });
        }

        function toggleProfileMenu(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('profileDropdownMenu');
            if (dropdown) dropdown.classList.toggle('show');
        }
    </script>
</body>
</html>
