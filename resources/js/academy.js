import videojs from 'video.js';
import 'video.js/dist/video-js.min.css';
import 'videojs-contrib-quality-levels';
import 'videojs-quality-selector-hls';
import axios from 'axios';
import Swal from 'sweetalert2';
import HlsQualitySelector from "videojs-hls-quality-selector";

class VideoPlayer {
    constructor(savingDataUrl = null) {
        this.players = {};
        this.options = {};
        this.init();
    }

    init() {
        const videos = document.querySelectorAll('.video-js');
        if (videos.length) {
            videos.forEach(video => {
                const videoId = video.id;
                const episodeId = video.getAttribute('data-id') ?? null;
                this.setupPlayer(videoId, episodeId);
            });
        }

        // Attach click listener for seek buttons/links
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('seek-btn')) {
                const videoId = e.target.getAttribute('data-video');
                const time = parseFloat(e.target.getAttribute('data-time'));
                this.seekTo(videoId, time);
            }
        });
    }

    setupPlayer(videoId, episodeId) {
        const player = videojs(videoId, this.options, () => {
            player.qualitySelectorHls();

            // sync clip descriptions
            this.syncClips(player, videoId);
        });

        this.players[videoId] = player;
    }

    syncClips(player, videoId) {
        const clips = Array.from(document.querySelectorAll('.clip-description'));
        if (!clips.length) return;

        const clipData = clips.map(el => ({
            el,
            time: parseFloat(el.dataset.time)
        })).sort((a, b) => a.time - b.time);

        player.on('timeupdate', () => {
            const current = player.currentTime();

            let activeClip = null;
            for (let i = 0; i < clipData.length; i++) {
                if (current >= clipData[i].time) {
                    activeClip = clipData[i];
                }
            }

            clipData.forEach(c => c.el.classList.add('hidden'));

            if (activeClip) {
                activeClip.el.classList.remove('hidden');
            }
        });
    }

    seekTo(videoId, time) {
        const player = this.players[videoId];
        if (!player) return;

        if (player.readyState() > 0) {
            player.currentTime(time);
            player.play();
        } else {
            player.one('loadedmetadata', () => {
                player.currentTime(time);
                player.play();
            });
        }
    }
}

export default VideoPlayer;
