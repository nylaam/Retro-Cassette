import Alpine from 'alpinejs';
import { createPlayerStore, cassettePage } from './tape-player';
import { cassetteForm } from './cassette-form';
import { initNavigation } from './navigation';
import { initPrefs, prefs } from './prefs';
import { landing, observeReveals } from './landing';

Alpine.store('player', createPlayerStore());
Alpine.data('cassettePage', cassettePage);
Alpine.data('cassetteForm', cassetteForm);
Alpine.data('prefs', prefs);
Alpine.data('landing', landing);

window.Alpine = Alpine;
Alpine.start();

initNavigation();
initPrefs();

// Elemen .reveal muncul saat di-scroll; dipasang ulang setiap #page diganti
observeReveals();
document.addEventListener('page:loaded', () => observeReveals());
