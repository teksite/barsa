import videojs from 'video.js';
import 'video.js/dist/video-js.min.css';
import 'videojs-contrib-quality-levels';
import 'videojs-hls-quality-selector';
import Swal from 'sweetalert2';
import HlsQualitySelector from 'videojs-hls-quality-selector';
import axios from 'axios';

export default class VideoPlayerManager {
    constructor({ selector = '.video-js', debug = false } = {}) {
        this.selector = selector;
        this.debug = debug;
        this.players = {};
        this.init();
    }

    log(...args) {
        if (this.debug) console.log('[VideoPlayerManager]', ...args);
    }

    init() {
        const videos = document.querySelectorAll(this.selector);
        if (!videos.length) return;

        this.log(`Initializing ${videos.length} video(s)...`);
        videos.forEach(videoEl => this.setupPlayer(videoEl));
    }

    setupPlayer(videoEl) {
        const type = videoEl.dataset.type || 'mp4';
        const checkNextUrl = videoEl.dataset.checkUrl || null;
        const videoId = videoEl.dataset.resolver ?? null;
        const token = videoEl.dataset.token ?? null;

        const player = videojs(videoEl, {
            preload: 'auto',
            controls: true,
            fluid: true,
        });

        this.players[videoEl] = player;
        this.log('Player ready for:', videoEl.currentSrc);

        // اضافه کردن انتخاب کیفیت برای HLS
        if (type === 'm3u8') {
            try {
                player.hlsQualitySelector = HlsQualitySelector;
                player.hlsQualitySelector({ displayCurrentQuality: true });
            } catch (e) {
                this.log('Error enabling HLS quality selector:', e);
            }
        }

        player.on('ended', async () => {
            this.log('Video ended:', player.currentSrc());

            if (checkNextUrl && videoId && token) {
                await this.handleVideoEnd(checkNextUrl, videoId, token);
            }
        });
    }

    async handleVideoEnd(checkUrl, videoId, token) {
        try {
            const res = await axios.post(
                checkUrl,
                { id: videoId },
                { headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } }
            );

            const url = res.data?.data?.url ?? null;
            if (res.status === 200) {
                await this.handleNextVideo(url);
            } else if (res.status === 404) {
                await this.swalAlert('خطا', 'مشکل در ارسال اطلاعات این ویدیو', 'error');
            } else if (res.status >= 500) {
                await this.swalAlert('خطا', 'مشکل سرور.', 'error');
            } else {
                await this.swalAlert('خطا', 'مشکلی پیش آمده است.', 'error');
            }
        } catch (e) {
            this.log('Axios error:', e);
            await this.swalAlert('خطا', 'مشکلی در ارتباط با سرور پیش آمد.', 'error');
        }
    }

    async handleNextVideo(url) {
        if (!url) {
            await this.swalAlert('پایان دوره', 'ویدیوهای این دوره به اتمام رسید.', 'info');
            return;
        }

        const result = await Swal.fire({
            title: 'ویدیو بعدی را پخش کنیم؟',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'بله',
            cancelButtonText: 'خیر',
            confirmButtonColor: '#009966',
            cancelButtonColor: '#45556c',
            reverseButtons: true,
        });

        if (result.isConfirmed) {
            window.location.href = url;
        }
    }

    async swalAlert(title, text, icon = 'info') {
        await Swal.fire({
            title,
            text,
            icon,
            confirmButtonText: 'باشه',
            confirmButtonColor: '#009966',
        });
    }
}
