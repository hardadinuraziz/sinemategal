/**
 * SINEMA TEGAL - Persistent Audio Streaming Engine (Spotify / YT Music Style)
 */

(function () {
  const STORAGE_KEY = 'sinema_tegal_audio_state';
  const audio = new Audio();
  audio.volume = 0.8;
  window.SinemaAudio = audio;

  let playlistQueue = [];
  let currentTrackIndex = -1;
  let currentTrackData = null;
  let isDraggingSeek = false;
  let activeYoutubeVideoId = null;
  let pendingYoutubeAutoplay = false;
  let ytPlayer = null;
  let ytApiLoadPromise = null;
  let ytPlayerReadyPromise = null;
  let ytProgressTimer = null;
  let ytErrorSkipCount = 0;

  // DOM Elements
  const bottomPlayer = document.getElementById('bottomPlayer');
  const playerInner = bottomPlayer?.querySelector('.player-inner');
  const playBtn = document.getElementById('playerPlayBtn');
  const playIcon = document.getElementById('playerPlayIcon');
  const prevBtn = document.getElementById('playerPrevBtn');
  const nextBtn = document.getElementById('playerNextBtn');
  const thumbImg = document.getElementById('playerThumb');
  const titleEl = document.getElementById('playerTitle');
  const artistEl = document.getElementById('playerArtist');
  const currentTimeEl = document.getElementById('playerCurrentTime');
  const totalTimeEl = document.getElementById('playerTotalTime');
  const seekBar = document.getElementById('playerSeekBar');
  const seekFill = document.getElementById('playerSeekFill');
  const volumeSlider = document.getElementById('playerVolume');
  const lyricsDrawer = document.getElementById('lyricsDrawer');
  const lyricsContent = document.getElementById('lyricsContent');
  const lyricsTitle = document.getElementById('lyricsTitle');
  const lyricsToggleBtn = document.getElementById('lyricsToggleBtn');
  const playlistToggleBtn = document.getElementById('playlistToggleBtn');
  const paywallModal = document.getElementById('paywallModal');

  // Format MM:SS
  function formatTime(seconds) {
    if (isNaN(seconds) || seconds < 0) return '00:00';
    const mins = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return `${mins < 10 ? '0' : ''}${mins}:${secs < 10 ? '0' : ''}${secs}`;
  }

  function extractYoutubeVideoId(url) {
    if (!url) return null;
    try {
      const parsed = new URL(url, window.location.origin);
      if (parsed.hostname === 'www.youtube.com' || parsed.hostname === 'youtube.com') {
        const match = parsed.pathname.match(/^\/embed\/([\w-]+)$/);
        if (match) return match[1];
      }
    } catch (error) {
      return null;
    }
    return null;
  }

  function loadYoutubeIframeApi() {
    if (window.YT && window.YT.Player) {
      return Promise.resolve(window.YT);
    }
    if (!ytApiLoadPromise) {
      ytApiLoadPromise = new Promise((resolve) => {
        const prevReady = window.onYouTubeIframeAPIReady;
        window.onYouTubeIframeAPIReady = () => {
          if (typeof prevReady === 'function') prevReady();
          resolve(window.YT);
        };

        if (!document.querySelector('script[src="https://www.youtube.com/iframe_api"]')) {
          const script = document.createElement('script');
          script.src = 'https://www.youtube.com/iframe_api';
          script.async = true;
          document.head.appendChild(script);
        }
      });
    }
    return ytApiLoadPromise;
  }

  function applyYoutubeVolume(player) {
    if (!player) return;
    if (typeof player.unMute === 'function') {
      player.unMute();
    }
    if (typeof player.setVolume === 'function') {
      const vol = Number.isFinite(audio.volume) ? audio.volume : 0.8;
      player.setVolume(Math.round(Math.max(0, Math.min(1, vol)) * 100));
    }
  }

  async function ensureYoutubePlayer(initialVideoId, autoplay) {
    if (!ytPlayerReadyPromise) {
      ytPlayerReadyPromise = (async () => {
        const YT = await loadYoutubeIframeApi();
        let host = document.getElementById('sinemaYoutubeAudioHost');
        if (!host) {
          host = document.createElement('div');
          host.id = 'sinemaYoutubeAudioHost';
          host.setAttribute('aria-hidden', 'true');
          // Keep inside viewport (200x200 behind UI) so browsers do not throttle/mute offscreen audio
          host.style.cssText = 'position:fixed;right:0;bottom:0;width:200px;height:200px;opacity:0.001;pointer-events:none;z-index:-1;overflow:hidden;';
          const target = document.createElement('div');
          target.id = 'sinemaYoutubeAudioTarget';
          host.appendChild(target);
          document.body.appendChild(host);
        }

        const targetEl = document.getElementById('sinemaYoutubeAudioTarget');
        return new Promise((resolve) => {
          const playerVars = {
            autoplay: autoplay ? 1 : 0,
            mute: 1,
            controls: 0,
            disablekb: 1,
            enablejsapi: 1,
            fs: 0,
            iv_load_policy: 3,
            modestbranding: 1,
            playsinline: 1,
            rel: 0
          };
          if (window.location.protocol === 'https:') {
            playerVars.origin = window.location.origin;
          }

          ytPlayer = new YT.Player(targetEl, {
            width: '240',
            height: '180',
            videoId: initialVideoId,
            playerVars,
            events: {
              onReady: (event) => {
                const iframe = event.target?.getIframe?.();
                if (iframe) {
                  iframe.setAttribute('allow', 'autoplay; encrypted-media');
                }
                applyYoutubeVolume(event.target);
                if (pendingYoutubeAutoplay && activeYoutubeVideoId) {
                  event.target.playVideo();
                }
                resolve(event.target);
              },
              onStateChange: (event) => {
                if (!activeYoutubeVideoId || !window.YT?.PlayerState) return;
                if (event.data === window.YT.PlayerState.PLAYING) {
                  ytErrorSkipCount = 0;
                  applyYoutubeVolume(event.target);
                  updatePlayIcon(true);
                  startYoutubeProgressLoop();
                  saveState(true);
                } else if (event.data === window.YT.PlayerState.PAUSED) {
                  updatePlayIcon(false);
                  stopYoutubeProgressLoop();
                  saveState(false);
                } else if (event.data === window.YT.PlayerState.CUED && pendingYoutubeAutoplay) {
                  applyYoutubeVolume(event.target);
                  event.target.playVideo();
                } else if (event.data === window.YT.PlayerState.ENDED) {
                  stopYoutubeProgressLoop();
                  playNextInQueue();
                }
              },
              onError: (event) => {
                console.warn('YouTube audio player error code:', event.data, 'videoId:', activeYoutubeVideoId);
                stopYoutubeProgressLoop();
                updatePlayIcon(false);
                saveState(false);
                if (artistEl && (event.data === 101 || event.data === 150 || event.data === 153)) {
                  artistEl.textContent = 'Embed dibatasi pemilik video (buka via HTTPS atau putar lagu berikutnya)';
                }
                if (pendingYoutubeAutoplay && playlistQueue.length > 1 && ytErrorSkipCount < playlistQueue.length - 1) {
                  ytErrorSkipCount++;
                  playNextInQueue();
                }
              }
            }
          });
        });
      })();
    }
    return ytPlayerReadyPromise;
  }

  function startYoutubeProgressLoop() {
    stopYoutubeProgressLoop();
    ytProgressTimer = window.setInterval(() => {
      if (!ytPlayer || !activeYoutubeVideoId || isDraggingSeek) return;
      if (typeof ytPlayer.getCurrentTime !== 'function' || typeof ytPlayer.getDuration !== 'function') return;
      const current = ytPlayer.getCurrentTime() || 0;
      const duration = ytPlayer.getDuration() || (currentTrackData?.duration_seconds || 0);
      if (duration > 0) {
        const pct = Math.min(100, Math.max(0, (current / duration) * 100));
        if (seekFill) seekFill.style.width = `${pct}%`;
        if (seekBar) {
          seekBar.setAttribute('aria-valuenow', String(Math.round(pct)));
          seekBar.setAttribute('aria-valuetext', `${formatTime(current)} dari ${formatTime(duration)}`);
        }
        if (totalTimeEl) totalTimeEl.textContent = formatTime(duration);
      }
      if (currentTimeEl) currentTimeEl.textContent = formatTime(current);
    }, 500);
  }

  function stopYoutubeProgressLoop() {
    if (ytProgressTimer) {
      window.clearInterval(ytProgressTimer);
      ytProgressTimer = null;
    }
  }

  async function playYoutubeAudioOnly(videoId, autoplay = true) {
    const isFirstInit = !ytPlayerReadyPromise;
    activeYoutubeVideoId = videoId;
    pendingYoutubeAutoplay = autoplay;

    audio.pause();
    audio.removeAttribute('src');
    audio.load();

    if (seekFill) seekFill.style.width = '0%';
    if (currentTimeEl) currentTimeEl.textContent = '00:00';
    if (totalTimeEl && currentTrackData?.duration_string) {
      totalTimeEl.textContent = currentTrackData.duration_string;
    }

    const player = await ensureYoutubePlayer(videoId, autoplay);
    if (activeYoutubeVideoId !== videoId) return;

    applyYoutubeVolume(player);

    // Avoid double-loading the initial video on first player creation
    const currentVideoUrl = typeof player.getVideoUrl === 'function' ? player.getVideoUrl() : '';
    const alreadyLoadedInitial = isFirstInit && currentVideoUrl.includes(videoId);

    if (autoplay) {
      if (alreadyLoadedInitial) {
        if (typeof player.playVideo === 'function') player.playVideo();
      } else if (typeof player.loadVideoById === 'function') {
        player.loadVideoById(videoId);
      }
      updatePlayIcon(true);
      saveState(true);
    } else {
      if (!alreadyLoadedInitial && typeof player.cueVideoById === 'function') {
        player.cueVideoById(videoId);
      }
      updatePlayIcon(false);
      saveState(false);
    }
  }

  function stopYoutubeAudioOnly() {
    activeYoutubeVideoId = null;
    pendingYoutubeAutoplay = false;
    stopYoutubeProgressLoop();
    if (ytPlayer && typeof ytPlayer.pauseVideo === 'function') {
      ytPlayer.pauseVideo();
    }
  }

  function syncQueueForTrack(trackId) {
    const targetId = Number(trackId);
    let index = playlistQueue.findIndex(track => Number(track.id) === targetId);

    if (index === -1) {
      const playlistSelectors = [
        '.tembang-dolanan-track[data-track-id]',
        '.musik-jawa-track[data-track-id]',
        '.lagu-populer-track[data-track-id]',
        '.ajeng-febria-track[data-track-id]',
        '.lagu-jawa-populer-track[data-track-id]'
      ];
      for (const selector of playlistSelectors) {
        const groupTracks = Array.from(document.querySelectorAll(selector))
          .map(button => ({ id: Number(button.dataset.trackId) }))
          .filter(track => Number.isFinite(track.id));
        const groupIndex = groupTracks.findIndex(track => track.id === targetId);
        if (groupIndex !== -1) {
          playlistQueue = groupTracks;
          index = groupIndex;
          break;
        }
      }
    }

    if (index === -1) {
      const visibleTracks = Array.from(document.querySelectorAll('.track-card[data-track-id]'))
        .map(card => ({ id: Number(card.dataset.trackId) }))
        .filter(track => Number.isFinite(track.id));
      if (visibleTracks.length) {
        playlistQueue = visibleTracks;
        index = playlistQueue.findIndex(track => track.id === targetId);
      }
    }

    if (index === -1) {
      playlistQueue = [{ id: targetId }];
      index = 0;
    }

    currentTrackIndex = index;
  }

  function playNextInQueue() {
    if (playlistQueue.length > 0 && currentTrackIndex < playlistQueue.length - 1) {
      currentTrackIndex++;
      window.playTrackById(playlistQueue[currentTrackIndex].id);
    } else {
      updatePlayIcon(false);
      saveState(false);
    }
  }

  // Restore state from LocalStorage on page load
  function restoreState() {
    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (saved) {
        const state = JSON.parse(saved);
        if (state.track) {
          syncQueueForTrack(state.track.id);
          setTrackUI(state.track);
          if (state.volume !== undefined && Number.isFinite(Number(state.volume))) {
            audio.volume = Math.max(0, Math.min(1, Number(state.volume)));
            if (volumeSlider) volumeSlider.value = audio.volume * 100;
          }
          const ytId = extractYoutubeVideoId(state.track.audio_url);
          if (ytId) {
            playYoutubeAudioOnly(ytId, false);
          } else {
            audio.src = state.track.audio_url;
            audio.currentTime = state.currentTime || 0;
            if (state.isPlaying) {
              audio.play().then(() => updatePlayIcon(true)).catch(() => updatePlayIcon(false));
            }
          }
        }
      }
    } catch (e) {
      console.warn('Audio state restore failed:', e);
    }
  }

  function saveState(isPlaying) {
    if (!currentTrackData) return;
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify({
        track: currentTrackData,
        currentTime: activeYoutubeVideoId ? 0 : audio.currentTime,
        volume: audio.volume,
        isPlaying: isPlaying ?? (!audio.paused || Boolean(activeYoutubeVideoId))
      }));
    } catch (e) {}
  }

  function setTrackUI(track) {
    currentTrackData = track;
    if (bottomPlayer) bottomPlayer.classList.remove('is-hidden');
    if (playerInner) playerInner.classList.remove('is-hidden');
    if (thumbImg) thumbImg.src = track.cover_url || '/images/default-track.jpg';
    if (titleEl) titleEl.textContent = track.title;
    if (artistEl) artistEl.textContent = track.artist + (track.album ? ` • ${track.album}` : '');
    if (totalTimeEl && track.duration_string) totalTimeEl.textContent = track.duration_string;
    if (lyricsTitle) lyricsTitle.textContent = `${track.title} - ${track.artist}`;
    if (lyricsContent) {
      lyricsContent.textContent = track.lyrics || 'Lirik tembang kiye durung kasedia.';
    }

    // Highlight track card in current DOM if any
    document.querySelectorAll('.track-card, .tembang-dolanan-track, .musik-jawa-track, .lagu-populer-track, .ajeng-febria-track, .lagu-jawa-populer-track').forEach(el => {
      if (el.dataset.trackId == track.id) {
        el.classList.add('is-playing');
      } else {
        el.classList.remove('is-playing');
      }
    });

    // Update MediaSession API for OS player
    if ('mediaSession' in navigator) {
      navigator.mediaSession.metadata = new MediaMetadata({
        title: track.title,
        artist: track.artist,
        album: track.album || 'Sinema Tegal Music',
        artwork: [{ src: track.cover_url, sizes: '512x512', type: 'image/jpeg' }]
      });
    }
  }

  function updatePlayIcon(isPlaying) {
    if (!playIcon || !bottomPlayer) return;
    if (isPlaying) {
      playIcon.innerHTML = '&#10074;&#10074;'; // Pause icon
      bottomPlayer.classList.add('is-playing');
    } else {
      playIcon.innerHTML = '&#9654;'; // Play icon
      bottomPlayer.classList.remove('is-playing');
    }
  }

  // Play a specific track via ID
  window.playTrackById = async function (trackId) {
    try {
      syncQueueForTrack(trackId);
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      const response = await fetch(`/player/tracks/${trackId}/play`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken || '',
          'Accept': 'application/json'
        }
      });

      const data = await response.json();

      if (!response.ok || !data.allowed) {
        if (paywallModal) {
          const msgEl = document.getElementById('paywallMessage');
          if (msgEl) msgEl.textContent = data.message || 'Tembang kiye butuh Akses VIP.';
          paywallModal.classList.add('is-open');
        } else if (typeof window.showSinemaToast === 'function') {
          window.showSinemaToast(data.message || 'Tembang kiye khusus Anggota VIP Dulur Wasgitel.');
        }
        return;
      }

      setTrackUI(data.track);
      const ytId = extractYoutubeVideoId(data.track.audio_url);
      if (ytId) {
        await playYoutubeAudioOnly(ytId, true);
        return;
      }

      stopYoutubeAudioOnly();
      document.getElementById('dearGodUnlockBtn')?.remove();
      audio.muted = false;
      audio.loop = false;
      audio.src = data.track.audio_url;
      audio.load();
      await audio.play();
      updatePlayIcon(true);
      saveState(true);

    } catch (err) {
      console.error('Error playing track:', err);
    }
  };

  // Play entire playlist
  window.playPlaylist = async function (playlistId) {
    try {
      ytErrorSkipCount = 0;
      const res = await fetch(`/player/playlists/${playlistId}`);
      const data = await res.json();
      if (data.tracks && data.tracks.length > 0) {
        playlistQueue = data.tracks;
        currentTrackIndex = 0;
        if (bottomPlayer) bottomPlayer.classList.remove('playlist-is-open');
        if (playlistToggleBtn) playlistToggleBtn.setAttribute('aria-expanded', 'false');
        window.playTrackById(playlistQueue[0].id);
      }
    } catch (e) {
      console.error('Failed to load playlist:', e);
    }
  };

  // Audio Event Listeners
  audio.addEventListener('play', () => {
    if (activeYoutubeVideoId) return;
    updatePlayIcon(true);
    saveState(true);
  });

  audio.addEventListener('pause', () => {
    if (activeYoutubeVideoId) return;
    updatePlayIcon(false);
    saveState(false);
  });

  audio.addEventListener('timeupdate', () => {
    if (!isDraggingSeek && !activeYoutubeVideoId) {
      const current = audio.currentTime;
      const duration = audio.duration || 1;
      const pct = Math.min(100, Math.max(0, (current / duration) * 100));
      if (seekFill) seekFill.style.width = `${pct}%`;
      if (seekBar && !isNaN(audio.duration)) {
        seekBar.setAttribute('aria-valuenow', String(Math.round(pct)));
        seekBar.setAttribute('aria-valuetext', `${formatTime(current)} dari ${formatTime(audio.duration)}`);
      }
      if (currentTimeEl) currentTimeEl.textContent = formatTime(current);
      if (totalTimeEl && !isNaN(audio.duration)) totalTimeEl.textContent = formatTime(audio.duration);
    }
  });

  audio.addEventListener('ended', () => {
    if (!activeYoutubeVideoId) {
      playNextInQueue();
    }
  });

  // UI Controls Bindings
  if (playBtn) {
    playBtn.addEventListener('click', () => {
      if (activeYoutubeVideoId && ytPlayer && window.YT?.PlayerState) {
        const state = typeof ytPlayer.getPlayerState === 'function' ? ytPlayer.getPlayerState() : -1;
        if (state === window.YT.PlayerState.PLAYING) {
          pendingYoutubeAutoplay = false;
          ytPlayer.pauseVideo();
        } else {
          pendingYoutubeAutoplay = true;
          applyYoutubeVolume(ytPlayer);
          ytPlayer.playVideo();
        }
        return;
      }
      if (!audio.src) return;
      if (audio.paused) {
        audio.play();
      } else {
        audio.pause();
      }
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      if (activeYoutubeVideoId && ytPlayer && typeof ytPlayer.getCurrentTime === 'function' && ytPlayer.getCurrentTime() > 3) {
        ytPlayer.seekTo(0, true);
        return;
      }
      if (!activeYoutubeVideoId && audio.currentTime > 3) {
        audio.currentTime = 0;
      } else if (playlistQueue.length > 0) {
        currentTrackIndex = (currentTrackIndex - 1 + playlistQueue.length) % playlistQueue.length;
        window.playTrackById(playlistQueue[currentTrackIndex].id);
      }
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      if (playlistQueue.length > 0) {
        currentTrackIndex = (currentTrackIndex + 1) % playlistQueue.length;
        window.playTrackById(playlistQueue[currentTrackIndex].id);
      }
    });
  }

  function seekToFraction(fraction) {
    const clamped = Math.max(0, Math.min(1, fraction));
    if (activeYoutubeVideoId && ytPlayer && typeof ytPlayer.getDuration === 'function') {
      const duration = ytPlayer.getDuration() || (currentTrackData?.duration_seconds || 0);
      if (duration > 0 && typeof ytPlayer.seekTo === 'function') {
        ytPlayer.seekTo(clamped * duration, true);
        if (seekFill) seekFill.style.width = `${clamped * 100}%`;
        if (seekBar) {
          seekBar.setAttribute('aria-valuenow', String(Math.round(clamped * 100)));
          seekBar.setAttribute('aria-valuetext', `${formatTime(clamped * duration)} dari ${formatTime(duration)}`);
        }
      }
      return;
    }
    if (!audio.duration || isNaN(audio.duration)) return;
    audio.currentTime = clamped * audio.duration;
    if (seekFill) seekFill.style.width = `${clamped * 100}%`;
    if (seekBar) {
      seekBar.setAttribute('aria-valuenow', String(Math.round(clamped * 100)));
      seekBar.setAttribute('aria-valuetext', `${formatTime(audio.currentTime)} dari ${formatTime(audio.duration)}`);
    }
  }

  // Seekbar click & keyboard slider controls
  if (seekBar) {
    seekBar.addEventListener('click', (e) => {
      const rect = seekBar.getBoundingClientRect();
      if (!rect.width) return;
      seekToFraction((e.clientX - rect.left) / rect.width);
    });

    seekBar.addEventListener('keydown', (e) => {
      const getProgress = () => {
        if (activeYoutubeVideoId && ytPlayer && typeof ytPlayer.getDuration === 'function' && typeof ytPlayer.getCurrentTime === 'function') {
          const dur = ytPlayer.getDuration() || (currentTrackData?.duration_seconds || 0);
          return dur > 0 ? { cur: ytPlayer.getCurrentTime() || 0, dur } : null;
        }
        return audio.duration && !isNaN(audio.duration) ? { cur: audio.currentTime, dur: audio.duration } : null;
      };

      const progress = getProgress();
      if (!progress) return;

      if (e.key === 'ArrowRight' || e.key === 'ArrowUp') {
        e.preventDefault();
        seekToFraction((progress.cur + 5) / progress.dur);
      } else if (e.key === 'ArrowLeft' || e.key === 'ArrowDown') {
        e.preventDefault();
        seekToFraction((progress.cur - 5) / progress.dur);
      } else if (e.key === 'PageUp') {
        e.preventDefault();
        seekToFraction((progress.cur + 15) / progress.dur);
      } else if (e.key === 'PageDown') {
        e.preventDefault();
        seekToFraction((progress.cur - 15) / progress.dur);
      } else if (e.key === 'Home') {
        e.preventDefault();
        seekToFraction(0);
      } else if (e.key === 'End') {
        e.preventDefault();
        seekToFraction(1);
      }
    });
  }

  // Volume slider
  if (volumeSlider) {
    volumeSlider.addEventListener('input', (e) => {
      const vol = e.target.value / 100;
      audio.volume = vol;
      if (ytPlayer) {
        applyYoutubeVolume(ytPlayer);
      }
      saveState();
    });
  }

  // Lyrics drawer toggle
  if (lyricsToggleBtn && lyricsDrawer) {
    lyricsToggleBtn.addEventListener('click', () => {
      const isOpen = lyricsDrawer.classList.toggle('is-open');
      lyricsToggleBtn.setAttribute('aria-expanded', String(isOpen));
    });
  }

  if (playlistToggleBtn && bottomPlayer) {
    playlistToggleBtn.addEventListener('click', () => {
      const isOpen = bottomPlayer.classList.toggle('playlist-is-open');
      playlistToggleBtn.setAttribute('aria-expanded', String(isOpen));
    });
  }

  const closeLyricsBtn = document.getElementById('closeLyricsBtn');
  if (closeLyricsBtn && lyricsDrawer) {
    closeLyricsBtn.addEventListener('click', () => {
      lyricsDrawer.classList.remove('is-open');
      if (lyricsToggleBtn) lyricsToggleBtn.setAttribute('aria-expanded', 'false');
    });
  }

  // Close modals
  document.querySelectorAll('.modal-close').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.modal-backdrop').forEach(m => m.classList.remove('is-open'));
    });
  });

  // Init & pre-warm YouTube IFrame API so clicks preserve user activation
  document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.lagu-populer-track, .ajeng-febria-track, .lagu-jawa-populer-track, .track-card')) {
      loadYoutubeIframeApi();
    }
    restoreState();
  });
})();
