<?php


// ----- Công khai -----
$router->get('/',            'HomeController@index');
$router->get('/jobs',        'JobController@index');
$router->get('/jobs/{id}',   'JobController@show');

// ----- Tài khoản -----
$router->get('/login',       'AuthController@showLogin');
$router->post('/login',      'AuthController@login');
$router->get('/register',    'AuthController@showRegister');
$router->post('/register',   'AuthController@register');
$router->post('/logout',     'AuthController@logout');
$router->get('/account',          'AccountController@edit');
$router->post('/account',         'AccountController@update');
$router->post('/account/password','AccountController@password');

// ----- Người tìm việc -----
$router->get('/profile',               'StudentController@profile');
$router->post('/profile',              'StudentController@updateProfile');
$router->get('/recommendations',          'StudentController@recommendations');
$router->get('/saved',                 'StudentController@saved');
$router->post('/jobs/{id}/save',       'StudentController@toggleSave');
$router->post('/jobs/{id}/apply',      'ApplicationController@store');
$router->get('/my-applications',       'ApplicationController@mine');
$router->post('/applications/{id}/withdraw', 'ApplicationController@withdraw');

// ----- Nhắn tin (người tìm việc <-> nhà tuyển dụng) -----
$router->get('/messages',                 'MessageController@index');
$router->get('/messages/{id}',            'MessageController@show');
$router->post('/messages/{id}',           'MessageController@send');
$router->get('/messages/{id}/poll',       'MessageController@poll');
$router->post('/jobs/{id}/chat',          'MessageController@startFromJob');
$router->post('/employer/applications/{id}/chat', 'MessageController@startFromApplication');

// ----- Nhà tuyển dụng -----
$router->get('/employer',                         'EmployerController@dashboard');
$router->get('/employer/profile',                 'EmployerController@profile');
$router->post('/employer/profile',                'EmployerController@updateProfile');
$router->get('/employer/jobs/create',             'EmployerController@create');
$router->post('/employer/jobs',                   'EmployerController@store');
$router->get('/employer/jobs/{id}/edit',          'EmployerController@edit');
$router->post('/employer/jobs/{id}',              'EmployerController@update');
$router->post('/employer/jobs/{id}/close',        'EmployerController@close');
$router->post('/employer/jobs/{id}/reopen',       'EmployerController@reopen');
$router->post('/employer/jobs/{id}/delete',       'EmployerController@delete');
$router->get('/employer/jobs/{id}/applicants',    'EmployerController@applicants');
$router->post('/employer/applications/{id}/status','EmployerController@applicationStatus');

// ----- Quản trị viên -----
$router->get('/admin',                    'AdminController@dashboard');
$router->get('/admin/jobs',               'AdminController@jobs');
$router->post('/admin/jobs/{id}/approve', 'AdminController@approve');
$router->post('/admin/jobs/{id}/reject',  'AdminController@reject');
$router->get('/admin/jobs/{id}/edit',     'AdminController@editJob');
$router->post('/admin/jobs/{id}/update',  'AdminController@updateJob');
$router->post('/admin/jobs/{id}/delete',  'AdminController@deleteJob');
$router->get('/admin/users',              'AdminController@users');
$router->get('/admin/users/{id}/edit',    'AdminController@editUser');
$router->post('/admin/users/{id}/update', 'AdminController@updateUser');
$router->post('/admin/users/{id}/delete', 'AdminController@deleteUser');
$router->post('/admin/users/{id}/toggle', 'AdminController@toggleUser');
$router->get('/admin/categories',         'AdminController@categories');
$router->post('/admin/categories',        'AdminController@addCategory');
$router->post('/admin/categories/{id}/update', 'AdminController@updateCategory');
$router->post('/admin/categories/{id}/delete', 'AdminController@deleteCategory');
