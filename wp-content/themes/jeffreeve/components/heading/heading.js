import './heading.scss';

class Heading {
    render() {
        const h1 = document.createElement('h1');
        const body = document.querySelector('body');
        h1.innerHTML = "Webpack is awesome";
        body.appendChild(h1)

        const h2 = $('<h2>')
        const body2 = $('body')
        h2.text('jQuery is working as expected')
        body2.append(h2);
    }
}

export default Heading