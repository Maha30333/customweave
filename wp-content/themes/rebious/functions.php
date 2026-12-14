<?php
/**
 * Rebious Theme Functions and Definitions.
 * 
 * This file strictly serves as the bootstrapper for the OOP architecture.
 * No business logic, hooks, or configurations belong here.
 *
 * @package Rebious
 */

// Fierce Security: Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Require the Autoloader directly.
require_once get_template_directory() . '/app/Utils/Autoloader.php';

// Register the Autoloader.
\Rebious\Utils\Autoloader::register();

// Ignite the core bootloader.
\Rebious\Bootloader::init();
