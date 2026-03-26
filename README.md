# CatCode CRM — Test Environment

Mini CRM en PHP puro (sin frameworks) para pruebas de servidor, virtual hosts y dominios.

## Estructura

```
crm/
├── assets/            ← CSS y JS estáticos
│   ├── css/app.css
│   └── js/app.js
├── config/
│   ├── database.php   ← Configuración de conexión BD
│   └── schema.sql     ← Esquema + datos de prueba
├── public/            ← DocumentRoot de Apache/Nginx
│   ├── index.php      ← Redirige a dashboard
│   ├── dashboard.php
│   ├── clients.php
│   ├── client_form.php
│   ├── client_detail.php
│   ├── contacts.php
│   └── .htaccess
└── src/
    ├── Controllers/   ← (vacío, para expandir)
    ├── Models/
    │   ├── Client.php
    │   └── Contact.php
    └── Views/
        └── layouts/
            ├── header.php
            └── footer.php
```

---

## Despliegue en Ubuntu (Apache + MySQL)

### 1. Subir el proyecto

```bash
# Opción A: copiar desde local
scp -r ./crm usuario@tu-servidor:/var/www/

# Opción B: desde el servidor con Git
git clone <repo> /var/www/crm
```

### 2. Crear la base de datos

```bash
mysql -u root -p < /var/www/crm/config/schema.sql
```

Edita `/var/www/crm/config/database.php` con tus credenciales reales.

### 3. Virtual Host en Apache

Crea `/etc/apache2/sites-available/crm.conf`:

```apache
<VirtualHost *:80>
    ServerName crm.tudominio.com          # o la IP / dominio de prueba
    DocumentRoot /var/www/crm/public

    <Directory /var/www/crm/public>
        AllowOverride All
        Require all granted
    </Directory>

    # Servir assets desde la carpeta raíz (fuera de public)
    Alias /assets /var/www/crm/assets
    <Directory /var/www/crm/assets>
        Require all granted
    </Directory>

    ErrorLog  ${APACHE_LOG_DIR}/crm_error.log
    CustomLog ${APACHE_LOG_DIR}/crm_access.log combined
</VirtualHost>
```

Activar y reiniciar:

```bash
sudo a2ensite crm.conf
sudo a2enmod rewrite
sudo systemctl reload apache2
```

### 4. Probar sin dominio (hosts locales)

En tu máquina local edita `/etc/hosts` (Linux/Mac) o
`C:\Windows\System32\drivers\etc\hosts` (Windows):

```
IP_DEL_SERVIDOR   crm.local
```

Luego abre `http://crm.local` en el navegador.

### 5. Permisos

```bash
sudo chown -R www-data:www-data /var/www/crm
sudo chmod -R 755 /var/www/crm
```

---

## Simular múltiples proyectos en el mismo servidor

Repite el paso 3 con distintos `ServerName` y `DocumentRoot`.
Ejemplo para tener CRM + otro proyecto:

```
crm.local    → /var/www/crm/public
panel.local  → /var/www/panel/public
tienda.local → /var/www/tienda/public
```

Cada uno con su propio `.conf` en `/etc/apache2/sites-available/`.

---

## Requisitos

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Apache con `mod_rewrite` habilitado
- Extensión PHP: `pdo`, `pdo_mysql`, `mbstring`
