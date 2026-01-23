import './bootstrap';

import Alpine from 'alpinejs';
import './echo';

if (window.Echo) {
	window.Echo.channel('global')
		.listen('.thing.gifted', (e) => {
			alert(`🎁 ${e.fromUser} gave "${e.thingName}" (x${e.amount}) to ${e.toUser}`);
		});
}

window.Echo
    .channel('places')
    .listen('.place.created', (e) => {
        alert(`Создано новое место хранения: ${e.name}`);
    });

window.Alpine = Alpine;

Alpine.start();
