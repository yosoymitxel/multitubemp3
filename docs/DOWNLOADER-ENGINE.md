# Motor de descargas

La interfaz Laravel utiliza YTDL-UI como servicio interno. El proyecto externo está publicado bajo licencia MIT y proporciona una API JSON respaldada por yt-dlp y FFmpeg.

## Desarrollo con Docker

Ejecutar:

    docker compose up -d --build

Laravel consulta el servicio en http://ytdl-ui:5000. El puerto 5000 no se publica en el host: solo los contenedores de la red Docker pueden acceder directamente al motor.

El servicio guarda sus datos en el volumen ytdlui-data. Para actualizar la versión, revisar primero las notas y pruebas del proyecto upstream y cambiar la etiqueta 2.5.0 en docker-compose.yml.

## Configuración

- YTDLUI_URL: URL interna del servicio, por defecto http://ytdl-ui:5000.
- Dominios permitidos: youtube.com y youtu.be.
- Dos descargas simultáneas; las siguientes esperan en cola.
- Máximo de 100 elementos por lista de reproducción.
- Los trabajos completados se conservan 60 minutos.

No se debe publicar el puerto de YTDL-UI directamente ni habilitar opciones arbitrarias de yt-dlp para visitantes. La ruta de Laravel valida los dominios y formatos aceptados antes de reenviar cada trabajo.

## API de Laravel

- POST /api/download-engine/info
- POST /api/download-engine/jobs
- GET /api/download-engine/jobs?ids=id1,id2
- DELETE /api/download-engine/jobs/{id}
- GET /api/download-engine/jobs/{id}/file

La descarga del archivo final se transmite por bloques a través de Laravel para evitar cargar el archivo completo en memoria PHP. El proxy conserva `Range`, `206 Partial Content` y sus encabezados para permitir reanudar transferencias.

## Dirección de interfaz

Se conserva el azul `#2196F3` definido en `public/css/main.css`. Design Read: ENERGY 1, RHYTHM 1, MOTION 1. La pantalla prioriza el formulario y la cola; no añade animaciones ni recursos gráficos nuevos.

## Límites de despliegue

Este motor requiere un entorno que ejecute Docker Compose o un servicio Python/yt-dlp/FFmpeg equivalente. Un hosting compartido que solo permite PHP y no puede ejecutar contenedores no puede iniciar YTDL-UI. En ese caso se necesita migrar la aplicación a un VPS o a un servidor compatible antes de que la descarga vuelva a estar operativa.
