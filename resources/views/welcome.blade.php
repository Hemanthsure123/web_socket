<!DOCTYPE html>
<html>
<head>
    <title>Simple Broadcast App</title>
</head>
<body>
    <h1>Send a Message</h1>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <form action="/send-message" method="POST">
        @csrf  <!-- This is Laravel security -->
        <input type="text" name="text" placeholder="Type your message">
        <button type="submit">Send</button>
    </form>

    <h2>Messages:</h2>
    <ul id="messages">
        @foreach($messages as $message)
            <li>{{ $message->text }}</li>
        @endforeach
    </ul>
</body>

<script @vite('resources/js/app.js')></script>
<script>
    console.log('JS is loaded!');  // This should appear in console

    let form = document.querySelector('form');
    if (form) {
        console.log('Form found!');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            let text = document.querySelector('input[name="text"]').value;
            if (text.trim() === '') {
                console.log('No text entered');
                return;
            }
            console.log('Sending:', text);

            axios.post('/send-message', {
                text: text,
                _token: '{{ csrf_token() }}'
            }).then(response => {
                console.log('Success:', response);
                document.querySelector('input[name="text"]').value = '';
                let li = document.createElement('li');
                li.textContent = text;
                document.getElementById('messages').appendChild(li);
            }).catch(error => {
                console.log('Error:', error);  // Log errors to console
            });
        });
    } else {
        console.log('No form found!');
    }

    // Echo listener
    Echo.channel('messages')
        .listen('MessageSent', (e) => {
            console.log('Received broadcast:', e);
            let li = document.createElement('li');
            li.textContent = e.message.text;
            document.getElementById('messages').appendChild(li);
        });
</script>
</html>