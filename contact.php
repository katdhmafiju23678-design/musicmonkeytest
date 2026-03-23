<?php

$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$servername = "localhost";
$username = "root";
$password = "";
$dbname ="music_monkey";

$conn = new mysqli($servername,$username,$password,$dbname);

if($conn->connect_error){
die("Connection failed: ".$conn->connect_error);
}

$first_name = $_POST['first_name'] ?? '';
$last_name = $_POST['last_name'] ?? '';
$email = $_POST['email'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

$file = "";

if(isset($_FILES['file']) && $_FILES['file']['name']!=""){

$targetDir = "contact_uploads/";
$file = time()."_".basename($_FILES["file"]["name"]);
$targetFile = $targetDir.$file;

move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile);

}

$sql = "INSERT INTO contact_form (first_name,last_name,email,subject,message,file)
VALUES ('$first_name','$last_name','$email','$subject','$message','$file')";

if($conn->query($sql)===TRUE){
$success = "✅ Form Submitted Successfully";
}else{
$success = "❌ Error: ".$conn->error;
}

$conn->close();

}

?>


<!DOCTYPE html>
<html dir="ltr">
    <head>
        <!-- Required meta tags -->
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Links Of CSS File -->
        <link rel="stylesheet" href="assets/css/remixicon.css">
        <link rel="stylesheet" href="assets/css/flaticon_musfix.css">
        <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
        <link rel="stylesheet" href="assets/css/scrollCue.css">
        <link rel="stylesheet" href="assets/css/style.css">

        <!-- Favicon -->
		<link rel="icon" type="image/png" href="assets/images/favicon.ico">

        <!-- Title -->
        <title>playmusicmonkey &#8211; music the soul of life</title>
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
        <!-- Font Family -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
		<style>
		.logo-loader img{
		width:120px;
		animation: logoAnimation 2s infinite ease-in-out;
		}

		@keyframes logoAnimation{

		0%{
		transform: scale(1) rotate(0deg);
		opacity:0.7;
		}

		50%{
		transform: scale(1.1) rotate(10deg);
		opacity:1;
		}

		100%{
		transform: scale(1) rotate(0deg);
		opacity:0.7;
		}

		}
		</style>   

   </head>
    <body>

        <!-- Preloader -->
        <div
            id="preloader"
            class="fixed top-0 left-0 right-0 bottom-0 z-[999] bg-black light:bg-white flex items-center justify-center"
        >
           <div class="logo-loader">
        <img src="assets/images/logo.png" alt="logo">
    </div>
        </div>
        <!-- End Preloader -->
        
     <!-- Navbar -->
        <div
            class="py-[15px] md:py-[25px] lg:py-[5px] xl:py-[30px] fixed top-0 left-0 right-0 z-[4] transition-all duration-300 ease-in-out"
            id="navbar"
        >
            <div class="container lg:!max-w-full xl:!max-w-[1650px]">
                <div class="relative flex items-center flex-wrap lg:flex-nowrap justify-between lg:justify-start">
                    <a href="index.html" class="flex-none inline-block">
                        <img src="assets/images/logo.png" alt="logo">
                    </a>
                    <div class="flex-none lg:hidden">
                        <button
                            type="button"
                            id="navbarBurgerToggle"
                            class="navbar-burger-toggle inline-block leading-none"
                        >
                            <span class="h-[3px] w-[30px] my-[5px] block bg-white"></span>
                            <span class="h-[3px] w-[30px] my-[5px] block bg-white"></span>
                            <span class="h-[3px] w-[30px] my-[5px] block bg-white"></span>
                        </button>
                    </div>
                    <div class="hidden lg:flex items-center grow basis-full basis-auto gap-[25px] xl:gap-[35px]">
                        <ul class="navbar-nav flex items-center flex-row gap-[25px] xl:gap-[35px] ltr:ml-auto rtl:mr-auto">
                            <li class="nav-item relative">
                                <a href="index.html" class="nav-link  relative py-[20px] block text-white transition-all duration-300 ease-in-out hover:text-primary">
                                    Home
                                </a>
                                
                            </li>
							
                           <li class="nav-item relative">
                                <a href="javascript:void(0);" class="nav-link dropdown-toggle relative py-[20px] block !text-white transition-all duration-300 ease-in-out hover:underline">
                                    About Us
                                </a>
                                <ul class="dropdown-menu absolute min-w-[270px] xl:min-w-[300px] bg-navy-black py-[25px] transition-all duration-300 ease-in-out">
                                    <li class="nav-item relative mb-[17px] last:mb-0">
                                        <a href="about.html" class="nav-link relative  text-white px-[25px] block transition-all duration-300 ease-in-out hover:text-primary">
                                           About Us & Team
                                        </a>
                                    </li>
                                    <li class="nav-item relative mb-[17px] last:mb-0">
                                        <a href="ourmission.html" class="nav-link relative  text-white px-[25px] block transition-all duration-300 ease-in-out hover:text-primary">
                                            Our Mission
                                        </a>
                                    </li>
                                    <li class="nav-item relative mb-[17px] last:mb-0">
                                        <a href="vision.html" class="nav-link relative  text-white px-[25px] block transition-all duration-300 ease-in-out hover:text-primary">
                                           Vision
                                        </a>
                                    </li>
                                </ul>
                            </li>
									<li class="nav-item relative ">
                                        <a href="artists.html" class="nav-link relative text-white px-[25px] block transition-all duration-300 ease-in-out hover:text-primary">
                                            Artists
                                        </a>
                                    </li>
									<li class="nav-item relative">
                                        <a href="events.html" class="nav-link relative  text-white px-[25px] block transition-all duration-300 ease-in-out hover:text-primary">
                                            Events
                                        </a>
                                    </li>
                            <li class="nav-item relative">
                                <a href="talent-form.php" class="nav-link relative py-[20px] block text-white transition-all duration-300 ease-in-out hover:text-primary">
                                   Talent Form
                                </a>
                            </li>
							  <li class="nav-item relative">
                                <a href="contact.php" class="nav-link active relative py-[20px] block text-white transition-all duration-300 ease-in-out hover:text-primary">
                                    Contact Us
                                </a>
                            </li>
                        </ul>
                        <div class="flex items-center gap-[20px] xl:gap-[25px]">
                            <div class="flex items-center gap-[8px] xl:gap-[10px] text-lg leading-none">
                                <a href="#" class="block text-white hover:text-primary transition-all duration-300 ease-in-out" target="_blank">
                                    <i class="ri-youtube-line"></i>
                                </a>
                                <a href="#" class="block text-white hover:text-primary transition-all duration-300 ease-in-out" target="_blank">
                                    <i class="ri-facebook-fill"></i>
                                </a>
                                <a href="#" class="block text-white hover:text-primary transition-all duration-300 ease-in-out" target="_blank">
                                    <i class="ri-tiktok-fill"></i>
                                </a>
                                <a href="#" class="block text-white hover:text-primary transition-all duration-300 ease-in-out" target="_blank">
                                    <i class="ri-spotify-line"></i>
                                </a>
                                <a href="#" class="block text-white hover:text-primary transition-all duration-300 ease-in-out" target="_blank">
                                    <i class="ri-instagram-line"></i>
                                </a>
                            </div>
                            <button
                                type="button"
                                id="navbarBurgerToggle"
                                class="navbar-burger-toggle flex items-center justify-center rounded-full text-lg w-[50px] h-[50px] text-white border border-primary transition-all duration-300 ease-in-out hover:bg-primary"
                            >
                                <i class="ri-menu-3-fill"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Navbar -->
        
        
        <!-- Sidebar Modal -->
        <div class="sidebar-modal">
            <div class="p-[20px] md:p-[30px] lg:px-[40px] py-[30px] border-b border-white/15 light:border-black/10">
                <button
                    type="button"
                    class="inline-block w-[40px] h-[40px] flex items-center justify-center rounded-full border border-white/15 light:border-black/15 text-md leading-none text-white light:text-black transition-all duration-300 ease-in-out hover:text-white hover:bg-primary hover:border-primary"
                >
                    <i class="flaticon-close"></i>
                </button>
            </div>
            <div class="overflow-y-scroll h-screen scrollbar" data-lenis-prevent>
                <div class="p-[20px] md:p-[30px] lg:px-[40px] py-[30px] border-b border-white/15 light:border-black/10 lg:hidden">
                    <ul class="sidebar-navbar-nav">
                        <li class="nav-item mb-[20px] last:mb-0">
                            <a href="javascript:void(0);" class="nav-link dropdown-toggle block relative text-white light:text-black transition-all duration-300 ease-in-out hover:text-primary">
                                Home
                            </a>
                         
                        </li>
						
								   <li class="nav-item relative">
                                <a href="javascript:void(0);" class="nav-link dropdown-toggle relative py-[20px] block !text-white transition-all duration-300 ease-in-out hover:underline">
                                    About Us
                                </a>
                                <ul class="dropdown-menu absolute min-w-[270px] xl:min-w-[300px] bg-navy-black py-[25px] transition-all duration-300 ease-in-out">
                                    <li class="nav-item relative mb-[17px] last:mb-0">
                                        <a href="about.html" class="nav-link relative text-white px-[25px] block transition-all duration-300 ease-in-out hover:text-primary">
                                           About Us & Team
                                        </a>
                                    </li>
                                    <li class="nav-item  relative mb-[17px] last:mb-0">
                                        <a href="ourmission.html" class="nav-link  relative text-white px-[25px] block transition-all duration-300 ease-in-out hover:text-primary">
                                            Our Mission
                                        </a>
                                    </li>
                                    <li class="nav-item relative mb-[17px] last:mb-0">
                                        <a href="vision.html" class="nav-link relative text-white px-[25px] block transition-all duration-300 ease-in-out hover:text-primary">
                                           Vision
                                        </a>
                                    </li>
                                </ul>
                            </li>
                                <li class="nav-item mb-[20px] last:mb-0">
                                    <a href="artists.html" class="nav-link block relative text-white light:text-black transition-all duration-300 ease-in-out hover:text-primary">
                                        Artists
                                    </a>
                                </li>
								<li class="nav-item mb-[20px] last:mb-0">
                                    <a href="events.html" class="nav-link block relative text-white light:text-black transition-all duration-300 ease-in-out hover:text-primary">
                                        Events
                                    </a>
                                </li>
                        <li class="nav-item mb-[20px] last:mb-0">
                            <a href="talent-form.php" class="nav-link block relative text-white light:text-black transition-all duration-300 ease-in-out hover:text-primary">
                                Talent Form
                            </a>
                        </li>
						  <li class="nav-item mb-[20px] last:mb-0">
                            <a href="contact.php" class="nav-link block relative text-white light:text-black transition-all duration-300 ease-in-out hover:text-primary">
                                Contact Us
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="p-[20px] md:p-[30px] lg:p-[40px]">
                    
                    <div class="mt-[20px] md:mt-[30px] lg:mt-[40px]"></div>
                    <h3 class="!font-semibold text-base md:text-lg lg:text-xl mb-[15px] lg:mb-[20px]">
                        Get In Touch
                    </h3>
                    <ul>
                        <li class="group flex items-center gap-[15px] mb-[15px] md:mb-[20px] last:mb-0">
                            <div class="flex items-center justify-center flex-none bg-black light:bg-[#f9f9f9] border border-white/20 light:border-black/10 text-primary w-[51px] h-[51px] rounded-full text-2xl transition-all duration-300 ease-in-out group-hover:bg-primary group-hover:border-primary group-hover:text-white">
                                <i class="ri-mail-line"></i>
                            </div>
                            <div>
                                <span class="block font-semibold mb-[3px] text-[#a0a0a0] light:text-body">
                                    Email Us
                                </span>
                                <a href="mailto:Musicmonkeydigital@gmail.com" class="light:text-black transition-all duration-300 ease-in-out hover:text-primary">
                                    <span class="__cf_email__" data-cfemail="d0b2bfbfbbb9beb790bda5a3b6b9a8feb3bfbd">Musicmonkeydigital@gmail.com</span>
                                </a>
                            </div>
                        </li>
                        <li class="group flex items-center gap-[15px] mb-[15px] md:mb-[20px] last:mb-0">
                            <div class="flex items-center justify-center flex-none bg-black light:bg-[#f9f9f9] border border-white/20 light:border-black/10 text-primary w-[51px] h-[51px] rounded-full text-2xl transition-all duration-300 ease-in-out group-hover:bg-primary group-hover:border-primary group-hover:text-white">
                                <i class="ri-phone-line"></i>
                            </div>
                            <div>
                                <span class="block font-semibold mb-[3px] text-[#a0a0a0] light:text-body">
                                    Call Us
                                </span>
                                <a href="tel:+919867256229" class="light:text-black transition-all duration-300 ease-in-out hover:text-primary">
                                    +91 98672 56229(WhatsApp Only)
                                </a>
                            </div>
                        </li>
                        <li class="group flex items-center gap-[15px] mb-[15px] md:mb-[20px] last:mb-0">
                            <div class="flex items-center justify-center flex-none bg-black light:bg-[#f9f9f9] border border-white/20 light:border-black/10 text-primary w-[51px] h-[51px] rounded-full text-2xl transition-all duration-300 ease-in-out group-hover:bg-primary group-hover:border-primary group-hover:text-white">
                                <i class="ri-map-pin-line"></i>
                            </div>
                            <div>
                                <span class="block font-semibold mb-[3px] text-[#a0a0a0] light:text-body">
                                    Visit Us
                                </span>
                                <a href="#" target="_blank" class="light:text-black transition-all duration-300 ease-in-out hover:text-primary">
                                   Office No.702, Gazdar Enclave,Opp. Yashraj Studios,Veera Desai Rd,Andheri (W), Mumbai ,Maharashtra, 400102.
                                </a>
                            </div>
                        </li>
                       
                    </ul>
                    <div class="mt-[20px] md:mt-[30px] lg:mt-[40px]"></div>
                    <h3 class="!font-semibold text-base md:text-lg lg:text-xl mb-[15px]">
                        Follow Us
                    </h3>
                    <ul class="flex items-center flex-wrap gap-[20px] text-lg">
                        <li>
                            <a href="#" class="flex items-center gap-[5px] leading-none transition-all duration-300 ease-in-out hover:text-primary">
                                <i class="ri-youtube-fill"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-[5px] leading-none transition-all duration-300 ease-in-out hover:text-primary">
                                <i class="ri-facebook-fill"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-[5px] leading-none transition-all duration-300 ease-in-out hover:text-primary">
                                <i class="ri-tiktok-fill"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-[5px] leading-none transition-all duration-300 ease-in-out hover:text-primary">
                                <i class="ri-instagram-line"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-[5px] leading-none transition-all duration-300 ease-in-out hover:text-primary">
                                <i class="ri-spotify-line"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-[5px] leading-none transition-all duration-300 ease-in-out hover:text-primary">
                                <i class="ri-soundcloud-fill"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-[5px] leading-none transition-all duration-300 ease-in-out hover:text-primary">
                                <i class="ri-vimeo-fill"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="backdrop"></div>
        <!-- End Sidebar Modal -->
		
        
          
        <!-- Page Banner -->
        <div class="bg-black text-white relative z-[1] pt-[110px] md:pt-[150px] lg:pt-[130px] xl:pt-[170px] light:overflow-hidden">
            <div class="container lg:!max-w-full xl:!max-w-[1650px]">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-[25px] items-center">
                    <div>
                        <div class="ltr:lg:ml-auto rtl:lg:mr-auto lg:max-w-[455px] xl:max-w-[630px]">
                            <h1 class="mb-[10px] md:mb-[15px] lg:mb-[20px] !text-white text-3xl md:text-5xl lg:text-6xl xl:text-[64px] text_animation">
                             CONTACT US
                            </h1>
                            <ul class="md:text-base lg:text-lg flex items-center flex-wrap gap-[15px]">
                                <li>
                                    <a href="index.html" class="transition-all duration-300 ease-in-out hover:text-primary">
                                        HOME
                                    </a>
                                </li>
                                <li>
                                    <div class="w-[2px] h-[15px] md:h-[20px] bg-white rotate-[15deg]"></div>
                                </li>
                                <li>
                                   CONTACT US
                                </li>
                            </ul>
                        </div>
                    </div>
                   <div class="relative ltr:xl:ml-auto rtl:xl:mr-auto xl:max-w-[575px]">
                        <img src="assets/images/page-banner3.jpg" alt="page-banner-image">
                        <ul class="flex flex-wrap gap-[15px] sm:gap-[20px] md:gap-[30px] xl:gap-[50px] absolute bottom-0 left-0 right-0 p-[15px] sm:p-[20px] md:p-[30px]">
                            <li>
                                <span class="block mb-[3px]">
                                    Call Us
                                </span>
                                <a href="tel+919867256229" class="font-bold text-md md:text-lg lg:text-xl transition-all duration-300 ease-in-out hover:text-primary">
                                    +91 98672 56229(WhatsApp Only)
                                </a>
                            </li>
                            <li>
                                <span class="block mb-[3px]">
                                    Email Us
                                </span>
                                <a href="mailto:Musicmonkeydigital@gmail.com" class="font-bold text-md md:text-lg lg:text-xl transition-all duration-300 ease-in-out hover:text-primary">
                                    <span class="__cf_email__" data-cfemail="88eae7e7e3e1e6efc8e5fdfbeee1f0a6ebe7e5">Musicmonkeydigital@gmail.com</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="absolute top-0 left-0 right-0 -z-[2] text-center mx-auto">
                <img src="assets/images/shapes/shape13.png" class="w-full" alt="shape13">
            </div>
        </div>
        <!-- End Page Banner -->
        
        <!-- Contact Us -->
        <div class="py-[60px] md:py-[80px] lg:py-[100px] xl:py-[120px] relative z-[1]">
            <div class="container">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-[25px]">
                    <div class="lg:col-span-1">
                        <h3 class="!font-semibold text-lg md:text-xl mb-[20px] md:mb-[25px]">
                            Get In Touch
                        </h3>
                        <ul class="mb-[30px] md:mb-[40px]">
                            <li class="group flex items-center gap-[15px] mb-[20px] md:mb-[25px] last:mb-0">
                                <div class="w-[50px] h-[50px] rounded-full text-primary bg-navy-black light:bg-[#f9f9f9] flex items-center justify-center text-2xl flex-none transition-all duration-300 ease-in-out group-hover:bg-primary group-hover:text-white">
                                    <i class="ri-mail-line"></i>
                                </div>
                                <div>
                                    <span class="block font-semibold mb-[4px]">
                                        Email Us
                                    </span>
                                    <a href="mailt:Musicmonkeydigital@gmail.com" class="text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                        <span class="__cf_email__" data-cfemail="f1939e9e9a989f96b19c8482979889df929e9c">Musicmonkeydigital@gmail.com</span>
                                    </a>
                                </div>
                            </li>
                            <li class="group flex items-center gap-[15px] mb-[20px] md:mb-[25px] last:mb-0">
                                <div class="w-[50px] h-[50px] rounded-full text-primary bg-navy-black light:bg-[#f9f9f9] flex items-center justify-center text-2xl flex-none transition-all duration-300 ease-in-out group-hover:bg-primary group-hover:text-white">
                                    <i class="ri-phone-line"></i>
                                </div>
                                <div>
                                    <span class="block font-semibold mb-[4px]">
                                        Call Us
                                    </span>
                                    <a href="tel:+919867256229" class="text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                        +91 98672 56229
                                    </a>
                                </div>
                            </li>
                            <li class="group flex items-center gap-[15px] mb-[20px] md:mb-[25px] last:mb-0">
                                <div class="w-[50px] h-[50px] rounded-full text-primary bg-navy-black light:bg-[#f9f9f9] flex items-center justify-center text-2xl flex-none transition-all duration-300 ease-in-out group-hover:bg-primary group-hover:text-white">
                                    <i class="ri-map-pin-line"></i>
                                </div>
                                <div>
                                    <span class="block font-semibold mb-[4px]">
                                        Visit Us
                                    </span>
                                    <span class="block text-[#a0a0a0] light:text-body">
                                        MUSICMONKEY ENTERTAINMENT LLP, Office No.702, Gazdar Enclave,Opp. Yashraj Studios, Veera Desai Rd, Andheri (W), Mumbai, Maharashtra, 400102.
                                    </span>
                                </div>
                            </li>
                        </ul>
                       
                       
                    </div>
                    <div class="lg:col-span-2">
                        <div class="bg-navy-black light:bg-[#f9f9f9] p-[20px] md:p-[30px] lg:p-[40px] xl:p-[50px]">
                            <h3 class="!font-semibold text-lg md:text-xl mb-[20px] md:mb-[25px]">
                                Send Us a Message
                            </h3>
                                 <form method="POST" enctype="multipart/form-data">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-[20px] md:gap-[25px]">
                                    <div>
                                        <label for="firstName" class="block mb-[8px] text-[#a0a0a0] light:text-body">
                                            First Name <span class="text-[#FF0004]">*</span>
                                        </label>
                                        <input type="text" class="form-input !bg-black light:!bg-white" name="first_name" id="firstName" placeholder="Your first name">
                                    </div>
                                    <div>
                                        <label for="lastName" class="block mb-[8px] text-[#a0a0a0] light:text-body">
                                            Last Name <span class="text-[#FF0004]">*</span>
                                        </label>
                                        <input type="text" class="form-input !bg-black light:!bg-white" name="last_name" id="lastName" placeholder="Your last name">
                                    </div>
                                    <div>
                                        <label for="emailAddress" class="block mb-[8px] text-[#a0a0a0] light:text-body">
                                            Email Address <span class="text-[#FF0004]">*</span>
                                        </label>
                                        <input type="email" class="form-input !bg-black light:!bg-white" name="email" id="emailAddress" placeholder="your.email@example.com">
                                    </div>
                                    <div>
                                        <label for="subject" class="block mb-[8px] text-[#a0a0a0] light:text-body">
                                            Subject
                                        </label>
                                        <input type="text" class="form-input !bg-black light:!bg-white" name="subject" id="subject" placeholder="Your subject">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label for="message" class="block mb-[8px] text-[#a0a0a0] light:text-body">
                                            Message
                                        </label>
                                        <textarea name="message" id="message" class="form-input !bg-black light:!bg-white" placeholder="Tell us how we can help you..."></textarea>
                                    </div>
									<!-- FILE ATTACH -->
									<div class="md:col-span-2">
									<label class="block mb-[8px] text-[#a0a0a0]">
									Attach File
									</label>

									<div class="flex items-center gap-3">

									<label for="fileUpload" class="cursor-pointer bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
									Choose File
									</label>

									<span id="fileName" class="text-sm text-gray-400"> &nbsp;&nbsp;No file selected</span>

									<input type="file" id="fileUpload" name="file" class="hidden">

									</div>
									</div>
										<?php if(!empty($success)){ ?>

											<div style="color:white;padding:12px;margin-bottom:20px;border-radius:6px;width:350px;">
											<?php echo $success; ?>
											</div>

										<?php } ?>
									
                                    <div class="md:col-span-2">
                                        <button type="submit" class="primary-btn">
                                            Submit
                                        </button>
                                    </div>
                                </div>
                            </form>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Contact Us -->

        <!-- Maps -->
        <div class="container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.3669210059647!2d72.83114457502903!3d19.135409532081393!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b62388a96edb%3A0xb7681ffdba20b53e!2sYash%20Raj%20Films%20Private%20Limited!5e0!3m2!1sen!2sin!4v1773660275064!5m2!1sen!2sin" class="w-full h-[400px] xl:h-[500px] border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        
		
		</div>
        <!-- End Maps -->

    
    
            <!-- Footer -->
        <footer class="pt-[60px] md:pt-[80px] lg:pt-[100px] xl:pt-[120px]">
            <div class="container">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[25px]">
                    <div>
                        <a href="index.html" class="inline-block mb-[25px] md:mb-[30px] lg:mb-[35px]">
                            <img src="assets/images/logo.png" class="light:!hidden" alt="logo">
                            <img src="assets/images/logo.png" class="!hidden light:!inline-block" alt="black-logo">
                        </a>
                        <ul class="mb-[20px] md:mb-[25px] lg:mb-[30px]">
                            <li class="mb-[12px] last:mb-0">
                                Call: <a href="tel:+919867256229" class="text-primary transition-all duration-300 ease-in-out hover:underline">+91 98672 56229(WhatsApp Only)</a>
                            </li>
                            <li class="mb-[12px] last:mb-0">
                                Email: <a href="mailto:Musicmonkeydigital@gmail.com" class="text-[#a0a0a0] light:text-body underline transition-all duration-300 ease-in-out hover:text-primary"><span class="__cf_email__" data-cfemail="5f373a3333301f322a2c393627713c3032">Musicmonkeydigital@gmail.com</span></a>
                            </li>
                        </ul>
                        <h3 class="!font-semibold text-lg md:text-xl mb-[15px]">
                           Address :
                        </h3>
                        <p class="text-[#a0a0a0] light:text-body">
                            Office No.702, Gazdar Enclave,Opp. Yashraj Studios,Veera Desai Rd,Andheri (W), Mumbai ,Maharashtra, 400102.
                        </p>
                    </div>
                    <div class="ltr:xl:pl-[125px] rtl:xl:pr-[125px]">
                        <h3 class="!font-semibold text-lg md:text-xl mb-[15px] md:mb-[20px]">
                            Explore
                        </h3>
                        <ul>
                            <li class="mb-[12px] last:mb-0">
                                <a href="index.html" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    Home
                                </a>
                            </li>
                            
                            <li class="mb-[12px] last:mb-0">
                                <a href="about.html" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    About
                                </a>
                            </li>
							 <li class="mb-[12px] last:mb-0">
                                <a href="artists.html" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    Artists
                                </a>
                            </li>
							<li class="mb-[12px] last:mb-0">
                                <a href="events.html" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    Events
                                </a>
                            </li>
                           
                            <li class="mb-[12px] last:mb-0">
                                <a href="contact.php" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    Contact
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="ltr:xl:pl-[80px] rtl:xl:pr-[80px]">
                        <h3 class="!font-semibold text-lg md:text-xl mb-[15px] md:mb-[20px]">
                            Location
                        </h3>
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.3669210059647!2d72.83114457502903!3d19.135409532081393!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b62388a96edb%3A0xb7681ffdba20b53e!2sYash%20Raj%20Films%20Private%20Limited!5e0!3m2!1sen!2sin!4v1773660275064!5m2!1sen!2sin" width="200" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        
                        <!--<ul>
                            <li class="mb-[12px] last:mb-0">
                                <a href="music-details.html" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    Ethereal
                                </a>
                            </li>
                            <li class="mb-[12px] last:mb-0">
                                <a href="music-details.html" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    Horizon
                                </a>
                            </li>
                            <li class="mb-[12px] last:mb-0">
                                <a href="music-details.html" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    Resonance
                                </a>
                            </li>
                            <li class="mb-[12px] last:mb-0">
                                <a href="music-details.html" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    Celestial
                                </a>
                            </li>
                            <li class="mb-[12px] last:mb-0">
                                <a href="music-details.html" class="inline-block text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    First Light
                                </a>
                            </li>
                        </ul>-->
                    </div>
                    <div class="ltr:xl:pl-[45px] rtl:xl:pr-[45px]">
                        <h3 class="!font-semibold text-lg md:text-xl mb-[15px] md:mb-[20px]">
                            Connect
                        </h3>
                        <ul>
                            <li class="mb-[12px] last:mb-0">
                                <a href="#" class="flex items-center gap-[5px] text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    <i class="ri-facebook-fill text-white light:text-black relative -top-px"></i>
                                    Facebook
                                </a>
                            </li>
                            <li class="mb-[12px] last:mb-0">
                                <a href="#" class="flex items-center gap-[5px] text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    <i class="ri-youtube-fill text-white light:text-black relative -top-px"></i>
                                    YouTube
                                </a>
                            </li>
                            <li class="mb-[12px] last:mb-0">
                                <a href="#" class="flex items-center gap-[5px] text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    <i class="ri-tiktok-fill text-white light:text-black relative -top-px"></i>
                                    TikTok
                                </a>
                            </li>
                            <li class="mb-[12px] last:mb-0">
                                <a href="#" class="flex items-center gap-[5px] text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    <i class="ri-instagram-fill text-white light:text-black relative -top-px"></i>
                                    Instagram
                                </a>
                            </li>
                            <li class="mb-[12px] last:mb-0">
                                <a href="#" class="flex items-center gap-[5px] text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                    <i class="ri-spotify-fill text-white light:text-black relative -top-px"></i>
                                    Spotify
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="pt-[60px] md:pt-[80px] lg:pt-[100px] xl:pt-[120px]"></div>
                <div class="text-center ltr:md:text-left rtl:md:text-right grid grid-cols-1 md:grid-cols-2 gap-[15px] md:gap-[25px] items-center border-t border-white/10 light:border-black/10 py-[20px] md:py-[30px] lg:py-[40px]">
                    <p class="text-[#a0a0a0] light:text-body !mb-0">
                         © <span class="text-white">2023 – Music Monkey</span>. All Rights Reserved. 
                    </p>
                    <ul class="flex items-center justify-center md:justify-end flex-wrap gap-[10px] md:gap-[15px] lg:gap-[20px]">
                        <li>
                            <a href="privacy-policy.html" class="text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                Privacy Policy
                            </a>
                        </li>
                        <li>
                            <div class="w-px h-[14px] bg-[#a0a0a0] opacity-60"></div>
                        </li>
                        <li>
                            <a href="terms-of-service.html" class="text-[#a0a0a0] light:text-body transition-all duration-300 ease-in-out hover:text-primary">
                                Terms of Service
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </footer>
        <!-- End Footer -->
        
        
        <!-- Back To Top -->
        <button
            type="button"
            id="backToTopBtn"
        >
            <i class="flaticon-up-arrow"></i>
        </button>
        <!-- End Back To Top -->

        <!-- Light/Dark Mode -->
        <button type="button" id="lightDarkToggle">
            <i class="ri-moon-fill"></i>
        </button>
        <!-- End Light/Dark Mode -->

<script>
document.getElementById("fileUpload").addEventListener("change", function(){
let fileName = this.files[0]?.name || "No file selected";
document.getElementById("fileName").textContent = fileName;
});
</script>
        <!-- Links Of JS File -->
        <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/swiper-bundle.min.js"></script>
        <script src="assets/js/parallax.min.js"></script>
        <script src="assets/js/gsap.min.js"></script>
        <script src="assets/js/ScrollTrigger.min.js"></script>
        <script src="assets/js/SplitText.min.js"></script>
        <script src="assets/js/scrollCue.min.js"></script>
        <script src="assets/js/ukiyo.min.js"></script>
        <script src="assets/js/lenis.js"></script>
        <script src="assets/js/fslightbox.js"></script>
        <script src="assets/js/gsap-custom.js"></script>
        <script src="assets/js/custom.js"></script>
    </body>
</html>