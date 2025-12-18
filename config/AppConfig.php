<?php
/**
 * =========================================
 * APP CONFIGURATION
 * =========================================
 * Environment  : Local (Laragon)
 * Project Path : http://localhost/seraart
 * Doc Root     : C:\laragon\www
 */

/**
 * BASE PATH
 * -----------------------------------------
 * Folder project berada di:
 * C:\laragon\www\seraart
 * Maka BASE_PATH = /seraart
 */
define('BASE_PATH', '/seraart');


/**
 * =========================================
 * TAX / PPN CONFIGURATION
 * =========================================
 */

/**
 * Aktifkan / Nonaktifkan PPN
 * true  = PPN aktif
 * false = tanpa PPN
 */
define('TAX_ENABLED', true);

/**
 * Tarif PPN
 * 0.11 = 11%
 * (sesuai regulasi terbaru)
 */
define('TAX_RATE', 0.11);
