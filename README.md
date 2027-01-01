# MultiTubeMP3

Baja el audio de varios videos o playlists de YouTube en una sola cola. Pegás los enlaces, elegís formato y calidad, y seguís el avance de cada uno.

**[Abrir la web](https://multitubemp3.free.nf/)**

![Formulario para agregar enlaces a la cola](https://raw.githubusercontent.com/yosoymitxel/yosoymitxel/main/capturas/multitube.webp)

Usalo solo con contenido tuyo o que tengas permiso para descargar.

## Correrlo en tu máquina

Con Docker, que también levanta el motor de descargas:

```bash
git clone https://github.com/yosoymitxel/multitubemp3
cd multitubemp3
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
```

Queda en http://localhost:8989.

## Con qué está hecho

Laravel 12 y PHP 8.2, Tailwind y Vite. Las descargas las hace [YTDL-UI](https://github.com/justayden/ytdl-ui) en un contenedor aparte, con yt-dlp y FFmpeg. Cómo se conectan y qué límites tiene está en [docs/DOWNLOADER-ENGINE.md](docs/DOWNLOADER-ENGINE.md).
