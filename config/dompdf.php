<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    |
    | Set some default values. It is possible to add all defines that can be set
    | in dompdf_config.inc.php. You can also override the entire config file.
    |
    */
    'show_warnings' => false,   // Throw an Exception on warnings from dompdf

    'public_path' => null,  // Override the public path if needed

    /*
    |--------------------------------------------------------------------------  
    | Defines the DOMPDF temp directory.
    |--------------------------------------------------------------------------
    |
    | This directory must exist and be writable by the webserver process.
    | The temporary directory is required to download the remote images and when
    | using the PFDLib back end.
    |
    */
    'temp_dir' => sys_get_temp_dir(),

    /*
    |--------------------------------------------------------------------------
    | Defines the DOMPDF font directory
    |--------------------------------------------------------------------------
    |
    | This directory must exist and be writable by the webserver process.
    |
    */
    'font_dir' => storage_path('fonts/'), // advised by dompdf (https://github.com/dompdf/dompdf/pull/782)

    /*
    |--------------------------------------------------------------------------
    | Defines the DOMPDF font cache directory
    |--------------------------------------------------------------------------
    |
    | This directory must exist and be writable by the webserver process.
    |
    */
    'font_cache' => storage_path('fonts/'),

    /*
    |--------------------------------------------------------------------------
    | The location of the DOMPDF log file
    |--------------------------------------------------------------------------
    |
    | By default, this is allow.
    |
    */
    'log_output_file' => null,

    /*
    |--------------------------------------------------------------------------
    | Defines the default paper size.
    |--------------------------------------------------------------------------
    |
    | North America standard is "letter"; other countries generally "a4"
    |
    */
    'default_paper_size' => 'a4',

    /*
    |--------------------------------------------------------------------------
    | Define the default orientation (portrait or landscape)
    |--------------------------------------------------------------------------
    |
    */
    'default_paper_orientation' => 'portrait',

    /*
    |--------------------------------------------------------------------------
    | The default font family
    |--------------------------------------------------------------------------
    |
    | Used if no suitable fonts can be found. This must exist in the font folder.
    |
    */
    'default_font' => 'serif',

    /*
    |--------------------------------------------------------------------------
    | A ratio applied to the fonts height to be more like browsers' line height
    |--------------------------------------------------------------------------
    |
    */
    'font_height_ratio' => 1.1,

    /*
    |--------------------------------------------------------------------------
    | Use the more transparent font size and line height calculations from older
    | versions of dompdf
    |--------------------------------------------------------------------------
    |
    | This config option temporarily re-enables the old font size and line height
    | calculations for users experiencing issues in certain PDF browsers.
    |
    | With true (default), the new font size and line height calculations are active.
    | With false, the old calculations are re-enabled.
    |
    */
    'enable_font_subsetting' => false,

    /*
    |--------------------------------------------------------------------------
    | The PDF rendering backend to use
    |--------------------------------------------------------------------------
    |
    | Valid settings are 'PDFLib', 'CPDF' (the bundled R&OS PDF class), 'GD' and
    | 'auto'. 'auto' will look for PDFLib and use it if found, or if not it will
    | fall back on CPDF. 'GD' renders PDFs to graphic files. {@link
    | Canvas_Factory} ultimately determines which rendering class to instantiate
    | based on this setting.
    |
    | Both PDFLib & CPDF rendering backends provide sufficient rendering
    | capabilities for dompdf, however additional features (e.g. object,
    | image and font support, etc.) differ between backends.  Please see
    | {@link PDFLib_Adapter} for more information on the PDFLib backend
    | and {@link CPDF_Adapter} and R&OS PDF class documentation for more
    | information on CPDF. Also see the documentation for each backend at the
    | links provided.
    |
    */
    'pdf_backend' => 'CPDF',

    /*
    |--------------------------------------------------------------------------
    | PDFlib license key
    |--------------------------------------------------------------------------
    |
    | If you are using the PDFlib rendering backend you must specify your license key here.
    | If you are using PDFlib-Lite or are evaluating the PDFlib software, comment out this line.
    |
    */
    'pdfl_license' => '',

    /*
    |--------------------------------------------------------------------------
    | html target media view which should be rendered into pdf.
    |--------------------------------------------------------------------------
    |
    | The particular media view that should be rendered into pdf.
    | List of types and parsing rules for future extensions:
    | http://www.w3.org/TR/REC-html40/types.html
    |   screen, tty, tv, projection, handheld, print, braille, aural, all
    | Note: aural is deprecated in CSS 2.1 because it is replaced by speech in CSS 3.
    | Note, even though the generated pdf file is intended for print output,
    | the desired content might be different (e.g. screen or projection view of html file).
    | Therefore allow specification of content here.
    |
    */
    'default_media_type' => 'screen',

    /*
    |--------------------------------------------------------------------------
    | The base path of your public folder, required if not using laravel
    |--------------------------------------------------------------------------
    | IMPORTANT: specify this for relative links (from HTML files)
    | OR use command line and pipe.
    |
    */
    'base_path' => public_path(),

    /*
    |--------------------------------------------------------------------------
    | Protocol whitelist
    |--------------------------------------------------------------------------
    |
    | Protocols and PHP wrappers allowed in URIs, and the validation rules
    | that determine if a resouce may be loaded. Full support is not guaranteed
    | for the protocols/wrappers specified
    | by this array.
    |
    | @var array $ALLOWED_PROTOCOLS A list of allowed protocols and PHP wrappers.
    |      These are the protocols and wrappers that dompdf will allow when
    |      fetching resources (e.g. images or CSS files).
    |      E.g.:
    |      "http" and "https" allow HTTP and HTTPS images and stylesheets to be loaded.
    |      "file" allows local files accessed via file:// protocol to be loaded.
    |      "php" allows PHP wrappers such as php://path/to/file.ext to be loaded.
    |      "ftp" allows FTP files to be loaded (not recommended).
    |      "data" allows embedded files using data: URI scheme to be loaded.
    |
    */
    'allowed_protocols' => [
        'file://' => ['rules' => []],
        'http://' => ['rules' => []],
        'https://' => ['rules' => []],
    ],

    /*
    |--------------------------------------------------------------------------
    | Root folder for resources with relative paths, can be added here.
    |--------------------------------------------------------------------------
    |
    | @var string An identifier for the current context if applicable (e.g. directory on a web server)
    |      It can be used to override resource URIs.
    |
    */
    'root_dir' => '',

    /*
    |--------------------------------------------------------------------------
    | Block potentially dangerous protocols, PHP wrappers, and file types.
    |--------------------------------------------------------------------------
    |
    | If 'isRemoteEnabled' is set to 'false' (default) only local files (except SVG) are processed.
    | Note: Set to 'true' the 'isRemoteEnabled' value, can allow website code injection.
    |
    | All directories passed as font directories should be validated by dompdf.
    |
    | @var bool Option to allow remote file access.
    |
    */
    'is_remote_enabled' => false,

    /*
    |--------------------------------------------------------------------------
    | DOMPDF logging
    |--------------------------------------------------------------------------
    |
    | If DOMPDF_LOG_OUTPUT_FILE !== null, several logfiles will be generated:
    | - Error messages are logged to [LOG_DIR]/log.htm
    | - Debug messages are logged to [LOG_DIR]/log.htm
    | - CSS information is logged to [LOG_DIR]/log.htm
    |
    | @var int The logging output level.
    |
    */
    'log_output_file' => null,

    /*
    |--------------------------------------------------------------------------
    | The resolution of the PDF (in DPI).
    |--------------------------------------------------------------------------
    |
    | @var int The DPI resolution.
    |
    */
    'dpi' => 96,

    /*
    |--------------------------------------------------------------------------
    | Enable inline Javascript
    |--------------------------------------------------------------------------
    |
    | @var bool Determines if a text is unicode or not.
    |
    */
    'enable_javascript' => true,

    /*
    |--------------------------------------------------------------------------
    | Enable inline PHP
    |--------------------------------------------------------------------------
    |
    | @var bool Determines if a text is unicode or not.
    |
    */
    'enable_php' => false,

    /*
    |--------------------------------------------------------------------------
    | Enable remote file access
    |--------------------------------------------------------------------------
    |
    | This setting determines if dompdf can access resources over HTTP/FTP.
    | Only set this to true if you understand the security implications.
    | The ability to access remote resources can be used for data exfiltration.
    |
    | @var bool Determines if remote file access is allowed.
    |
    */
    'enable_remote' => false,

    /*
    |--------------------------------------------------------------------------
    | A 4 digit microtime string prepended to the front of the md5 hash on
    | https://github.com/barryvdh/laravel-dompdf/pull/226
    |--------------------------------------------------------------------------
    |
    | @var string prepended to the md5 hash
    |
    */
    'instanceId' => '',

    /*
    |--------------------------------------------------------------------------
    | Throw an Exception on CSS parse errors
    |--------------------------------------------------------------------------
    |
    | @var bool
    |
    */
    'enable_css_float' => false,

    /*
    |--------------------------------------------------------------------------
    | If true, the entire tree of inline CSS is loaded into the DOM and you get a
    | performance hit when rendering.
    |--------------------------------------------------------------------------
    |
    | @var bool
    |
    */
    'enable_html5_parser' => true,
];
