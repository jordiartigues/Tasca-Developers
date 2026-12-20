<?php

/**
 * Used to define the routes in the system.
 * 
 * A route should be defined with a key matching the URL and an
 * controller#action-to-call method. E.g.:
 * 
 * '/' => 'index#index',
 * '/calendar' => 'calendar#index'
 */
$routes = array(
	'/' => 'task#index',
	'/test' => 'test#index',
	'/tasks' => 'task#index',
	'/tasks/create' => 'task#create',
	'/tasks/store' => 'task#store',
	'/tasks/edit/:id' => 'task#edit',
	'/tasks/update' => 'task#update',
	'/tasks/delete' => 'task#delete',
	'/tasks/show/:id' => 'task#show',
	'/categories' => 'category#index',
	'/categories/create' => 'category#create',
	'/categories/:id' => 'category#show',
	'/categories/edit/:id' => 'category#edit',
	'/categories/update/:id' => 'category#update',
	'/categories/delete/:id' => 'category#delete',
	'/users' => 'user#index',
	'/users/create' => 'user#create',
	'/users/:id' => 'user#show',
	'/users/update/:id' => 'user#update',
	'/users/edit/:id' => 'user#edit',
	'/users/delete/:id' => 'user#delete',
	'/users/tasks/:id' => 'user#tasks'

);
