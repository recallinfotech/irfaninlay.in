<?php

/**
 * Root front controller wrapper for shared hosting where DocumentRoot
 * points directly to the repository root (e.g. public_html/) instead of public/.
 */
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);

chdir(FCPATH);

require FCPATH . 'index.php';
