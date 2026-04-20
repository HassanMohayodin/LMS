<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/catalog', 'BookCatalog::index');
$routes->get('/catalog/details/(:num)', 'BookCatalog::details/$1');
$routes->get('/transactions/history', 'Transactions::history');
$routes->post('/transactions/request/(:num)', 'Transactions::request/$1');
$routes->get('/transactions/return/(:num)', 'Transactions::return_book/$1');
$routes->get('/fines', 'Fines::index');
$routes->get('/suggestions', 'BookSuggestions::index');
$routes->get('/suggestions/(:num)', 'BookSuggestions::bySemester/$1');
$routes->get('test-db', 'Home::testDB');

// Book Request / Pre-Issue routes
$routes->post('/books/request/(:num)',    'BookRequests::request/$1');
$routes->post('/books/preissue/(:num)',   'BookRequests::preIssue/$1');
$routes->get('/books/return/(:num)',      'BookRequests::markReturned/$1');

// Fines challan
$routes->get('/fines/challan/(:num)',     'Fines::challan/$1');

// Admin routes
$routes->get('/admin/dashboard', 'Admin::dashboard');
$routes->get('/admin/books', 'Admin::books');
$routes->get('/admin/users', 'Admin::users');
$routes->get('/admin/reports', 'Admin::reports');
$routes->get('/admin/reports/export/(:segment)', 'Admin::reportsExportPdf/$1');

// Profile route (placeholder)
$routes->get('/profile', 'Dashboard::index');

// Notifications (student / teacher inbox)
$routes->get('/notifications', 'Notifications::index');
$routes->post('/notifications/clear-all', 'Notifications::clearAll');

// Reminder routes
$routes->get('/reminders', 'Reminders::index');
$routes->get('/reminders/send-overdue', 'Reminders::sendOverdueReminders');
$routes->get('/reminders/send-due', 'Reminders::sendDueReminders');
$routes->post('/reminders/send-custom', 'Reminders::sendCustomReminder');