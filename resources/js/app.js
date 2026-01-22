import './bootstrap';

import Alpine from 'alpinejs';
import './echo';

if (window.Echo) {
	window.Echo.channel('global')
		.listen('.thing.gifted', (e) => {
			alert(`🎁 ${e.fromUser} gave "${e.thingName}" (x${e.amount}) to ${e.toUser}`);
		});
}

window.Alpine = Alpine;

Alpine.start();
