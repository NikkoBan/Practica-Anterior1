# Practica Anterior1: GitHub Actions, Docker Hub y Render

Aplicacion PHP que consulta un mensaje en MySQL. GitHub Actions construye la imagen Docker, la publica en Docker Hub y, cuando se configura Render, solicita el despliegue automaticamente.

## Requisitos para completar el despliegue

- Cuenta de Docker Hub con un repositorio publico llamado practica-anterior1.
- Servicio web de Render configurado para usar la imagen de Docker Hub.
- Una base de datos MySQL accesible desde Render. Render no ejecuta este archivo Compose como un stack; para produccion configura una base de datos MySQL externa.
- Secrets de GitHub indicados mas abajo. No compartas ni subas tokens al repositorio.

## Configurar la publicacion de la imagen

1. Crea en Docker Hub un repositorio publico llamado practica-anterior1.
2. En GitHub abre Settings, Secrets and variables, Actions, y agrega estos repository secrets:

   - DOCKERHUB_USERNAME: tu nombre de usuario de Docker Hub.
   - DOCKERHUB_TOKEN: un access token de Docker Hub con permiso para publicar imagenes.

3. Sube un cambio a main o ejecuta manualmente el workflow desde la pestana Actions. Publicara la imagen:

       docker.io/TU_USUARIO_DOCKERHUB/practica-anterior1:latest

El workflow valida que existan los dos secrets y se detiene con un error claro si falta alguno. No pegues tokens en archivos.

## Configurar Render

Despues de que la primera imagen aparezca en Docker Hub:

1. Crea un Web Service en Render usando la imagen publica docker.io/TU_USUARIO_DOCKERHUB/practica-anterior1:latest.
2. Configura en Render las variables de entorno DB_HOST, DB_NAME, DB_USER y DB_PASSWORD para tu base MySQL externa. El usuario MySQL necesita permisos para crear, insertar, actualizar y consultar la tabla messages.
3. El contenedor escucha en el puerto 10000 por defecto. Si configuras otro puerto en Render, define la variable PORT con ese valor.
4. Copia el Deploy Hook URL del servicio de Render y agregalo como el repository secret RENDER_DEPLOY_HOOK_URL en GitHub.

En ejecuciones futuras, GitHub Actions publicara la nueva imagen y llamara al hook para iniciar el despliegue. Si el hook aun no esta configurado, la imagen se publica y Actions muestra un aviso indicando que Render no fue actualizado.

Haz publica la imagen Docker Hub para que Render pueda descargarla sin credenciales adicionales.

## Ejecutar localmente con Docker Compose

Copia la plantilla de variables, cambia las contrasenas de ejemplo y levanta los servicios:

    Copy-Item .env.example .env
    docker compose up --build -d
    docker compose ps

Abre http://localhost:8080. Para detener los contenedores:

    docker compose down

## Componentes

- Dockerfile y start-apache.sh: imagen PHP 8.3 con Apache, PDO MySQL y puerto configurable para Render.
- src/index.php: obtiene el mensaje de la base MySQL.
- docker-compose.yml: entorno local con la aplicacion y MySQL.
- .github/workflows/deploy.yml: build, push a Docker Hub y disparo del despliegue en Render.

El despliegue externo requiere tus propias cuentas, una base MySQL accesible y la configuracion de los secrets. No uses credenciales de ejemplo en produccion.
