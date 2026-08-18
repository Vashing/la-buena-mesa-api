# 🍽️ La Buena Mesa API

API RESTful desarrollada con **Laravel 12** y **Eloquent ORM** para gestionar los elementos del menú de un restaurante.

El proyecto implementa operaciones CRUD completas, validación de datos, migraciones, modelos Eloquent y endpoints RESTful.

---

## 📋 Descripción

**La Buena Mesa API** permite administrar los elementos disponibles en el menú de un restaurante.

Cada elemento del menú contiene información como:

- Nombre
- Descripción
- Precio
- Categoría
- Disponibilidad

La API permite:

- Consultar todos los elementos del menú.
- Consultar un elemento específico.
- Crear nuevos elementos.
- Actualizar elementos existentes.
- Eliminar elementos.
- Filtrar elementos por categoría.

---

## 🚀 Tecnologías utilizadas

- **PHP 8.4**
- **Laravel 12**
- **Eloquent ORM**
- **MySQL**
- **Composer**
- **Git / GitHub**
- **Visual Studio Code**
- **Thunder Client**

---

## 📁 Estructura principal del proyecto

```text
la-buena-mesa-api/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── MenuItemController.php
│   │
│   └── Models/
│       └── MenuItem.php
│
├── database/
│   └── migrations/
│       └── create_menu_items_table.php
│
├── routes/
│   ├── api.php
│   └── web.php
│
├── .env
├── artisan
├── composer.json
└── README.md