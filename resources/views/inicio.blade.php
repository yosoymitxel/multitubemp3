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
        <p class="text-muted mb-0">Pegá uno o varios enlaces. Cada descarga tendrá su propio progreso y botón para guardar el archivo.</p>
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
                Tratar los enlaces como listas de reproducción
            </label>

            <button id="download-submit" class="mt-submit" type="submit">Iniciar descargas</button>
            <p class="mt-note">Usá esta herramienta únicamente con contenido propio o para el que tengas autorización de descarga.</p>
        </form>
    </div>

    <div id="download-message" class="mt-message" role="status" aria-live="polite"></div>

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

    var form = document.getElementById('download-form');
    var urlInput = document.getElementById('download-urls');
    var formatInput = document.getElementById('download-format');
    var qualityInput = document.getElementById('download-quality');
    var playlistInput = document.getElementById('download-playlist');
    var submitButton = document.getElementById('download-submit');
    var message = document.getElementById('download-message');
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

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        showMessage('', false);

        var urls = urlInput.value.split(/\r?\n/).map(function (value) {
            return value.trim();
        }).filter(Boolean);

        if (!urls.length) {
            showMessage('Pegá al menos un enlace.', true);
            return;
        }
        if (urls.length > 30) {
            showMessage('El máximo por tanda es de 30 enlaces.', true);
            return;
        }

        var invalid = urls.filter(function (url) {
            return !validYoutubeUrl(url);
        });
        if (invalid.length) {
            showMessage('Hay enlaces inválidos. Se aceptan URLs HTTPS de youtube.com y youtu.be.', true);
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Enviando…';

        try {
            for (var index = 0; index < urls.length; index += 1) {
                var response = await fetch(api + '/jobs', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        url: urls[index],
                        format: formatInput.value,
                        quality: qualityInput.value,
                        playlist: playlistInput.checked,
                        embed: true
                    })
                });
                var data = await response.json();
                if (!response.ok) {
                    throw new Error(data.error || 'El motor rechazó una de las descargas.');
                }
                updateCard(data);
            }
            urlInput.value = '';
            showMessage(urls.length + (urls.length === 1
                ? ' descarga añadida a la cola.'
                : ' descargas añadidas a la cola.'), false);
            await syncJobs();
        } catch (error) {
            showMessage(error.message, true);
            await syncJobs();
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Iniciar descargas';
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
