/**
 * The theme's one script.
 *
 * Loads Alpine's CSP build, which reads no string as code and so runs under a
 * page policy without `unsafe-eval`, registers the skin's components, and
 * starts Alpine. The script is bundled into public/build; no view carries an
 * inline script.
 *
 * @package   causerie
 * @since     0.2.0
 * @copyright Krafty Sprouts Media, LLC
 * @license   MIT
 */
import Alpine from '@alpinejs/csp';

import { registerCauserie } from './components.js';

registerCauserie(Alpine);

window.Alpine = Alpine;
Alpine.start();
