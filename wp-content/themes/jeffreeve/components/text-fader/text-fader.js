import './text-fader.scss';

class TextFader {

  render(){
    $(document).ready(function(){

      (function() {

        var personas = [
        'code dabbler',
        'Wordpress developer',
        'music lover',
        'chef',
        'explorer',
        'free lancer',
        'Glastonbury goer',
        'chilli enthusiast',
        'GSAP animator',
        'Lillywhite',
        'Radiohead',
        'Drupal developer'
        ];

        var list = document.createElement('ul')
        list.setAttribute("id", "personas");

        for(var i=0; i<personas.length; i++){
          var item = document.createElement('li')
          var textNode = document.createTextNode(personas[i]);
          item.appendChild(textNode)
          list.appendChild(item)
        }

        list = $(list);
        var personasIndex = -1;

        $('#hero-banner').append(list);
        $("#personas li").hide();

        function showNextPersona() {

        ++personasIndex;
        $('#personas li').eq(personasIndex % personas.length)
        .fadeIn(2000)
        .delay(2000)
        .fadeOut(2000, showNextPersona);
        }

        showNextPersona();

      })();

    });
  }
}
export default TextFader;