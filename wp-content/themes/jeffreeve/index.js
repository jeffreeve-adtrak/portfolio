// import HelloWorldButton from './components/hello-world-button/hello-world-button.js';
// import Heading from './components/heading/heading.js';
import TextFader from './components/text-fader/text-fader.js';
import 'jQuery';
import 'bootstrap/dist/css/bootstrap.min.css';

import MobileMenu from './js/mobile-menu.js';

import Midnight from './js/vendor/midnight/midnight.js';

import MidnightNav from './components/midnight-nav/midnight-nav.js';

import './scss/imports/fonts.scss';
import './scss/globals.scss';
import './scss/icons.scss';
import './scss/hero.scss';
import './scss/nav.scss';
import './scss/hamburger.scss';
import './scss/work.scss';
import './scss/footer.scss';
import './scss/utility.scss';
import './scss/project.scss';



// const helloWorldButton = new HelloWorldButton();
// helloWorldButton.render();

// const heading = new Heading();
// heading.render();   

const mobileMenu = new MobileMenu();
mobileMenu.render(); 

const textFader = new TextFader();
textFader.render(); 

const midnight = new Midnight();
midnight.render(); 

const midnightNav = new MidnightNav();
midnightNav.render(); 

if(process.env.NODE_ENV == 'production'){
    console.log('Production')
}
else if(process.env.NODE_ENV == 'development'){
    console.log('Development')
}
else{
    console.log('No environment')
}