# Practica Anterior1: GitHub Actions, Docker Hub y Render

Aplicacion PHP que consulta un mensaje en MySQL. GitHub Actions construye la imagen Docker, la publica en Docker Hub y solicita el despliegue de Render cuando hay cambios en main.

## Requisitos para completar el despliegue

- Cuenta de Docker Hub y repositorio publico llamado practica-anterior1.
- Servicio web de Render configurado para usar la imagen de Docker Hub.
- Una base de datos MySQL accesible desde Render. Render no ejecuta este archivo Compose como un stack; para produccion configura una base de datos MySQL externa.
- Secrets de GitHub indicados mas abajo. No compartas ni subas tokens al repositorio.

## Configurar los secrets

En GitHub abre Settings, Secrets and variables, Actions, y agrega estos repository secrets:

- DOCKERHUB_USERNAME: tu nombre de usuario de Docker Hub.
- DOCKERHUB_TOKEN: un access token de Docker Hub con permiso para publicar imagenes.
- RENDER_DEPLOY_HOOK_URL: URL del deploy hook de tu servicio web de Render.

No pegues estos valores en archivos del repositorio. El workflow valida que existan y se detiene con un error claro si falta alguno.

## Configurar Render una sola vez

1. Crea un Web Service en Render usando la imagen Docker publica:

       docker.io/TU_USUARIO_DOCKERHUB/practica-anterior1:latest

2. Configura en Render las variables de entorno DB_HOST, DB_NAME, DB_USER y DB_PASSWORD para tu base de datos MySQL externa. El usuario MySQL necesita permisos para crear y consultar la tabla messages.
3. El contenedor escucha en el puerto 10000 por defecto. Si configuras otro puerto en Render, define la variable PORT con ese valor.
4. Copia el Deploy Hook URL del servicio y guardalo como el secret RENDER_DEPLOY_HOOK_URL en GitHub.

Haz publica la imagen Docker Hub para que Render pueda descargarla sin credenciales adicionales.

## Automatizacion

El workflow ubicado en .github/workflows/deploy.yml se ejecuta al subir cambios a main o manualmente desde la pestana Actions. Publica la imagen con la etiqueta latest y luego llama al deploy hook de Render.

## Ejecutar localmente con Docker Compose

Copia la plantilla de variables y cambia las contrasenas de ejemplo:

    Copy-Item .env.example .env

Inicia los servicios y abre http://localhost:8080:

    docker compose up --build -d
    docker compose ps

Deten los contenedores con:

    docker compose down

## Componentes

- Dockerfile y start-apache.sh: imagen PHP 8.3 con Apache, PDO MySQL y puerto configurable para Render.
- src/index.php: obtiene el mensaje de la base MySQL.
- docker-compose.yml: entorno local con la aplicacion y MySQL.
- .github/workflows/deploy.yml: build, push a Docker Hub y disparo del despliegue en Render.

El despliegue no se ejecuta hasta que configures las cuentas, el servicio de Render y los tres repository secrets. No uses credenciales de ejemplo en produccion.
