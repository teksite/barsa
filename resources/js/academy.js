import videojs from 'video.js';
import 'video.js/dist/video-js.min.css';
// import 'videojs-hls-quality-selector/dist/videojs-hls-quality-selector.js';

import axios from 'axios';
import Swal from 'sweetalert2';

class VideoPlayer {
    constructor(savingDataUrl = null) {
        this.savingDataUrl = savingDataUrl;
        this.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        this.options = {};
        this.init();
    }

    init() {
        const videos = document.querySelectorAll('.video-js');
        if (videos.length) {
            videos.forEach(video => {
                const videoId = video.id;
                const episodeId = video.getAttribute('data-id') ?? null;
                const dataSaver = video.getAttribute('data-saver') ?? "true";
                this.setupPlayer(videoId, dataSaver ,episodeId);
            });
        }
    }

    setupPlayer(videoId, dataSaver  , episodeId) {
        const player = videojs(videoId, this.options, () => {
            if (dataSaver === "true" && episodeId && !!this.savingDataUrl) {
                player.on('firstplay', () => this.saveData(0, 'start' ,episodeId));
                player.on('pause', () => this.saveData(player.currentTime(), 'watching' , episodeId));
                player.on('ended', () => this.saveData(player.currentTime(), 'ended' , episodeId));
            }
            player.hlsQualitySelector();

        });
    }

    async saveData(time, status ,episodeId) {
        try {
            const response = await axios.post(this.savingDataUrl, {
                    'time': time.toFixed(1),
                    'stance': status,
                    'id':episodeId,
                    'content-type': 'text/json',
                    'X-CSRF-TOKEN': this.csrfToken
            });
            if (status === "ended") {
                console.log(response)
                console.log(response.data)
                const nextUrl = response.data.data ?? false;
                if (nextUrl && typeof nextUrl =='string') {
                    Swal.fire({
                        title: 'ویدیوی بعدی را می بینید؟',
                        text: 'اینم ویدیو به اتمام رسیده است.',
                        showDenyButton: true,
                        confirmButtonText: 'بله',
                        denyButtonText: 'خیر',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.replace(nextUrl);
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'اتمام',
                        text: 'این اخرین ویدیو مربوط به این دوره بود',
                    });
                }
            }

        } catch (e) {
            console.error(e);
        }
    }
}

export default VideoPlayer;

