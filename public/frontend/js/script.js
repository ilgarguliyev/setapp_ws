(function(){
    'use strict';

    document.addEventListener('DOMContentLoaded', function(){

        var mobileMQ = window.matchMedia ? window.matchMedia('(max-width: 900px)') : { matches: false };
        var isMobile = function(){ return mobileMQ.matches; };

        // ----- Sticky header shadow on scroll -----
        var header = document.getElementById('siteHeader');
        if(header){
            var scrollRaf = 0;
            var headerScrolled = false;
            var applyHeaderState = function(){
                scrollRaf = 0;
                var shouldScroll = window.pageYOffset > 12;
                if(shouldScroll !== headerScrolled){
                    headerScrolled = shouldScroll;
                    header.classList.toggle('scrolled', shouldScroll);
                }
            };
            var onScroll = function(){
                if(scrollRaf) return;
                scrollRaf = requestAnimationFrame(applyHeaderState);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            requestAnimationFrame(applyHeaderState);
        }

        // ----- Mobile burger menu -----
        var burger = document.getElementById('navBurger');
        var navMain = document.getElementById('navMain');
        if(burger && navMain){
            burger.addEventListener('click', function(){
                var willOpen = !navMain.classList.contains('open');
                burger.classList.toggle('open', willOpen);
                navMain.classList.toggle('open', willOpen);
                document.body.style.overflow = willOpen ? 'hidden' : '';
            });

            navMain.querySelectorAll('.has-mega > .nav-link, .has-dropdown > .nav-link').forEach(function(link){
                link.addEventListener('click', function(e){
                    if(isMobile()){
                        e.preventDefault();
                        link.parentElement.classList.toggle('expanded');
                    }
                });
            });

            navMain.querySelectorAll('.mega-item, .dropdown-item, .nav-item:not(.has-mega):not(.has-dropdown) .nav-link').forEach(function(link){
                link.addEventListener('click', function(){
                    if(isMobile()){
                        burger.classList.remove('open');
                        navMain.classList.remove('open');
                        document.body.style.overflow = '';
                    }
                });
            });
        }

        // ----- Desktop nav dropdowns -----
        document.querySelectorAll('.has-mega, .has-dropdown').forEach(function(item){
            var closeTimer = null;
            var open = function(){
                if(isMobile()) return;
                if(closeTimer){ clearTimeout(closeTimer); closeTimer = null; }
                item.classList.add('is-open');
            };
            var scheduleClose = function(){
                if(isMobile()) return;
                if(closeTimer) clearTimeout(closeTimer);
                closeTimer = setTimeout(function(){
                    item.classList.remove('is-open');
                }, 150);
            };
            item.addEventListener('mouseenter', open);
            item.addEventListener('mouseleave', scheduleClose);
        });

        // ----- Language switcher -----
        var langSwitch = document.getElementById('langSwitch');
        if(langSwitch){
            var langBtn = langSwitch.querySelector('.lang-current');
            langBtn.addEventListener('click', function(e){
                e.stopPropagation();
                var willOpen = !langSwitch.classList.contains('is-open');
                langSwitch.classList.toggle('is-open', willOpen);
                langBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
            document.addEventListener('click', function(e){
                if(!langSwitch.contains(e.target)){
                    langSwitch.classList.remove('is-open');
                    langBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // ----- Smooth scroll for in-page anchors -----
        document.querySelectorAll('a[href^="#"]').forEach(function(a){
            a.addEventListener('click', function(e){
                var id = a.getAttribute('href');
                if(id.length > 1){
                    var target = document.querySelector(id);
                    if(target){
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });

        // ----- Fade-in observer -----
        var revealEls = document.querySelectorAll('.reveal');
        if(!revealEls.length) return;

        if('IntersectionObserver' in window){
            var io = new IntersectionObserver(function(entries){
                var visible = [];
                for(var i = 0; i < entries.length; i++){
                    if(entries[i].isIntersecting) visible.push(entries[i].target);
                }
                if(!visible.length) return;
                requestAnimationFrame(function(){
                    for(var j = 0; j < visible.length; j++){
                        visible[j].classList.add('visible');
                        io.unobserve(visible[j]);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            for(var k = 0; k < revealEls.length; k++){
                io.observe(revealEls[k]);
            }
        } else {
            requestAnimationFrame(function(){
                for(var m = 0; m < revealEls.length; m++){
                    revealEls[m].classList.add('visible');
                }
            });
        }

    });

})();
