<?php

use Illuminate\Support\Facades\Hash;
use Firebase\JWT\JWT;

function slugify($string) {

    // Replaces all spaces with hyphens
    $string = str_replace(' ', '-', $string);

    // Replace accent characters
    $fromto = array('à'=>'a', 'À'=>'a', 'â'=>'a', 'Â'=>'a', 'á'=>'a', 'Á'=>'a', 'å'=>'a', 'Å'=>'a', 'ä'=>'a', 'Ä'=>'a', 'è'=>'e', 'È'=>'e', 'é'=>'e', 'É'=>'e', 'ê'=>'e', 'Ê'=>'e', 'ì'=>'i', 'Ì'=>'i', 'í'=>'i', 'Í'=>'i', 'ï'=>'i', 'Ï'=>'i', 'î'=>'i', 'Î'=>'i', 'İ' => 'i', 'ı' => 'i', 'ò'=>'o', 'Ò'=>'o', 'ó'=>'o', 'Ó'=>'o', 'ö'=>'o', 'Ö'=>'o', 'ô'=>'o', 'Ô'=>'o', 'ù'=>'u', 'Ù'=>'u', 'ú'=>'u', 'Ú'=>'u', 'ü'=>'u', 'Ü'=>'u', 'û'=>'u', 'Û'=>'u', 'ñ'=>'n', 'ç'=>'c', 'Ç'=>'c', 'ş'=>'s', 'Ş'=>'s', 'ß'=>'ss', '·'=>'-', '/'=>'-', '_'=>'-', ','=>'-', ':'=>'-', ';'=>'-');
    $string = strtr($string, $fromto);

    // Make lowercase
    $string = strtolower($string);

    // Remove special chars
    $string = preg_replace('/[^A-Za-z0-9\-]/', '', $string);

    // Replaces multiple hyphens with single one
    return preg_replace('/-+/', '-', $string);
}

function roleName(){
    $role_name = Auth::user()->roles()->pluck('name')[0];
    return str_replace('-', ' ', $role_name);
}

function createToken ()
{
    return Hash::make(\Carbon\Carbon::now()->toRfc2822String());
}

function humanFileSize($bytes, $decimals = 2)
{
    if ($bytes <= 0) {
        return '0 B';
    }

    $units = ['B', 'KB', 'MB', 'GB', 'TB'];

    $factor = floor((strlen($bytes) - 1) / 3);

    return sprintf("%.{$decimals}f %s",
        $bytes / pow(1024, $factor),
        $units[$factor]
    );
}

function createCubeToken() {
    $key = "87df99b780d7702b421149145c261ea672e143ab7918157ed8e73f0dc02bf1d1";
    $payload = array(
        "iss" => "https://insights.volumeupdigital.com",
        "aud" => "https://insights.volumeupdigital.com",
        "iat" => time() + (24 * 60 * 60), // 24 hours
        "nbf" => time(),
        "https://insights.volumeupdigital.com" => [
            "company_id" => Auth::user()->company_id,
        ]
    );

    return JWT::encode($payload, $key);
}
function pre($array)
{
    echo '<pre style="z-index:99999;position:relative;">' . print_r($array, TRUE) . '</pre>';
}

function get_string_between($string, $start, $end){
    $string = ' ' . $string;
    $ini = strpos($string, $start);
    if ($ini == 0) return '';
    $ini += strlen($start);
    $len = strpos($string, $end, $ini) - $ini;
    return substr($string, $ini, $len);
}


