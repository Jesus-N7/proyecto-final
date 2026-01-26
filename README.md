# Plataforma de videojuegos estilo Letterboxd

Aplicación web inspirada en Letterboxd, pero enfocada al mundo de los videojuegos.  
Permite buscar juegos, ver su ficha completa, marcarlos como *jugados* o *pendientes*, gestionar tu perfil y, si eres administrador, administrar usuarios.  
Incluye backend propio en PHP que consume la API de **IGDB** y devuelve datos procesados en formato JSON.

---

## Características principales

### Página principal
- Header con navegación y buscador  
- Lista de **juegos mejor valorados**  
- Lista de **próximos lanzamientos**  
- Footer informativo  

### Búsqueda de videojuegos
- Buscador integrado en el header  
- Resultados dinámicos  
- Acceso directo a la ficha del juego  

### Ficha del videojuego
- Información completa del juego:
  - Portada  
  - Géneros  
  - Plataformas  
  - Fecha de lanzamiento  
  - Desarrolladora  
  - Resumen  
  - Rating  
- Botones para:
  - **Guardar como jugado**
  - **Guardar como pendiente**

### Perfil de usuario
- Datos personales del usuario  
- Edición del perfil  
- Listas separadas:
  - Juegos **jugados**
  - Juegos **pendientes**

### Sistema de autenticación
- Registro de usuarios  
- Inicio de sesión  
- Control de acceso a secciones privadas  

### Panel de administración (solo admin)
- Gestión completa de usuarios:
  - Crear  
  - Editar  
  - Eliminar  
- Acceso restringido mediante rol de administrador  

---

## Backend: Integración con IGDB

El backend está desarrollado en **PHP** y actúa como intermediario entre el frontend y la API de IGDB.

### Funcionalidades del backend
- Consulta de juegos
- Obtención de portadas  
- Obtención de plataformas  
- Obtención de géneros  
- Procesado y fusión de datos  
- Devolución de JSON limpio al frontend

### Ejemplo de flujo interno
1. El frontend hace `fetch` a un endpoint PHP  
2. El backend consulta IGDB con cURL  
3. Se obtienen:
   - Juegos  
   - Portadas  
   - Plataformas  
   - Géneros  
4. Se fusionan los datos  
5. Se devuelve un JSON listo para renderizar en el DOM  

---

## Tecnologías utilizadas

### Frontend
- HTML  
- CSS  
- JavaScript (DOM + Fetch API)

### Backend
- PHP  
- cURL para llamadas a IGDB  
- JSON como formato de respuesta  

### Base de datos
- MySQL (usuarios, listas, perfiles)

### API externa
- **IGDB API** (videojuegos, portadas, géneros, plataformas)

---

## ⚙️ Instalación y uso

1. Clonar el repositorio  
2. Importar la base de datos en MySQL  
3. Configurar credenciales en el backend (PHP)  
4. Iniciar servidor local (XAMPP / Apache)  
5. Acceder a la página principal  
6. Registrarse o iniciar sesión  
7. Buscar juegos y gestionar tu lista  
8. Si eres admin, acceder al panel de gestión  

---

## Capturas
<img width="2504" height="1262" alt="Captura de pantalla 2026-01-26 191253" src="https://github.com/user-attachments/assets/0d3b6515-6adb-4a70-9954-63dbede743a3" />
<img width="1867" height="1107" alt="Captura de pantalla 2026-01-26 191321" src="https://github.com/user-attachments/assets/60b70265-653a-44b7-b97d-aaf208b44664" />
<img width="1537" height="838" alt="Captura de pantalla 2026-01-26 191340" src="https://github.com/user-attachments/assets/ec3997c4-81e6-469f-be52-43cc588edbe7" />
<img width="1630" height="677" alt="Captura de pantalla 2026-01-26 192110" src="https://github.com/user-attachments/assets/ece76bd9-55ff-4e2c-8aaf-4e5dc6cd7c0d" />

---

## Estado del proyecto
Proyecto en desarrollo.  
Mejoras futuras:
- Sistema de reseñas  
- Puntuaciones personalizadas  
- Listas públicas

---

## Autor
**Jesús García Rodríguez**  
Desarrollador web en formación

