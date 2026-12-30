@extends('layouts.app')

@section('title', 'Descargar audio de YouTube y playlists')
@section('descripcion', 'Descargá audio de videos y playlists de YouTube. Pegá varios enlaces, revisá su contenido, elegí formato y calidad, y seguí el progreso de cada tarea en una cola.')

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
    #multitube-downloader .mt-fallback-more summary { display: flex; align-items: center; gap: .5rem; cursor: pointer; color: #1d4ed8; font-size: .875rem; width: fit-content; list-style: none; }
    #multitube-downloader .mt-fallback-more summary::-webkit-details-marker { display: none; }
    #multitube-downloader .mt-fallback-more summary::after { content: ""; width: 7px; height: 7px; border-right: 2px solid currentColor; border-bottom: 2px solid currentColor; transform: translateY(-2px) rotate(45deg); transition: transform .15s ease; }
    #multitube-downloader .mt-fallback-more[open] summary::after { transform: translateY(2px) rotate(225deg); }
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
    #multitube-downloader .mt-sr { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
    #multitube-downloader .mt-add { display: flex; gap: .5rem; }
    #multitube-downloader .mt-add input { flex: 1; min-width: 0; min-height: 48px; padding: .6rem .85rem; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; font-size: 1rem; }
    #multitube-downloader .mt-add .mt-submit { width: auto; margin: 0; padding: 0 1.25rem; }
    #multitube-downloader .mt-message:empty { display: none; }
    #multitube-downloader .mt-related { display: inline-flex; align-items: center; gap: .5rem; margin: .85rem 0 0; font-weight: 500; color: #334155; }
    #multitube-downloader .mt-related input { width: 1.1rem; height: 1.1rem; accent-color: var(--mt-accent); }
    #multitube-downloader .mt-bar { display: flex; justify-content: space-between; align-items: center; gap: .75rem; margin-top: 1.25rem; color: #475569; font-size: .9rem; font-variant-numeric: tabular-nums; }
    #multitube-downloader .mt-list { list-style: none; margin: 0; padding: 0; }
    #multitube-downloader .mt-item-head { display: flex; justify-content: space-between; align-items: flex-start; gap: .5rem; }
    #multitube-downloader .mt-remove { flex: 0 0 auto; width: 32px; height: 32px; border: 0; border-radius: 8px; background: transparent; color: #94a3b8; font-size: 1.25rem; line-height: 1; }
    #multitube-downloader .mt-remove:hover { background: #f1f5f9; color: #334155; }
    #multitube-downloader .mt-done { display: inline-flex; align-items: center; gap: .45rem; margin: 0; font-weight: 500; color: #334155; font-size: .9rem; }
    #multitube-downloader .mt-done input { width: 1.1rem; height: 1.1rem; accent-color: #16a34a; }
    #multitube-downloader .mt-fallback-item.is-done { background: #f6fef9; border-color: #bbf7d0; }
    #multitube-downloader .mt-fallback-item.is-done .mt-fallback-title { color: #15803d; }
    @media (max-width: 480px) { #multitube-downloader .mt-add { flex-direction: column; } #multitube-downloader .mt-add .mt-submit { width: 100%; min-height: 48px; } }
</style>

<section id="multitube-downloader" class="container px-3">
    <header class="mt-intro">
        <h1 class="mb-2">Descargar audio de YouTube y playlists</h1>
        <p class="text-muted mb-0">Armá tu lista y bajá cada canción con un clic.</p>
    </header>

    <div class="mt-panel">
        <form id="mt-add" class="mt-add" novalidate>
            <label for="mt-url" class="mt-sr">Enlace de YouTube</label>
            <input id="mt-url" type="text" inputmode="url" autocomplete="off" placeholder="Pegá uno o varios enlaces de YouTube">
            <button class="mt-submit" type="submit">Agregar</button>
        </form>
        <label class="mt-related" for="mt-rel">
            <input id="mt-rel" type="checkbox">
            Agregar también las músicas relacionadas
        </label>
        <p id="mt-msg" class="mt-message" role="status" aria-live="polite"></p>
    </div>

    <div id="mt-bar" class="mt-bar" hidden>
        <span id="mt-count"></span>
        <button id="mt-clear" type="button" class="mt-secondary">Vaciar lista</button>
    </div>
    <ol id="mt-list" class="mt-list" aria-live="polite"></ol>
</section>

<script>
(function () {
    'use strict';

    var KEY = 'multitubemp3.lista.v1';
    var MAX = 50;
    var form = document.getElementById('mt-add');
    var input = document.getElementById('mt-url');
    var msg = document.getElementById('mt-msg');
    var list = document.getElementById('mt-list');
    var bar = document.getElementById('mt-bar');
    var count = document.getElementById('mt-count');
    var relInput = document.getElementById('mt-rel');
    var items = load();

    function load() {
        try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; }
    }

    function save() {
        try { localStorage.setItem(KEY, JSON.stringify(items)); } catch (e) {}
    }

    function el(tag, cls, text) {
        var node = document.createElement(tag);
        if (cls) node.className = cls;
        if (text !== undefined) node.textContent = text;
        return node;
    }

    // Devuelve { id, list } de un enlace de YouTube, o null si no es de YouTube.
    function parseLink(value) {
        try {
            var url = new URL(value.indexOf('://') === -1 ? 'https://' + value : value);
            var host = url.hostname.replace(/^(www|m|music)\./, '');
            var id = '';
            if (host === 'youtu.be') id = url.pathname.split('/')[1] || '';
            else if (host === 'youtube.com' || host === 'youtube-nocookie.com') {
                id = url.searchParams.get('v') || '';
                var parts = url.pathname.split('/');
                if (!id && ['shorts', 'embed', 'live', 'v'].indexOf(parts[1]) !== -1) id = parts[2] || '';
            } else return null;
            var list = url.searchParams.get('list') || '';
            id = /^[A-Za-z0-9_-]{11}$/.test(id) ? id : '';
            list = /^[A-Za-z0-9_-]{2,64}$/.test(list) ? list : '';
            return id || list ? { id: id, list: list } : null;
        } catch (e) {
            return null;
        }
    }

    function fetchIds(query) {
        return fetch('/api/youtube-ids?' + query, { headers: { Accept: 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) { return d && d.ids ? d.ids : null; })
            .catch(function () { return null; });
    }

    function watchUrl(id) { return 'https://www.youtube.com/watch?v=' + id; }

    async function addLinks(text) {
        var added = 0, bad = 0, repeated = 0, failed = 0;
        var related = relInput.checked;
        var pieces = text.split(/[\s,]+/).filter(Boolean);
        msg.classList.remove('is-error');
        msg.textContent = 'Cargando…';

        function push(id) {
            if (items.some(function (item) { return item.id === id; })) { repeated++; return; }
            if (items.length >= MAX) return;
            items.push({ id: id, title: '', done: false });
            added++;
        }

        for (var i = 0; i < pieces.length; i++) {
            var link = parseLink(pieces[i]);
            if (!link) { bad++; continue; }
            if (link.list || related) {
                var ids = await fetchIds((link.list ? 'list=' + link.list + (link.id ? '&' : '') : '') + (link.id ? 'v=' + link.id : ''));
                if (ids) { ids.forEach(push); continue; }
                failed++;
            }
            if (link.id) push(link.id);
        }
        save();
        render();
        var notes = [];
        if (bad) notes.push(bad === 1 ? 'Un enlace no es de YouTube.' : bad + ' enlaces no son de YouTube.');
        if (failed) notes.push('YouTube no devolvió la lista de ' + (failed === 1 ? 'un enlace.' : failed + ' enlaces.'));
        if (repeated) notes.push(repeated === 1 ? 'Uno ya estaba en la lista.' : repeated + ' ya estaban en la lista.');
        if (items.length >= MAX) notes.push('La lista llega hasta ' + MAX + ' canciones.');
        msg.textContent = notes.join(' ');
        msg.classList.toggle('is-error', bad > 0 || failed > 0);
        return added;
    }

    function fetchTitle(item, target) {
        if (item.title) return;
        fetch('https://www.youtube.com/oembed?format=json&url=' + encodeURIComponent(watchUrl(item.id)))
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                if (!d || !d.title) return;
                item.title = d.title;
                target.textContent = d.title;
                save();
            })
            .catch(function () {});
    }

    function card(item, index) {
        var li = el('li', 'mt-fallback-item' + (item.done ? ' is-done' : ''));

        var video = el('div', 'mt-fallback-video');
        var player = document.createElement('iframe');
        player.src = 'https://www.youtube-nocookie.com/embed/' + item.id;
        player.title = 'Vista previa ' + (index + 1);
        player.loading = 'lazy';
        player.allow = 'encrypted-media; picture-in-picture';
        player.allowFullscreen = true;
        video.appendChild(player);
        li.appendChild(video);

        var body = el('div', 'mt-fallback-body');
        var head = el('div', 'mt-item-head');
        var title = el('p', 'mt-fallback-title', item.title || 'Video ' + item.id);
        var remove = el('button', 'mt-remove', '×');
        remove.type = 'button';
        remove.setAttribute('aria-label', 'Quitar de la lista');
        remove.addEventListener('click', function () {
            items = items.filter(function (other) { return other.id !== item.id; });
            save();
            render();
        });
        head.appendChild(title);
        head.appendChild(remove);
        body.appendChild(head);
        fetchTitle(item, title);

        var button = document.createElement('iframe');
        button.className = 'mt-fallback-button';
        button.loading = 'lazy';
        button.src = 'https://p.savenow.to/api/button/?url=' + watchUrl(item.id) + '&f=mp3&color=3B82F6';
        button.title = 'Descargar MP3 ' + (index + 1);
        button.setAttribute('scrolling', 'no');
        body.appendChild(button);

        var more = document.createElement('details');
        more.className = 'mt-fallback-more';
        more.open = true;
        more.appendChild(el('summary', '', '¿No descarga? Otras opciones'));
        var links = el('div', 'mt-fallback-links');
        [
            ['Loader.to', 'https://loader.to/api/button/?url=' + encodeURIComponent(watchUrl(item.id)) + '&f=mp3&color=3B82F6#'],
            ['Y2mate', 'https://www.y2mate.com/es/youtube/' + item.id],
            ['X2convert', 'https://www.youtubex2.com/watch?v=' + item.id],
            ['Savefrom', 'https://www.ssyoutube.com/watch?v=' + item.id],
            ['Flvto', 'https://www.flyoutube.com/watch?v=' + item.id]
        ].forEach(function (pair) {
            var a = el('a', '', pair[0]);
            a.href = pair[1];
            a.target = '_blank';
            a.rel = 'noopener noreferrer';
            links.appendChild(a);
        });
        more.appendChild(links);
        body.appendChild(more);

        var check = el('label', 'mt-done');
        var box = document.createElement('input');
        box.type = 'checkbox';
        box.checked = item.done;
        box.addEventListener('change', function () {
            item.done = box.checked;
            li.classList.toggle('is-done', item.done);
            save();
            updateCount();
        });
        check.appendChild(box);
        check.appendChild(document.createTextNode(' Ya lo descargué'));
        body.appendChild(check);

        li.appendChild(body);
        return li;
    }

    function updateCount() {
        var done = items.filter(function (item) { return item.done; }).length;
        count.textContent = done + ' de ' + items.length + ' descargadas';
        bar.hidden = !items.length;
    }

    function render() {
        list.replaceChildren.apply(list, items.map(card));
        updateCount();
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        var text = input.value.trim();
        if (!text) return;
        input.value = '';
        if (!(await addLinks(text))) input.value = text;
    });

    input.addEventListener('paste', async function (event) {
        var text = (event.clipboardData || window.clipboardData).getData('text');
        if (!text) return;
        event.preventDefault();
        if (!(await addLinks(text))) input.value = text.trim();
    });

    document.getElementById('mt-clear').addEventListener('click', function () {
        if (!window.confirm('¿Vaciar la lista?')) return;
        items = [];
        save();
        render();
        msg.textContent = '';
    });

    render();
})();
</script>
@endsection
