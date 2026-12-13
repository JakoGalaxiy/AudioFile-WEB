<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AudioFile - Tus Me Gusta</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2.0">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2.0">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #13161F; color: #FFFFFF; display: flex; flex-direction: column; height: 100vh; overflow: hidden; }

        /* Estado activo para el botón Aleatorio */
        .btn-shuffle.active {
            color: #2CE4F5 !important;
            text-shadow: 0 0 10px rgba(44, 228, 245, 0.5);
        }

        /* Resaltar la fila de la canción que está sonando */
        .songs-table tr.playing td {
            color: #2CE4F5 !important;
            background: rgba(44, 228, 245, 0.06);
        }

        /* Layout Principal */
        .app-container { display: flex; flex: 1; overflow: hidden; }

        /* Sidebar */
        .sidebar { width: 240px; background-color: #0B0D13; padding: 20px; display: flex; flex-direction: column; gap: 25px; border-right: 1px solid rgba(255,255,255,0.05); }
        .sidebar-group-title { font-size: 11px; text-transform: uppercase; color: #6A7B92; letter-spacing: 1px; margin-bottom: 10px; font-weight: 700; }
        .sidebar-menu { list-style: none; }
        .sidebar-item { margin-bottom: 5px; }
        .sidebar-item a { display: flex; align-items: center; gap: 12px; color: #A0AEC0; text-decoration: none; padding: 10px 12px; border-radius: 8px; font-size: 14px; font-weight: 500; transition: all 0.2s; }
        .sidebar-item a:hover, .sidebar-item.active a { color: #2CE4F5; background: rgba(44, 228, 245, 0.08); }

        /* Main Content */
        .main-content { flex: 1; padding: 30px; padding-bottom: 100px; overflow-y: auto; background: linear-gradient(180deg, rgba(44, 228, 245, 0.05) 0%, #13161F 300px); }

        /* Header Navigation */
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .search-box { position: relative; width: 350px; }
        .search-box input { width: 100%; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 8px 15px 8px 38px; color: #FFF; font-size: 13px; outline: none; }
        .search-box i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #6A7B92; }

        /* Hero Header */
        .hero-playlist { display: flex; align-items: flex-end; gap: 25px; margin-bottom: 30px; }
        .hero-cover { width: 160px; height: 160px; background: linear-gradient(135deg, #136a8a, #26a69a); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.5); }
        .hero-cover i { font-size: 64px; color: #FFF; }
        .hero-type { text-transform: uppercase; font-size: 12px; font-weight: bold; color: #2CE4F5; letter-spacing: 1px; }
        .hero-title { font-size: 48px; font-weight: 800; margin: 5px 0 10px 0; }
        .hero-details { font-size: 13px; color: #A0AEC0; }

        /* Action Bar */
        .action-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .action-left { display: flex; align-items: center; gap: 15px; }
        .btn-play-all { width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #2CE4F5, #67F4CE); border: none; color: #13161F; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(44, 228, 245, 0.4); }
        .btn-shuffle { background: transparent; border: none; color: #6A7B92; font-size: 20px; cursor: pointer; }
        .btn-shuffle:hover { color: #2CE4F5; }

        .btn-add-songs { background: linear-gradient(135deg, #2CE4F5, #67F4CE); color: #13161F; border: none; padding: 10px 22px; border-radius: 20px; font-weight: bold; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(44, 228, 245, 0.3); transition: transform 0.2s; }
        .btn-add-songs:hover { transform: translateY(-2px); }

        /* Songs Table */
        .songs-table { width: 100%; border-collapse: collapse; }
        .songs-table th { border-bottom: 1px solid rgba(255,255,255,0.1); color: #6A7B92; font-size: 12px; text-transform: uppercase; padding: 12px; text-align: left; }
        .songs-table td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 13px; color: #A0AEC0; }
        .song-row { transition: background 0.2s, opacity 0.3s, transform 0.3s; cursor: pointer; }
        .song-row:hover { background: rgba(255,255,255,0.03); }
        .song-row.removing { opacity: 0; transform: translateX(30px); }
        .track-title { color: #FFF; font-weight: 600; }
        .btn-remove-song { background: none; border: none; color: #6A7B92; cursor: pointer; font-size: 14px; transition: color 0.2s; margin-left: 10px; }
        .btn-remove-song:hover { color: #FF5252; }

        /* Modal Overlay */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.75); backdrop-filter: blur(8px); z-index: 2000; justify-content: center; align-items: center; }
        .modal-overlay.active { display: flex; }
        .modal-content { background: rgba(30, 36, 51, 0.95); border: 1px solid rgba(44, 228, 245, 0.3); border-radius: 16px; width: 90%; max-width: 480px; box-shadow: 0 10px 30px rgba(0,0,0,0.7); overflow: hidden; }
        .modal-header { padding: 16px 20px; border-bottom: 1px solid rgba(44, 228, 245, 0.1); display: flex; justify-content: space-between; align-items: center; }
        .modal-header h3 { margin: 0; font-size: 15px; color: #FFFFFF; }
        .modal-close { background: none; border: none; color: #6A7B92; font-size: 24px; cursor: pointer; }
        .modal-body { padding: 15px 20px; max-height: 350px; overflow-y: auto; }
        .modal-song-list { display: flex; flex-direction: column; gap: 10px; }
        .modal-song-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 12px; background: rgba(21, 25, 36, 0.6); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 8px; }
        .btn-add-to-fav { background: transparent; border: 1px solid #2CE4F5; color: #2CE4F5; padding: 5px 12px; border-radius: 14px; font-size: 12px; font-weight: bold; cursor: pointer; transition: all 0.2s; }
        .btn-add-to-fav:hover { background: #2CE4F5; color: #13161F; }
    </style>
</head>
<body>

<div class="app-container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div>
            <div class="sidebar-group-title">Menú Principal</div>
            <ul class="sidebar-menu">
                <li class="sidebar-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Inicio</a></li>
                <li class="sidebar-item"><a href="{{ route('explore') }}"><i class="fa-solid fa-compass"></i> Explorar</a></li>
            </ul>
        </div>
        <div>
            <div class="sidebar-group-title">Tu Biblioteca</div>
            <ul class="sidebar-menu">
                <li class="sidebar-item active"><a href="{{ route('favorites') }}"><i class="fa-solid fa-heart"></i> Favoritos</a></li>
                <li class="sidebar-item"><a href="{{ route('artists') }}"><i class="fa-solid fa-user-gear"></i> Artistas</a></li>
            </ul>
        </div>
    </aside>

    <!-- Content -->
    <main class="main-content">

        <div class="top-bar">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Buscar en tus favoritos...">
            </div>
        </div>

        <!-- Hero Header -->
        <div class="hero-playlist">
            <div class="hero-cover">
                <i class="fa-solid fa-heart"></i>
            </div>
            <div class="hero-info">
                <span class="hero-type">Playlist</span>
                <h1 class="hero-title">Tus Me Gusta</h1>
                <div class="hero-details">
                    <span id="hero-user-name">Usuario</span> • <span id="fav-count">0 canciones</span>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="action-bar">
            <div class="action-left">
                <button type="button" id="btn-play-all" class="btn-play-all" title="Reproducir todo">
                    <i class="fa-solid fa-play"></i>
                </button>
                <button type="button" id="btn-shuffle-all" class="btn-shuffle" title="Aleatorio">
                    <i class="fa-solid fa-shuffle"></i>
                </button>
            </div>
            <button type="button" id="btn-open-modal" class="btn-add-songs">
                <i class="fa-solid fa-plus"></i> Agregar Canciones
            </button>
        </div>

        <!-- Songs Table -->
        <table class="songs-table">
            <thead>
                <tr>
                    <th style="width: 40px;">#</th>
                    <th>Título</th>
                    <th>Álbum</th>
                    <th>Añadido el</th>
                    <th style="text-align: right; width: 120px;"><i class="fa-regular fa-clock"></i></th>
                </tr>
            </thead>
            <tbody id="favorites-table-body">
                <tr id="empty-row">
                    <td colspan="5" style="text-align: center; padding: 40px; color: #6A7B92;">
                        <i class="fa-solid fa-spinner fa-spin"></i> Cargando tus favoritos...
                    </td>
                </tr>
            </tbody>
        </table>
    </main>
</div>

<!-- Modal Flotante -->
<div id="modal-songs" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fa-solid fa-music" style="color: #2CE4F5;"></i> Seleccionar Canciones</h3>
            <button id="btn-close-modal" class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-song-list">
                <div class="modal-song-list" id="modal-song-list">
                    <div style="text-align: center; color: #6A7B92; padding: 20px;">Cargando canciones...</div>
                </div>
            </div>
        </div>
    </div>
</div>

    @include('partials.global-player')

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const API_BASE_URL = "{{ env('API_URL', 'http://localhost:8000/api') }}";
        const token = localStorage.getItem('auth_token');
        const isValidToken = token && token !== 'undefined' && token !== 'null';
        const userData = JSON.parse(localStorage.getItem('user_data') || '{}');

        const heroUser = document.getElementById('hero-user-name');
        if (heroUser && (userData.username || userData.name)) {
            heroUser.textContent = userData.username || userData.name;
        }

        const tableBody = document.getElementById('favorites-table-body');
        const favCountSpan = document.getElementById('fav-count');
        const searchInput = document.querySelector('.search-box input');
        const btnPlayAll = document.getElementById('btn-play-all');
        const btnShuffleAll = document.getElementById('btn-shuffle-all');
        const modal = document.getElementById('modal-songs');
        const btnOpen = document.getElementById('btn-open-modal');
        const btnClose = document.getElementById('btn-close-modal');
        const modalSongList = document.getElementById('modal-song-list');

        let favoriteSongs = [];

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

        const formatDuration = (value) => {
            if (value === null || value === undefined || value === '') return '--:--';
            // Si la API ya la devuelve formateada (ej. "3:20" o "03:20")
            if (typeof value === 'string' && value.includes(':')) {
                return value.replace(/^0(\d:)/, '$1');
            }
            const seconds = Number(value);
            if (!seconds || isNaN(seconds)) return '--:--';
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
        };

        const mapSongToTrack = (song) => ({
            id: String(song.id ?? song.song_id ?? ''),
            audioUrl: resolveMediaUrl(song.audio_url || song.audioUrl || ''),
            title: song.title || 'Sin título',
            artist: song.album?.artist?.stage_name || song.artist?.stage_name || song.artist_name || 'Artista',
            album: song.album?.title || song.album_title || 'Álbum',
            year: song.album?.release_year || (song.album?.release_date ? String(song.album.release_date).slice(0, 4) : '2026'),
            cover: resolveMediaUrl(song.album?.cover_url || song.cover_url || ''),
            duration: song.duration ?? song.duration_seconds ?? song.length ?? null,
            addedAt: song.pivot?.created_at || song.created_at || ''
        });

        const highlightPlayingRow = (track) => {
            const currentId = track?.id ? String(track.id) : '';
            tableBody.querySelectorAll('tr.song-row').forEach(row => {
                row.classList.toggle('playing', Boolean(currentId && row.dataset.id === currentId));
            });
        };

        const renderFavorites = (list = favoriteSongs) => {
            if (!isValidToken) {
                tableBody.innerHTML = `
                    <tr id="empty-row">
                        <td colspan="5" style="text-align: center; padding: 40px; color: #6A7B92;">
                            Inicia sesión para ver y guardar tus canciones favoritas.
                        </td>
                    </tr>`;
                favCountSpan.textContent = '0 canciones';
                return;
            }

            favCountSpan.textContent = `${favoriteSongs.length} ${favoriteSongs.length === 1 ? 'canción' : 'canciones'}`;

            if (!list.length) {
                tableBody.innerHTML = `
                    <tr id="empty-row">
                        <td colspan="5" style="text-align: center; padding: 40px; color: #6A7B92;">
                            No tienes canciones en favoritos todavía. Haz clic en el corazón de cualquier canción o usa "Agregar Canciones".
                        </td>
                    </tr>`;
                return;
            }

            tableBody.innerHTML = list.map((track, idx) => {
                const addedDate = track.addedAt ? new Date(track.addedAt).toLocaleDateString('es-ES') : 'Reciente';
                return `
                    <tr class="song-row"
                        data-id="${escapeHtml(track.id)}"
                        data-audio="${escapeHtml(track.audioUrl)}"
                        data-title="${escapeHtml(track.title)}"
                        data-artist="${escapeHtml(track.artist)}"
                        data-album="${escapeHtml(track.album)}"
                        data-year="${escapeHtml(track.year)}"
                        data-cover="${escapeHtml(track.cover)}">
                        <td class="col-num">${idx + 1}</td>
                        <td style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 36px; height: 36px; border-radius: 6px; overflow: hidden; background: rgba(21, 25, 36, 0.6); display: flex; align-items: center; justify-content: center; color: #2CE4F5; flex-shrink: 0;">
                                ${track.cover
                                    ? `<img src="${escapeHtml(track.cover)}" alt="${escapeHtml(track.title)}" style="width: 100%; height: 100%; object-fit: cover;">`
                                    : `<i class="fa-solid fa-music"></i>`}
                            </div>
                            <div>
                                <div class="track-title">${escapeHtml(track.title)}</div>
                                <div style="font-size: 11px; color: #6A7B92;">${escapeHtml(track.artist)}</div>
                            </div>
                        </td>
                        <td>${escapeHtml(track.album)}</td>
                        <td>${escapeHtml(addedDate)}</td>
                        <td style="text-align: right;">
                            <i class="fa-solid fa-heart btn-favorite-toggle no-play" style="color: #2CE4F5; cursor: pointer;" title="Quitar de favoritos"></i>
                            <span class="track-duration" style="margin-left: 10px;">${formatDuration(track.duration)}</span>
                            <button type="button" class="btn-remove-song no-play" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                `;
            }).join('');

            // Si alguna canción no trajo duración desde la API, leerla desde los metadatos del audio
            list.forEach((track) => {
                if (formatDuration(track.duration) !== '--:--' || !track.audioUrl) return;
                const tempAudio = new Audio();
                tempAudio.preload = 'metadata';
                tempAudio.src = track.audioUrl;
                tempAudio.addEventListener('loadedmetadata', () => {
                    if (!tempAudio.duration || isNaN(tempAudio.duration)) return;
                    track.duration = tempAudio.duration;
                    const row = tableBody.querySelector(`tr.song-row[data-id="${CSS.escape(track.id)}"] .track-duration`);
                    if (row) row.textContent = formatDuration(tempAudio.duration);
                });
            });

            if (window.AudioFilePlayer) {
                highlightPlayingRow(window.AudioFilePlayer.getCurrentTrack());
            }
        };

        const loadFavorites = async () => {
            if (!isValidToken) {
                renderFavorites([]);
                return;
            }
            try {
                const res = await fetch(`${API_BASE_URL}/favorites/songs`, {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
                if (!res.ok) throw new Error('Error al cargar favoritos');
                const result = await res.json();
                const rawList = Array.isArray(result) ? result : (result.data || []);
                favoriteSongs = rawList.map(mapSongToTrack).filter(t => t.id);
                renderFavorites(favoriteSongs);
            } catch (err) {
                console.error(err);
                tableBody.innerHTML = `
                    <tr id="empty-row">
                        <td colspan="5" style="text-align: center; padding: 40px; color: #FF5252;">
                            No se pudieron cargar tus canciones favoritas.
                        </td>
                    </tr>`;
            }
        };

        const removeFavorite = async (songId, rowEl) => {
            if (!isValidToken || !songId) return;
            if (rowEl) rowEl.classList.add('removing');

            try {
                const res = await fetch(`${API_BASE_URL}/favorites/songs/${songId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
                if (res.ok) {
                    favoriteSongs = favoriteSongs.filter(s => String(s.id) !== String(songId));
                    setTimeout(() => renderFavorites(favoriteSongs), 250);
                    window.dispatchEvent(new CustomEvent('audiofile:favorites-updated', {
                        detail: { songId: String(songId), isFavorite: false }
                    }));
                } else if (rowEl) {
                    rowEl.classList.remove('removing');
                }
            } catch (e) {
                if (rowEl) rowEl.classList.remove('removing');
                console.error('Error al eliminar favorito:', e);
            }
        };

        // Clic en filas: reproducir en el reproductor global o eliminar de favoritos
        tableBody.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.btn-remove-song') || e.target.closest('.btn-favorite-toggle');
            if (removeBtn) {
                e.stopPropagation();
                const row = removeBtn.closest('tr.song-row');
                if (row && row.dataset.id) removeFavorite(row.dataset.id, row);
                return;
            }

            const clickedRow = e.target.closest('tr.song-row');
            if (!clickedRow || !window.AudioFilePlayer) return;

            const track = favoriteSongs.find(s => String(s.id) === String(clickedRow.dataset.id));
            if (track && track.audioUrl) {
                window.AudioFilePlayer.playSong(track, favoriteSongs);
                highlightPlayingRow(track);
            }
        });

        // Botón Reproducir Todo (usa el reproductor global)
        if (btnPlayAll) {
            btnPlayAll.addEventListener('click', () => {
                if (!favoriteSongs.length) {
                    alert("No hay canciones en tus favoritos para reproducir.");
                    return;
                }
                if (window.AudioFilePlayer) {
                    window.AudioFilePlayer.playSong(favoriteSongs[0], favoriteSongs);
                    highlightPlayingRow(favoriteSongs[0]);
                }
            });
        }

        // Botón Aleatorio (reproduce una canción al azar en el reproductor global)
        if (btnShuffleAll) {
            btnShuffleAll.addEventListener('click', () => {
                if (!favoriteSongs.length) return;
                const randomTrack = favoriteSongs[Math.floor(Math.random() * favoriteSongs.length)];
                if (window.AudioFilePlayer) {
                    window.AudioFilePlayer.playSong(randomTrack, favoriteSongs);
                    highlightPlayingRow(randomTrack);
                }
            });
        }

        // Buscador interno de favoritos
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase().trim();
                if (!term) {
                    renderFavorites(favoriteSongs);
                    return;
                }
                const filtered = favoriteSongs.filter(s =>
                    s.title.toLowerCase().includes(term) ||
                    s.artist.toLowerCase().includes(term) ||
                    s.album.toLowerCase().includes(term)
                );
                renderFavorites(filtered);
            });
        }

        // Modal: cargar canciones reales desde la API para agregar a favoritos
        const loadModalSongs = async () => {
            if (!modalSongList) return;
            modalSongList.innerHTML = `<div style="text-align: center; color: #6A7B92; padding: 20px;"><i class="fa-solid fa-spinner fa-spin"></i> Cargando catálogo...</div>`;
            try {
                const res = await fetch(`${API_BASE_URL}/songs`, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await res.json();
                const allSongs = (Array.isArray(result) ? result : (result.data || [])).map(mapSongToTrack);
                const favIds = new Set(favoriteSongs.map(s => String(s.id)));
                const available = allSongs.filter(s => s.id && !favIds.has(String(s.id)));

                if (!available.length) {
                    modalSongList.innerHTML = `<div style="text-align: center; color: #6A7B92; padding: 20px;">Ya tienes todas las canciones disponibles en tus favoritos.</div>`;
                    return;
                }

                modalSongList.innerHTML = available.map(song => `
                    <div class="modal-song-item" data-id="${escapeHtml(song.id)}">
                        <div>
                            <div style="color: #FFF; font-weight: bold; font-size: 13px;">${escapeHtml(song.title)}</div>
                            <div style="color: #6A7B92; font-size: 11px;">${escapeHtml(song.artist)} • ${escapeHtml(song.album)}</div>
                        </div>
                        <button type="button" class="btn-add-to-fav" data-id="${escapeHtml(song.id)}">
                            <i class="fa-solid fa-plus"></i> Agregar
                        </button>
                    </div>
                `).join('');
            } catch (err) {
                modalSongList.innerHTML = `<div style="text-align: center; color: #FF5252; padding: 20px;">Error al cargar canciones.</div>`;
            }
        };

        if (modalSongList) {
            modalSongList.addEventListener('click', async (e) => {
                const btn = e.target.closest('.btn-add-to-fav');
                if (!btn || !isValidToken) return;

                const songId = btn.dataset.id;
                btn.disabled = true;
                btn.textContent = 'Agregando...';

                try {
                    const res = await fetch(`${API_BASE_URL}/favorites/songs/${songId}`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`
                        }
                    });
                    if (res.ok) {
                        btn.textContent = 'Añadido';
                        btn.style.opacity = '0.5';
                        await loadFavorites();
                        window.dispatchEvent(new CustomEvent('audiofile:favorites-updated', {
                            detail: { songId: String(songId), isFavorite: true }
                        }));
                    } else {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa-solid fa-plus"></i> Agregar';
                    }
                } catch (err) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-plus"></i> Agregar';
                }
            });
        }

        if (btnOpen && modal) {
            btnOpen.addEventListener('click', () => {
                modal.classList.add('active');
                loadModalSongs();
            });
        }
        if (btnClose && modal) btnClose.addEventListener('click', () => modal.classList.remove('active'));
        if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('active'); });

        // Sincronizar en tiempo real si el usuario marca/desmarca el corazón desde la barra del reproductor global
        window.addEventListener('audiofile:favorites-updated', () => loadFavorites());
        window.addEventListener('audiofile:track-changed', (e) => highlightPlayingRow(e.detail));

        loadFavorites();
    });
    </script>
</body>
</html>
