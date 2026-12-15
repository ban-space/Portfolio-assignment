const videoList = document.querySelector('[data-video-list]');
const videoStatus = document.querySelector('[data-video-status]');
const uploadsPlaylistId = 'UUGkTlGW9W2GfqtukHbYPKag';

function createVideoCard(video) {
    const videoId = video.contentDetails?.videoId || video.snippet?.resourceId?.videoId;
    const title = video.snippet?.title;
    const thumbnail =
        video.snippet?.thumbnails?.maxres?.url ||
        video.snippet?.thumbnails?.high?.url ||
        video.snippet?.thumbnails?.medium?.url ||
        video.snippet?.thumbnails?.default?.url;

    if (!videoId || !title || !thumbnail) return null;

    const item = document.createElement('li');
    item.className = 'recent-video-card';

    const link = document.createElement('a');
    link.href = `https://www.youtube.com/watch?v=${encodeURIComponent(videoId)}`;
    link.target = '_blank';
    link.rel = 'noopener noreferrer';
    link.setAttribute('aria-label', `Watch ${title} on YouTube`);

    const image = document.createElement('img');
    image.className = 'recent-video-card__thumbnail';
    image.src = thumbnail;
    image.alt = '';
    image.loading = 'lazy';
    image.decoding = 'async';

    const body = document.createElement('div');
    body.className = 'recent-video-card__body';

    const publishedAt = video.snippet.publishedAt;
    if (publishedAt) {
        const date = document.createElement('time');
        date.className = 'recent-video-card__date';
        date.dateTime = publishedAt;
        date.textContent = new Intl.DateTimeFormat(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        }).format(new Date(publishedAt));
        body.append(date);
    }

    const heading = document.createElement('h3');
    heading.textContent = title;
    body.append(heading);
    link.append(image, body);
    item.append(link);

    return item;
}

async function loadRecentVideos() {
    if (!videoList || !videoStatus) return;

    const apiKey = window.YOUTUBE_API_KEY;
    if (!apiKey) {
        videoStatus.textContent = 'Videos could not be loaded. Visit the BanTech channel to see the latest uploads.';
        return;
    }

    const params = new URLSearchParams({
        key: apiKey,
        part: 'snippet,contentDetails',
        playlistId: uploadsPlaylistId,
        maxResults: '6',
    });

    try {
        const response = await fetch(`https://youtube.googleapis.com/youtube/v3/playlistItems?${params}`);
        if (!response.ok) throw new Error('YouTube request failed');

        const data = await response.json();
        const cards = (data.items || []).map(createVideoCard).filter(Boolean);

        if (!cards.length) throw new Error('No videos returned');

        videoList.replaceChildren(...cards);
        videoStatus.textContent = '';
    } catch {
        videoStatus.textContent = 'Videos could not be loaded right now. Visit the BanTech channel to see the latest uploads.';
    }
}

loadRecentVideos();
