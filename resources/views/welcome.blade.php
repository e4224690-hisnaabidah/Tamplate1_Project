<!DOCTYPE html>
<html lang="en" class="no-js" >
<head>

    <!--- basic page needs
    ================================================== -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lounge</title>

    <script>
        document.documentElement.classList.remove('no-js');
        document.documentElement.classList.add('js');
    </script>

    <!-- CSS
    ================================================== -->
    <link rel="stylesheet" href="css/vendor.css">
    <link rel="stylesheet" href="css/styles.css">

    <!-- favicons
    ================================================== -->
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="manifest" href="site.webmanifest">

</head>


<body id="top">
    
    <!-- preloader
    ================================================== -->
    <div id="preloader">
        <div id="loader" class="dots-fade">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- page wrap
    ================================================== -->
    <div id="page" class="s-pagewrap ss-home">


        <!-- # site header 
        ================================================== -->
        <header class="s-header">

            <div class="container s-header__content">
                
                <div class="s-header__block">
                    <div class="header-logo">
                        <a class="logo" href="index.html">
                            <img src="images/logo2.png" alt="Homepage">
                        </a>
                    </div>
                    <a class="header-menu-toggle" href="#0"><span>Playlist</span></a>
                </div> <!-- end s-header__block -->
            
                <nav class="header-nav">    
                    <ul class="header-nav__links">
                        <li class="current"><a class="smoothscroll" href="#home">Home</a></li>
                        <li><a class="smoothscroll" href="#about">About</a></li>
                        <li><a class="smoothscroll" href="#playlist">Playlist</a></li>
                        <li><a class="smoothscroll" href="#album">Album</a></li>
                    </ul> <!-- end header-nav__links -->  
                    
                    <div class="header-contact">
                        <a href="tel:+" class="header-contact__num btn">
                            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" width="24" height="24" color="#000000"><defs><style>.cls-6376396cc3a86d32eae6f0dc-1{fill:none;stroke:currentColor;stroke-miterlimit:10;}</style></defs><path class="cls-6376396cc3a86d32eae6f0dc-1" d="M19.64,21.25c-2.54,2.55-8.38.83-13-3.84S.2,6.9,2.75,4.36L5.53,1.57,10.9,6.94l-2,2A2.18,2.18,0,0,0,8.9,12L12,15.1a2.18,2.18,0,0,0,3.07,0l2-2,5.37,5.37Z"></path></svg>
                            555-123-3456
                        </a>
                    </div> <!-- end header-contact -->
                </nav> <!-- end header-nav -->         
            
            </div> <!-- end s-header__content -->

        </header> <!-- end s-header -->


        <!-- # intro
        ================================================== -->
        <section id="intro" class="container s-intro target-section">

            <div class="grid-block s-intro__content">

                <div class="intro-header">
                    <div class="intro-header__overline">Welcome to</div>
                    <h1 class="intro-header__big-type">
                        My <br>
                        Spotify
                    </h1>
                </div> <!-- end intro-header -->

               
                <div class="intro-block-content">

                    <figure class="intro-block-content__pic">
                        <img src="images/spoty2.jpg" 
                             srcset="images/spoty2.jpg 1x, 
                             images/spoty2.jpg 2x" alt=""> 
                    </figure> <!-- end intro-pic-secondary -->   

                    <div class="intro-block-content__text-wrap">
                        <p class="intro-block-content__text">
                            My Spotify menyajikan playlist pribadi berisi lagu-lagu yang saya pilih sendiri, mulai dari yang santai, semangat, hingga yang cocok untuk menemani perjalanan.
                        </p>
                        
                        <ul class="intro-block-content__social">
                            <li><a href="#0">FB</a></li>
                            <li><a href="#0">IG</a></li>
                            <li><a href="#0">PI</a></li>
                            <li><a href="#0">X</a></li>
                        </ul>
                    </div> <!-- end intro-block-content__social -->   

                </div> <!-- end intro-block-content -->

                <div class="intro-scroll">
                    <a class="smoothscroll" href="#about">                            
                        <span class="intro-scroll__circle-text"></span>
                        <span class="intro-scroll__text u-screen-reader-text">Scroll Down</span>
                        <div class="intro-scroll__icon">
                            <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m5.214 14.522s4.505 4.502 6.259 6.255c.146.147.338.22.53.22s.384-.073.53-.22c1.754-1.752 6.249-6.244 6.249-6.244.144-.144.216-.334.217-.523 0-.193-.074-.386-.221-.534-.293-.293-.766-.294-1.057-.004l-4.968 4.968v-14.692c0-.414-.336-.75-.75-.75s-.75.336-.75.75v14.692l-4.979-4.978c-.289-.289-.761-.287-1.054.006-.148.148-.222.341-.221.534 0 .189.071.377.215.52z" fill-rule="nonzero"/></svg>
                        </div>
                    </a>
                </div> <!-- end intro-scroll -->

            </div> <!-- grid-block -->            

        </section> <!-- end s-intro -->


        <!-- # about
        ================================================== -->
        <section id="about" class="container s-about target-section">

            <div class="row s-about__content">

                <div class="column xl-4 lg-5 md-12 s-about__content-start">

                    <div class="section-header" data-num="01">
                        <h2 class="text-display-title">Our Story</h2>
                    </div>  

                    <figure class="about-pic-primary">
                        <img src="images/spotyy.jpg" 
                             srcset="images/spotyy.jpg 1x, 
                             images/spotyy.jpg 2x" alt=""> 
                    </figure>

                </div> <!-- end s-about__content-start -->

                <div class="column xl-6 lg-6 md-12 s-about__content-end">                   
                    <p>
                    My Spotify adalah ruang kecil yang penuh cerita. Sebuah tempat di mana setiap lagu bukan sekadar suara, tetapi fragmen emosi, kenangan, dan suasana hati yang ingin kamu simpan. Spotify menjadi kanvas luasnya, sementara playlist kamu adalah lukisan personal yang berisi warna-warna musik yang kamu pilih sendiri.
                    </p>

                    <p>
                    Di dalamnya, setiap track tersusun rapi seperti bab dalam sebuah jurnal ada lagu yang menemani saat kamu ingin tenang, musik yang membuat hari terasa lebih hidup, sampai melodi yang kamu putar ketika ingin menghilang sebentar dari hiruk pikuk. My Spotify menjadi rumah bagi semua itu: rangkuman selera, perjalanan mood, dan vibe yang membuat kamu merasa “ini gue banget.”
                    </p>

                    <p>
                    Playlist ini bukan hanya kumpulan lagu, tapi identitas kecil yang kamu bagikan lewat musik. Ada ritme lembut untuk malam yang sunyi, beat energik untuk hari yang produktif, hingga nada-nada sendu yang terasa hangat saat hati sedang butuh tempat pulang. Dengan tampilan sederhana namun estetik, My Spotify menampilkan sisi diri kamu dalam bentuk yang paling jujur melalui musik pilihanmu.                    
                    </p>

                    <p>
                    Di website ini, My Spotify akan jadi sorotan utama. Bukan hanya playlist, tapi cerita di balik apa yang kamu dengarkan. Sebuah ruang estetik, personal, dan bebas—tempat musik menyatu dengan gaya dan suasana yang kamu bangun sendiri.
                    </p>

                   

                </div> <!--end column -->
                
            </div> <!-- end s-about__content-end -->
            
        </section> <!-- end s-about -->   


        <!-- # menu
        ================================================== -->
        <section id="menu" class="container s-menu target-section">

            <div class="row s-menu__content">
                
                <div class="column xl-4 lg-5 md-12 s-menu__content-start">

                    <div class="section-header" data-num="02">
                        <h2 class="text-display-title">Our Playlist</h2>
                    </div>  

                    <nav class="tab-nav">
                        <ul class="tab-nav__list"> 
                            <li>
                                <a href="tab-signature-blends">
                                    <span>Midnight Calm</span>
                                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m14.523 18.787s4.501-4.505 6.255-6.26c.146-.146.219-.338.219-.53s-.073-.383-.219-.53c-1.753-1.754-6.255-6.258-6.255-6.258-.144-.145-.334-.217-.524-.217-.193 0-.385.074-.532.221-.293.292-.295.766-.004 1.056l4.978 4.978h-14.692c-.414 0-.75.336-.75.75s.336.75.75.75h14.692l-4.979 4.979c-.289.289-.286.762.006 1.054.148.148.341.222.533.222.19 0 .378-.072.522-.215z" fill-rule="nonzero"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="#tab-pastries">
                                    <span>Soft Girl Vibes</span>
                                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m14.523 18.787s4.501-4.505 6.255-6.26c.146-.146.219-.338.219-.53s-.073-.383-.219-.53c-1.753-1.754-6.255-6.258-6.255-6.258-.144-.145-.334-.217-.524-.217-.193 0-.385.074-.532.221-.293.292-.295.766-.004 1.056l4.978 4.978h-14.692c-.414 0-.75.336-.75.75s.336.75.75.75h14.692l-4.979 4.979c-.289.289-.286.762.006 1.054.148.148.341.222.533.222.19 0 .378-.072.522-.215z" fill-rule="nonzero"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="#tab-gourmet-treats">
                                    <span>City Lights Mood</span>
                                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m14.523 18.787s4.501-4.505 6.255-6.26c.146-.146.219-.338.219-.53s-.073-.383-.219-.53c-1.753-1.754-6.255-6.258-6.255-6.258-.144-.145-.334-.217-.524-.217-.193 0-.385.074-.532.221-.293.292-.295.766-.004 1.056l4.978 4.978h-14.692c-.414 0-.75.336-.75.75s.336.75.75.75h14.692l-4.979 4.979c-.289.289-.286.762.006 1.054.148.148.341.222.533.222.19 0 .378-.072.522-.215z" fill-rule="nonzero"/></svg>
                                </a>
                            </li>
                        </ul>
                    </nav> <!-- end tab-nav -->

                </div> <!-- end s-menu__content-start -->

                <div class="column xl-6 lg-6 md-12 s-menu__content-end">

                    <div class="tab-content menu-block">

                        <div id="tab-signature-blends" class="menu-block__group tab-content__item">

                            <h6 class="menu-block__cat-name">
                                Midnight Calm
                            </h6>

                            <ul class="menu-list">
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>I Like Me Better</h4>
                                        <p>
                                        Lauv           
                                         </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Double Take</h4>
                                        <p>
                                        Dhruv 
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Here With Me</h4>
                                        <p>
                                           d4vd
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Until I Found You</h4>
                                        <p>
                                        Stephen Sanchez
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Glue Song</h4>
                                        <p>
                                            beabadoobee
                                        </p>
                                    </div>
                                   
                                </li>
                            </ul> <!-- end menu-list -->

                        </div> <!-- end tab-content__item -->


                        <div id="tab-pastries" class="menu-block__group tab-content__item">

                            <h6 class="menu-block__cat-name">
                                Soft Girl Vibes
                            </h6>

                            <ul class="menu-list">
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Lover</h4>
                                        <p>
                                        Taylor Swift
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Ocean Eyes</h4>
                                        <p>
                                            Billie Eilish
                                        </p>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>telepatía</h4>
                                        <p>
                                        Kali Uchis
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Sunflower</h4>
                                        <p>
                                        Rex Orange County
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Not Your Barbie Girl</h4>
                                        <p>
                                        Ava Max
                                        </p>
                                    </div>
                                   
                                </li>
                            </ul> <!-- end menu-list -->

                        </div> <!-- end tab-content__item -->


                        <div id="tab-gourmet-treats" class="menu-block__group tab-content__item">

                            <h6 class="menu-block__cat-name">
                                City Lights Mood
                            </h6>

                            <ul class="menu-list">
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Blinding Lights</h4>
                                        <p>
                                        The Weeknd
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Paint The Town Red</h4>
                                        <p>
                                        Doja Cat
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Super Shy</h4>
                                        <p>
                                        NewJeans
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Kill Bill</h4>
                                        <p>
                                        SZA
                                        </p>
                                    </div>
                                    
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Cruel Summer</h4>
                                        <p>
                                        Taylor Swift
                                        </p>
                                    </div>
                                   
                                </li>
                            </ul> <!-- end menu-list -->
                            
                        </div> <!-- end tab-content__item -->

                    </div> <!-- menu-block -->

                </div> <!-- end s-menu__content-end -->

            </div> <!-- end s-menu__content -->

        </section> <!-- end s-menu -->  


        <!-- # gallery
        ================================================== -->
        <section id="gallery" class="container s-gallery target-section">

            <div class="row s-gallery__header">
                <div class="column xl-12 section-header-wrap">
                    <div class="section-header" data-num="03">
                        <h2 class="text-display-title">Album</h2>
                    </div>               
                </div> <!-- end section-header-wrap -->   
            </div> <!-- end s-gallery__header -->   

            <div class="gallery-items grid-cols grid-cols--wrap">

                <div class="gallery-items__item grid-cols__column">
                    <a href="images/gallery/large/l-album2.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="images/gallery/album2.jpg" 
                            srcset="images/gallery/album2.jpg 1x, 
                                    images/gallery/album2.jpg 2x" alt="">                                
                    </a>
                </div> <!-- end gallery-items__item-->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="images/gallery/large/l-album9.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="images/gallery/album9.jpg" 
                            srcset="images/gallery/album9.jpg 1x, 
                                    images/gallery/album9.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="images/gallery/large/l-album3.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="images/gallery/album3.jpg" 
                            srcset="images/gallery/album3.jpg 1x, 
                                    images/gallery/album3.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="images/gallery/large/l-album4.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="images/gallery/album4.jpg" 
                            srcset="images/gallery/album4.jpg 1x, 
                                    images/gallery/album4.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="images/gallery/large/l-album5.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="images/gallery/album5.jpg" 
                            srcset="images/gallery/album5.jpg 1x, 
                                    images/gallery/album5.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="images/gallery/large/l-album6.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="images/gallery/album6.jpg" 
                            srcset="images/gallery/album6.jpg 1x, 
                                    images/gallery/album6.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="images/gallery/large/l-album7.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="images/gallery/album7.jpg" 
                            srcset="images/gallery/album7.jpg 1x, 
                                    images/gallery/album7.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="images/gallery/large/l-album8.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="images/gallery/album8.jpg" 
                            srcset="images/gallery/album8.jpg 1x, 
                                    images/gallery/album9.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
                
            </div> <!-- end grid-list-items -->

        </section> <!-- end s-gallery -->  


        <!-- # my-spotify-highlights
        ================================================== -->
        <section id="testimonials" class="container s-testimonials">

            <div class="row s-testimonials__content">
                <div class="column xl-12">

                    <h3 class="testimonials-title u-text-center">My Spotify Highlights</h3>

                    <div class="swiper-container testimonials-slider">    
                        <div class="swiper-wrapper">

                            <div class="testimonials-slider__slide swiper-slide">
                                <div class="testimonials-slider__author">
                                    <img src="images/avatars/user-02.jpg" alt="Playlist Cover" class="testimonials-slider__avatar">
                                    <cite class="testimonials-slider__cite">
                                        Daily Chill
                                        <span>Soft • Calm • Vibey</span>
                                    </cite>
                                </div>
                                <p>
                                    Playlist penuh lagu tenang untuk menemani kegiatan santai, belajar, atau healing ringan. 
                                    Vibes lembut yang bikin suasana terasa lebih hangat dan nyaman setiap kali kamu mendengarkannya.
                                </p>
                            </div>

                            <div class="testimonials-slider__slide swiper-slide">
                                <div class="testimonials-slider__author">
                                    <img src="images/avatars/user-03.jpg" alt="Playlist Cover" class="testimonials-slider__avatar">
                                    <cite class="testimonials-slider__cite">
                                        Night Drive
                                        <span>Moody • Aesthetic • Deep</span>
                                    </cite>
                                </div>
                                <p>
                                    Campuran lagu-lagu modern yang gelap namun elegan. Cocok untuk perjalanan malam, 
                                    fokus, atau sekadar menikmati ambience yang misterius tapi tetap estetik.
                                </p>
                            </div>

                            <div class="testimonials-slider__slide swiper-slide">
                                <div class="testimonials-slider__author">
                                    <img src="images/avatars/user-01.jpg" alt="Playlist Cover" class="testimonials-slider__avatar">
                                    <cite class="testimonials-slider__cite">
                                        Fresh Pop
                                        <span>Trending • Energetic</span>
                                    </cite>
                                </div>
                                <p>
                                    Kumpulan lagu kekinian dengan beat ceria yang bikin mood naik. 
                                    Perfect buat mulai hari, latihan, atau sekadar nyari energi positif.
                                </p>
                            </div>

                        </div> <!-- end swiper-wrapper -->

                        <div class="swiper-pagination"></div>

                    </div> <!-- end testimonials-slider -->

                </div> <!-- end column -->
            </div> <!-- end s-testimonials__content -->

        </section>


        
        <!-- # footer  
        ================================================== -->
        <footer id="footer" class="container s-footer">  
                    
            <div class="row s-footer__top row-x-center">
                <div class="column xl-6 lg-8 md-10 footer-block footer-newsletter">                  

                    <h5>
                        Stay tuned for my latest playlists,  
                        music inspirations, and curated vibes.
                    </h5>

                    <div class="subscribe-form">
                        <form id="mc-form" class="mc-form">
                            <div class="mc-input-wrap">
                                <input type="email" name="EMAIL" id="mce-EMAIL" placeholder="Enter your email to stay updated" required>
                                <input type="submit" name="subscribe" value="Join" class="btn btn--primary">
                            </div> 
                            <div class="mc-status"></div>
                        </form>
                    </div>
                </div>
            </div>         

            <div class="row s-footer__main">             
                <div class="column xl-3 lg-12 footer-block s-footer__main-start">     

                    <div class="s-footer__logo">
                        <a class="logo" href="index.html">
                            <img src="images/logo2.png" alt="Homepage">
                        </a>
                    </div>  

                    <ul class="s-footer__social social-list">
                        <li>
                            <a href="#0">
                                <span class="u-screen-reader-text">Facebook</span>
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#0">
                                <span class="u-screen-reader-text">Instagram</span>
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#0">
                                <span class="u-screen-reader-text">Spotify</span>
                                <i class="fa-brands fa-spotify"></i>
                            </a>
                        </li>
                    </ul>
                </div>
                        
                <div class="column xl-9 lg-12 s-footer__main-end grid-cols grid-cols--wrap">

                    <div class="grid-cols__column footer-block">
                        <h6>About</h6>
                        <p>
                            My Spotify Playlist adalah ruang musik pribadi  
                            yang berisi lagu-lagu favorit, vibe pilihan,  
                            dan mood yang selalu berubah sesuai perjalanan harian.
                        </p>
                    </div>
                            
                    <div class="grid-cols__column footer-block">     
                        <h6>Contact Me</h6>
                        <ul class="link-list">
                            <li><a href="mailto:mysound@email.com">mysound@email.com</a></li>
                            <li><a href="#">DM Instagram</a></li>
                        </ul> 
                    </div>
                            
                    <div class="grid-cols__column footer-block">                   
                        <h6>Currently Listening</h6>
                        <ul class="opening-hours">
                            <li><span class="opening-hours__days">Mood Today</span><span class="opening-hours__time">Chill • Soft • Aesthetic Beats</span></li>
                            <li><span class="opening-hours__days">New Add</span><span class="opening-hours__time">Updated Weekly</span></li>
                        </ul> 
                    </div>  
                </div>               
            </div>
                    
            <div class="row s-footer__bottom">       
                <div class="column xl-6 lg-12">
                    <p class="ss-copyright">
                        <span>© My Spotify Playlist 2025</span> 
                        <span>Designed with ♥ for music lovers</span>
                    </p>
                </div>
            </div>         

            <div class="ss-go-top">
                <a class="smoothscroll" title="Back to Top" href="#top">                 
                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m14.523 18.787s4.501-4.505 6.255-6.26c.146-.146.219-.338.219-.53s-.073-.383-.219-.53c-1.753-1.754-6.255-6.258-6.255-6.258-.144-.145-.334-.217-.524-.217-.193 0-.385.074-.532.221-.293.292-.295.766-.004 1.056l4.978 4.978h-14.692c-.414 0-.75.336-.75.75s.336.75.75.75h14.692l-4.979 4.979c-.289.289-.286.762.006 1.054.148.148.341.222.533.222.19 0 .378-.072.522-.215z" fill-rule="nonzero"/></svg>
                </a>                                
                <span>Back To Top</span>   
            </div>
                    
        </footer>


    <!-- Java Script
    ================================================== -->
    <script src="js/plugins.js"></script>
    <script src="js/main.js"></script>

</body>
</html>