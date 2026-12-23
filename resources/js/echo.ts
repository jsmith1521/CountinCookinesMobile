import Echo from 'laravel-echo';
import io from 'socket.io-client';

const echo = new Echo({
    broadcaster: 'socket.io',
    client: io,
    host: `${window.location.hostname}:6001`,
});

export default echo;
