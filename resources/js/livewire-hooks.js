// resources/js/livewire-hooks.js
window.addEventListener('start-event-source', e => {
    const es = new EventSource(e.detail.url);
    es.onmessage = ev => Livewire.emit('frame-arrived', ev.data);
});
