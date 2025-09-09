# WARP.md

This file provides guidance to WARP (warp.dev) when working with code in this repository.

## Project Overview

This is a **KSB Customer Suite** - a Joomla-based web application with a React frontend. The project consists of:

- **Main Joomla site** (`/public`): Full Joomla 5.1 installation with customer suite functionality
- **KSB Component** (`/KsbComponent`): Custom Joomla component with React frontend integration
- **Docker environment**: Local development using Docker Compose with Joomla + MySQL

## Architecture

### Hybrid PHP/React Architecture
- **Backend**: Joomla 5.1 with custom PHP component (`com_ksbcomponent`)
- **Frontend**: React 19 + TypeScript applications that load into specific Joomla views
- **Data Layer**: Direct SQL queries to Infor database systems via PDO
- **Notifications**: Knock.app integration for real-time notifications

### React Applications (Applets)
The React code is organized into separate "applets" that correspond to different Joomla views:
- `sn-lookup` → Serial number lookup functionality  
- `projects` → Project management hub
- `order-status` → Order tracking and status updates
- `inventory` → Inventory management (KSB-X system)
- `notifications` → Notification management interface
- `user-approval` → User approval workflows

### Component Structure
```
KsbComponent/
├── components/com_ksbcomponent/     # Main Joomla component (PHP)
│   ├── controllers/                 # API endpoints (JSON responses)
│   ├── models/                     # Data models and database logic
│   ├── views/                      # Joomla view templates
│   └── utils/                      # Utility classes and helpers
├── react-frontend/                 # React TypeScript applications
│   └── src/                        
│       ├── {applet-name}/          # Each applet is self-contained
│       ├── hooks/                  # Shared React hooks
│       ├── utils/                  # Shared utilities
│       └── types/                  # TypeScript definitions
├── plugin/                         # Joomla plugin for script injection
├── modules/                        # Joomla module for notifications
└── administrator/                  # Joomla backend admin interface
```

## Development Environment Setup

### Prerequisites
- Node.js v23.7.0+
- PHP 8.2+ with Composer
- Docker & Docker Compose
- SSH access to ksbusa-sql01 (for database queries)

### Initial Setup
```bash
# Start local Joomla environment
docker-compose up -d

# Install PHP dependencies
cd KsbComponent/components/com_ksbcomponent
composer install

# Install Node dependencies and start development server
cd ../../react-frontend
npm install
npm run start  # Runs webpack dev server on localhost:3000
```

The React dev server proxies to `localhost:8081` (local Joomla) for all non-webpack assets.

### Alternative: Proxy to Dev Site
For development without local Joomla setup:
```bash
cd KsbComponent/react-frontend
NODE_TLS_REJECT_UNAUTHORIZED=0 npm run start
# Modify webpack.config.js target to https://customer-suite-dev.ksbusa.com/
```

## Common Development Commands

### Building & Packaging
```bash
# Build complete Joomla package
cd KsbComponent
./build.sh  # Creates pkg_ksbpackage.zip

# Build just the React frontend
cd react-frontend
npm run build  # Or: npx webpack
```

### Testing
```bash
cd KsbComponent/react-frontend

# Run Playwright E2E tests  
npx playwright test

# Install test dependencies
npx playwright install
```

### Code Quality
```bash
cd KsbComponent/react-frontend

# Format code with Prettier
npx prettier --write .

# Prettier runs automatically on git commits via husky
```

### Deployment
```bash
# Deploy to dev environment (requires SSH tunnel to ksbinc-extwebs)
cd KsbComponent
./upload-to-dev.sh

# Manual upload
./build.sh
# Then upload pkg_ksbpackage.zip via Joomla admin: System → Extensions
```

## Key Development Patterns

### React-Joomla Integration
- React apps mount to `#joomla-react-root` div
- Joomla view determines which React applet loads via `window.Joomla.getOptions()`
- API calls go through Joomla controllers ending in `.json.php`

### Database Access
- Direct PDO connections to Infor database systems
- Connection configured in Joomla Global Configuration → KsbComponent
- SQL templates stored in `KsbSqlTemplates/` directory

### Error Handling
- Sentry integration for React error tracking
- Whoops pretty error pages in PHP debug mode
- Custom error filtering for known browser extension issues

## Configuration Requirements

After first installation:
1. **System → Global Configuration → KsbComponent**: Configure Infor DB connection
2. **System → Plugins**: Enable `plg_ksbreactscriptInjects` 
3. **Content → Site Modules**: Enable `Notifications Module`
4. Set Knock API credentials for notifications functionality

## File Structure Notes

- `public/` contains the full Joomla installation and should generally not be modified directly
- React development happens in `KsbComponent/react-frontend/src/`
- PHP backend development in `KsbComponent/components/com_ksbcomponent/`
- All changes require building and installing the component package to see them in Joomla

<citations>
  <document>
      <document_type>WARP_DOCUMENTATION</document_type>
      <document_id>getting-started/quickstart-guide/coding-in-warp</document_id>
  </document>
</citations>
