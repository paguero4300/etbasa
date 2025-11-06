# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a GPS vehicle tracking and monitoring system (Sistema de Monitoreo) built with PHP, MySQL, Google Maps API, and Materialize CSS. The system tracks public transport vehicles in real-time, manages routes, documents, alerts, and generates reports. It's designed for monitoring bus fleets on specific routes (primarily routes 24 and 25 in Lima, Peru).

## Technology Stack

- **Backend**: PHP (procedural style), MySQL
- **Frontend**: Materialize CSS, jQuery, JavaScript
- **Mapping**: Google Maps API v3, Leaflet.js
- **UI Libraries**: EasyUI, Tabulator, MarkerWithLabel
- **Database**: MySQL (remote server at 45.77.202.56)

## Database Connection

The database configuration is centralized in `php/dbconnect.php`:
- Database name: `gts`
- Connection uses mysqli
- Two connection objects available: `$con` (mysqli procedural) and `$conexion` (mysqli object-oriented)

## Architecture & Key Components

### 1. Session & Authentication
- Login handled in `login.php` (uses MD5 password hashing - note: MD5 is insecure, consider upgrading)
- Session validation via `seguridad.php` (included in protected pages)
- User levels: "1" (admin), "2" (regular user)
- Session variables: `idusuario`, `idruta`, `descusuario`, `nomusuario`, `nivel`, `loggedin`

### 2. Main Application Pages
- **`index.php`**: Main dashboard with navigation, loads `monitoreo.php` in iframe
- **`monitoreo.php`**: Real-time map view with vehicle tracking, route display, and document management modal
- **`multi.php`**: Multi-view page for displaying multiple vehicles simultaneously (max 6 maps in grid)
- **`reproductor.php`**: Playback system for historical vehicle routes
- **`ver_mapa.php`**: Alert map view showing specific alert locations with route context

### 3. Directory Structure

**`/crud/`** - CRUD operations organized by entity:
- `alertas/` - Alert management (speed alerts, geofence alerts)
- `documentos/` - Vehicle document CRUD (SOAT, inspection certificates, permits)
- `recorrido/` - Route/trip history retrieval
- `ruta/` - Route management (save, update, delete routes)
- `users/` - User management
- `vehiculo/` - Vehicle management
- `viajes/` - Trip/journey management

**`/reportes/`** - Report generation:
- `alertas.php` - Alert reports with filters
- `recorrido.php` - Trip report interface
- `estado_conexion.php` - Connection status report
- `descargar.php` - Export functionality
- `fetchAndUpdateAlertas.php` - Real-time alert fetching

**`/procesos/`** - Backend data processing:
- `recibo.php` - Fetches current vehicle positions for map display
- `get_*.php` files - Various data retrieval endpoints

**`/scripts/`** - Client-side JavaScript:
- `maps.js` - Core Google Maps functionality, marker management, route drawing, layer toggling

**`/php/`** - Shared PHP utilities:
- `dbconnect.php` - Database connection
- `grifos.php` - Gas station locations

### 4. Key Database Tables

Based on the code, the main tables are:
- `users` - User accounts (id, email, password, name, nivel, estado, idruta)
- `tblvehiculo` - Vehicles (idvehiculo, padron, placa, idgps, idruta, estado, eliminado, tiene_datero, lat, lon)
- `tblrecorrido` - Route waypoints (idruta, sentido, latitud, longitud)
- Vehicle documents table (id, idvehiculo, tipo_documento, numero_documento, fecha_emision, fecha_vencimiento, observaciones, estado)
- GPS position history table (GPSPoint_lat, GPSPoint_lon, Speed, Timestamp_date, Timestamp_time, GPSPoint)

### 5. Route System

Routes are defined by:
- `idruta`: Route ID (e.g., 24, 25)
- `sentido`: Direction (1 = Ida/outbound, 2 = Vuelta/return)
- Routes are stored as ordered arrays of lat/lng waypoints in `tblrecorrido`
- Routes displayed as colored polylines on map:
  - Route 24 Ida: Blue
  - Route 24 Vuelta: Green
  - Route 25 Ida: Yellow
  - Route 25 Vuelta: Orange

Routes can be edited directly on the map using the edit mode toggle in `monitoreo.php`.

### 6. Real-time Updates

- Vehicle positions refresh every 10 seconds (configurable in `maps.js` via `refreshTimer`)
- AJAX polling to `procesos/recibo.php` fetches latest positions
- Markers show directional arrows based on vehicle heading
- Label colors indicate dispatch status and route assignment

### 7. Alert System

- Speed alerts, geofence violations tracked
- Alerts stored with timestamp, location, vehicle reference
- Real-time alert notifications in `index.php` (speech synthesis available)
- Alert modal accessed via "Alertas" button in navigation

### 8. Document Management

Vehicle documents tracked:
- Tarjeta de Propiedad (ownership card)
- SOAT (mandatory insurance)
- CITV (technical inspection certificate)
- Autorización de Circulación (circulation authorization)
- Permiso de Operación (operation permit)

Document states: vigente (valid), por vencer (expiring soon), vencido (expired)

## Common Development Commands

### Running the Application
This is a PHP application designed to run on XAMPP/UniServer:
- Place in web server document root (e.g., `C:\UniServerZ\www\mapeo\`)
- Access via `http://localhost/mapeo/`
- Ensure MySQL connection is accessible

### Database Queries
All database operations use mysqli with prepared statements or escaped strings via `mysqli_real_escape_string()`.

### Adding New Features

**To add a new report:**
1. Create PHP file in `/reportes/` directory
2. Include database connection: `include_once 'php/dbconnect.php'`
3. Add modal trigger in `index.php` navigation
4. Load content via AJAX in the modal

**To add a new CRUD entity:**
1. Create subdirectory in `/crud/` (e.g., `/crud/entity_name/`)
2. Implement: `get_list.php`, `get_item.php`, `add.php`, `edit.php`, `delete.php`
3. Return JSON responses for AJAX calls

**To modify routes:**
1. Routes are loaded from database via `crud/ruta/getroute.php`
2. Edit mode enabled via button in `monitoreo.php`
3. Changes saved via `crud/ruta/updateroute.php` (receives JSON polyline coordinates)

## Important Notes

### Security Considerations
- **Password hashing uses MD5**: This is insecure; migrate to `password_hash()` with bcrypt/argon2
- **SQL injection risk**: Some queries use direct variable interpolation; use prepared statements consistently
- **Exposed credentials**: Database credentials are in plain text in `php/dbconnect.php`
- **Session security**: Consider adding CSRF tokens for state-changing operations

### Google Maps API Key
- API key embedded in multiple files (exposed in HTML)
- Key: `AIzaSyAK9rvhahXGmNQs9KQs-gbx4etmqSiAewo`
- Consider moving to environment variable or server-side config

### Date/Time Handling
- Function `cambiaf_a_mysql()` converts dates to format: `Y/m/d/H:i:s`
- Timezone considerations may be needed for accurate GPS timestamp handling

### Code Style
- Primarily procedural PHP (not object-oriented)
- Mixed Spanish/English naming conventions
- Frontend uses jQuery for DOM manipulation and AJAX
- Materialize CSS provides UI components

### Browser Compatibility
- Requires modern browser with JavaScript enabled
- Speech synthesis API used for audio alerts (optional feature)
- Google Maps API requires HTTPS for production deployment

## Common Tasks

### Updating Vehicle Position Display Interval
Modify `refreshTimer` in `scripts/maps.js` (value in seconds)

### Adding New Alert Types
1. Define alert type in database
2. Add processing logic in `procesos/get_alertas.php` or `reportes/fetchAndUpdateAlertas.php`
3. Update alert display in `index.php` and `reportes/alertas.php`

### Customizing Map Appearance
Map styles defined in `scripts/maps.js` `iniciar()` function via `styles` property in `mapOptions`

### Modifying Route Colors
Update color definitions in `scripts/maps.js` in the `colors` object within `getRoute()` function

## Data Flow

1. **Vehicle GPS data** → External GPS system → Database tables (EventData, Device)
2. **Position requests** → `procesos/recibo.php` → Query latest positions → Return JSON
3. **Client map** → Parse JSON → Create/update markers → Display on Google Maps
4. **User interactions** → AJAX to `/crud/` endpoints → Update database → Return JSON status
5. **Reports** → User selects filters → AJAX to `/reportes/` → Query database → Display/export results

## Testing Approach

- Test CRUD operations through the web interface
- Verify map display with test GPS coordinates
- Check alert system with triggered events
- Validate document expiration logic with various dates
- Test route editing and persistence
- Verify user permissions based on `nivel` values
