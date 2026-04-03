setInterval(async () => {
  const { data } = await axios.get('/api/ingest/next-frame');
  Livewire.emit('frame-arrived', data);
}, 1000);
