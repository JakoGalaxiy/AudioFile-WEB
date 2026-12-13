<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorar Géneros - AudioFile</title>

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

        /* 1. Navbar Superior */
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
        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .nav-links a {
            color: #A0AEC0;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.2s;
            padding: 5px 10px;
        }
        .nav-links a:hover, .nav-links a.active { color: #FFFFFF; }
        .nav-btn-action {
            background: linear-gradient(to right, #2CE4F5, #67F4CE);
            color: #13161F !important;
            padding: 8px 16px !important;
            border-radius: 6px;
            font-weight: bold !important;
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
        .nav-search button {
            background: transparent;
            border: none;
            color: #6A7B92;
            cursor: pointer;
            font-size: 14px;
        }
        .nav-search button:hover { color: #2CE4F5; }

        /* 2. Layout Principal */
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
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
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
        .sidebar-item a:hover {
            color: #FFFFFF;
            background-color: rgba(30, 36, 51, 0.8);
        }
        .sidebar-item.active a {
            color: #2CE4F5;
            background-color: rgba(44, 228, 245, 0.1);
            border-left: 3px solid #2CE4F5;
        }

        /* Contenido Central: Explorar */
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 30px 40px 100px;
        }

        .explore-header { margin-bottom: 25px; }
        .explore-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .explore-subtitle { color: #6A7B92; font-size: 14px; }

        /* Grilla de Géneros */
        .genres-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .genre-card {
            height: 140px;
            border-radius: 12px;
            padding: 16px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .genre-card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }
        .genre-card.selected {
            outline: 2px solid #2CE4F5;
            outline-offset: 2px;
        }

        .genre-name {
            font-size: 20px;
            font-weight: 800;
            color: #FFFFFF;
            z-index: 2;
            text-shadow: 0 2px 4px rgba(0,0,0,0.4);
        }

        .genre-icon {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 70px;
            opacity: 0.35;
            transform: rotate(15deg);
            z-index: 1;
            transition: transform 0.2s, opacity 0.2s;
        }
        .genre-card:hover .genre-icon {
            transform: rotate(0deg) scale(1.1);
            opacity: 0.5;
        }

        /* Colores degradados por género de la tabla genres */
        .bg-pop { background: linear-gradient(135deg, #8c193f, #f42b68); }
        .bg-rock { background: linear-gradient(135deg, #e61e32, #8d0011); }
        .bg-hiphop { background: linear-gradient(135deg, #ba5d07, #f39c12); }
        .bg-reggaeton { background: linear-gradient(135deg, #27856a, #1ed760); }
        .bg-electronica { background: linear-gradient(135deg, #008080, #2ce4f5); }
        .bg-jazz { background: linear-gradient(135deg, #1e3264, #3d5a99); }
        .bg-clasica { background: linear-gradient(135deg, #7d4b32, #bc7f5d); }
        .bg-regional { background: linear-gradient(135deg, #af281e, #ff5722); }
        .bg-indie { background: linear-gradient(135deg, #608108, #8bc34a); }
        .bg-default { background: linear-gradient(135deg, #252d42, #3c4b6e); }

        .no-results {
            display: none;
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px 20px;
            color: #6A7B92;
            font-size: 16px;
        }

        /* Sección de canciones del género seleccionado */
        #genre-songs-section { display: none; margin-top: 38px; }
        .section-title {
            font-size: 20px; font-weight: 700; margin-bottom: 16px;
            border-left: 4px solid #2CE4F5; padding-left: 10px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-grid { display: flex; gap: 20px; flex-wrap: wrap; }
        .music-card {
            background-color: #1E2433; border-radius: 12px; width: 180px; padding: 15px;
            flex-shrink: 0; box-shadow: 0 6px 20px rgba(0,0,0,0.3); transition: background-color 0.2s; cursor: pointer;
        }
        .music-card:hover { background-color: #252D42; }
        .card-img-wrapper { position: relative; width: 100%; height: 150px; margin-bottom: 12px; border-radius: 8px; overflow: hidden; background-color: rgba(21,25,36,0.5); }
        .play-overlay {
            position: absolute; bottom: 8px; right: 8px; background-color: #2CE4F5; color: #13161F;
            width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            opacity: 0; transform: translateY(10px); transition: all 0.2s;
        }
        .music-card:hover .play-overlay { opacity: 1; transform: translateY(0); }
        .card-title { font-size: 14px; font-weight: bold; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 4px; }
        .card-artist { font-size: 12px; color: #6A7B92; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    </style>
</head>
<body>

    <!-- 1. Navbar -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="nav-brand">
            <i class="fa-solid fa-compact-disc"></i> AudioFile
        </a>

        <div class="nav-search">
            <input type="text" id="global-search-input" placeholder="Buscar género musical..." autocomplete="off">
            <button type="button">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </div>

        <div class="nav-links" id="nav-links-container">
            <a href="{{ route('home') }}">Inicio</a>
        </div>
    </nav>

    <!-- 2. Cuerpo Principal -->
    <div class="app-body">

        <!-- Sidebar -->
        <aside class="sidebar">
            <div>
                <div class="sidebar-group-title">Menú Principal</div>
                <ul class="sidebar-menu">
                    <li class="sidebar-item">
                        <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Inicio</a>
                    </li>
                    <li class="sidebar-item active">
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
                    <li class="sidebar-item">
                        <a href="{{ route('artists') }}"><i class="fa-solid fa-user-gear"></i> Artistas</a>
                    </li>
                </ul>
            </div>

            <div>
                <div class="sidebar-group-title">Playlists</div>
                <ul class="sidebar-menu" id="user-playlists-list">
                    <li class="sidebar-item" style="padding: 10px 12px; color: #6A7B92; font-size: 12px; font-style: italic;">
                        Sin playlists guardadas
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Contenido Central: Grilla de Géneros -->
        <main class="main-content">
            <div class="explore-header">
                <h1 class="explore-title"><i class="fa-solid fa-compass" style="color: #2CE4F5;"></i> Explorar Todo</h1>
                <p class="explore-subtitle">Explora los géneros registrados en AudioFile y reproduce sus canciones</p>
            </div>

            <div class="genres-grid" id="genres-grid">
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #6A7B92;">
                    <i class="fa-solid fa-spinner fa-spin fa-2x" style="color: #2CE4F5; margin-bottom: 10px;"></i>
                    <div>Cargando géneros...</div>
                </div>
            </div>

            <div class="no-results" id="no-results-msg">
                <i class="fa-solid fa-magnifying-glass" style="font-size: 30px; margin-bottom: 10px; display: block;"></i>
                No encontramos ningún género que coincida con tu búsqueda.
            </div>

            <div id="genre-songs-section">
                <div class="section-title">
                    <span id="genre-songs-heading">Canciones</span>
                    <button type="button" onclick="document.getElementById('genre-songs-section').style.display='none'; document.querySelectorAll('.genre-card').forEach(c=>c.classList.remove('selected'));" style="background:none; border:none; color:#6A7B92; cursor:pointer; font-size:13px;">Cerrar</button>
                </div>
                <div class="card-grid" id="genre-songs-grid"></div>
            </div>
        </main>
    </div>

    @include('partials.global-player')

    <script>
        const API_BASE_URL = "{{ env('API_URL', 'http://localhost:8000/api') }}";

        const genreVisuals = {
            'pop': { cls: 'bg-pop', icon: 'fa-microphone-lines' },
            'rock': { cls: 'bg-rock', icon: 'fa-guitar' },
            'hip hop': { cls: 'bg-hiphop', icon: 'fa-record-vinyl' },
            'reggaeton': { cls: 'bg-reggaeton', icon: 'fa-fire' },
            'electrónica': { cls: 'bg-electronica', icon: 'fa-sliders' },
            'electronica': { cls: 'bg-electronica', icon: 'fa-sliders' },
            'jazz': { cls: 'bg-jazz', icon: 'fa-music' },
            'clásica': { cls: 'bg-clasica', icon: 'fa-violin' },
            'clasica': { cls: 'bg-clasica', icon: 'fa-music' },
            'regional mexicano': { cls: 'bg-regional', icon: 'fa-guitar' },
            'indie': { cls: 'bg-indie', icon: 'fa-headphones' },
        };

        const resolveMediaUrl = (url) => {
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
            loadGenres();

            const searchInput = document.getElementById('global-search-input');
            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    const term = e.target.value.toLowerCase().trim();
                    const genreCards = document.querySelectorAll('.genre-card');
                    const noResultsMsg = document.getElementById('no-results-msg');
                    let visibleCount = 0;

                    genreCards.forEach(card => {
                        const genreName = (card.getAttribute('data-genre') || '').toLowerCase();
                        if (genreName.includes(term)) {
                            card.style.display = 'flex';
                            visibleCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    noResultsMsg.style.display = (visibleCount === 0 && genreCards.length > 0 && term !== '') ? 'block' : 'none';
                });
            }

            // Cargar estado de autenticación en la navbar
            const token = localStorage.getItem('auth_token');
            const isValidToken = token && token !== 'undefined' && token !== 'null';
            const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
            const navContainer = document.getElementById('nav-links-container');

            if (navContainer) {
                let htmlLinks = `<a href="{{ route('home') }}">Inicio</a>`;
                if (isValidToken) {
                    const profileName = userData.username || userData.name || 'Usuario';
                    htmlLinks += `
                        <a href="{{ route('profile') }}" style="color: #2CE4F5; font-weight: bold; font-size: 14px;">
                            <i class="fa-solid fa-user"></i> ${escapeHtml(profileName)}
                        </a>
                    `;
                } else {
                    htmlLinks += `<a href="{{ route('login') }}">Iniciar sesión</a>`;
                    htmlLinks += `<a href="{{ route('register') }}" class="nav-btn-action">Regístrate</a>`;
                }
                navContainer.innerHTML = htmlLinks;
            }
        });

        async function loadGenres() {
            const grid = document.getElementById('genres-grid');
            try {
                const res = await fetch(`${API_BASE_URL}/genres`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('Error al cargar géneros');

                const result = await res.json();
                const genres = result.data || [];

                if (!genres.length) {
                    grid.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:40px; color:#6A7B92;">No hay géneros registrados en la base de datos.</div>`;
                    return;
                }

                grid.innerHTML = genres.map(g => {
                    const key = (g.name || '').toLowerCase().trim();
                    const visual = genreVisuals[key] || { cls: 'bg-default', icon: 'fa-music' };
                    return `
                        <div class="genre-card ${visual.cls}" data-genre-id="${g.id}" data-genre="${escapeHtml(g.name)}" onclick="selectGenre(${g.id}, '${escapeHtml(g.name)}', this)">
                            <span class="genre-name">${escapeHtml(g.name)}</span>
                            <i class="fa-solid ${visual.icon} genre-icon"></i>
                        </div>
                    `;
                }).join('');
            } catch (err) {
                console.error(err);
                grid.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:40px; color:#FF4B4B;">Error al cargar los géneros desde la API.</div>`;
            }
        }

        async function selectGenre(genreId, genreName, cardEl) {
            document.querySelectorAll('.genre-card').forEach(c => c.classList.remove('selected'));
            if (cardEl) cardEl.classList.add('selected');

            const section = document.getElementById('genre-songs-section');
            const heading = document.getElementById('genre-songs-heading');
            const grid = document.getElementById('genre-songs-grid');

            heading.textContent = `Canciones de ${genreName}`;
            section.style.display = 'block';
            grid.innerHTML = `<div style="color:#6A7B92; padding:20px;"><i class="fa-solid fa-spinner fa-spin"></i> Buscando canciones...</div>`;

            try {
                const res = await fetch(`${API_BASE_URL}/songs?genre_id=${genreId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await res.json();
                const songs = result.data || [];

                if (!songs.length) {
                    grid.innerHTML = `<div style="color:#6A7B92; padding:20px;">No hay canciones publicadas en el género ${escapeHtml(genreName)} todavía.</div>`;
                    return;
                }

                grid.innerHTML = songs.map(song => {
                    const cover = resolveMediaUrl(song.album?.cover_url || '');
                    const audioUrl = resolveMediaUrl(song.audio_url || '');
                    const artistName = song.album?.artist?.stage_name || 'Artista';
                    const albumTitle = song.album?.title || 'Álbum';
                    const year = song.album?.release_date ? String(song.album.release_date).slice(0, 4) : '2026';

                    return `
                        <div class="music-card"
                             data-id="${escapeHtml(song.id)}"
                             data-audio="${escapeHtml(audioUrl)}"
                             data-title="${escapeHtml(song.title)}"
                             data-artist="${escapeHtml(artistName)}"
                             data-album="${escapeHtml(albumTitle)}"
                             data-year="${escapeHtml(year)}"
                             data-cover="${escapeHtml(cover)}">
                            <div class="card-img-wrapper">
                                <div class="play-overlay"><i class="fa-solid fa-play"></i></div>
                                ${cover
                                    ? `<img src="${escapeHtml(cover)}" alt="${escapeHtml(song.title)}" style="width:100%; height:100%; object-fit:cover;">`
                                    : `<div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#2CE4F5;"><i class="fa-solid fa-music"></i></div>`}
                            </div>
                            <div class="card-title">${escapeHtml(song.title)}</div>
                            <div class="card-artist">${escapeHtml(artistName)}</div>
                        </div>
                    `;
                }).join('');

                if (window.AudioFilePlayer) {
                    window.AudioFilePlayer.bindCards('#genre-songs-grid .music-card');
                }
            } catch (err) {
                console.error(err);
                grid.innerHTML = `<div style="color:#FF4B4B; padding:20px;">Error al cargar canciones del género.</div>`;
            }
        }
    </script>
</body>
</html>
