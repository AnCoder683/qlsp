<?php

Router::get('/', 'ProductController@index');

Router::get('/products', 'ProductController@index');

Router::get('/products/{id}', 'ProductController@show');