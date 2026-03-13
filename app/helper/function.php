<?php 

/**
 * Redirect user to a specific path
 * 
 * @param string $path
 * @return void
 */
function redirect(string $path): void {
    header("Location:" . BASEURL . $path);
    exit;
}