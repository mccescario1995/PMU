# PMU Pasacao - Fish Port Operations Management System

A web-based fish port operations management system with revenue forecasting for the Port Management Unit (PMU) of Pasacao, Camarines Sur.

## Project Structure

- PMUAPI/ - Laravel 13 backend (PHP)
- PMUUI/ - Nuxt 3 frontend (Vue 3)
- PMUML/ - Flask ML service (Python)

## Features

### 1. Transaction Management
- Records fish unloading, fee assessment, and collection
- Stakeholder management (buyers, brokers, renters)
- Fee type catalog (unloading, weighing, storage, etc.)
- Per-fee-type Excel reports

### 2. Inventory Management
- Tracks port resources (equipment, materials, supplies)
- Stock change logs with audit trail
- Low-stock alerts on dashboard
- Add/deduct stock and price updates per item

### 3. Inventory Planning
- Stock level recommendations based on SARIMA revenue forecasts
- Peak season (January–June) vs off-peak season (July–December) classification
- Category-based stock thresholds (Equipment 80%, Office Supplies 60%, Materials 40%)
- Budget guidance with peak/off-peak revenue allocation
- Low-stock alerts and restock recommendations
- Minimum stock level management
- Month/year filtered forecast overview

### 4. Revenue Forecasting
- ARIMA, SARIMA, and Linear Regression models
- Data-driven peak/off-peak classification
- Weather integration (temperature, rainfall, wind)
- Scheduled daily feature building and forecast generation
- One-click forecast generation from dashboard
- Per-model forecast comparison and training

### 5. Weather Integration
- Daily weather records (temperature, rainfall, wind speed)
- Weather backfill and sync from Open-Meteo
- Weather–revenue correlation analysis on dashboard

### 6. Reporting
- Daily, monthly, and annual reports (JSON, Excel, PDF)
- Per-fee-type transaction detail reports (Excel)

### 7. Dashboard
- Today's revenue, monthly and yearly revenue
- Transaction count, active stakeholders, low-stock count
- Latest weather, revenue trend, revenue breakdown, inventory summary

### 8. Administration
- User, role, and permission management (spatie/laravel-permission)
- Stakeholder and stakeholder-type CRUD
- Fee type and status management
- Application settings
- Audit logs

## Quick Start

### Backend
cd PMUAPI
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan ml:build-features

### Frontend
cd PMUUI
npm install
npm run build

### ML Service
cd PMUML
pip install -r requirements.txt
python src/web.py

## Key Commands

- php artisan ml:build-features - Build transaction_revenue and features tables
- php artisan forecast:seed --days=30 --model=sarima - Generate forecast
- php artisan schedule:run - Run scheduled tasks

## API Routes (Backend, prefixed with /api/v1)

### Authentication
- POST /auth/login - Login
- POST /auth/forgot-password - Forgot password
- POST /auth/reset-password - Reset password
- POST /auth/logout - Logout
- GET /auth/me - Current user
- POST /auth/profile-picture - Upload profile picture
- PUT /auth/profile - Update profile

### Roles
- GET /roles - List roles (can: view roles)
- POST /roles - Create role (can: create roles)
- GET /roles/{role} - Show role (can: view roles)
- PUT /roles/{role} - Update role (can: edit roles)
- DELETE /roles/{role} - Delete role (can: delete roles)
- GET /permissions - List permissions (can: view roles)

### Users
- GET /users - List users (can: view users)
- POST /users - Create user (can: create users)
- GET /users/{user} - Show user (can: view users)
- PUT /users/{user} - Update user (can: edit users)
- DELETE /users/{user} - Delete user (can: delete users)

### Stakeholders
- GET /stakeholders - List stakeholders (can: view stakeholders)
- POST /stakeholders - Create stakeholder (can: create stakeholders)
- GET /stakeholders/{stakeholder} - Show stakeholder (can: view stakeholders)
- PUT /stakeholders/{stakeholder} - Update stakeholder (can: edit stakeholders)
- DELETE /stakeholders/{stakeholder} - Delete stakeholder (can: delete stakeholders)
- GET /check-or-availability - Check stakeholder availability

### Stakeholder Types
- GET /stakeholder-types - List stakeholder types (can: view stakeholder types)
- POST /stakeholder-types - Create stakeholder type (can: create stakeholder types)
- GET /stakeholder-types/{stakeholder_type} - Show stakeholder type (can: view stakeholder types)
- PUT /stakeholder-types/{stakeholder_type} - Update stakeholder type (can: edit stakeholder types)
- DELETE /stakeholder-types/{stakeholder_type} - Delete stakeholder type (can: delete stakeholder types)

### Fee Types / Settings / Statuses
- GET /fee-types - List fee types (can: view fee types)
- POST /fee-types - Create fee type (can: create fee types)
- GET /fee-types/{fee_type} - Show fee type (can: view fee types)
- PUT /fee-types/{fee_type} - Update fee type (can: edit fee types)
- DELETE /fee-types/{fee_type} - Delete fee type (can: delete fee types)
- GET /fee-types/{fee_type}/can-delete - Check if fee type can be deleted (can: delete fee types)

- GET /settings - List settings (can: view settings)
- POST /settings - Create setting (can: create settings)
- GET /settings/{setting} - Show setting (can: view settings)
- PUT /settings/{setting} - Update setting (can: edit settings)
- DELETE /settings/{setting} - Delete setting (can: delete settings)

- GET /statuses - List statuses (can: view statuses)
- POST /statuses - Create status (can: create statuses)
- GET /statuses/{status} - Show status (can: view statuses)
- PUT /statuses/{status} - Update status (can: edit statuses)
- DELETE /statuses/{status} - Delete status (can: delete statuses)

### Transactions
- GET /transactions - List transactions (can: view transactions)
- POST /transactions - Create transaction (can: create transactions)
- GET /transactions/{transaction} - Show transaction (can: view transactions)
- PUT /transactions/{transaction} - Update transaction (can: edit transactions)
- DELETE /transactions/{transaction} - Delete transaction (can: delete transactions)

### Transaction Revenue (ML/Forecasting)
- GET /transaction-revenue - List revenue records
- GET /transaction-revenue/{date} - Show revenue record by date
- GET /transaction-revenue-features - List feature records
- GET /transaction-revenue-features/{date} - Show feature record by date

### Inventory
- GET /inventory/items - List inventory items (can: view inventory)
- POST /inventory/items - Create inventory item (can: create inventory)
- GET /inventory/items/{item} - Show inventory item (can: view inventory)
- POST /inventory/items/{item}/update - Update inventory item (can: edit inventory)
- DELETE /inventory/items/{item} - Delete inventory item (can: delete inventory)
- GET /inventory/items/{item}/price - Get item price (can: view inventory)
- POST /inventory/items/{item}/price - Update item price (can: edit inventory)
- GET /inventory/items/{item}/logs - Get item stock logs (can: view inventory)
- POST /inventory/items/{item}/add-stock - Add stock (can: edit inventory)
- POST /inventory/items/{item}/deduct-stock - Deduct stock (can: edit inventory)
- GET /inventory/logs - List all stock logs (can: view inventory)

### Inventory Planning
- GET /inventory/planning - Inventory planning overview (can: view inventory planning)
- GET /inventory/planning/view - Detailed planning view (items, forecasts, low stock)
- PUT/POST /inventory/planning/items/{item}/minimum-stock - Update item minimum stock (can: edit inventory)

### Weather
- GET /weather/forecast - Weather forecast (read-only, authenticated)
- GET /weather - List weather records
- GET /weather/{weather} - Show weather record
- POST /weather - Create weather record (can: create weather)
- PUT /weather/{weather} - Update weather record (can: edit weather)
- DELETE /weather/{weather} - Delete weather record (can: delete weather)

### Forecasting
- GET /forecasts - List all forecasts
- GET /forecasts/table - Forecast table data
- GET /forecasts/chart - Forecast chart data
- GET /forecasts/{forecast} - Show forecast (can: view forecasts)
- PUT /forecasts/{forecast} - Update forecast (can: edit forecasts)
- DELETE /forecasts/{forecast} - Delete forecast (can: delete forecasts)
- POST /forecasts/generate - Generate forecast
- GET /forecasts/model/arima - List ARIMA forecasts
- GET /forecasts/model/sarima - List SARIMA forecasts
- GET /forecasts/model/linear-regression - List LR forecasts
- POST /forecasts/train/arima - Train ARIMA model
- POST /forecasts/train/sarima - Train SARIMA model
- POST /forecasts/train/linear-regression - Train LR model
- POST /forecasts/run-model - Run forecast model (public)

### Dashboard
- GET /dashboard - Dashboard overview (can: view dashboard)
- GET /dashboard/revenue-trend - Revenue trend (can: view dashboard)
- GET /dashboard/revenue-breakdown - Revenue breakdown by fee type (can: view dashboard)
- GET /dashboard/inventory-summary - Inventory summary (can: view dashboard)
- GET /dashboard/reports/transaction/xlsx - Export transaction report Excel (can: view dashboard)

### Reports
- GET /reports/daily - Daily report (can: view reports)
- GET /reports/daily/excel - Daily report Excel (can: view reports)
- GET /reports/daily/pdf - Daily report PDF (can: view reports)
- GET /reports/daily/xlsx - Daily report XLSX (can: view reports)
- GET /reports/monthly - Monthly report (can: view reports)
- GET /reports/annual - Annual report (can: view reports)
- GET /reports/monthly/pdf - Monthly report PDF (can: view reports)
- GET /reports/monthly/excel - Monthly report Excel (can: view reports)
- GET /reports/monthly/xlsx - Monthly report XLSX (can: view reports)
- GET /reports/annual/excel - Annual report Excel (can: view reports)
- GET /reports/annual/xlsx - Annual report XLSX (can: view reports)
- GET /reports/annual/pdf - Annual report PDF (can: view reports)
- GET /reports/transaction - Per-fee-type transaction report (can: view reports)
- GET /reports/transaction/xlsx - Per-fee-type transaction report Excel (can: view reports)

### Audit Logs
- GET /audit-logs - List audit logs (can: view audit logs)
- GET /audit-logs/{auditLog} - Show audit log (can: view audit logs)

### Health
- GET /health - API health check

## ML Service Endpoints (PMUML, Flask)

- GET /health - Service health check
- POST /forecast - Train and forecast (model, days, post_to_api)
- GET /forecast - Forecast with query params
- POST /train - Train all models (arima, sarima, linear_regression)
- GET /train - Train all models with query params
- POST /weather/backfill - Backfill weather for historical dates
- POST /weather/sync - Sync weather for a specific date
- GET /weather/status - Weather backfill/cache status
- GET /v1/reports/transaction/xlsx - Export transaction report Excel (daily/monthly/yearly)
- GET /predict/all - Predict with all models
- POST /predict/all - Predict with all models
- GET /predict/{model_name} - Predict with a single model
- POST /predict/{model_name} - Predict with a single model
- GET /debug/mysql-connection - Debug MySQL connection
- GET /debug/network - Debug network connectivity

## Database Tables

### Core Tables
- users - System users (port manager, statistician)
- stakeholders - Buyers, brokers, renters
- stakeholder_types - Stakeholder categories
- fee_types - Fee catalog (unloading, weighing, etc.)
- transactions - One row per transaction
- transaction_items - One row per fee charged per transaction
- inventory_items - Port resources
- inventory_logs - Stock change history
- revenue_histories - Daily revenue totals
- weather_data - Daily weather records

### Forecasting Tables
- transaction_revenue - Combined revenue + weather + date features (append-only)
- transaction_revenue_features - Lag and rolling features (regenerated)
- revenue_forecasts - General forecasts
- revenue_forecasts_arima - ARIMA-specific forecasts
- revenue_forecasts_sarima - SARIMA-specific forecasts
- revenue_forecasts_linear_regression - Linear Regression forecasts

## Roles and Permissions

- Port Manager: View dashboard, forecasts, inventory; trigger forecasts
- Statistician: Create/edit transactions, stakeholders, inventory, fee types
- Permissions enforced via spatie/laravel-permission

## Environment Variables

### ML Service (PMUML/.env)
- PMU_API_URL - PMU API base URL (default: https://pmu-pasacao.com/api)
- PMU_API_TOKEN - PMU API auth token
- PMUML_SERVICE_SECRET - ML service secret
- MODEL_VERSION - Model version tag (default: arima-v1)
- HOSTINGER_DB_HOST - MySQL host (default: srv1041.hstgr.io)
- HOSTINGER_DB_USER - MySQL user
- HOSTINGER_DB_PASS - MySQL password
- HOSTINGER_DB_NAME - MySQL database name
- HOSTINGER_DB_PORT - MySQL port (default: 3306)
- PORT - ML service port (default: 5000)
- FORECAST_DAYS - Forecast horizon in days (default: 30)
- LATITUDE - Port latitude (default: 13.5049)
- LONGITUDE - Port longitude (default: 123.0434)

## Scope and Limitations

- Web-only, office-based operations
- Physical transactions recorded manually by statistician
- No real-time physical tracking
- No automated procurement or supplier management
- No mobile app or hardware integration
- No external government system integration
- Forecasts are estimates for planning, not guaranteed predictions
