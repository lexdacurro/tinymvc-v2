<?php
    declare(strict_types=1);
    namespace App\Core; 

    class DynamicRouteBuilder{
        public function cleanURI(string $uri){
            // remove _GET params or Path Params on URL string 
            $uri = trim($uri,'/');
            $segments = explode('/',$uri);
            $cleanURI = $segments[0]; 

            // this means it's not on index (i.e home/ mypage/)
            $cleanURI .= isset($segments[1]) ? '/'.parse_url($segments[1], PHP_URL_PATH) : "/index";

            return trim($cleanURI,"/");


        }
        public function generateDynamicRoute(){
            $uri = explode('/', trim($_SERVER['REQUEST_URI'], '/')); 
            $controllerName = empty($uri[0]) ? 'index' : $uri[0];

            if ($controllerName === 'index'){
                $methodName = $controllerName; 
                $dynamicURI = $controllerName;
            }else{
                $methodName = isset($uri[1])  ? parse_url($uri[1], PHP_URL_PATH) :  'index';
                $dynamicURI = $controllerName.'/'.$methodName;
            }   

            $className = ucfirst($controllerName) . "Controller"; 
           
            // has GET parameter /?<params>=123
            $hasParams = isset($uri[1]) ? explode('?', $uri[1]) : null;
            $getURLParams = isset($hasParams[1]) ? $hasParams[1] : null;
            // has path parameter
            $pathURLParams = count($uri) > 2 ? array_splice($uri,2) : null;  
            
       
            return ["className" => $className, "controllerName" => $controllerName, "methodName" => $methodName, "getParams" => $getURLParams, "pathParams" => $pathURLParams,  "URI"=> $dynamicURI];
        }
    }


?>