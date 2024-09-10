import videojs from 'video.js';
import 'video.js/dist/video-js.min.css';
import 'videojs-contrib-quality-levels';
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
                const dataSaver = video.getAttribute('data-saver') ?? "true";
                this.setupPlayer(videoId, dataSaver);
            });
        }
    }

    setupPlayer(videoId, dataSaver) {
        const player = videojs(videoId, this.options, () => {
            if (dataSaver === "true" && !!this.savingDataUrl) {
                player.on('firstplay', () => this.saveData(0, 'watching'));
                player.on('pause', () => this.saveData(player.currentTime(), 'watching'));
                player.on('ended', () => this.saveData(player.currentTime(), 'ended'));
            }
        });
    }

    async saveData(time, status) {
        try {
            const response = await axios.get(this.savingDataUrl, {
                params: {
                    'time': time.toFixed(1),
                    'status': status,
                    'content-type': 'text/json',
                    'X-CSRF-TOKEN': this.csrfToken
                }
            });
            if (status === "ended") {
                const nextUrl = response.data.nextUrl ?? false;
                if (nextUrl) {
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

