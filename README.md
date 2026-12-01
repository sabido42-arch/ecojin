# Eco Jin · Tienda online de productos de limpieza ecológicos

Proyecto Intermodular de 2º de Desarrollo de Aplicaciones Web (CESUR, curso 2026/2027).

Tienda online para un pequeño comercio de productos de limpieza ecológicos. Los clientes se registran, eligen productos del catálogo, los añaden al carrito y hacen su pedido para **recogerlo en el local**.

## Incremento 1 (Sprint 1)

- Registro de clientes con contraseña cifrada.
- Inicio y cierre de sesión.
- Rol de administradora con acceso a un panel propio.
- Catálogo de productos.
- Filtro por categoría.
- Carrito: añadir, sumar, restar y quitar productos.
- Realizar pedido para recoger en tienda.
- Consultar mis pedidos y su detalle.

## Tecnologías

- PHP (PDO)
- MySQL / MariaDB
- HTML, CSS y JavaScript
- XAMPP
- Visual Studio Code
- Trello (Scrum)

## Instalación

1. Instalar XAMPP y arrancar **Apache** y **MySQL**.
2. Copiar la carpeta `ecojin` dentro de `C:\xampp\htdocs\`.
3. Entrar en phpMyAdmin (`http://localhost/phpmyadmin`) e **importar** el archivo `sql/ecojin.sql`.
4. Abrir en el navegador `http://localhost/ecojin`.

## Estructura

```
ecojin/
├── admin/        Panel de administración
├── assets/       CSS, JavaScript e imágenes
├── config/       Conexión a la base de datos
├── includes/     Cabecera y pie comunes
├── sql/          Scripts de la base de datos
└── *.php         Páginas de la tienda
```

## Créditos

Las fotografías, descripciones y precios de los productos proceden del catálogo oficial Laboncler 2026, con autorización de la distribuidora para su uso en este proyecto.

## Autora

María Isabel Sabido Ríos
