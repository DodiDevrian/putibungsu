<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$autoload['packages'] = array();

$autoload['libraries'] = array('database', 'session', 'form_validation');

$autoload['drivers'] = array();

$autoload['helper'] = array('url', 'file', 'html', 'security', 'markdown');

$autoload['config'] = array();

$autoload['language'] = array();

$autoload['model'] = array(
  'Doctor_model',
  'Facility_model',
  'Gallery_model',
  'Testimonial_model',
  'Auth_model',
  'About_model',
  'Article_model',
  'Article_category_model',
  'Appointment_model'
);
