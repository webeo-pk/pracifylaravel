@extends('teacher.dashboard')

@section('content')
<div class="container">
    <div class="row">
        <!-- Left Sidebar - Chat List -->
        <div class="col-md-4 border-end">
            <div class="mb-3">
                <div class="input-group">
                    <input type="text" id="searchInput" class="form-control"
                           placeholder="Search users..." autocomplete="off">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <h4>Conversations</h4>
            <ul class="list-group chat-list">
                @foreach($chats as $user)
                <li class="list-group-item {{ isset($selectedUser) && $selectedUser->id == $user->id ? 'active' : '' }}">
                    <a href="{{ route('teacher.chat.show', $user->id) }}" class="text-decoration-none text-dark">
                        <div class="d-flex align-items-center">
                            <img src="{{ $user->avatar_url ?? asset('images/default-avatar.png') }}"
                                 class="rounded-circle me-2" width="40" height="40">
                            <div>
                                <strong>{{ $user->name }}</strong>
                                @if($user->unread_count > 0)
                                <span class="badge bg-primary ms-2">{{ $user->unread_count }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Right Side - Chat Messages -->
        <div class="col-md-8">
            @if(isset($selectedUser))
            <div class="card">
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center">
                        <img src="{{ $selectedUser->avatar_url ?? asset('images/default-avatar.png') }}"
                             class="rounded-circle me-2" width="45" height="45">
                        <h5 class="mb-0">{{ $selectedUser->name }}</h5>
                    </div>
                </div>

                <div id="chat-messages" class="card-body" style="height: 60vh; overflow-y: auto;">
                    @forelse($messages as $message)
                    <div class="mb-3 {{ $message->from_id == auth()->id() ? 'text-end' : '' }}">
                        <div class="d-flex align-items-center {{ $message->from_id == auth()->id() ? 'flex-row-reverse' : '' }}">
                            <img src="{{ $message->sender->avatar_url ?? asset('images/default-avatar.png') }}"
                                 class="rounded-circle me-2" width="35" height="35">
                            <div class="message-bubble {{ $message->from_id == auth()->id() ? 'bg-primary text-white' : 'bg-light' }}">
                                {{ $message->message }}
                                <div class="message-time small mt-1">
                                    {{ $message->created_at->format('h:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        Start a conversation with {{ $selectedUser->name }}
                    </div>
                    @endforelse
                </div>

                <div class="card-footer bg-white">
                    <form id="chat-form">
                        @csrf
                        <input type="hidden" name="to_id" value="{{ $selectedUser->id }}">
                        <div class="input-group">
                            <textarea name="message" id="message-input" class="form-control"
                                      rows="1" placeholder="Type your message..."
                                      style="resize: none"></textarea>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @else
            <div class="text-center text-muted mt-5">
                <i class="fas fa-comments fa-3x mb-3"></i>
                <h4>Select a user to start chatting</h4>
            </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .message-bubble {
        max-width: 70%;
        padding: 0.75rem 1rem;
        border-radius: 1rem;
        word-break: break-word;
    }
    .bg-primary .message-time {
        color: rgba(255, 255, 255, 0.7) !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script>
    // Initialize Pusher
    const pusher = new Pusher("{{ config('broadcasting.connections.pusher.key') }}", {
        cluster: "{{ config('broadcasting.connections.pusher.options.cluster') }}",
        encrypted: true
    });

    // Subscribe to channel
    const channel = pusher.subscribe('chat.{{ auth()->id() }}');

    // Listen for new messages
    channel.bind('message.sent', function(data) {
        const messagesDiv = document.getElementById('chat-messages');
        const isSender = data.sender_id === {{ auth()->id() }};

        const messageHtml = `
            <div class="mb-3 ${isSender ? 'text-end' : ''}">
                <div class="d-flex align-items-center ${isSender ? 'flex-row-reverse' : ''}">
                    <img src="${data.sender_avatar}"
                         class="rounded-circle me-2" width="35" height="35">
                    <div class="message-bubble ${isSender ? 'bg-primary text-white' : 'bg-light'}">
                        ${data.message}
                        <div class="message-time small mt-1">
                            ${new Date(data.created_at).toLocaleTimeString()}
                        </div>
                    </div>
                </div>
            </div>
        `;

        messagesDiv.innerHTML += messageHtml;
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    });

    // Handle message form submission
    document.getElementById('chat-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        try {
            const response = await fetch("{{ route('teacher.chat.send') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            });

            if (response.ok) {
                document.getElementById('message-input').value = '';
            }
        } catch (error) {
            console.error('Error:', error);
        }
    });

    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        document.querySelectorAll('.chat-list .list-group-item').forEach(item => {
            const userName = item.textContent.toLowerCase();
            item.style.display = userName.includes(searchTerm) ? 'flex' : 'none';
        });
    });
</script>
@endpush
@endsection
