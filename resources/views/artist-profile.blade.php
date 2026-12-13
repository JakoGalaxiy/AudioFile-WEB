<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $artistName ?? 'Artista' }} - AudioFile</title>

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
        .nav-links a:hover { color: #FFFFFF; }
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

        /* Avatar Dropdown */
        .profile-menu-container { position: relative; display: inline-block; }
        .profile-avatar-btn {
            background: transparent; border: 2px solid rgba(44, 228, 245, 0.4);
            border-radius: 50%; padding: 0; cursor: pointer; width: 38px; height: 38px;
            display: flex; align-items: center; justify-content: center; overflow: hidden;
        }
        .profile-avatar-img, .profile-avatar-placeholder {
            width: 100%; height: 100%; object-fit: cover; display: flex;
            align-items: center; justify-content: center; background-color: #2CE4F5;
            color: #13161F; font-weight: bold; font-size: 15px;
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

        /* 2. Layout Principal */
        .app-body {
            display: flex;
            flex: 1;
            overflow: hidden;
            height: calc(100vh - 65px - 75px);
            background-color: rgba(19, 22, 31, 0.6);
        }

        /* Sidebar Lateral */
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
        .sidebar-item a:hover { color: #FFFFFF; background-color: rgba(30, 36, 51, 0.8); }
        .sidebar-item.active a {
            color: #2CE4F5;
            background-color: rgba(44, 228, 245, 0.1);
            border-left: 3px solid #2CE4F5;
        }

        /* Contenido Central Scrollable */
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 0 0 90px 0;
        }
        .main-content::-webkit-scrollbar { width: 6px; }
        .main-content::-webkit-scrollbar-thumb { background-color: #1E2433; border-radius: 3px; }

        /* --- HERO BANNER DEL ARTISTA --- */
        .artist-hero {
            position: relative;
            height: 290px;
            background: linear-gradient(180deg, rgba(19, 22, 31, 0.35) 0%, rgba(19, 22, 31, 0.96) 100%),
                        url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1600') center/cover no-repeat;
            display: flex;
            align-items: flex-end;
            padding: 36px 40px;
            box-shadow: inset 0 -50px 50px rgba(19, 22, 31, 0.85);
        }
        .artist-hero-info { z-index: 2; }
        .back-to-artists {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #CBD5E0;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 14px;
            background: rgba(19, 22, 31, 0.65);
            padding: 6px 12px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.12);
        }
        .back-to-artists:hover { color: #2CE4F5; border-color: rgba(44, 228, 245, 0.4); }
        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #2CE4F5;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .artist-name {
            font-size: 52px;
            font-weight: 900;
            margin: 0 0 10px 0;
            line-height: 1.05;
            text-shadow: 0 4px 15px rgba(0,0,0,0.6);
        }
        .artist-listeners {
            font-size: 14px;
            color: #A0AEC0;
            font-weight: 600;
        }

        /* BARRA DE ACCIONES DEL ARTISTA */
        .artist-actions {
            padding: 20px 40px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .btn-play-artist {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2CE4F5, #67F4CE);
            border: none;
            color: #13161F;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(44, 228, 245, 0.4);
            transition: transform 0.2s;
        }
        .btn-play-artist:hover { transform: scale(1.06); }
        .btn-play-artist:disabled { opacity: 0.5; cursor: not-allowed; }

        .btn-follow {
            background-color: transparent;
            border: 1px solid rgba(44, 228, 245, 0.5);
            color: #2CE4F5;
            padding: 10px 24px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-follow:hover, .btn-follow.following {
            border-color: #2CE4F5;
            background-color: rgba(44, 228, 245, 0.15);
        }

        /* SECCIONES DEL CONTENIDO DE ARTISTA */
        .artist-section {
            padding: 0 40px 35px 40px;
        }
        .section-heading {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 16px;
            border-left: 4px solid #2CE4F5;
            padding-left: 10px;
        }

        /* Grilla de Discografía (Álbumes lanzados) */
        .discography-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(185px, 1fr));
            gap: 20px;
        }
        .album-card {
            background-color: rgba(30, 36, 51, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 12px;
            padding: 14px;
            cursor: pointer;
            transition: transform 0.2s, border-color 0.2s, background-color 0.2s;
            position: relative;
        }
        .album-card:hover {
            transform: translateY(-4px);
            border-color: rgba(44, 228, 245, 0.45);
            background-color: rgba(37, 45, 66, 0.92);
        }
        .album-cover-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 1;
            border-radius: 8px;
            overflow: hidden;
            background-color: #151924;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2CE4F5;
            font-size: 28px;
        }
        .album-cover-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .album-title {
            font-size: 14px;
            font-weight: bold;
            color: #FFFFFF;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .album-meta {
            font-size: 12px;
            color: #A0AEC0;
            margin-bottom: 4px;
        }
        .album-genre-badge {
            display: inline-block;
            font-size: 11px;
            color: #2CE4F5;
            background: rgba(44, 228, 245, 0.12);
            padding: 2px 8px;
            border-radius: 12px;
            margin-top: 2px;
        }

        /* Tabla de Canciones Populares */
        .popular-table {
            width: 100%;
            border-collapse: collapse;
        }
        .popular-row {
            transition: background-color 0.2s;
            cursor: pointer;
            border-radius: 8px;
        }
        .popular-row:hover { background-color: rgba(255, 255, 255, 0.05); }
        .popular-row.playing td { color: #2CE4F5 !important; background: rgba(44, 228, 245, 0.08); }
        .popular-row td {
            padding: 10px 15px;
            font-size: 13px;
            color: #A0AEC0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        }
        .col-num { width: 35px; color: #6A7B92; font-weight: bold; }
        .col-track { display: flex; align-items: center; gap: 12px; }
        .track-img {
            width: 40px; height: 40px; border-radius: 6px;
            background-color: #1E2433; object-fit: cover;
            display: flex; align-items: center; justify-content: center;
            color: #2CE4F5; flex-shrink: 0;
        }
        .track-title { color: #FFFFFF; font-weight: 600; font-size: 14px; }

        .empty-state {
            background: rgba(30, 36, 51, 0.55);
            border: 1px dashed rgba(106, 123, 146, 0.35);
            border-radius: 12px;
            padding: 28px;
            text-align: center;
            color: #6A7B92;
            font-size: 14px;
        }

        /* Modal Detalle de Álbum */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.78); backdrop-filter: blur(6px);
            z-index: 2000; justify-content: center; align-items: center; padding: 20px;
        }
        .modal-overlay.active { display: flex; }
        .album-modal-card {
            background: #1E2433; border: 1px solid rgba(44, 228, 245, 0.25);
            border-radius: 16px; width: 100%; max-width: 580px;
            max-height: 85vh; display: flex; flex-direction: column; overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
        }
        .album-modal-header {
            padding: 22px 24px; display: flex; gap: 18px; align-items: center;
            background: linear-gradient(180deg, rgba(44, 228, 245, 0.1), transparent);
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .album-modal-cover {
            width: 84px; height: 84px; border-radius: 10px; object-fit: cover;
            background: #151924; flex-shrink: 0;
        }
        .album-modal-close {
            margin-left: auto; background: transparent; border: none;
            color: #A0AEC0; font-size: 22px; cursor: pointer; align-self: flex-start;
        }
        .album-modal-close:hover { color: #FFFFFF; }
        .album-modal-body { padding: 16px 24px 24px; overflow-y: auto; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="nav-brand">
            <i class="fa-solid fa-compact-disc"></i> AudioFile
        </a>
        <form action="{{ route('search.view') }}" method="GET" class="nav-search">
            <input type="text" name="query" placeholder="Buscar en AudioFile..." required>
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <div class="nav-links" id="nav-links-container">
            <a href="{{ route('home') }}">Inicio</a>
        </div>
    </nav>

    <!-- Layout Principal -->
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

        <!-- Contenido Central -->
        <main class="main-content">

            <!-- Hero Banner -->
            <div class="artist-hero" id="artist-hero-banner">
                <div class="artist-hero-info">
                    <a href="{{ route('artists') }}" class="back-to-artists">
                        <i class="fa-solid fa-arrow-left"></i> Todos los artistas
                    </a>
                    <div class="verified-badge" id="artist-verified-badge" style="display: none;">
                        <i class="fa-solid fa-circle-check"></i> Artista verificado
                    </div>
                    <h1 class="artist-name" id="artist-stage-name">{{ $artistName ?? 'Cargando...' }}</h1>
                    <div class="artist-listeners" id="artist-stats">Cargando información del artista...</div>
                </div>
            </div>

            <!-- Acciones -->
            <div class="artist-actions">
                <button class="btn-play-artist" id="btn-play-artist" title="Reproducir canciones" disabled>
                    <i class="fa-solid fa-play"></i>
                </button>
                <button class="btn-follow" id="btn-follow-artist" type="button">Seguir</button>
            </div>

            <!-- Discografía (Álbumes lanzados) -->
            <div class="artist-section">
                <h2 class="section-heading">Álbumes Lanzados</h2>
                <div class="discography-grid" id="artist-albums-grid">
                    <div class="empty-state">
                        <i class="fa-solid fa-spinner fa-spin"></i> Cargando álbumes...
                    </div>
                </div>
            </div>

            <!-- Sección Canciones -->
            <div class="artist-section">
                <h2 class="section-heading">Canciones</h2>
                <div id="artist-songs-container">
                    <div class="empty-state">
                        <i class="fa-solid fa-spinner fa-spin"></i> Cargando canciones...
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- Modal Detalle del Álbum -->
    <div class="modal-overlay" id="album-detail-modal">
        <div class="album-modal-card">
            <div class="album-modal-header">
                <img id="modal-album-cover" src="" alt="Portada" class="album-modal-cover">
                <div>
                    <div id="modal-album-type" style="font-size:11px; text-transform:uppercase; color:#2CE4F5; font-weight:700;"></div>
                    <h3 id="modal-album-title" style="margin:4px 0 6px; font-size:22px; color:#FFF;"></h3>
                    <div id="modal-album-meta" style="font-size:12px; color:#A0AEC0;"></div>
                </div>
                <button type="button" class="album-modal-close" onclick="closeAlbumModal()">&times;</button>
            </div>
            <div class="album-modal-body" id="modal-album-songs"></div>
        </div>
    </div>

    @include('partials.global-player')

    <script>
        const API_BASE_URL = "{{ env('API_URL', 'http://localhost:8000/api') }}";
        const artistLookup = @json($artistName ?? '');

        let currentArtist = null;
        let artistAlbums = [];
        let artistSongs = [];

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

        const formatTime = (seconds) => {
            if (!seconds || isNaN(seconds)) return '0:00';
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
        };

        const formatAlbumType = (type) => {
            const map = { album: 'Álbum', single: 'Sencillo', ep: 'EP' };
            return map[(type || '').toLowerCase()] || (type || 'Lanzamiento');
        };

        document.addEventListener("DOMContentLoaded", () => {
            setupNavbarAndSidebar();
            loadArtistProfile();
            window.addEventListener('audiofile:track-changed', (e) => highlightPlayingRow(e.detail));

            const followBtn = document.getElementById('btn-follow-artist');
            if (followBtn) {
                followBtn.addEventListener('click', () => {
                    const following = followBtn.classList.toggle('following');
                    followBtn.textContent = following ? 'Siguiendo' : 'Seguir';
                });
            }

            const albumModal = document.getElementById('album-detail-modal');
            if (albumModal) {
                albumModal.addEventListener('click', (e) => {
                    if (e.target === albumModal) closeAlbumModal();
                });
            }
        });

        async function loadArtistProfile() {
            const token = localStorage.getItem('auth_token');
            const headers = { 'Accept': 'application/json' };
            if (token && token !== 'undefined' && token !== 'null') {
                headers['Authorization'] = `Bearer ${token}`;
            }

            try {
                const res = await fetch(`${API_BASE_URL}/artists/${encodeURIComponent(artistLookup)}`, { headers });
                if (!res.ok) {
                    throw new Error(res.status === 404 ? 'No encontramos este perfil de artista.' : 'Error al cargar el perfil del artista.');
                }

                const result = await res.json();
                currentArtist = result.data || result;
                artistAlbums = Array.isArray(currentArtist.albums) ? currentArtist.albums : [];

                // Construir lista de canciones desde los álbumes
                artistSongs = [];
                artistAlbums.forEach(album => {
                    const songs = Array.isArray(album.songs) ? album.songs : [];
                    songs.forEach(song => {
                        artistSongs.push({
                            ...song,
                            albumTitle: album.title,
                            albumCover: resolveMediaUrl(album.cover_url),
                            albumYear: album.release_date ? String(album.release_date).slice(0, 4) : (album.release_year || '2026'),
                            audioSrc: resolveMediaUrl(song.audio_url),
                        });
                    });
                });

                renderHero();
                renderAlbums();
                renderSongs();
            } catch (err) {
                console.error(err);
                document.getElementById('artist-stats').textContent = err.message;
                document.getElementById('artist-albums-grid').innerHTML = `<div class="empty-state">${escapeHtml(err.message)}</div>`;
                document.getElementById('artist-songs-container').innerHTML = `<div class="empty-state">No hay canciones para mostrar.</div>`;
            }
        }

        function renderHero() {
            const stageName = currentArtist.stage_name || artistLookup;
            document.title = `${stageName} - AudioFile`;
            document.getElementById('artist-stage-name').textContent = stageName;

            if (currentArtist.verification_status === 'verified') {
                document.getElementById('artist-verified-badge').style.display = 'inline-flex';
            }

            const albumLabel = artistAlbums.length === 1 ? '1 álbum lanzado' : `${artistAlbums.length} álbumes lanzados`;
            const songLabel = artistSongs.length === 1 ? '1 canción' : `${artistSongs.length} canciones`;
            document.getElementById('artist-stats').textContent = `${albumLabel} • ${songLabel}`;

            if (artistAlbums.length > 0 && artistAlbums[0].cover_url) {
                const heroCover = resolveMediaUrl(artistAlbums[0].cover_url);
                document.getElementById('artist-hero-banner').style.backgroundImage =
                    `linear-gradient(180deg, rgba(19, 22, 31, 0.35) 0%, rgba(19, 22, 31, 0.96) 100%), url('${heroCover}')`;
            }

            const playBtn = document.getElementById('btn-play-artist');
            if (playBtn) {
                playBtn.disabled = artistSongs.length === 0;
                playBtn.onclick = () => {
                    if (artistSongs.length > 0) playSongAt(0);
                };
            }
        }

        function renderAlbums() {
            const grid = document.getElementById('artist-albums-grid');
            if (!artistAlbums.length) {
                grid.innerHTML = `<div class="empty-state" style="grid-column: 1 / -1;"><i class="fa-solid fa-record-vinyl" style="font-size:26px; display:block; margin-bottom:8px;"></i>Este artista aún no ha lanzado álbumes.</div>`;
                return;
            }

            grid.innerHTML = artistAlbums.map((album, idx) => {
                const cover = resolveMediaUrl(album.cover_url);
                const year = album.release_date ? String(album.release_date).slice(0, 4) : 'Sin fecha';
                const typeLabel = formatAlbumType(album.album_type);
                const genreName = album.genre?.name || 'Sin género';
                const songCount = Array.isArray(album.songs) ? album.songs.length : 0;

                return `
                    <div class="album-card" onclick="openAlbumModal(${idx})">
                        <div class="album-cover-wrap">
                            ${cover
                                ? `<img src="${escapeHtml(cover)}" alt="${escapeHtml(album.title)}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                   <i class="fa-solid fa-record-vinyl" style="display:none;"></i>`
                                : `<i class="fa-solid fa-record-vinyl"></i>`
                            }
                        </div>
                        <div class="album-title">${escapeHtml(album.title)}</div>
                        <div class="album-meta">${escapeHtml(year)} • ${escapeHtml(typeLabel)} • ${songCount} ${songCount === 1 ? 'canción' : 'canciones'}</div>
                        <span class="album-genre-badge">${escapeHtml(genreName)}</span>
                    </div>
                `;
            }).join('');
        }

        function renderSongs() {
            const container = document.getElementById('artist-songs-container');
            if (!artistSongs.length) {
                container.innerHTML = `<div class="empty-state"><i class="fa-solid fa-music" style="font-size:24px; display:block; margin-bottom:8px;"></i>Este artista aún no tiene canciones publicadas.</div>`;
                return;
            }

            const rows = artistSongs.map((song, idx) => `
                <tr class="popular-row" data-song-index="${idx}" onclick="playSongAt(${idx})">
                    <td class="col-num">${idx + 1}</td>
                    <td class="col-track">
                        ${song.albumCover
                            ? `<img src="${escapeHtml(song.albumCover)}" class="track-img" alt="${escapeHtml(song.title)}" onerror="this.style.display='none'">`
                            : `<div class="track-img"><i class="fa-solid fa-music"></i></div>`}
                        <div>
                            <div class="track-title">${escapeHtml(song.title)}</div>
                            <div style="font-size:11px; color:#6A7B92;">${escapeHtml(song.albumTitle || '')}</div>
                        </div>
                    </td>
                    <td>${song.play_count ?? 0} repr.</td>
                    <td style="text-align: right;">${formatTime(song.duration_seconds)}</td>
                </tr>
            `).join('');

            container.innerHTML = `
                <table class="popular-table">
                    <tbody>${rows}</tbody>
                </table>
            `;
        }

        function openAlbumModal(albumIndex) {
            const album = artistAlbums[albumIndex];
            if (!album) return;

            const cover = resolveMediaUrl(album.cover_url);
            const coverEl = document.getElementById('modal-album-cover');
            coverEl.src = cover || '';
            coverEl.style.display = cover ? 'block' : 'none';

            document.getElementById('modal-album-type').textContent = `${formatAlbumType(album.album_type)} • ${album.genre?.name || 'Música'}`;
            document.getElementById('modal-album-title').textContent = album.title;
            document.getElementById('modal-album-meta').textContent = album.release_date ? `Lanzamiento: ${album.release_date}` : 'Sin fecha de lanzamiento';

            const songs = Array.isArray(album.songs) ? album.songs : [];
            const body = document.getElementById('modal-album-songs');

            if (!songs.length) {
                body.innerHTML = `<div class="empty-state">Este álbum aún no tiene canciones registradas.</div>`;
            } else {
                body.innerHTML = `
                    <table class="popular-table">
                        <tbody>
                            ${songs.map((s, i) => {
                                const globalIdx = artistSongs.findIndex(item => item.id === s.id);
                                return `
                                    <tr class="popular-row" onclick="playSongAt(${globalIdx})">
                                        <td class="col-num">${s.track_number ?? (i + 1)}</td>
                                        <td><span class="track-title">${escapeHtml(s.title)}</span></td>
                                        <td style="text-align:right;">${formatTime(s.duration_seconds)}</td>
                                    </tr>
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                `;
            }

            document.getElementById('album-detail-modal').classList.add('active');
        }

        function closeAlbumModal() {
            document.getElementById('album-detail-modal').classList.remove('active');
        }

        function highlightPlayingRow(track) {
            const currentId = track?.id ? String(track.id) : '';
            document.querySelectorAll('.popular-row').forEach(r => r.classList.remove('playing'));
            if (!currentId) return;

            const idx = artistSongs.findIndex(s => String(s.id) === currentId);
            if (idx !== -1) {
                const activeRow = document.querySelector(`.popular-row[data-song-index="${idx}"]`);
                if (activeRow) activeRow.classList.add('playing');
            }
        }

        function playSongAt(index) {
            if (index < 0 || index >= artistSongs.length) return;
            const song = artistSongs[index];
            if (!song.audioSrc || !window.AudioFilePlayer) return;

            const queue = artistSongs
                .filter(s => s.audioSrc)
                .map(s => ({
                    id: String(s.id ?? ''),
                    audioUrl: s.audioSrc,
                    title: s.title || 'Sin título',
                    artist: currentArtist?.stage_name || artistLookup || 'Artista',
                    album: s.albumTitle || 'Álbum',
                    year: s.albumYear || '2026',
                    cover: s.albumCover || ''
                }));

            const targetTrack = queue.find(t => t.id === String(song.id)) || queue[0];
            if (!targetTrack) return;

            window.AudioFilePlayer.playSong(targetTrack, queue);
            highlightPlayingRow(targetTrack);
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
