import './bootstrap';
import './booth';
import './stage';
import entrance from './entrance';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('entrance', entrance);

Alpine.start();
