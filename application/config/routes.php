<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING CONFIGURATION - RSIA PUTI BUNGSU
| -------------------------------------------------------------------------
*/

$route['default_controller'] = 'Home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;

/* Public Frontend Page Routes */
$route['fasilitas'] = 'Fasilitas';
$route['jadwal-dokter'] = 'JadwalDokter';
$route['alur-pendaftaran'] = 'AlurPendaftaran';
$route['alur-pendaftaran/submit'] = 'AlurPendaftaran/submit';
$route['dokumentasi'] = 'Dokumentasi';
$route['artikel'] = 'Artikel';
$route['artikel/preview/(:num)'] = 'Artikel/preview/$1';
$route['artikel/(:any)'] = 'Artikel/detail/$1';
$route['tentang-kami'] = 'TentangKami';
$route['sitemap.xml'] = 'Sitemap';

/* Admin CMS Routes */
$route['admin'] = 'Admin';
$route['admin/login'] = 'Admin/login';
$route['admin/logout'] = 'Admin/logout';
$route['admin/dashboard'] = 'Admin/dashboard';

/* Admin Appointments Management Routes */
$route['admin/appointments'] = 'Admin/appointments';
$route['admin/appointment_status/(:num)'] = 'Admin/appointment_status/$1';
$route['admin/appointment_delete/(:num)'] = 'Admin/appointment_delete/$1';

/* Admin Articles Management Routes */
$route['admin/articles'] = 'Admin/articles';
$route['admin/article_add'] = 'Admin/article_add';
$route['admin/article_edit/(:num)'] = 'Admin/article_edit/$1';
$route['admin/article_delete/(:num)'] = 'Admin/article_delete/$1';
$route['admin/article_preview/(:num)'] = 'Admin/article_preview/$1';
$route['admin/article_upload_image'] = 'Admin/article_upload_image';

/* Admin Article Categories Routes */
$route['admin/article_categories'] = 'Admin/article_categories';
$route['admin/article_category_add'] = 'Admin/article_category_add';
$route['admin/article_category_edit/(:num)'] = 'Admin/article_category_edit/$1';
$route['admin/article_category_delete/(:num)'] = 'Admin/article_category_delete/$1';

/* Admin Doctors Management Routes */
$route['admin/doctors'] = 'Admin/doctors';
$route['admin/doctor_add'] = 'Admin/doctor_add';
$route['admin/doctor_edit'] = 'Admin/doctor_edit';
$route['admin/doctor_update'] = 'Admin/doctor_edit';
$route['admin/doctor_delete/(:num)'] = 'Admin/doctor_delete/$1';
$route['admin/schedule_add'] = 'Admin/schedule_add';
$route['admin/schedule_delete/(:num)'] = 'Admin/schedule_delete/$1';

/* Admin Categories Management Routes */
$route['admin/categories'] = 'Admin/categories';
$route['admin/category_add'] = 'Admin/category_add';
$route['admin/category_edit'] = 'Admin/category_edit';
$route['admin/category_update'] = 'Admin/category_edit';
$route['admin/category_delete/(:num)'] = 'Admin/category_delete/$1';

/* Admin Facilities Management Routes */
$route['admin/facilities'] = 'Admin/facilities';
$route['admin/facility_add'] = 'Admin/facility_add';
$route['admin/facility_edit'] = 'Admin/facility_edit';
$route['admin/facility_update'] = 'Admin/facility_edit';
$route['admin/facility_delete/(:num)'] = 'Admin/facility_delete/$1';

/* Admin Gallery Management Routes */
$route['admin/gallery'] = 'Admin/gallery';
$route['admin/gallery_add'] = 'Admin/gallery_add';
$route['admin/gallery_delete/(:num)'] = 'Admin/gallery_delete/$1';

/* Admin Testimonials Management Routes */
$route['admin/testimonials'] = 'Admin/testimonials';
$route['admin/testimonial_add'] = 'Admin/testimonial_add';
$route['admin/testimonial_edit'] = 'Admin/testimonial_edit';
$route['admin/testimonial_update'] = 'Admin/testimonial_edit';
$route['admin/testimonial_delete/(:num)'] = 'Admin/testimonial_delete/$1';

/* Admin About Settings Routes */
$route['admin/settings_about'] = 'Admin/settings_about';
$route['admin/settings_about_update'] = 'Admin/settings_about_update';
