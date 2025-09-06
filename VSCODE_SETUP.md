# VS Code PHP Development Setup

## ✅ Installed Extensions

### Core PHP Development
- **Intelephense** - Advanced PHP language server with autocomplete and error detection
- **PHP Debug** - Xdebug integration for debugging
- **PHP CS Fixer** - Code formatting and style fixing
- **PHP Namespace Resolver** - Automatic namespace management
- **PHP DocBlocker** - Automatic PHPDoc comment generation

### Database & Git
- **MySQL Client** - Database management and queries
- **GitLens** - Enhanced Git capabilities
- **Code Spell Checker** - Spell checking for code

### Productivity
- **Material Icon Theme** - Better file icons
- **Auto Rename Tag** - HTML/PHP template editing
- **Auto Close Tag** - Automatic tag closing
- **Dotenv** - Environment variable support

## 🔧 Configuration Files

### `.vscode/settings.json`
- PHP path configured for XAMPP
- Intelephense configured for CodeIgniter
- Auto-formatting enabled
- Search exclusions for system folders

### `.vscode/launch.json`
- Xdebug configuration for debugging
- Port 9003 (Xdebug 3.x)
- Path mappings for XAMPP

### `.vscode/extensions.json`
- Recommended extensions for team members

## 🚀 Next Steps

1. **Restart VS Code** to load all extensions
2. **Install PHP CS Fixer** (optional):
   ```bash
   composer global require friendsofphp/php-cs-fixer
   ```
3. **Configure Xdebug** in your `php.ini`:
   ```ini
   [xdebug]
   zend_extension=xdebug
   xdebug.mode=debug
   xdebug.start_with_request=yes
   xdebug.client_port=9003
   xdebug.client_host=127.0.0.1
   ```

## 🎯 Features Available

- **Syntax Highlighting** - Full PHP syntax support
- **IntelliSense** - Autocomplete for PHP functions and classes
- **Error Detection** - Real-time error checking
- **Code Formatting** - Automatic code formatting on save
- **Debugging** - Full debugging support with Xdebug
- **Database Integration** - MySQL client built-in
- **Git Integration** - Enhanced Git features
- **CodeIgniter Support** - Optimized for CodeIgniter framework

## 📝 Usage Tips

- Use `Ctrl+Shift+P` to access command palette
- `F5` to start debugging
- `Ctrl+Shift+F` to format code
- `Ctrl+Space` for autocomplete
- `F12` to go to definition

## 🔍 Troubleshooting

If Intelephense shows errors:
1. Check PHP path in settings
2. Restart VS Code
3. Reload the window (`Ctrl+Shift+P` → "Developer: Reload Window")

For debugging issues:
1. Verify Xdebug is installed and configured
2. Check port 9003 is not blocked
3. Ensure path mappings are correct 