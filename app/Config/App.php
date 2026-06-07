<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    /*
    |--------------------------------------------------------------------------
    | Base Site URL
    |--------------------------------------------------------------------------
    */
    public string $baseURL = 'http://localhost/desa_airasam/public/';

    /*
    |--------------------------------------------------------------------------
    | Allowed Hostnames
    |--------------------------------------------------------------------------
    |
    | INI YANG TADI KURANG (WAJIB ADA)
    */
    public array $allowedHostnames = [];

    /*
    |--------------------------------------------------------------------------
    | Index File
    |--------------------------------------------------------------------------
    */
    public string $indexPage = 'index.php';

    /*
    |--------------------------------------------------------------------------
    | URI PROTOCOL
    |--------------------------------------------------------------------------
    */
    public string $uriProtocol = 'REQUEST_URI';

    /*
    |--------------------------------------------------------------------------
    | Default Locale
    |--------------------------------------------------------------------------
    */
    public string $defaultLocale = 'en';

    /*
    |--------------------------------------------------------------------------
    | Negotiate Locale
    |--------------------------------------------------------------------------
    */
    public bool $negotiateLocale = false;

    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    */
    public array $supportedLocales = ['en'];

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Settingan Waktu Indonesia Barat
    */
    public string $appTimezone = 'Asia/Jakarta';

    /*
    |--------------------------------------------------------------------------
    | Character Encoding
    |--------------------------------------------------------------------------
    */
    public string $charset = 'UTF-8';

    /*
    |--------------------------------------------------------------------------
    | URI Strings
    |--------------------------------------------------------------------------
    */
    public bool $forceGlobalSecureRequests = false;

    /*
    |--------------------------------------------------------------------------
    | Session Variables
    |--------------------------------------------------------------------------
    */
    public string $sessionDriver            = 'CodeIgniter\Session\Handlers\FileHandler';
    public string $sessionCookieName        = 'ci_session';
    public int    $sessionExpiration        = 7200;
    public string $sessionSavePath          = WRITEPATH . 'session';
    public bool   $sessionMatchIP           = false;
    public int    $sessionTimeToUpdate      = 300;
    public bool   $sessionRegenerateDestroy = false;

    /*
    |--------------------------------------------------------------------------
    | Cookie Settings
    |--------------------------------------------------------------------------
    */
    public string $cookiePrefix   = '';
    public string $cookieDomain   = '';
    public string $cookiePath     = '/';
    public bool   $cookieSecure   = false;
    public bool   $cookieHTTPOnly = true;
    public ?string $cookieSameSite = 'Lax';

    /*
    |--------------------------------------------------------------------------
    | Proxy IPs
    |--------------------------------------------------------------------------
    */
    public array $proxyIPs = [];

    /*
    |--------------------------------------------------------------------------
    | CSRF Token Settings
    |--------------------------------------------------------------------------
    */
    public bool   $CSRFProtection  = false;
    public string $CSRFTokenName   = 'csrf_test_name';
    public string $CSRFCookieName  = 'csrf_cookie_name';
    public int    $CSRFExpire      = 7200;
    public bool   $CSRFRegenerate  = true;
    public array  $CSRFExcludeURIs = [];
    public bool   $CSRFRedirect    = true;
    public string $CSRFSameSite    = 'Lax';

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    */
    public bool $CSPEnabled = false;
}