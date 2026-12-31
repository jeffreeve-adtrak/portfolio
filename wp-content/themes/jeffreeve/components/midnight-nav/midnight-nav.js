//##########################################################################
// Header
//##########################################################################

class MidnightNav {
  render() {
  $(document).ready(function(){
    if ($(window).width() > 768) {
      $('nav').midnight();
    }
    });
  }
}

export default MidnightNav