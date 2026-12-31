//##########################################################################
// Header
//##########################################################################


class MobileMenu {
    render() {

    var app = {
      body: null,
      header: null,
      headerHamburger: null,
      mobileMenu: null,
      headerOverlay: null,

      state: {
        menuOpen: false
      },

      init: function() {
        var self = this;

        // Set local elements
        self.body = $('body')
        self.header = $('nav');
        self.headerHamburger = $('#hamburger');
        self.headerOverlay = $('.mobile-menu')

        // Add click listener
        self.handleMenu();
      },

      handleMenu: function() {
        var self = this;

        self.headerHamburger.click(function() {

          if ( self.state.menuOpen === false ) {
            self.openMenu();
          } else if ( self.state.menuOpen === true ) {
            self.closeMenu();
          }
        });
      },

      openMenu: function() {
        var self = this;

        if ( self.state.menuOpen === false ) {

          // Open menu
          self.body.addClass('is--open');

          // Set menu button aria state
          self.headerHamburger.attr('aria-expanded', true);

          // Animate menu list items
          // self.animateOverlayUl();

          // Disable scroll
          // app.disableScroll();

          // Set state of menu
          self.state.menuOpen = true;

          self.headerOverlay.removeClass('is--closed');
        }
      },

      closeMenu: function() {
        var self = this;

        if ( self.state.menuOpen === true ) {

          // Close menu
          self.body.removeClass('is--open');

          // Set menu button aria state
          self.headerHamburger.attr('aria-expanded', false);

          // Enable scroll
          // app.enableScroll();

          // Set state of menu
          self.state.menuOpen = false;

          self.headerOverlay.addClass('is--closed');
        }
      },

      animateOverlayUl: function() {
        var self = this;

        var menuItems = self.headerOverlay.find('li');

        var tl = new TimelineLite();
        tl.staggerFromTo(menuItems, 0.4,
          { autoAlpha: 0,
            x: 100
          },
          { x: 0,
            autoAlpha: 1,
            ease:Power1.easeOut
          },
          0.1
        );
      }
    };

    $(document).ready(function() {
      app.init();
    })

  }
}

export default MobileMenu