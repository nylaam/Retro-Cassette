import Alpine from 'alpinejs';
import { tapePlayer } from './tape-player';
import { cassetteForm } from './cassette-form';

Alpine.data('tapePlayer', tapePlayer);
Alpine.data('cassetteForm', cassetteForm);

window.Alpine = Alpine;
Alpine.start();
