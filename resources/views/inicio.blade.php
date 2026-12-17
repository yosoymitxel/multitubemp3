@extends('layouts.app')

@section('title', 'Descargar MP3 de YouTube')
@section('descripcion', 'Descarga audio de videos y listas de YouTube con una cola de trabajos y progreso real.')

@section('content')
<style>
    #multitube-downloader {
        --mt-accent: #2196F3;
        color: #172033;
    }
    /* Design Read: retain the existing #2196F3 brand, low rhythm and no motion. */
    #multitube-downloader .mt-intro {
        max-width: 720px;
        margin: 0 auto 1.5rem;
        text-align: center;
    }
    #multitube-downloader .mt-panel {
        background: #f8fafc;
        border: 1px solid #dbe3ef;
        border-radius: 16px;
        padding: 1.25rem;
    }
    #multitube-downloader label {
        display: block;
        font-weight: 600;
        margin-bottom: .45rem;
    }
    #multitube-downloader textarea,
    #multitube-downloader select {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #fff;
        padding: .7rem .8rem;
        color: #172033;
    }
    #multitube-downloader textarea {
        min-height: 132px;
        resize: vertical;
    }
    #multitube-downloader .mt-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }
    #multitube-downloader select,
    #multitube-downloader button {
        min-height: 44px;
    }
    #multitube-downloader .mt-check {
        display: flex;
        align-items: center;
        gap: .6rem;
        min-height: 44px;
        margin-top: 1rem;
        font-weight: 500;
    }
    #multitube-downloader .mt-check input {
        width: 1rem;
        height: 1rem;
    }
    #multitube-downloader .mt-submit {
        width: 100%;
        margin-top: 1.1rem;
        border: 0;
        border-radius: 10px;
        background: var(--mt-accent);
        color: #fff;
        padding: .85rem 1rem;
        font-weight: 700;
    }
    #multitube-downloader .mt-submit:disabled {
        opacity: .55;
        cursor: wait;
    }
    #multitube-downloader .mt-note {
        color: #64748b;
        font-size: .875rem;
        margin: .75rem 0 0;
    }
    #multitube-downloader .mt-message {
        min-height: 1.5rem;
        margin: .8rem 0;
        color: #334155;
    }
    #multitube-downloader .mt-message.is-error {
        color: #9f1239;
    }
    #multitube-downloader .mt-job {
        border: 1px solid #dbe3ef;
        border-radius: 12px;
        padding: 1rem;
        margin-top: .75rem;
        background: #fff;
    }
    #multitube-downloader .mt-preview { margin-top: 1rem; }
    #multitube-downloader .mt-preview-group { border-top: 1px solid #dbe3ef; margin-top: 1rem; padding-top: 1rem; }
    #multitube-downloader .mt-preview-heading { display: flex; align-items: baseline; justify-content: space-between; flex-wrap: wrap; gap: .5rem .75rem; }
    #multitube-downloader .mt-preview-title { margin: 0; font-size: 1rem; font-weight: 700; overflow-wrap: anywhere; }
    #multitube-downloader .mt-preview-meta { color: #64748b; font-size: .875rem; margin: .35rem 0; }
    #multitube-downloader .mt-preview-actions { display: flex; flex-wrap: wrap; gap: .5rem; margin: .6rem 0; }
    #multitube-downloader .mt-secondary { min-height: 44px; padding: .45rem .75rem; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #334155; }
    #multitube-downloader .mt-track-list { max-height: 22rem; overflow-x: hidden; overflow-y: auto; border: 1px solid #dbe3ef; border-radius: 9px; }
    #multitube-downloader .mt-track { display: flex; align-items: flex-start; gap: .65rem; margin: 0; padding: .6rem .75rem; border-bottom: 1px solid #e2e8f0; font-weight: 400; }
    #multitube-downloader .mt-track:last-child { border-bottom: 0; }
    #multitube-downloader .mt-track input { flex: 0 0 auto; width: 1rem; height: 1rem; margin: .18rem 0 0; }
    #multitube-downloader .mt-track-text { display: block; min-width: 0; overflow-wrap: anywhere; }
    #multitube-downloader .mt-track-name { display: block; color: #172033; }
    #multitube-downloader .mt-track-duration { display: block; margin-top: .15rem; color: #64748b; font-size: .8rem; }
    #multitube-downloader .mt-fallback { margin-top: 1.25rem; }
    #multitube-downloader .mt-fallback-head h3 { margin: 0; font-size: 1.05rem; font-weight: 700; color: #172033; }
    #multitube-downloader .mt-fallback-head p { margin: .25rem 0 0; color: #64748b; font-size: .875rem; }
    #multitube-downloader .mt-fallback-item { display: grid; grid-template-columns: minmax(0, 220px) minmax(0, 1fr); gap: 1rem; align-items: start; border: 1px solid #dbe3ef; border-radius: 12px; padding: .875rem; margin-top: .75rem; background: #fff; transition: border-color .2s ease, box-shadow .2s ease; }
    #multitube-downloader .mt-fallback-item:hover { border-color: #bfd3f5; box-shadow: 0 4px 14px rgba(15, 23, 42, .06); }
    #multitube-downloader .mt-fallback-video { position: relative; aspect-ratio: 16 / 9; border-radius: 8px; overflow: hidden; background: #0f172a; }
    #multitube-downloader .mt-fallback-video iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    #multitube-downloader .mt-fallback-body { min-width: 0; display: flex; flex-direction: column; gap: .6rem; }
    #multitube-downloader .mt-fallback-title { margin: 0; font-size: .95rem; font-weight: 600; color: #172033; overflow-wrap: anywhere; }
    #multitube-downloader .mt-fallback-button { width: 100%; height: 56px; border: 0; border-radius: 8px; overflow: hidden; background: #3B82F6; }
    #multitube-downloader .mt-fallback-more summary { cursor: pointer; color: #1d4ed8; font-size: .875rem; width: fit-content; }
    #multitube-downloader .mt-fallback-links { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .5rem; }
    #multitube-downloader .mt-fallback-links a { min-height: 40px; display: inline-flex; align-items: center; padding: .35rem .75rem; border: 1px solid #cbd5e1; border-radius: 8px; color: #334155; font-size: .875rem; text-decoration: none; transition: border-color .15s ease, color .15s ease; }
    #multitube-downloader .mt-fallback-links a:hover { border-color: #3B82F6; color: #1d4ed8; }
    @media (max-width: 640px) {
        #multitube-downloader .mt-fallback-item { grid-template-columns: 1fr; }
    }
    #multitube-downloader .mt-job-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: .75rem;
    }
    #multitube-downloader .mt-job-title {
        overflow-wrap: anywhere;
        font-weight: 700;
    }
    #multitube-downloader .mt-job-status,
    #multitube-downloader .mt-job-meta {
        color: #64748b;
        font-size: .875rem;
    }
    #multitube-downloader progress {
        width: 100%;
        height: 10px;
        margin: .75rem 0 .35rem;
        accent-color: var(--mt-accent);
    }
    #multitube-downloader .mt-job-actions {
        display: flex;
        gap: .75rem;
        align-items: center;
        flex-wrap: wrap;
        margin-top: .75rem;
    }
    #multitube-downloader .mt-link {
        color: #1d4ed8;
        font-weight: 700;
        text-decoration: underline;
    }
    #multitube-downloader .mt-cancel {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        min-height: 44px;
        padding: .4rem .7rem;
        color: #334155;
    }
    #multitube-downloader .mt-section-title {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: .5rem;
        margin-top: 1.5rem;
    }
    #multitube-downloader button,
    #multitube-downloader a[href],
    #multitube-downloader select,
    #multitube-downloader input[type=checkbox],
    #multitube-downloader label[for] {
        cursor: pointer;
    }
    #multitube-downloader button:disabled {
        cursor: not-allowed;
    }
    #multitube-downloader :focus-visible {
        outline: 3px solid #0f4c81;
        outline-offset: 2px;
    }
    @media (max-width: 575px) {
        #multitube-downloader .mt-panel { padding: 1rem; }
        #multitube-downloader .mt-options { grid-template-columns: 1fr; }
        #multitube-downloader .mt-job-head { display: block; }
    }
</style>

<section id="multitube-downloader" class="container px-3">
    <header class="mt-intro">
        <h2 class="mb-2">Descarga múltiple de <span class="span_h2">YouTube</span></h2>
        <p class="text-muted mb-0">Pegá uno o varios enlaces, revisá su contenido y elegí qué elementos descargar.</p>
    </header>

    <div class="mt-panel">
        <form id="download-form">
            <label for="download-urls">Enlaces de YouTube</label>
            <textarea id="download-urls" name="urls" maxlength="20000" placeholder="https://www.youtube.com/watch?v=...
https://youtu.be/..." required></textarea>

            <div class="mt-options">
                <div>
                    <label for="download-format">Formato de audio</label>
                    <select id="download-format" name="format">
                        <option value="mp3" selected>MP3</option>
                        <option value="m4a">M4A</option>
                        <option value="opus">Opus</option>
                        <option value="flac">FLAC</option>
                        <option value="wav">WAV</option>
                    </select>
                </div>
                <div>
                    <label for="download-quality">Calidad</label>
                    <select id="download-quality" name="quality">
                        <option value="128k">128 kbps</option>
                        <option value="192k" selected>192 kbps</option>
                        <option value="256k">256 kbps</option>
                        <option value="320k">320 kbps</option>
                    </select>
                </div>
            </div>

            <label class="mt-check" for="download-playlist">
                <input id="download-playlist" type="checkbox" name="playlist">
                Analizar también las listas de reproducción
            </label>

            <button id="download-analyze" class="mt-submit" type="button">Analizar enlaces</button>
            <div id="download-preview" class="mt-preview" aria-live="polite" hidden></div>
            <button id="download-submit" class="mt-submit" type="submit" hidden disabled>Iniciar descargas</button>
            <p class="mt-note">Usá esta herramienta únicamente con contenido propio o para el que tengas autorización de descarga.</p>
        </form>
    </div>

    <div id="download-message" class="mt-message" role="status" aria-live="polite"></div>
    <div id="download-fallback" class="mt-fallback" hidden></div>

    <div class="mt-section-title">
        <h3 class="h5 mb-0">Cola de descargas</h3>
        <span id="download-count" class="mt-job-meta">0 trabajos</span>
    </div>
    <div id="download-jobs" aria-live="polite">
        <p id="download-empty" class="text-muted text-center py-4">Todavía no hay descargas.</p>
    </div>
</section>

<script>
(function () {
    'use strict';

    var api = '/api/download-engine';
    var storageKey = 'multitubemp3.download-jobs.v1';
    var jobs = new Map();
    var cards = new Map();
    var polling = false;
    var previews = [];
    var analyzedSignature = '';

    var form = document.getElementById('download-form');
    var urlInput = document.getElementById('download-urls');
    var formatInput = document.getElementById('download-format');
    var qualityInput = document.getElementById('download-quality');
    var playlistInput = document.getElementById('download-playlist');
    var submitButton = document.getElementById('download-submit');
    var analyzeButton = document.getElementById('download-analyze');
    var previewRoot = document.getElementById('download-preview');
    var message = document.getElementById('download-message');
    var fallbackRoot = document.getElementById('download-fallback');
    var jobsRoot = document.getElementById('download-jobs');
    var emptyState = document.getElementById('download-empty');
    var countLabel = document.getElementById('download-count');

    function showMessage(text, isError) {
        message.textContent = text;
        message.classList.toggle('is-error', Boolean(isError));
    }

    function saveIds() {
        try {
            localStorage.setItem(storageKey, JSON.stringify(Array.from(jobs.entries()).filter(function (entry) { return entry[1].status !== 'cancelled'; }).map(function (entry) { return entry[0]; }).slice(-50)));
        } catch (error) {
            // The current page queue remains usable when storage is disabled.
        }
    }

    function validYoutubeUrl(value) {
        try {
            var url = new URL(value);
            var host = url.hostname.toLowerCase();
            return url.protocol === 'https:' &&
                (host === 'youtu.be' || host === 'youtube.com' || host.endsWith('.youtube.com'));
        } catch (error) {
            return false;
        }
    }

    function formatBytes(bytes) {
        var value = Number(bytes || 0);
        if (!value) return '';
        var units = ['B', 'KB', 'MB', 'GB'];
        var index = 0;
        while (value >= 1024 && index < units.length - 1) {
            value = value / 1024;
            index += 1;
        }
        return value.toFixed(index === 0 ? 0 : 1) + ' ' + units[index];
    }

    function formatSpeed(bytesPerSecond) {
        var value = Number(bytesPerSecond || 0);
        return value > 0 ? formatBytes(value) + '/s' : '';
    }

    function formatEta(seconds) {
        var value = Math.max(0, Math.floor(Number(seconds || 0)));
        if (!value) return '';
        var minutes = Math.floor(value / 60);
        var remaining = value % 60;
        return minutes ? minutes + ' min ' + remaining + ' s restantes' : remaining + ' s restantes';
    }

    function makeElement(tag, className, text) {
        var element = document.createElement(tag);
        if (className) element.className = className;
        if (text !== undefined) element.textContent = text;
        return element;
    }

    function readUrls() {
        return urlInput.value.split(/\r?\n/).map(function (value) { return value.trim(); }).filter(Boolean);
    }

    function currentSignature(urls) {
        return JSON.stringify({ urls: urls, playlists: playlistInput.checked });
    }

    function invalidatePreview() {
        previews = [];
        analyzedSignature = '';
        previewRoot.replaceChildren();
        previewRoot.hidden = true;
        submitButton.hidden = true;
        submitButton.disabled = true;
    }

    function updateSubmitState() {
        submitButton.disabled = !previews.length || !previews.every(function (preview) {
            return preview.info.type === 'playlist'
                ? preview.selected.size > 0 && preview.selected.size <= preview.maxItems
                : !preview.info.too_long;
        });
    }

    function renderPreview() {
        previewRoot.replaceChildren();
        previews.forEach(function (preview, previewIndex) {
            var info = preview.info;
            var group = makeElement('section', 'mt-preview-group');
            var heading = makeElement('div', 'mt-preview-heading');
            heading.appendChild(makeElement('h4', 'mt-preview-title', info.title || 'Enlace ' + (previewIndex + 1)));
            group.appendChild(heading);

            var meta = [
                info.type === 'playlist' ? (info.count || (info.entries || []).length) + ' elementos' : 'Video individual',
                info.uploader,
                info.duration_str
            ].filter(Boolean).join(' · ');
            if (meta) group.appendChild(makeElement('p', 'mt-preview-meta', meta));

            if (info.type === 'playlist') {
                var entries = Array.isArray(info.entries) ? info.entries : [];
                var selectable = entries.filter(function (entry) {
                    return !entry.too_long && Number.isInteger(Number(entry.index)) && Number(entry.index) > 0;
                });
                var selectionSummary = makeElement('p', 'mt-preview-meta');
                var actions = makeElement('div', 'mt-preview-actions');
                var selectButton = makeElement('button', 'mt-secondary', 'Seleccionar primeros ' + Math.min(preview.maxItems, selectable.length));
                var clearButton = makeElement('button', 'mt-secondary', 'Limpiar selección');
                var list = makeElement('div', 'mt-track-list');
                var checkboxes = [];

                selectButton.type = 'button';
                selectButton.addEventListener('click', function () {
                    preview.selected = new Set(selectable.slice(0, preview.maxItems).map(function (entry) {
                        return Number(entry.index);
                    }));
                    syncSelection();
                });
                clearButton.type = 'button';
                clearButton.addEventListener('click', function () {
                    preview.selected.clear();
                    syncSelection();
                });

                function syncSelection() {
                    checkboxes.forEach(function (checkbox) {
                        checkbox.input.checked = preview.selected.has(checkbox.index);
                    });
                    selectionSummary.textContent = preview.selected.size + ' de ' + entries.length + ' elementos seleccionados (máximo ' + preview.maxItems + ').';
                    selectButton.disabled = preview.selected.size >= Math.min(preview.maxItems, selectable.length);
                    clearButton.disabled = preview.selected.size === 0;
                    updateSubmitState();
                }

                entries.forEach(function (entry) {
                    var index = Number(entry.index);
                    var disabled = Boolean(entry.too_long) || !Number.isInteger(index) || index < 1;
                    var row = makeElement('label', 'mt-track');
                    var checkbox = document.createElement('input');
                    var text = makeElement('span', 'mt-track-text');
                    checkbox.type = 'checkbox';
                    checkbox.value = String(index);
                    checkbox.checked = preview.selected.has(index);
                    checkbox.disabled = disabled;
                    checkbox.setAttribute('aria-label', entry.title || 'Elemento ' + index);
                    text.appendChild(makeElement('span', 'mt-track-name', entry.title || 'Elemento ' + index));
                    if (entry.duration_str) text.appendChild(makeElement('span', 'mt-track-duration', entry.duration_str));
                    checkbox.addEventListener('change', function () {
                        if (checkbox.checked && preview.selected.size >= preview.maxItems) {
                            checkbox.checked = false;
                            showMessage('El motor permite seleccionar hasta ' + preview.maxItems + ' elementos por lista.', true);
                            return;
                        }
                        if (checkbox.checked) preview.selected.add(index);
                        else preview.selected.delete(index);
                        syncSelection();
                    });
                    row.appendChild(checkbox);
                    row.appendChild(text);
                    list.appendChild(row);
                    checkboxes.push({ input: checkbox, index: index });
                });

                actions.appendChild(selectButton);
                actions.appendChild(clearButton);
                group.appendChild(selectionSummary);
                group.appendChild(actions);
                if (entries.length) group.appendChild(list);
                else group.appendChild(makeElement('p', 'mt-preview-meta', 'El motor no devolvió elementos para esta lista.'));
                syncSelection();
            } else if (info.too_long) {
                group.appendChild(makeElement('p', 'mt-preview-meta', 'Este video supera el límite de duración del servidor.'));
            }
            previewRoot.appendChild(group);
        });
        previewRoot.hidden = false;
        submitButton.hidden = false;
        updateSubmitState();
    }

    function youtubeVideoId(value) {
        try {
            var url = new URL(value);
            var host = url.hostname.toLowerCase();
            var id = '';
            if (host === 'youtu.be') id = url.pathname.split('/')[1] || '';
            else if (url.searchParams.get('v')) id = url.searchParams.get('v');
            else {
                var parts = url.pathname.split('/');
                if (['shorts', 'embed', 'live', 'v'].indexOf(parts[1]) !== -1) id = parts[2] || '';
            }
            return /^[A-Za-z0-9_-]{11}$/.test(id) ? id : '';
        } catch (error) {
            return '';
        }
    }

    // Respaldo: botón de loader.to por ID del video, para cuando el motor propio no responde.
    // El iframe va a p.savenow.to (host oficial del embed); loader.to/api/button ya no se deja incrustar.
    function loaderButtonUrl(id) {
        return 'https://p.savenow.to/api/button/?url=https://www.youtube.com/watch?v=' + id + '&f=mp3&color=3B82F6';
    }

    function loaderUrl(id) {
        return 'https://loader.to/api/button/?url=' + encodeURIComponent('https://www.youtube.com/watch?v=' + id) + '&f=mp3&color=3B82F6#';
    }

    function loadTitle(id, target) {
        fetch('https://www.youtube.com/oembed?format=json&url=' + encodeURIComponent('https://www.youtube.com/watch?v=' + id))
            .then(function (response) { return response.ok ? response.json() : null; })
            .then(function (data) { if (data && data.title) target.textContent = data.title; })
            .catch(function () {});
    }

    function renderFallback(urls) {
        fallbackRoot.replaceChildren();
        var ids = [];
        urls.forEach(function (url) {
            var id = youtubeVideoId(url);
            if (id && ids.indexOf(id) === -1) ids.push(id);
        });
        if (!ids.length) {
            fallbackRoot.hidden = true;
            return;
        }
        var head = makeElement('div', 'mt-fallback-head');
        head.appendChild(makeElement('h3', '', 'Descargá desde acá'));
        head.appendChild(makeElement('p', '', 'Nuestro motor no respondió, así que usamos el botón de loader.to.'));
        fallbackRoot.appendChild(head);

        ids.forEach(function (id, index) {
            var item = makeElement('article', 'mt-fallback-item');

            var video = makeElement('div', 'mt-fallback-video');
            var player = document.createElement('iframe');
            player.src = 'https://www.youtube-nocookie.com/embed/' + id;
            player.title = 'Vista previa ' + (index + 1);
            player.loading = 'lazy';
            player.allow = 'encrypted-media; picture-in-picture';
            player.allowFullscreen = true;
            video.appendChild(player);
            item.appendChild(video);

            var body = makeElement('div', 'mt-fallback-body');
            var title = makeElement('p', 'mt-fallback-title', (index + 1) + '. Video ' + id);
            body.appendChild(title);
            loadTitle(id, title);

            var button = document.createElement('iframe');
            button.className = 'mt-fallback-button';
            button.src = loaderButtonUrl(id);
            button.title = 'Descargar MP3 ' + (index + 1);
            button.setAttribute('scrolling', 'no');
            body.appendChild(button);

            var more = document.createElement('details');
            more.className = 'mt-fallback-more';
            more.appendChild(makeElement('summary', '', '¿No descarga? Otras opciones'));
            var links = makeElement('div', 'mt-fallback-links');
            [
                ['Abrir loader.to', loaderUrl(id)],
                ['Y2mate', 'https://www.y2mate.com/es/youtube/' + id],
                ['X2convert', 'https://www.youtubex2.com/watch?v=' + id],
                ['Savefrom', 'https://www.ssyoutube.com/watch?v=' + id],
                ['Flvto', 'https://www.flyoutube.com/watch?v=' + id]
            ].forEach(function (pair) {
                var link = makeElement('a', '', pair[0]);
                link.href = pair[1];
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                links.appendChild(link);
            });
            more.appendChild(links);
            body.appendChild(more);

            item.appendChild(body);
            fallbackRoot.appendChild(item);
        });
        fallbackRoot.hidden = false;
    }

    async function analyzeLinks() {
        var urls = readUrls();
        if (!urls.length) return showMessage('Pegá al menos un enlace.', true);
        if (urls.length > 30) return showMessage('El máximo por tanda es de 30 enlaces.', true);
        if (urls.some(function (url) { return !validYoutubeUrl(url); })) {
            return showMessage('Hay enlaces inválidos. Se aceptan URLs HTTPS de youtube.com y youtu.be.', true);
        }

        var signature = currentSignature(urls);
        var includePlaylists = playlistInput.checked;
        var results = new Array(urls.length);
        var errors = [];
        var failedUrls = [];
        var nextIndex = 0;
        var completed = 0;

        analyzeButton.disabled = true;
        analyzeButton.textContent = 'Analizando…';
        invalidatePreview();
        renderFallback([]);
        showMessage('Analizando ' + urls.length + ' enlace(s)…', false);

        async function worker() {
            while (true) {
                var index = nextIndex++;
                if (index >= urls.length) return;
                try {
                    var response = await fetch(api + '/info', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ url: urls[index], no_playlist: !includePlaylists })
                    });
                    var data = await response.json().catch(function () { return {}; });
                    if (!response.ok) throw new Error(data.error || 'No se pudo analizar el enlace (' + response.status + ').');
                    if (!data || typeof data !== 'object' || !data.title) throw new Error('El motor devolvió metadatos incompletos.');

                    var entries = Array.isArray(data.entries) ? data.entries : [];
                    var maxItems = Number(data.max_items);
                    if (!Number.isFinite(maxItems) || maxItems <= 0) maxItems = entries.length;
                    var selected = new Set();
                    if (data.type === 'playlist') {
                        entries.filter(function (entry) {
                            return !entry.too_long && Number.isInteger(Number(entry.index)) && Number(entry.index) > 0;
                        }).slice(0, maxItems).forEach(function (entry) { selected.add(Number(entry.index)); });
                    }
                    results[index] = { url: urls[index], info: data, selected: selected, maxItems: maxItems };
                } catch (error) {
                    errors.push('Enlace ' + (index + 1) + ': ' + error.message);
                    failedUrls.push(urls[index]);
                }
                completed += 1;
                showMessage('Analizando ' + completed + ' de ' + urls.length + ' enlaces…', false);
            }
        }

        try {
            await Promise.all(Array.from({ length: Math.min(3, urls.length) }, worker));
            if (errors.length) throw new Error(errors.join(' '));
            if (signature !== currentSignature(readUrls())) throw new Error('Los enlaces cambiaron durante el análisis. Volvé a analizarlos.');
            previews = results;
            analyzedSignature = signature;
            renderPreview();
            showMessage('Análisis listo. Revisá la selección y comenzá la descarga.', false);
        } catch (error) {
            invalidatePreview();
            showMessage(error.message, true);
            renderFallback(failedUrls.length ? failedUrls : urls);
        } finally {
            analyzeButton.disabled = false;
            analyzeButton.textContent = 'Analizar enlaces';
        }
    }

    function createCard(job) {
        var card = makeElement('article', 'mt-job');
        var head = makeElement('div', 'mt-job-head');
        var title = makeElement('div', 'mt-job-title', job.title || job.item_title || 'Preparando descarga…');
        var status = makeElement('div', 'mt-job-status', 'En cola');
        var progress = document.createElement('progress');
        progress.max = 1;
        progress.value = 0;
        progress.setAttribute('aria-label', 'Progreso de la descarga');
        var meta = makeElement('div', 'mt-job-meta', 'Esperando al motor de descarga');
        var actions = makeElement('div', 'mt-job-actions');
        var cancel = makeElement('button', 'mt-cancel', 'Cancelar');
        cancel.type = 'button';
        cancel.addEventListener('click', function () {
            cancelJob(job.id, cancel);
        });

        head.appendChild(title);
        head.appendChild(status);
        actions.appendChild(cancel);
        card.appendChild(head);
        card.appendChild(progress);
        card.appendChild(meta);
        card.appendChild(actions);
        jobsRoot.insertBefore(card, emptyState);
        cards.set(job.id, {
            card: card,
            title: title,
            status: status,
            progress: progress,
            meta: meta,
            actions: actions,
            cancel: cancel,
            link: null
        });
        return cards.get(job.id);
    }

    function updateCard(job) {
        jobs.set(job.id, job);
        var view = cards.get(job.id) || createCard(job);
        var labels = {
            queued: 'En cola',
            running: job.stage || 'Descargando',
            done: job.stage || 'Listo',
            error: 'Error',
            cancelled: 'Cancelado'
        };
        var percent = job.progress === null || job.progress === undefined
            ? 0
            : Math.max(0, Math.min(100, Math.round(Number(job.progress) * 100)));

        view.title.textContent = job.title || job.item_title || view.title.textContent;
        view.status.textContent = labels[job.status] || job.status || 'Procesando';
        view.progress.value = percent / 100;
        view.meta.textContent = [
            percent + '%',
            formatSpeed(job.speed),
            formatEta(job.eta),
            job.item_count > 1 ? 'Elemento ' + (job.item_index || 1) + ' de ' + job.item_count : '',
            job.files && job.files.length ? job.files.length + ' archivo(s)' : ''
        ].filter(Boolean).join(' · ');

        if (job.status === 'done') {
            view.cancel.disabled = true;
            view.cancel.textContent = 'Completado';
            if (!view.link) {
                view.link = makeElement('a', 'mt-link', 'Descargar archivo');
                view.link.href = api + '/jobs/' + encodeURIComponent(job.id) + '/file';
                view.link.setAttribute('download', '');
                view.actions.insertBefore(view.link, view.cancel);
            }
        } else if (job.status === 'error') {
            view.cancel.disabled = true;
            view.cancel.textContent = 'Falló';
            view.meta.textContent = job.error || 'No se pudo completar la descarga.';
        } else if (job.status === 'cancelled') {
            view.cancel.disabled = true;
            view.cancel.textContent = 'Cancelado';
        } else {
            view.cancel.disabled = false;
        }

        if (job.status === 'done') {
            view.progress.value = 1;
        }
        emptyState.hidden = jobs.size > 0;
        countLabel.textContent = jobs.size + (jobs.size === 1 ? ' trabajo' : ' trabajos');
        saveIds();
    }

    async function cancelJob(id, button) {
        button.disabled = true;
        try {
            var response = await fetch(api + '/jobs/' + encodeURIComponent(id), {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            });
            var data = await response.json();
            if (!response.ok) throw new Error(data.error || 'No se pudo cancelar.');
            var current = jobs.get(id) || { id: id };
            current.status = 'cancelled';
            current.stage = 'Cancelada';
            updateCard(current);
            showMessage('Descarga cancelada.', false);
            await syncJobs();
        } catch (error) {
            showMessage(error.message, true);
            button.disabled = false;
        }
    }

    async function syncJobs() {
        if (polling || jobs.size === 0) return;
        var ids = Array.from(jobs.keys()).filter(function (id) {
            var job = jobs.get(id);
            return job && ['done', 'error', 'cancelled'].indexOf(job.status) === -1;
        });
        if (!ids.length) return;
        polling = true;
        try {
            var response = await fetch(api + '/jobs?ids=' + encodeURIComponent(ids.join(',')), {
                headers: { 'Accept': 'application/json' },
                cache: 'no-store'
            });
            var data = await response.json();
            if (!response.ok) throw new Error(data.error || 'No se pudo consultar la cola.');
            var received = new Set((data.jobs || []).map(function (job) { return job.id; }));
            (data.jobs || []).forEach(updateCard);
            ids.forEach(function (id) {
                if (!received.has(id)) {
                    var previous = jobs.get(id);
                    if (previous) {
                        updateCard(Object.assign({}, previous, {
                            status: 'error',
                            error: 'La descarga expiró o ya no está disponible.'
                        }));
                    }
                }
            });
        } catch (error) {
            showMessage(error.message, true);
        } finally {
            polling = false;
        }
    }

    analyzeButton.addEventListener('click', analyzeLinks);
    urlInput.addEventListener('input', invalidatePreview);
    playlistInput.addEventListener('change', invalidatePreview);

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        showMessage('', false);
        var urls = readUrls();
        if (!previews.length || analyzedSignature !== currentSignature(urls)) {
            showMessage('Analizá los enlaces antes de iniciar la descarga.', true);
            return;
        }

        var batch = previews.slice();
        var created = 0;
        submitButton.disabled = true;
        submitButton.textContent = 'Iniciando…';
        analyzeButton.disabled = true;
        try {
            for (var index = 0; index < batch.length; index += 1) {
                var preview = batch[index];
                var isPlaylist = playlistInput.checked && preview.info.type === 'playlist';
                var items = isPlaylist ? Array.from(preview.selected).sort(function (a, b) { return a - b; }) : [];
                if (isPlaylist && !items.length) throw new Error('Seleccioná al menos un elemento de la lista "' + preview.info.title + '".');

                var response = await fetch(api + '/jobs', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        url: preview.url,
                        format: formatInput.value,
                        quality: qualityInput.value,
                        playlist: isPlaylist,
                        items: items,
                        title: String(preview.info.title || '').slice(0, 300),
                        embed: true
                    })
                });
                var data = await response.json().catch(function () { return {}; });
                if (!response.ok) throw new Error(data.error || 'El motor rechazó una de las descargas.');
                updateCard(data);
                created += 1;
            }
            urlInput.value = '';
            invalidatePreview();
            showMessage(created + (created === 1 ? ' descarga añadida a la cola.' : ' descargas añadidas a la cola.'), false);
        } catch (error) {
            if (created) {
                urlInput.value = '';
                invalidatePreview();
                showMessage(created + ' descarga(s) ya están en la cola. El siguiente enlace falló: ' + error.message, true);
            } else {
                showMessage(error.message, true);
                renderFallback(readUrls());
            }
        } finally {
            submitButton.textContent = 'Iniciar descargas';
            analyzeButton.disabled = false;
            if (previews.length) updateSubmitState();
            await syncJobs();
        }
    });

    try {
        var stored = JSON.parse(localStorage.getItem(storageKey) || '[]');
        if (Array.isArray(stored)) {
            stored.filter(function (id) {
                return typeof id === 'string' && /^[A-Za-z0-9_-]{12,64}$/.test(id);
            }).forEach(function (id) {
                updateCard({ id: id, status: 'queued', title: 'Recuperando descarga…' });
            });
        }
    } catch (error) {
        try { localStorage.removeItem(storageKey); } catch (storageError) { /* Storage unavailable. */ }
    }

    syncJobs();
    window.setInterval(syncJobs, 2500);
})();
</script>
@endsection
