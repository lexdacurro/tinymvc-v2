<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Core\DynamicRouteBuilder;

$builder = new DynamicRouteBuilder();

$dynamicRoute = $builder->generateDynamicRoute(); 

if (class_exists("App\\Controllers\\{$dynamicRoute['className']}")){
    $class = new("App\\Controllers\\{$dynamicRoute['className']}");
    
}else{
    // force PHP to 404 if class does not exist
    
    http_response_code(404);
    require BASE_PATH . '/public/404.html';
    exit();
   
}

/** 
 *  Dynamic or Static Route supported. 
 *  Here's how you can do it: 
 *  @param Array - [string index_name] => [class Controller_class required, string Method_to_invoke required, string Layout optional, array URL_GET_PARAMETER optional, array URL_PATH_PARAMETER optional]
 * "<Class/Method>" => [<CONTROLLER_CLASS:class>, "<METHOD>", '<LAYOUT>', '<URL_GET_PARAMTERS>', '<URL_PATH_PARAMETER>'] 
 * "home/about" => [HomeController::class, "about","main", $_GET, ""]
 *  Below is how you do dynamic route
 */
return [ 
    "{$dynamicRoute['URI']}" => [$class::class, $dynamicRoute['methodName'], 'main', $dynamicRoute['getParams'], $dynamicRoute['pathParams']],
   
];

