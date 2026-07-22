<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        error_reporting(0);
        // exit();
    }
    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     *      http://example.com/index.php/welcome
     *  - or -
     *      http://example.com/index.php/welcome/index
     *  - or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/userguide3/general/urls.html
     */
    private function view($view,$data=null)
    {
        $this->load->view('user/navbar',$data);
        $this->load->view('user/'.$view,$data);
        $this->load->view('user/footer');
    }

    public function index1()
    {
        $this->view('index1');  
    }


    public function index()
    {
        $data = [
            'Title'=>'Expert Service for Shop Act, Udyam, FSSAI, GST | BizRegistro',
            'Description'=>'Streamline your business setup with expert assistance for Shop Act, Udyam, FSSAI, LLP, and GST registration. Trust our professionals for seamless compliance and efficient processes.',
            'Keywords'=>'Business registration, Startup registration, Online company registration, Business license registration',
            'Canonical'=>'https://bizregistro.com/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        $this->view('index',$data);

    }


    
    public function about_us()
    {
        $data = [
            'Title'=>'Best online e-filing service provider | BizRegistro',
            'Description'=>'Streamline your business setup with our efficient e-filing service. Register your business seamlessly online and obtain your business registration certificate hassle-free.',
            'Keywords'=>'e filing service, register your business, business registration certificate',
            'Canonical'=>'https://bizregistro.com/about-us/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "about_us";
        $this->view('about_us',$data);
    }

    public function proprietorship_registration_online()
    {
        // echo "proprietorship";
        $data = [
            'Title'=>'Get Online Proprietorship Registration Simple at BizRegistro',
            'Description'=>'BizRegistro is your trusted partner for hassle-free online proprietorship registration. Our platform is designed to simplify the entire registration process, allowing you to establish your proprietorship quickly and efficiently from the comfort of your own home or office.',
            'Keywords'=>'Proprietorship registration online, Sole proprietorship, Sole proprietorship registration, Proprietorship firm registration',
            'Canonical'=>'https://bizregistro.com/proprietorship-registration-online/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        $this->view('proprietorship',$data);
    }

    public function partnership_firm_registration()
    {
        $data = [
            'Title'=>'Register Partnership Firm Online effortlessly | BizRegistro',
            'Description'=>' We are Partnership Firm Registration in Pune. Partnership Firm Registration is necessary for any association of people to join for a business purpose.',
            'Keywords'=>'Partnership firm registration, Online partnership firm registration, Partnership Firm Registration Online, Partnership firm',
            'Canonical'=>'https://bizregistro.com/partnership-firm-registration/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        $this->view('partnership_firm',$data);  
    }

    public function limited_liability_partnership()
    {
        $data = [
            'Title'=>'Get Limited Liability Partnership Registration | Simple & Easy',
            'Description'=>'Register your online Limited Liability Partnership registration hassle-free with BizRegistro. Seamlessly navigate the LLP registration process, ensuring compliance and protection for your partners. Start your business journey today!',
            'Keywords'=>'LLP Registration Online, LLP registration, Register LLP',
            'Canonical'=>'https://bizregistro.com/limited-liability-partnership/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "limited-liability-partnership";
        $this->view('limited_liability_partnership',$data);
    }

    public function private_limited_company()
    {
        $data = [
            'Title'=>'Register Private Limited Company with Expertise in Lowest Price',
            'Description'=>'Quick and Easy registration of Private Limited Company in India with BizRegistro. Your ultimate destination for hassle-free Private Limited Company registration at the lowest prices in the market.',
            'Keywords'=>'Private limited company registration online, Private limited company, Private limited company registration,Pvt. Ltd company',
            'Canonical'=>'https://bizregistro.com/private-limited-company/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "private-limited-company";
        $this->view('private_limited_company',$data);
    }

    public function udyam_registration()
    {
        $data = [
            'Title'=>'Get Udyam Aadhar / MSME Certificate online | BizRegistro',
            'Description'=>'Maximize the benefits of government schemes with Udyam Aadhar registration and MSME certificate services provided by BizRegistro. Elevate your business to new heights.',
            'Keywords'=>'Udyam aadhar registration online, Udyam registration, Udyam certificate, MSME certificate',
            'Canonical'=>'https://bizregistro.com/udyam-registration/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "udyam-registration";
        $this->view('udyam_registration',$data);
    }

    public function fssai_registration()
    {
        $data = [
            'Title'=>'Secure Your Food Business | FSSAI Registration Online Made Easy',
            'Description'=>'Protect your food business with ease through our online FSSAI registration services. Get your food license hassle-free with BizRegistro',
            'Keywords'=>'FSSAI License and FSSAI Registration Online, FSSAI registration, FSSAI registration online, Food licence registration',
            'Canonical'=>'https://bizregistro.com/fssai-registration/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "fssai-registration";
        $this->view('fssai_registration',$data);
    }

    public function shop_act_registration()
    {
        $data = [
            'Title'=>'Online Shop and Establishment Act License Registration in Pune',
            'Description'=>'Ensure compliance with Shop Act registration & licensing. Obtain Shop and Establishment License and Shop Establishment Certificate hassle-free with our expert services.',
            'Keywords'=>'Shop act registration online, Shop act licence, Shop and establishment registration',
            'Canonical'=>"https://bizregistro.com/shop-act-registration/",
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "shop-act-registration";
        $this->view('shop_act_registration',$data);
    }

    public function trademark_registration()
    {
        $data = [
            'Title'=>'Secure Your Brand Identity | Trademark Registration Online',
            'Description'=>'Apply for Trademark registration online effortlessly. Get started with our transparent and hassle-free service. Trust in our expertise and enjoy regularly.',
            'Keywords'=>'Trademark registration online, Trademark registration, Register trademark',
            'Canonical'=>'https://bizregistro.com/trademark-registration/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "trademark-registration";
        $this->view('trademark_registration',$data);
    }

    public function gst_registration()
    {
        $data = [
            'Title'=>'Get GST Registration Certificate Online with BizRegistro',
            'Description'=>"Get your GST registration certificate quickly and efficiently. Ensure that your company is legally authorized and prepared to achieve success in today's competitive economy.",
            'Keywords'=>'GST Registration Online, GST registration, Online GST registration, Register for GST',
            'Canonical'=>'https://bizregistro.com/gst-registration/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "gst-registration";
        $this->view('gst_registration',$data);
    }

    public function gst_filing()
    {
        $data = [
            'Title'=>'Streamline Your Tax Compliance: Easy GST Return Filing Solutions',
            'Description'=>'Simplify your tax compliance process with our user-friendly online platform for GST return filing. Stay ahead of deadlines and avoid penalties effortlessly.',
            'Keywords'=>'GST Return Filing Online, GST return filing, GST return',
            'Canonical'=>'https://bizregistro.com/gst-filing/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "gst-filing";
        $this->view('gst_filing',$data);
    }

    public function personal_tax_filing()
    {
        $data = [
            'Title'=>'Effortless Tax Compliance Online Individual ITR Return Filing',
            'Description'=>'Simplify your tax filing process with our convenient online individual ITR return registration service. Register effortlessly and stay compliant with ease from the comfort of your own home.',
            'Keywords'=>'Individual ITR Return Online, File income tax return individual online, Individual income tax return',
            'Canonical'=>'https://bizregistro.com/personal-tax-filing/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "personal-tax-filing";
        $this->view('personal_tax_filing',$data);
    }

    public function contact_us()
    {
        $data = [
            'Title'=>'Trusted Growth Partner of all Entrepreneurs | BizRegistro',
            'Description'=>'Trust BizRegistro to help you start your business journey on the right foot. Register your business today and receive your registration certificate swiftly and securely.',
            'Keywords'=>'register my business, startup registration, startup company registration',
            'Canonical'=>'https://bizregistro.com/contact-us/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "contact-us";
        $this->view('contact_us',$data);
    }


    public function thank_you()
    {
        $data = [
            'Title'=>'Thank You for Choosing BizRegistro for Your Licensing Needs!',
            'Description'=>'Thank You for Choosing BizRegistro for Your Licensing Needs!',
            'Keywords'=>'Thank You for Choosing BizRegistro for Your Licensing Needs!',
            'Canonical'=>'https://bizregistro.com/thank-you/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "contact-us";
        $this->view('thank-you',$data);
    }

    public function terms_and_conditions()
    {
        $data = [
            'Title'=>'',
            'Description'=>'',
            'Keywords'=>'',
            'Canonical'=>'https://bizregistro.com/terms-and-conditions/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "contact-us";
        $this->view('terms-and-conditions',$data);
    }

    public function privacy_policy()
    {
        $data = [
            'Title'=>'',
            'Description'=>'',
            'Keywords'=>'',
            'Canonical'=>'https://bizregistro.com/privacy-policy/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "contact-us";
        $this->view('privacy-policy',$data);
    }

    public function disclaimer()
    {
        $data = [
            'Title'=>'',
            'Description'=>'',
            'Keywords'=>'',
            'Canonical'=>'https://bizregistro.com/disclaimer/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "contact-us";
        $this->view('disclaimer',$data);
    }

    public function refund_policy()
    {
        $data = [
            'Title'=>'',
            'Description'=>'',
            'Keywords'=>'',
            'Canonical'=>'https://bizregistro.com/refund-policy/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "contact-us";
        $this->view('refund-policy',$data);
    }

    public function data_security_policy()
    {
        $data = [
            'Title'=>'',
            'Description'=>'',
            'Keywords'=>'',
            'Canonical'=>'https://bizregistro.com/data-security-policy/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "contact-us";
        $this->view('data-security-policy',$data);
    }

    public function grievance_policy()
    {
        $data = [
            'Title'=>'',
            'Description'=>'',
            'Keywords'=>'',
            'Canonical'=>'https://bizregistro.com/grievance-policy/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "contact-us";
        $this->view('grievance-policy',$data);
    }

    public function data_retention_policy()
    {
        $data = [
            'Title'=>'',
            'Description'=>'',
            'Keywords'=>'',
            'Canonical'=>'https://bizregistro.com/data-retention-policy/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/facebook_banner_image.webp'
        ];
        // echo "contact-us";
        $this->view('data-retention-policy',$data);
    }


    public function iso_certificate_registration()
    {
        $data = [
            'Title'=>' ISO Certification Online Service',
            'Description'=>'Get your ISO registration from anywhere in Maharastra. Submit the required documents and Bizregistro will assist you with the whole registration process.',
            'Keywords'=>'ISO Certification Online Service, ISO Certification Online Service in Pune, iso certification services',
            'Canonical'=>'https://bizregistro.com/iso-certification-online-service/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/iso-certificate-registration.webp'
        ];
        // echo "contact-us";
        $this->view('iso-certificate-registration',$data);
    }


    public function import_export_license_registration_online()
    {
        $data = [
            'Title'=>' Import Export Code Registration Online | IEC Certificate India',
            'Description'=>'Apply for IEC registration online with easy documentation and fast approval. Mandatory for import & export businesses in India.',
            'Keywords'=>'Import Export code registration online, Import Export code registration, Import Export License, IEC code registration',
            'Canonical'=>'https://bizregistro.com/import-export-license-registration-online/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/import-export-license-registration-online.webp'
        ];
        // echo "contact-us";
        $this->view('import-export-license-registration-online',$data);
    }
    

    public function startup_india_registration_online()
    {
        $data = [
            'Title'=>'Startup India Registration Online | DPIIT Certificate & Tax Benefits',
            'Description'=>'Start your business with Startup India Registration and DPIIT recognition. Get 3-year tax exemption, easier compliance & funding benefits.',
            'Keywords'=>'Startup India Registration Online, Startup India Registration, DPIIT Recognition Certificate, Benefits of Startup India Registration',
            'Canonical'=>'https://bizregistro.com/startup-india-registration-online/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/startup-india-registration-online.webp'
        ];
        // echo "contact-us";
        $this->view('startup-india-registration-online',$data);
    }

}
