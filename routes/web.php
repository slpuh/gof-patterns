<?php

use FastRoute\RouteCollector;

return function(RouteCollector $r) {
    $r->addRoute('GET', '/', 'IndexController@index');
    $r->addRoute('GET', '/pattern/{category}/{name}', 'PatternController@show');
    $r->addRoute('POST', '/pattern/{category}/{name}', 'PatternController@runDemo');
};
