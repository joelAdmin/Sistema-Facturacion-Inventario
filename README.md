# LARAVEL_STORE - Sistema de Facturación e Inventario

Sistema monolítico de gestión empresarial diseñado para el control de inventarios, procesos de facturación, compras y administración de múltiples empresas (Multi-tenancy).

## 🚀 Análisis Técnico del Sistema

### 1. Stack Tecnológico
*   **Framework:** Laravel 6.2 (LTS).
*   **Lenguaje:** PHP 7.2+.
*   **Frontend:** Blade Templates, DataTables (Yajra), Bootstrap.
*   **Base de Datos:** Relacional con soporte para Multi-tenancy.
*   **Librerías Clave:**
    *   `spatie/laravel-permission`: Gestión de roles y permisos.
    *   `barryvdh/laravel-dompdf`: Generación de facturas y reportes en PDF.
    *   `mike42/escpos-php`: Impresión en ticketeras térmicas (POS).
    *   `laravel/socialite`: Autenticación con Google y Facebook.

### 2. Arquitectura
El sistema sigue un patrón **MVC (Modelo-Vista-Controlador)** con una separación clara entre el Backend (gestión administrativa) y el Frontend.

*   **Multi-tenancy:** Implementado mediante el campo `app_id` en la mayoría de las entidades, permitiendo el aislamiento de datos para diferentes organizaciones en una misma instancia.
*   **Gestión de Estados:** Utiliza tablas temporales (`tempventas`, `tempcompras`) para garantizar la integridad de las transacciones antes de su confirmación final.
*   **Trazabilidad:** Implementa `SoftDeletes` en modelos críticos para auditoría y recuperación de datos.

### 3. Módulos Principales

#### 💰 Facturación (Ventas)
*   Generación de facturas con numeración correlativa.
*   Cálculo automático de múltiples impuestos y descuentos por producto.
*   Gestión de pagos y abonos vinculados a comprobantes.
*   Integración directa con el módulo de inventario (Salidas).

#### 📦 Inventario y Bodega
*   **Multibodega:** Control de stock granular por almacén.
*   **Movimientos:** Registro detallado de entradas, salidas y traslados entre bodegas.
*   **Categorización:** Clasificación profunda por Marca, Modelo, Color, Talla, etc.

#### 🛒 Compras y Proveedores
*   Gestión de reabastecimiento.
*   Control de proveedores y cuentas por pagar.
*   Carga automática al inventario tras la confirmación de compra.

---

## 🛠 Instalación y Configuración

1. **Clonar el repositorio:**
   ```bash
   git clone <url-del-repositorio>
   ```

2. **Instalar dependencias de PHP:**
   ```bash
   composer install
   ```

3. **Configurar el entorno:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurar la base de datos en el archivo `.env`.**

5. **Ejecutar migraciones y seeders:**
   ```bash
   php artisan migrate --seed
   ```

6. **Instalar dependencias de JS/CSS:**
   ```bash
   npm install && npm run dev
   ```

## 📜 Licencia
Este proyecto es propiedad de [JLS System](https://jlssystem.com).
