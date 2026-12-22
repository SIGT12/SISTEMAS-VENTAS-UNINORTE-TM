# Despliegue en Railway

## 1. Subir el proyecto a GitHub

Sube la carpeta completa del proyecto a un repositorio de GitHub.
No subas contraseñas ni archivos `.env` reales.

## 2. Crear el proyecto

1. Entra a Railway y crea un proyecto nuevo.
2. Selecciona **Deploy from GitHub repo**.
3. Elige el repositorio del sistema.
4. Railway detectará el `Dockerfile` automáticamente.

## 3. Agregar MySQL

1. Dentro del proyecto pulsa **New**.
2. Selecciona **Database** y luego **MySQL**.
3. Railway creará las variables de conexión.

No necesitas configurar manualmente `MYSQLHOST`, `MYSQLDATABASE`, `MYSQLUSER` o `MYSQLPASSWORD`.
El archivo `config/conexion.php` las reconoce automáticamente.

## 4. Conectar MySQL al proyecto

En el servicio web, pulsa **Variables** y añade las referencias:

- `MYSQLHOST` → variable del servicio MySQL
- `MYSQLPORT` → variable del servicio MySQL
- `MYSQLDATABASE` → variable del servicio MySQL
- `MYSQLUSER` → variable del servicio MySQL
- `MYSQLPASSWORD` → variable del servicio MySQL

## 5. Importar tablas

Abre la sección de MySQL de Railway y usa su consola o herramienta de datos.
Importa el archivo:

```text
docs/ventas_despliegue.sql
```

## 6. Abrir el sitio

En el servicio web:

1. Abre **Settings**.
2. Genera un dominio público con **Generate Domain**.
3. Abre `https://TU-DOMINIO/`.

Credenciales iniciales:

- Usuario: `admin`
- Contraseña: `admin123`
