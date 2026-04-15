/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import 'bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css'

import './styles/app.css';
import $ from "jquery";


//https://mymth.github.io/vanillajs-datepicker/#/
import { Datepicker } from 'vanillajs-datepicker';

const ca = Datepicker.locales.ca = {
    days: ["diumenge", "dilluns", "dimarts", "dimecres", "dijous", "divendres", "dissabte"],
    daysShort: ["dg.",  "dl.", "dt.", "dc.", "dj.", "dv.", "ds."],
    daysMin: ["dg", "dl", "dt", "dc", "dj", "dv", "ds"],
    months: ["gener", "febrer", "març", "abril", "maig", "juny", "juliol", "agost", "setembre", "octubre", "novembre", "desembre"],
    monthsShort: ["gen.", "febr.", "març", "abr.", "maig", "juny", "jul.", "ag.", "set.", "oct.", "nov.", "des."],
    today: "Avui",
    monthsTitle: "Mesos",
    clear: "Esborra",
    weekStart: 1,
    format: "dd/mm/yyyy"
};

Object.assign(Datepicker.locales,ca);
const getDatePickerTitle = elem => {
    // From the label or the aria-label
    const label = elem.nextElementSibling;
    let titleText = '';
    if (label && label.tagName === 'LABEL') {
        titleText = label.textContent;
    } else {
        titleText = elem.getAttribute('aria-label') || '';
    }
    return titleText;
}

const elems = document.querySelectorAll('.js-datepicker');
for (const elem of elems) {
    const datepicker = new Datepicker(elem, {
        'format': 'dd/mm/yyyy', // UK format
        'daysOfWeekDisabled': [0,6],
        'language': 'ca',
        'buttonClass':'btn',
        title: getDatePickerTitle(elem)
    });
}
import confetti from 'canvas-confetti'

document.body.addEventListener('click', () => {
    confetti()
})
/*
document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.js-datepicker');
    inputs.forEach(el => {
        // Initialisation du datepicker
        $(el).datepicker({
            format: 'dd-mm-yyyy',   // format attendu par Symfony
        });
    });
});
*/


