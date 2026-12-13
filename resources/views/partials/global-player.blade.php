<link href="https://vjs.zencdn.net/8.10.0/video-js.css" rel="stylesheet" />

<style>
    /* Customización de Video.js */
    #audio-player-container {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 72px;
        background-color: #181C27 !important;
        border-top: 1px solid rgba(44, 228, 245, 0.15);
        display: none;
        align-items: center;
        justify-content: space-between;
        padding: 0 16px;
        box-shadow: 0 -4px 20px rgba(0,0,0,0.5);
        z-index: 1000;
    }
    /* Ocultar elementos innecesarios de Video.js */
    .video-js .vjs-big-play-button,
    .video-js .vjs-fullscreen-control,
    .video-js .vjs-picture-in-picture-control,
    .video-js .vjs-modal-dialog,
    .video-js .vjs-text-track-settings,
    .video-js .vjs-time-divider,
    .video-js .vjs-play-control,
    .video-js .vjs-current-time,
    .video-js .vjs-duration,
    .video-js .vjs-volume-panel,
    .video-js .vjs-remaining-time {
        display: none !important;
    }
    /* Forzar que Video.js actúe como una barra de progreso superior discreta */
    .video-js {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 4px !important;
        background-color: transparent !important;
        font-family: inherit !important;
    }
    .video-js .vjs-control-bar {
        display: flex !important;
        background: transparent !important;
        align-items: center !important;
        height: 4px !important;
        width: 100% !important;
        position: absolute !important;
        top: 0 !important;
        padding: 0 !important;
    }
    /* Barra de progreso superior estilo línea de YouTube Music */
    .video-js .vjs-progress-control {
        position: absolute !important;
        top: -4px !important;
        left: 0 !important;
        width: 100% !important;
        height: 6px !important;
        cursor: pointer;
    }
    .video-js .vjs-progress-holder {
        height: 4px !important;
        border-radius: 0 !important;
        background-color: rgba(255, 255, 255, 0.2) !important;
        margin: 0 !important;
    }
    .video-js .vjs-play-progress {
        background-color: #2CE4F5 !important;
        border-radius: 0 !important;
    }
    .video-js .vjs-play-progress:before {
        display: none !important;
    }
    /* Sección Izquierda: Cover y Metadatos (Artista • Álbum • Año) */
    .player-left-section {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 30%;
        min-width: 200px;
    }
    .player-cover-img {
        width: 48px;
        height: 48px;
        border-radius: 4px;
        object-fit: cover;
        background-color: #252D42;
    }
    .player-meta-info {
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    #player-song-title {
        font-size: 14px;
        font-weight: bold;
        color: #F1F1F1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #player-song-details {
        font-size: 12px;
        color: #AAAAAA;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    /* Sección Central: Controles de Reproducción y Tiempos */
    .player-center-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        flex: 1;
    }
    .player-controls-row {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .player-controls-row button {
        background: transparent;
        border: none;
        color: #A0AEC0;
        font-size: 15px;
        cursor: pointer;
        transition: color 0.2s;
    }
    .player-controls-row button.active {
        color: #2CE4F5 !important;
    }
    .player-controls-row button:hover {
        color: #FFFFFF;
    }
    .btn-main-play {
        background: #2CE4F5 !important;
        color: #13161F !important;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex !important;
        align-items: center;
        justify-content: center;
        font-size: 13px !important;
        transition: transform 0.1s;
    }
    .btn-main-play:hover {
        transform: scale(1.05);
    }
    .player-time-indicators {
        font-size: 11px;
        color: #6A7B92;
        display: flex;
        gap: 6px;
    }
    /* Sección Derecha: Favoritos (Corazón) y Volumen */
    .player-right-section {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 15px;
        width: 30%;
    }
    .player-like-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .player-like-buttons button {
        background: transparent;
        border: none;
        color: #6A7B92;
        font-size: 16px;
        cursor: pointer;
        transition: color 0.2s, transform 0.15s;
    }
    .player-like-buttons button:hover {
        color: #FFFFFF;
        transform: scale(1.1);
    }
    .player-like-buttons button.active {
        color: #2CE4F5 !important;
    }
    .volume-control-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #6A7B92;
    }
    .volume-control-wrapper input[type="range"] {
        width: 80px;
        accent-color: #2CE4F5;
        cursor: pointer;
    }
</style>

<!-- Reproductor de audio global con Video.js -->
<div id="audio-player-container">
    <audio id="main-audio-player" class="video-js vjs-default-skin" preload="auto"></audio>

    <!-- 1. Izquierda: Cover y Detalles (Artista • Álbum • Año) -->
    <div class="player-left-section">
        <img id="player-cover-preview" src="" alt="Cover" class="player-cover-img" style="display: none;">
        <div class="player-meta-info">
            <div id="player-song-title">Selecciona una canción</div>
            <div id="player-song-details">Artista • Álbum • Año</div>
        </div>
    </div>

    <!-- 2. Centro: Botones de control y tiempos -->
    <div class="player-center-section">
        <div class="player-controls-row">
            <button type="button" id="btn-shuffle" title="Aleatorio"><i class="fa-solid fa-shuffle"></i></button>
            <button type="button" id="btn-prev" title="Anterior"><i class="fa-solid fa-backward-step"></i></button>
            <button type="button" id="btn-toggle-play" class="btn-main-play" title="Reproducir/Pausar"><i class="fa-solid fa-play" id="play-pause-icon"></i></button>
            <button type="button" id="btn-next" title="Siguiente"><i class="fa-solid fa-forward-step"></i></button>
            <button type="button" id="btn-repeat" title="Repetir"><i class="fa-solid fa-repeat"></i></button>
        </div>
        <div class="player-time-indicators">
            <span id="current-time-label">0:00</span> / <span id="duration-time-label">0:00</span>
        </div>
    </div>

    <!-- 3. Derecha: Botón de Favoritos (Corazón) y Volumen -->
    <div class="player-right-section">
        <div class="player-like-buttons">
            <button type="button" id="btn-player-favorite" title="Agregar a favoritos">
                <i class="fa-regular fa-heart" id="player-favorite-icon"></i>
            </button>
        </div>
        <div class="volume-control-wrapper">
            <button type="button" id="btn-mute" style="background:transparent; border:none; color:#6A7B92; cursor:pointer; padding:0; display:flex; align-items:center;" title="Silenciar/Restaurar">
                <i class="fa-solid fa-volume-high" id="volume-icon"></i>
            </button>
            <input type="range" id="custom-volume-slider" min="0" max="1" step="0.01" value="1">
        </div>
    </div>
</div>

<script src="https://vjs.zencdn.net/8.10.0/video.min.js"></script>

<script>
(function () {
    const GLOBAL_API_URL = "{{ env('API_URL', 'http://localhost:8000/api') }}";
    const STORAGE_KEY = 'audiofile_global_player';
    const RECENT_LOCAL_KEY = 'audiofile_recent_history';

    // Excluir panel de artista, perfil de usuario y panel de admin
    const currentPath = window.location.pathname.toLowerCase();
    const isExcludedView =
        /^\/(artist-dashboard|artist\/dashboard|profile|perfil|admin)(\/|$)/.test(currentPath) ||
        currentPath === '/artist' ||
        currentPath === '/artist/';

    if (isExcludedView) {
        try {
            const savedRaw = localStorage.getItem(STORAGE_KEY);
            if (savedRaw) {
                const saved = JSON.parse(savedRaw);
                saved.isPlaying = false;
                localStorage.setItem(STORAGE_KEY, JSON.stringify(saved));
            }
        } catch (e) {}
        return;
    }

    const resolveGlobalMediaUrl = (url) => {
        if (!url) return '';
        if (url.startsWith('http://localhost/img/') || url.startsWith('http://localhost/storage/')) {
            return url.replace('http://localhost/', 'http://localhost:8000/');
        }
        if (url.startsWith('http://') || url.startsWith('https://')) return url;
        const cleanBase = GLOBAL_API_URL.replace(/\/api\/?$/, '');
        return `${cleanBase}${url.startsWith('/') ? '' : '/'}${url}`;
    };

    document.addEventListener("DOMContentLoaded", () => {
        const playerEl = document.getElementById('main-audio-player');
        if (!playerEl || typeof videojs === 'undefined') return;

        const player = videojs('main-audio-player', {
            responsive: true,
            controls: true,
            controlBar: {
                playToggle: false,
                currentTimeDisplay: false,
                progressControl: true,
                durationDisplay: false,
                volumePanel: false,
                timeDivider: false,
                fullscreenToggle: false
            }
        });

        const playerContainer = document.getElementById('audio-player-container');
        const playerCoverPreview = document.getElementById('player-cover-preview');
        const playerSongTitle = document.getElementById('player-song-title');
        const playerSongDetails = document.getElementById('player-song-details');
        const btnTogglePlay = document.getElementById('btn-toggle-play');
        const playPauseIcon = document.getElementById('play-pause-icon');
        const currentTimeLabel = document.getElementById('current-time-label');
        const durationTimeLabel = document.getElementById('duration-time-label');
        const customVolumeSlider = document.getElementById('custom-volume-slider');
        const volumeIcon = document.getElementById('volume-icon');
        const btnShuffle = document.getElementById('btn-shuffle');
        const btnPrev = document.getElementById('btn-prev');
        const btnNext = document.getElementById('btn-next');
        const btnRepeat = document.getElementById('btn-repeat');
        const btnMute = document.getElementById('btn-mute');
        const btnFavorite = document.getElementById('btn-player-favorite');
        const favoriteIcon = document.getElementById('player-favorite-icon');

        let playQueue = [];
        let playHistoryStack = [];
        let currentIndex = -1;
        let currentTrack = null;
        let isShuffle = false;
        let isRepeating = false;
        let favoriteSongIds = new Set();
        let lastSavedAt = 0;
        let isTogglingFavorite = false;

        const formatTime = (seconds) => {
            if (!seconds || isNaN(seconds)) return "0:00";
            const minutes = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${minutes}:${secs < 10 ? '0' : ''}${secs}`;
        };

        const updateVolumeIcon = (vol) => {
            volumeIcon.className = vol == 0 ? "fa-solid fa-volume-xmark" : "fa-solid fa-volume-high";
        };

        const savedVolume = localStorage.getItem('audio_player_volume');
        const initialVol = savedVolume !== null ? parseFloat(savedVolume) : 1;
        let lastVolume = initialVol > 0 ? initialVol : 1;

        player.ready(() => {
            player.volume(initialVol);
            customVolumeSlider.value = initialVol;
            updateVolumeIcon(initialVol);
        });

        const getValidToken = () => {
            const token = localStorage.getItem('auth_token');
            return (token && token !== 'undefined' && token !== 'null') ? token : null;
        };

        const isSameTrack = (a, b) => {
            if (!a || !b) return false;
            if (a.id && b.id) return String(a.id) === String(b.id);
            return Boolean(a.audioUrl && b.audioUrl && a.audioUrl === b.audioUrl);
        };

        const saveState = (overridePlaying = null) => {
            if (!currentTrack) return;
            const state = {
                currentTrack,
                queue: playQueue.slice(0, 100),
                currentIndex,
                currentTime: player.currentTime() || 0,
                isPlaying: overridePlaying !== null ? overridePlaying : !player.paused(),
                isShuffle,
                isRepeating,
            };
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
            } catch (e) {}
        };

        const syncFavoriteUI = () => {
            if (!btnFavorite || !favoriteIcon) return;
            const isFav = Boolean(currentTrack?.id && favoriteSongIds.has(String(currentTrack.id)));
            btnFavorite.classList.toggle('active', isFav);
            favoriteIcon.className = isFav ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
            btnFavorite.title = isFav ? 'Quitar de favoritos' : 'Agregar a favoritos';
        };

        const fetchFavoriteIds = async () => {
            const token = getValidToken();
            if (!token) {
                favoriteSongIds.clear();
                syncFavoriteUI();
                return;
            }
            try {
                const res = await fetch(`${GLOBAL_API_URL}/favorites/songs`, {
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token}` }
                });
                if (!res.ok) return;
                const result = await res.json();
                const list = Array.isArray(result) ? result : (result.data || []);
                favoriteSongIds = new Set(list.map(s => String(s.id ?? s.song_id)));
                syncFavoriteUI();
            } catch (e) {}
        };

        const recordHistory = (track) => {
            if (!track || !track.audioUrl) return;

            try {
                const existing = JSON.parse(localStorage.getItem(RECENT_LOCAL_KEY) || '[]');
                const filtered = existing.filter(item => !isSameTrack(item, track));
                filtered.unshift({ ...track, played_at: new Date().toISOString() });
                localStorage.setItem(RECENT_LOCAL_KEY, JSON.stringify(filtered.slice(0, 30)));
            } catch (e) {}

            const token = getValidToken();
            if (token && track.id) {
                fetch(`${GLOBAL_API_URL}/history/${track.id}`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                }).catch(() => {});
            }
        };

        const normalizeTrack = (raw) => ({
            id: raw.id || raw.song_id || '',
            audioUrl: resolveGlobalMediaUrl(raw.audioUrl || raw.audio_url || raw.audio || raw.url || ''),
            title: raw.title || raw.name || 'Sin título',
            artist: raw.artist || raw.artistName || raw.stage_name || 'Artista',
            album: raw.album || raw.albumTitle || 'Álbum',
            year: raw.year || (raw.release_date ? String(raw.release_date).slice(0, 4) : '2026'),
            cover: resolveGlobalMediaUrl(raw.cover || raw.cover_url || raw.albumCover || raw.image || ''),
        });

        const extractTrackFromElement = (el) => normalizeTrack({
            id: el.getAttribute('data-id') || el.getAttribute('data-song-id') || '',
            audioUrl: el.getAttribute('data-audio') || el.getAttribute('data-url') || '',
            title: el.getAttribute('data-title') || '',
            artist: el.getAttribute('data-artist') || '',
            album: el.getAttribute('data-album') || '',
            year: el.getAttribute('data-year') || '2026',
            cover: el.getAttribute('data-cover') || '',
        });

        const syncQueueFromDom = () => {
            const domCards = Array.from(document.querySelectorAll('.music-card, [data-audio]'));
            const domTracks = domCards.map(extractTrackFromElement).filter(t => t.audioUrl);
            if (domTracks.length > 0) {
                playQueue = domTracks;
                if (currentTrack) {
                    const idx = playQueue.findIndex(t => isSameTrack(t, currentTrack));
                    if (idx !== -1) {
                        currentIndex = idx;
                        if (!currentTrack.id && playQueue[idx].id) {
                            currentTrack.id = playQueue[idx].id;
                            syncFavoriteUI();
                        }
                    }
                }
            }
        };

        const loadTrackIntoPlayer = (track, autoPlay = true, startAt = 0) => {
            if (!track || !track.audioUrl) return;
            currentTrack = track;

            playerContainer.style.display = 'flex';
            if (track.cover) {
                playerCoverPreview.src = track.cover;
                playerCoverPreview.style.display = 'block';
                playerCoverPreview.onerror = () => { playerCoverPreview.style.display = 'none'; };
            } else {
                playerCoverPreview.style.display = 'none';
            }
            playerSongTitle.textContent = track.title;
            playerSongDetails.textContent = `${track.artist} • ${track.album} • ${track.year}`;
            syncFavoriteUI();

            player.src({ type: 'audio/mpeg', src: track.audioUrl });
            player.ready(() => {
                if (startAt > 0) {
                    const seekOnce = () => {
                        if (player.duration() && startAt < player.duration()) {
                            player.currentTime(startAt);
                        }
                        player.off('loadedmetadata', seekOnce);
                    };
                    player.on('loadedmetadata', seekOnce);
                }

                if (autoPlay) {
                    player.play().then(() => {
                        playPauseIcon.className = "fa-solid fa-pause";
                        saveState(true);
                    }).catch(() => {
                        playPauseIcon.className = "fa-solid fa-play";
                        saveState(false);
                    });
                } else {
                    playPauseIcon.className = "fa-solid fa-play";
                    saveState(false);
                }
            });

            window.dispatchEvent(new CustomEvent('audiofile:track-changed', { detail: currentTrack }));
        };

        const playSong = (rawTrack, customQueue = null) => {
            const track = normalizeTrack(rawTrack);
            if (!track.audioUrl) return;

            if (currentTrack && !isSameTrack(currentTrack, track)) {
                playHistoryStack.push(currentTrack);
                if (playHistoryStack.length > 30) playHistoryStack.shift();
            }

            if (Array.isArray(customQueue) && customQueue.length > 0) {
                playQueue = customQueue.map(normalizeTrack).filter(t => t.audioUrl);
            } else {
                syncQueueFromDom();
                if (playQueue.length === 0) {
                    playQueue = [track];
                }
            }

            let foundIdx = playQueue.findIndex(t => isSameTrack(t, track));
            if (foundIdx === -1) {
                playQueue.push(track);
                foundIdx = playQueue.length - 1;
            }
            currentIndex = foundIdx;

            loadTrackIntoPlayer(track, true, 0);
            recordHistory(track);
        };

        const playNext = () => {
            if (playQueue.length <= 1) {
                syncQueueFromDom();
            }
            if (!playQueue.length) return;

            if (currentTrack) {
                playHistoryStack.push(currentTrack);
                if (playHistoryStack.length > 30) playHistoryStack.shift();
            }

            let nextIdx;
            if (isShuffle && playQueue.length > 1) {
                do {
                    nextIdx = Math.floor(Math.random() * playQueue.length);
                } while (nextIdx === currentIndex);
            } else {
                nextIdx = (currentIndex + 1) % playQueue.length;
            }

            currentIndex = nextIdx;
            const nextTrack = playQueue[currentIndex];
            loadTrackIntoPlayer(nextTrack, true, 0);
            recordHistory(nextTrack);
        };

        const playPrev = () => {
            if ((player.currentTime() || 0) > 3) {
                player.currentTime(0);
                saveState();
                return;
            }

            if (playQueue.length <= 1) {
                syncQueueFromDom();
            }

            if (isShuffle && playHistoryStack.length > 0) {
                const previousTrack = playHistoryStack.pop();
                const idx = playQueue.findIndex(t => isSameTrack(t, previousTrack));
                if (idx !== -1) currentIndex = idx;
                loadTrackIntoPlayer(previousTrack, true, 0);
                recordHistory(previousTrack);
                return;
            }

            if (playQueue.length > 1) {
                const prevIdx = (currentIndex - 1 + playQueue.length) % playQueue.length;
                currentIndex = prevIdx;
                const prevTrack = playQueue[currentIndex];
                loadTrackIntoPlayer(prevTrack, true, 0);
                recordHistory(prevTrack);
            } else {
                player.currentTime(0);
                saveState();
            }
        };

        const bindCards = (selector = '.music-card, [data-audio]') => {
            const cards = Array.from(document.querySelectorAll(selector));
            const cardQueue = cards.map(extractTrackFromElement).filter(t => t.audioUrl);

            if (cardQueue.length > 0 && (!currentTrack || playQueue.length <= 1)) {
                playQueue = cardQueue;
                if (currentTrack) {
                    const idx = playQueue.findIndex(t => isSameTrack(t, currentTrack));
                    if (idx !== -1) currentIndex = idx;
                }
            }

            cards.forEach(card => {
                if (card.dataset.playerBound === '1') return;
                card.dataset.playerBound = '1';

                card.addEventListener('click', (e) => {
                    if (e.target.closest('a, .no-play, .btn-fav')) return;

                    const track = extractTrackFromElement(card);
                    if (!track.audioUrl) return;

                    const latestCards = Array.from(document.querySelectorAll(selector));
                    const latestQueue = latestCards.map(extractTrackFromElement).filter(t => t.audioUrl);
                    playSong(track, latestQueue.length > 0 ? latestQueue : cardQueue);
                });
            });
        };

        let bindDebounce = null;
        const domObserver = new MutationObserver(() => {
            clearTimeout(bindDebounce);
            bindDebounce = setTimeout(() => {
                bindCards('.music-card, [data-audio]');
            }, 150);
        });
        domObserver.observe(document.body, { childList: true, subtree: true });

        // Controles del reproductor
        btnTogglePlay.addEventListener('click', () => {
            if (!currentTrack && playQueue.length > 0) {
                currentIndex = 0;
                loadTrackIntoPlayer(playQueue[0], true, 0);
                return;
            }
            if (player.paused()) {
                player.play().then(() => {
                    playPauseIcon.className = "fa-solid fa-pause";
                    saveState(true);
                }).catch(() => {});
            } else {
                player.pause();
                playPauseIcon.className = "fa-solid fa-play";
                saveState(false);
            }
        });

        btnPrev.addEventListener('click', playPrev);
        btnNext.addEventListener('click', playNext);

        btnShuffle.addEventListener('click', () => {
            isShuffle = !isShuffle;
            btnShuffle.classList.toggle('active', isShuffle);
            saveState();
        });

        btnRepeat.addEventListener('click', () => {
            isRepeating = !isRepeating;
            btnRepeat.classList.toggle('active', isRepeating);
            saveState();
        });

        player.on('ended', () => {
            if (isRepeating) {
                player.currentTime(0);
                player.play();
                saveState(true);
            } else if (playQueue.length > 1) {
                playNext();
            } else {
                playPauseIcon.className = "fa-solid fa-play";
                saveState(false);
            }
        });

        btnMute.addEventListener('click', () => {
            if (player.volume() > 0) {
                lastVolume = player.volume();
                player.volume(0);
                customVolumeSlider.value = 0;
                updateVolumeIcon(0);
                localStorage.setItem('audio_player_volume', 0);
            } else {
                const restoreVol = lastVolume > 0 ? lastVolume : 0.5;
                player.volume(restoreVol);
                customVolumeSlider.value = restoreVol;
                updateVolumeIcon(restoreVol);
                localStorage.setItem('audio_player_volume', restoreVol);
            }
        });

        customVolumeSlider.addEventListener('input', (e) => {
            const vol = parseFloat(e.target.value);
            player.volume(vol);
            if (vol > 0) lastVolume = vol;
            updateVolumeIcon(vol);
            localStorage.setItem('audio_player_volume', vol);
        });

        player.on('timeupdate', () => {
            const curr = player.currentTime() || 0;
            const dur = player.duration() || 0;
            currentTimeLabel.textContent = formatTime(curr);
            durationTimeLabel.textContent = formatTime(dur);

            const now = Date.now();
            if (now - lastSavedAt > 900) {
                lastSavedAt = now;
                saveState();
            }
        });

        // Botón Corazón (Favoritos)
        if (btnFavorite) {
            btnFavorite.addEventListener('click', async () => {
                if (isTogglingFavorite) return;
                const token = getValidToken();
                if (!token) {
                    alert('Inicia sesión para guardar canciones en tus favoritos.');
                    return;
                }
                if (!currentTrack || !currentTrack.id) {
                    alert('No se pudo identificar la canción para agregar a favoritos.');
                    return;
                }

                const songId = String(currentTrack.id);
                const currentlyFav = favoriteSongIds.has(songId);
                const method = currentlyFav ? 'DELETE' : 'POST';

                isTogglingFavorite = true;
                if (currentlyFav) {
                    favoriteSongIds.delete(songId);
                } else {
                    favoriteSongIds.add(songId);
                }
                syncFavoriteUI();

                try {
                    const res = await fetch(`${GLOBAL_API_URL}/favorites/songs/${songId}`, {
                        method,
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${token}`
                        }
                    });

                    if (res.ok) {
                        window.dispatchEvent(new CustomEvent('audiofile:favorites-updated', {
                            detail: { songId, isFavorite: !currentlyFav }
                        }));
                    } else {
                        if (currentlyFav) favoriteSongIds.add(songId);
                        else favoriteSongIds.delete(songId);
                        syncFavoriteUI();
                    }
                } catch (e) {
                    if (currentlyFav) favoriteSongIds.add(songId);
                    else favoriteSongIds.delete(songId);
                    syncFavoriteUI();
                    console.error('Error al actualizar favoritos:', e);
                } finally {
                    isTogglingFavorite = false;
                }
            });
        }

        window.addEventListener('audiofile:favorites-updated', (e) => {
            if (!e.detail || !e.detail.songId) return;
            const id = String(e.detail.songId);
            if (e.detail.isFavorite) favoriteSongIds.add(id);
            else favoriteSongIds.delete(id);
            syncFavoriteUI();
        });

        window.addEventListener('pagehide', () => saveState());
        window.addEventListener('beforeunload', () => saveState());

        // Restaurar estado guardado entre páginas
        try {
            const savedRaw = localStorage.getItem(STORAGE_KEY);
            if (savedRaw) {
                const saved = JSON.parse(savedRaw);
                isShuffle = Boolean(saved.isShuffle);
                isRepeating = Boolean(saved.isRepeating);
                btnShuffle.classList.toggle('active', isShuffle);
                btnRepeat.classList.toggle('active', isRepeating);

                if (Array.isArray(saved.queue) && saved.queue.length > 0) {
                    playQueue = saved.queue;
                    currentIndex = typeof saved.currentIndex === 'number' ? saved.currentIndex : 0;
                }
                if (saved.currentTrack && saved.currentTrack.audioUrl) {
                    loadTrackIntoPlayer(saved.currentTrack, Boolean(saved.isPlaying), saved.currentTime || 0);
                }
            }
        } catch (e) {}

        fetchFavoriteIds();
        bindCards('.music-card, [data-audio]');

        window.AudioFilePlayer = {
            playSong,
            playNext,
            playPrev,
            bindCards,
            setQueue: (tracks) => {
                playQueue = (tracks || []).map(normalizeTrack).filter(t => t.audioUrl);
            },
            refreshFavorites: fetchFavoriteIds,
            getCurrentTrack: () => currentTrack,
            isFavorite: (id) => favoriteSongIds.has(String(id)),
        };

        window.playSongFromSuggestion = function (audioUrl, title, artist, album, year, cover, id = '') {
            const suggestions = document.getElementById('search-suggestions');
            if (suggestions) suggestions.classList.remove('show');
            if (!audioUrl) return;
            playSong({ id, audioUrl, title, artist, album, year, cover });
        };
    });
})();
</script>