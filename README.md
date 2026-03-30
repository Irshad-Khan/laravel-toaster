# Laravel Toaster

A simple and elegant toast notification system for Laravel applications that allows you to easily show toast notifications from backend to frontend with minimal effort.

## 🎯 Features

- **Easy to Use**: Simple API for creating toast notifications
- **Multiple Types**: Support for success, error, warning, and info toasts
- **Backend Integration**: Create toasts from controllers, services, or anywhere in your Laravel app
- **Frontend Ready**: Automatic JavaScript rendering with customizable styling
- **API Support**: Perfect for SPA and API-driven applications
- **Configurable**: Flexible configuration options
- **Developer Friendly**: Clean code with excellent DX (Developer Experience)
- **Laravel Best Practices**: Follows Laravel conventions and patterns

## 📦 Installation

Install the package via Composer:

```bash
composer require balouch/laravel-toaster
```

For Laravel versions that support auto-discovery (Laravel 5.5+), the service provider and facade will be automatically registered.

### Manual Registration (if needed)

If you're not using auto-discovery, register the service provider and facade in your `config/app.php`:

```php
// config/app.php

'providers' => [
    // ...
    Balouch\Toaster\ToasterServiceProvider::class,
],

'aliases' => [
    // ...
    'Toaster' => Balouch\Toaster\Facades\Toaster::class,
],
```

### Publish Configuration

Publish the configuration file to customize the package:

```bash
php artisan vendor:publish --tag="toaster-config"
```

### Publish Views (Optional)

If you want to customize the toast view:

```bash
php artisan vendor:publish --tag="toaster-views"
```

## 🚀 Quick Start

### 1. Include the Toast View

Add this to your main layout file (usually `resources/views/layouts/app.blade.php`) before the closing `</body>` tag:

```blade
@include('toaster::toast')
```

### 2. Create Toast Messages

In your controllers or anywhere in your application:

```php
use Balouch\Toaster\Facades\Toaster;

// Using the facade
Toaster::success('Operation completed successfully!');
Toaster::error('Something went wrong!');
Toaster::warning('Please check your input');
Toaster::info('Here is some useful information');

// Or using the helper function
toast()->success('User created successfully!');
toast()->error('Validation failed');
toast()->warning('Low disk space');
toast()->info('New update available');

// Or using the quick helper functions
toast_success('Saved successfully!');
toast_error('Failed to save');
toast_warning('Check your permissions');
toast_info('Processing complete');
```

### 3. Redirect or Return Response

The toasts will automatically appear on the next page load:

```php
public function store(Request $request)
{
    // Your logic here...
    
    toast_success('Data saved successfully!');
    return redirect()->back();
}
```

## 📖 Usage Examples

### Basic Usage

```php
// Success message
toast()->success('User created successfully!');

// Error message
toast()->error('Failed to create user');

// Warning message
toast()->warning('Please verify your email');

// Info message
toast()->info('Your profile has been updated');
```

### With Custom Options

```php
toast()->success('Operation completed!', [
    'timeout' => 5000,  // 5 seconds
    'position' => 'top-center'
]);
```

### Chaining Methods

```php
toast()
    ->success('First operation completed')
    ->warning('Please review the results')
    ->info('Additional information available');
```

### Validation Errors

```php
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'email' => 'required|email',
    ]);

    if ($validator->fails()) {
        toast()->validationErrors($validator);
        return redirect()->back();
    }

    toast_success('Data saved successfully!');
    return redirect()->route('dashboard');
}
```

### API Usage

For API endpoints or SPA applications:

```php
public function apiEndpoint(Request $request)
{
    // Your logic here...
    
    toast()->success('Data processed successfully!');
    
    return response()->json([
        'data' => $processedData,
        'toasts' => toast()->get()
    ]);
}
```

Or use the automatic API integration:

```php
// In your controller
toast_success('Operation completed!');
return response()->json(['data' => $result]);
```

The response will automatically include toasts if configured.

## ⚙️ Configuration

After publishing the config file, you can customize the behavior in `config/toaster.php`:

```php
return [
    'position' => 'top-right',        // Toast position
    'timeout' => 3000,               // Auto-hide timeout (ms)
    'animation' => 'fade',           // Animation type
    'debug' => false,                // Enable console logging
    'max_toasts' => 5,               // Maximum simultaneous toasts
    'auto_include' => false,         // Auto-include in views
    // ... other options
];
```

### Environment Variables

You can also configure using environment variables:

```env
TOASTER_POSITION=top-center
TOASTER_TIMEOUT=5000
TOASTER_ANIMATION=slide
TOASTER_DEBUG=true
TOASTER_MAX_TOASTS=3
```

### Available Positions

- `top-right`
- `top-left`
- `top-center`
- `bottom-right`
- `bottom-left`
- `bottom-center`

### Animation Types

- `fade`
- `slide`
- `zoom`
- `bounce`
- `flip`

## 🎨 Frontend Integration

### Basic JavaScript

The package automatically creates a global `window.TOASTS` array and `window.TOASTER_CONFIG` object:

```javascript
// Access toasts in your JavaScript
console.log(window.TOASTS); // Array of toast objects
console.log(window.TOASTER_CONFIG); // Configuration object

// Manual rendering
window.renderToasts();
```

### Custom Toast Implementation

You can easily integrate with popular toast libraries:

#### Toastr.js Integration

```javascript
// Include Toastr.js in your project
// Then replace the renderToasts function:

function renderToasts() {
    const toasts = window.TOASTS || [];
    
    toasts.forEach(function(toast) {
        toastr[toast.type](toast.message, '', toast.options);
    });
    
    window.TOASTS = [];
}
```

#### SweetAlert2 Integration

```javascript
function renderToasts() {
    const toasts = window.TOASTS || [];
    
    toasts.forEach(function(toast) {
        const Swal = require('sweetalert2');
        
        Swal.mixin({
            toast: true,
            position: toast.options.position || 'top-end',
            showConfirmButton: false,
            timer: toast.options.timeout || 3000,
            timerProgressBar: true,
        }).fire({
            icon: toast.type,
            title: toast.message
        });
    });
    
    window.TOASTS = [];
}
```

### CSS Styling

If you want to use the built-in CSS toasts, uncomment the CSS section in the view file or add your own styles:

```css
.toaster-toast {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    position: fixed;
    padding: 12px 16px;
    border-radius: 4px;
    color: white;
    font-weight: 500;
    z-index: 9999;
    min-width: 300px;
    max-width: 500px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    opacity: 0;
    transform: translateY(-20px);
    transition: all 0.3s ease;
}

.toaster-close {
    background: none;
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
    padding: 0;
    margin-left: 12px;
    opacity: 0.8;
}

.toaster-close:hover {
    opacity: 1;
}
```

## 🔧 Advanced Usage

### Custom Toast Service

You can extend the Toaster service for custom functionality:

```php
use Balouch\Toaster\Services\Toaster as BaseToaster;

class CustomToaster extends BaseToaster
{
    public function custom($message, array $options = [])
    {
        return $this->addToast('custom', $message, $options);
    }
}
```

### Conditional Toasts

```php
if ($user->isAdmin()) {
    toast()->info('Admin access granted');
}

if ($result->hasWarnings()) {
    toast()->warning('Some warnings were generated');
}
```

### Batch Operations

```php
foreach ($items as $item) {
    try {
        $this->processItem($item);
        toast()->success("Processed: {$item->name}");
    } catch (Exception $e) {
        toast()->error("Failed: {$item->name}");
    }
}
```

## 🧪 Testing

The package includes comprehensive tests. Run them with:

```bash
composer test
```

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📋 Roadmap

- [ ] Add more animation types
- [ ] Include Vue.js component
- [ ] Add React component
- [ ] Toast queue management
- [ ] Sound notifications
- [ ] Progress bar toasts
- [ ] Modal toasts
- [ ] RTL support

## 📄 License

This package is open-sourced software licensed under the [MIT license](LICENSE).

## 🙏 Credits

- [Balouch](https://github.com/balouch) - Author
- Inspired by various toast notification libraries and Laravel best practices

## 🔗 Links

- [Packagist](https://packagist.org/packages/balouch/laravel-toaster)
- [GitHub](https://github.com/balouch/laravel-toaster)
- [Issues](https://github.com/balouch/laravel-toaster/issues)

## 💡 Tips & Best Practices

1. **Use descriptive messages**: Make your toast messages clear and concise
2. **Don't overuse**: Too many toasts can be annoying to users
3. **Choose appropriate types**: Use success for positive actions, error for failures, warning for cautions, and info for neutral messages
4. **Consider timeout**: Longer messages might need more time to read
5. **Test thoroughly**: Ensure toasts work correctly with redirects and AJAX requests
6. **Mobile-friendly**: Test on mobile devices for optimal positioning

## 🆘 Support

If you encounter any issues or have questions:

1. Check the [GitHub Issues](https://github.com/balouch/laravel-toaster/issues)
2. Create a new issue with detailed information
3. Include your Laravel version and package version
4. Provide code examples when possible

---

**Made with ❤️ for the Laravel community**
