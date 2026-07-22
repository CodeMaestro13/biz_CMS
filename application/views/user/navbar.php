<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-16556925270"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'AW-16556925270');
    </script>
    <meta charset="UTF-8">
    <meta name="keywords" content="<?=$Keywords?>">
    <meta name="description" content="<?=$Description?>">
    <meta property="og:site_name" content="bizregistro">
    <meta property="og:url" content="https://bizregistro.com/">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?=$Title?>">
    <meta name='og:image' content='<?=$og_image ? $og_image : "https://bizregistro.com/uploads/og_image/facebook_banner_image.webp"?>'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1A4137">
    <meta name="msapplication-navbutton-color" content="#1A4137">
    <meta name="apple-mobile-web-app-status-bar-style" content="#1A4137">
    <meta name="robots" content="<?=($Title != '' ) ? 'index, follow' : 'noindex, nofollow' ?>">
    <link rel="canonical" href="<?=$Canonical?>" />
    <title>
        <?=$Title?>
    </title>
    <link rel="icon" type="image/png" sizes="56x56" title="biz-registro" alt="biz-registro"
        href="<?=base_url()?>uploads/babun/images/logo/biz-registro.webp">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>uploads/babun/css/bootstrap.min.css" media="all">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>uploads/babun/css/style.min.css" media="all">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>uploads/babun/css/responsive.css" media="all">
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PZZKW66V');</script>
    <!-- End Google Tag Manager -->
    <style>
        .theme-main-menu {
            padding: 18px 10px;
        }
    </style>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PZZKW66V" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <div class="main-page-wrapper">
        <header class="theme-main-menu menu-overlay menu-style-six sticky-menu">
            <div class="inner-content">
                <div class="top-header position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="logo order-lg-0">
                            <a href="<?=base_url()?>" class="d-flex align-items-center" title="Logo">
                                <img src="<?=base_url()?>uploads/babun/images/logo/biz-registro.webp" style="height:78px"
                                    title="biz-registro" alt="biz-registro">
                            </a>
                        </div>
                        <nav class="navbar navbar-expand-lg p0 ms-lg-5 order-lg-2">
                            <button class="navbar-toggler d-block d-lg-none" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                                aria-label="Toggle navigation">
                                <span></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarNav">
                                <ul class="navbar-nav align-items-lg-center">
                                    <li class="d-block d-lg-none">
                                        <div class="logo"><a href="<?=base_url()?>" class="d-block" title="Logo"><img
                                                    src="<?=base_url()?>uploads/babun/images/logo/biz-registro.webp"
                                                    style="height:70px" title="biz-registro" alt="biz-registro"></a>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?=base_url()?>" role="button" title="Home">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link w-100" href="<?=base_url('about-us/')?>" role="button"
                                            title="About Us">About Us</a>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" title="#" title="#" role="button"
                                            data-bs-toggle="dropdown" data-bs-auto-close="outside"
                                            aria-expanded="false">StartUp
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a href="<?=base_url('proprietorship-registration-online/')?>"
                                                    class="dropdown-item"
                                                    title="Proprietorship"><span>Proprietorship</span></a>
                                            </li>
                                            <li><a href="<?=base_url('partnership-firm-registration/')?>"
                                                    class="dropdown-item" title="Partnership Firm"><span>Partnership
                                                        Firm</span></a>
                                            </li>
                                            <li><a href="<?=base_url('limited-liability-partnership/')?>"
                                                    class="dropdown-item"
                                                    title="Limited Liability Partnership"><span>Limited Liability
                                                        Partnership</span></a></li>
                                            <li><a href="<?=base_url('private-limited-company/')?>"
                                                    class="dropdown-item" title="Private Limited Company"><span>Private
                                                        Limited Company</span></a></li>
                                            <li><a href="<?=base_url('startup-india-registration-online/')?>"
                                                    class="dropdown-item" title="Startup India Registration"><span>Startup India Registration
                                                    </span></a></li>
                                        </ul>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" title="#" role="button"
                                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                            title="Registration">Registration
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a href="<?=base_url('udyam-registration/')?>" class="dropdown-item"
                                                    title="Udyam Registration"><span>Udyam Registration</span></a></li>
                                            <li><a href="<?=base_url('fssai-registration/')?>" class="dropdown-item"
                                                    title="FSSAI Registration"><span>FSSAI Registration</span></a></li>
                                            <li><a href="<?=base_url('shop-act-registration/')?>" class="dropdown-item"
                                                    title="Shop Act Registration"><span>Shop Act Registration</span></a>
                                            </li>
                                            <li><a href="<?=base_url('iso-certification-online-service/')?>" class="dropdown-item"
                                                    title="ISO Certification "><span>ISO Certification </span></a>
                                            </li>
                                            <li><a href="<?=base_url('trademark-registration/')?>" class="dropdown-item"
                                                    title="rademark Registration"><span>Trademark
                                                        Registration</span></a>
                                            </li>
                                            <li><a href="<?=base_url('import-export-license-registration-online/')?>" class="dropdown-item"
                                                    title="Import or Export Code license"><span>Import or Export Code license</span></a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" title="#" role="button"
                                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                            title="Goods & Service Tax">Goods &<br> Service Tax
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a href="<?=base_url('gst-registration/')?>" class="dropdown-item"
                                                    title="GST Registration"><span>GST Registration</span></a>
                                            </li>
                                            <li><a href="<?=base_url('gst-filing/')?>" class="dropdown-item"
                                                    title="GST Return"><span>GST Return</span></a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" title="#" role="button"
                                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                            title="Income Tax">Income Tax
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a href="<?=base_url('personal-tax-filing/')?>" class="dropdown-item"
                                                    title="Individual ITR Return"><span>Individual ITR Return</span></a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toogle" href="#" title="#" role="button"
                                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                            title="Other Services"> Digital Services
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a href="<?=base_url('digital-marketing/')?>" class="dropdown-item"
                                                    title="Digital Marketing Services"><span>Digital Marketing Services</span></a>
                                            </li>
                                            <li><a href="<?=base_url('performance-marketing-services/')?>" class="dropdown-item"
                                                    title="Performance Marketing Services"><span>Performance Marketing Services</span></a>
                                            </li>
                                            <li><a href="<?=base_url('seo-services-in-pune/')?>" class="dropdown-item"
                                                    title="Search Engine Optimization Services"><span>Search Engine Optimization Services</span></a>
                                            </li>
                                            <li><a href="<?=base_url('social-media-marketing-services-in-pune/')?>" class="dropdown-item"
                                                    title="Social Media Marketing Services"><span>Social Media Marketing Services</span></a>
                                            </li>
                                            <li><a href="<?=base_url('website-design-and-development-services/')?>" class="dropdown-item"
                                                    title="Web Design & Development Services"><span>Web Design & Development Services</span></a>
                                            </li>
                                        </ul>

                                    </li>
                                    <li class="nav-item dropdown">
                                        <!-- <a class="nav-link" href="<?=base_url('contact-us/')?>" role="button"
                                            title="Contact">Contact</a> -->

										 <a class="nav-link dropdown-toogle" href="#" title="#" role="button"
                                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                            title="Contact"> Contact
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a href="<?=base_url('contact-us/')?>" class="dropdown-item"
                                                    title="Contact"><span>Contact</span></a>
                                            </li>
											<li><a href="<?=base_url('blogs/')?>" class="dropdown-item"
                                                    title="blogs"><span>Blogs</span></a>
                                            </li>
                                            
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </header>