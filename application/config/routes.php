<?php
ini_set("error_reporting", E_ALL & ~E_DEPRECATED);
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;

$route['blog-admin'] = 'blog_admin/index';
$route['blog-admin/login'] = 'blog_admin/login';
$route['blog-admin/logout'] = 'blog_admin/logout';
$route['blog-admin/create'] = 'blog_admin/create';
$route['blog-admin/edit/(:num)'] = 'blog_admin/edit/$1';
$route['blog-admin/save'] = 'blog_admin/save';
$route['blog-admin/upload'] = 'blog_admin/upload';
$route['blog-admin/users'] = 'blog_admin/users';
$route['blog-admin/account'] = 'blog_admin/account';
$route['blog-admin/user-action/(:num)/(:any)'] = 'blog_admin/user_action/$1/$2';
$route['blog-admin/revisions/(:num)'] = 'blog_admin/revisions/$1';
$route['blog-admin/restore-revision/(:num)/(:num)'] = 'blog_admin/restore_revision/$1/$2';
$route['blog-admin/action/(:num)/(:any)'] = 'blog_admin/action/$1/$2';
$route['blogs'] = 'blogs/index';
$route['blogs/(:any)'] = 'blogs/show/$1';
$route['sitemap.xml'] = 'sitemap/index';

$route['about-us'] = 'welcome/about_us';
$route['index1'] = 'welcome/index1';

$route['proprietorship-registration-online'] = 'welcome/proprietorship_registration_online';
$route['partnership-firm-registration'] = 'welcome/partnership_firm_registration';
$route['limited-liability-partnership'] = 'welcome/limited_liability_partnership';
$route['private-limited-company'] = 'welcome/private_limited_company';
$route['startup-india-registration-online'] = 'welcome/startup_india_registration_online';

$route['udyam-registration'] = 'welcome/udyam_registration';
$route['fssai-registration'] = 'welcome/fssai_registration';
$route['shop-act-registration'] = 'welcome/shop_act_registration';
$route['trademark-registration'] = 'welcome/trademark_registration';

$route['gst-registration'] = 'welcome/gst_registration';
$route['gst-filing'] = 'welcome/gst_filing';

$route['personal-tax-filing'] = 'welcome/personal_tax_filing';
$route['iso-certification-online-service'] = "welcome/iso_certificate_registration";

$route['contact-us'] = 'welcome/contact_us';
$route['thank-you'] = 'welcome/thank_you';

$route['privacy-policy'] = 'welcome/privacy_policy';
$route['terms-and-conditions'] = 'welcome/terms_and_conditions';
$route['disclaimer'] = 'welcome/disclaimer';
$route['refund-policy'] = 'welcome/refund_policy';
$route['data-security-policy'] = 'welcome/data_security_policy';
$route['grievance-policy'] = 'welcome/grievance_policy';
$route['data-retention-policy'] = 'welcome/data_retention_policy';


// campaign url 
$route['shopactregistration'] = 'Campign/shopAct';
$route['udyamregistration'] = 'Campign/udyamregistration';
$route['fssairegistration'] = 'Campign/fssairegistration';
$route['online-registration-consultancy'] = 'Campign/businessrestroallservices';

$route['digital-marketing'] = 'Digitalservices/digital_marketing';
$route['performance-marketing-services'] = 'Digitalservices/performance_marketing_services';
$route['seo-services-in-pune'] = 'Digitalservices/seo_services_in_pune';
$route['social-media-marketing-services-in-pune'] = 'Digitalservices/social_media_marketing_services_in_pune';
$route['website-design-and-development-services'] = 'Digitalservices/website_design_and_development_services';

$route['import-export-license-registration-online'] = 'Welcome/import_export_license_registration_online';
