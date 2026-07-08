<?php

//common configuration
//include("common_config.php");

if (getenv('DB_HOST')) {
	define("EW_CONN_HOST", getenv('DB_HOST'), TRUE);
	define("EW_CONN_PORT", getenv('DB_PORT') ? intval(getenv('DB_PORT')) : 3306, TRUE);
	define("EW_CONN_USER", getenv('DB_USER') ?: "root", TRUE);
	define("EW_CONN_PASS", getenv('DB_PASS') ?: "root", TRUE);
	define("EW_CONN_DB", getenv('DB_NAME') ?: "praticheimmobiliaripm", TRUE);
	define("EW_SITE_URL", getenv('APP_URL') ?: "http://localhost:8000/", TRUE);
	define("EW_SITE_NAME", getenv('APP_NAME') ?: "SunProject", TRUE);
	define("EW_ABS_PATH", "/var/www/html", TRUE);
	define("EW_ABS_HOST", "127.0.0.1", TRUE);
	define("EW_SEPARATOR", "/", TRUE);
} else {
	// local giuseppe
	include('db_localhost.php');

	// server  digitalocean
	//include('db_vps_digital_ocean.php');
}


?>
