@extends('ebk.layout')
@section('title', 'Layanan Konsultasi')
@section('page-title', 'Layanan Konsultasi')

@section('content')
<div class="page-header">
  <h2>Layanan Konsultasi</h2>
  <p>Chat real-time dengan {{ auth()->user()->isSiswa() ? 'Guru BK' : 'siswa' }}</p>
</div>

<div class="chat-layout">
  <!-- Left: Ticket List -->
  <div class="chat-list">
    <div class="chat-list-header"><i class="fas fa-inbox" style="color:var(--teal);margin-right:8px"></i>Daftar Chat</div>
    @forelse($tickets as $t)
    <div class="chat-item {{ $activeTicket && $activeTicket->id === $t->id ? 'active' : '' }}"
         data-ticket-id="{{ $t->id }}"
         onclick="selectTicket({{ $t->id }}, '{{ auth()->user()->isGuru() ? addslashes($t->siswa->name) : addslashes($t->guru->name) }}', '{{ $t->kode }}', '{{ $t->layanan->nama }}', '{{ $t->status }}')">
      <div class="chat-item-avatar">
        {{ auth()->user()->isGuru() ? $t->siswa->initials() : $t->guru->initials() }}
      </div>
      <div class="chat-item-info">
        <h4>{{ auth()->user()->isGuru() ? $t->siswa->name : $t->guru->name }}</h4>
        <p>{{ $t->kode }} · {{ $t->layanan->nama ?? '' }}</p>
        <div style="margin-top:3px">
          <span class="badge {{ $t->badge_class }}" style="font-size:10px">{{ $t->status_label }}</span>
        </div>
      </div>
    </div>
    @empty
    <div class="empty-state" style="padding:32px"><i class="fas fa-inbox"></i>Belum ada percakapan</div>
    @endforelse
  </div>

  <!-- Right: Chat Area -->
  <div class="chat-area" id="chat-area">
    @if($activeTicket)
    <div class="chat-header">
      <div class="chat-item-avatar" id="chat-hdr-avatar">
        {{ auth()->user()->isGuru() ? $activeTicket->siswa->initials() : $activeTicket->guru->initials() }}
      </div>
      <div>
        <h3 id="chat-hdr-name">{{ auth()->user()->isGuru() ? $activeTicket->siswa->name : $activeTicket->guru->name }}</h3>
        <p id="chat-hdr-sub">{{ $activeTicket->kode }} · {{ $activeTicket->layanan->nama }}</p>
      </div>
      @if(auth()->user()->isGuru() && $activeTicket->status !== 'selesai')
      <div style="margin-left:auto;display:flex;gap:8px">
        <button class="btn btn-gold btn-sm" onclick="openModal('modal-selesaikan-chat')">
          <i class="fas fa-check-double"></i> Selesaikan
        </button>
        <a href="{{ route('ebk.catatan.index') }}" class="btn btn-secondary btn-sm">
          <i class="fas fa-notes-medical"></i> Catat
        </a>
      </div>
      @endif
    </div>

    <div class="chat-messages" id="chat-messages">
      <div class="info-box" style="margin-bottom:8px"><i class="fas fa-shield-alt"></i><span>Percakapan ini bersifat rahasia dan hanya dapat dilihat oleh pihak yang terlibat.</span></div>
      @foreach($messages as $msg)
      <div class="msg {{ $msg->sender_id === auth()->id() ? 'sent' : 'received' }}">
        <div class="msg-avatar">{{ $msg->sender->initials() }}</div>
        <div>
          <div class="msg-bubble">{{ $msg->pesan }}</div>
          <div class="msg-time">{{ $msg->created_at->format('H:i') }}</div>
        </div>
      </div>
      @endforeach
    </div>

    @if($activeTicket->status !== 'selesai')
    <div class="chat-input">
      <input type="text" id="chat-input-field" placeholder="{{ auth()->user()->isSiswa() ? 'Ketik pesanmu... (Rahasia)' : 'Ketik pesan...' }}">
      <button class="btn-send" id="btn-send"><i class="fas fa-paper-plane"></i></button>
    </div>
    @else
    <div style="padding:16px;text-align:center;background:var(--cream-dark);font-size:13px;color:var(--muted)">
      <i class="fas fa-check-circle" style="color:var(--teal);margin-right:6px"></i>Konsultasi ini telah selesai. Chat tidak dapat dilanjutkan.
    </div>
    @endif
    @else
    <div class="empty-state" style="margin:auto;display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%">
      <i class="fas fa-comments"></i>Pilih percakapan untuk memulai
    </div>
    @endif
  </div>
</div>

<!-- Modal Selesaikan Chat -->
<div class="modal-overlay" id="modal-selesaikan-chat">
  <div class="modal" style="max-width:420px">
    <div class="modal-header"><h3>Selesaikan Konsultasi</h3><button class="modal-close" onclick="closeModal('modal-selesaikan-chat')">✕</button></div>
    <div class="info-box mb-20"><i class="fas fa-info-circle"></i><span>Setelah diselesaikan, sesi chat akan ditutup.</span></div>
    <form method="POST" action="{{ $activeTicket ? route('ebk.tickets.update-status', $activeTicket) : '#' }}">
      @csrf @method('PATCH')
      <input type="hidden" name="status" value="selesai">
      <div class="field-group"><label>Kesimpulan / Catatan Akhir</label><textarea name="kesimpulan_akhir" placeholder="Tulis kesimpulan..."></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-selesaikan-chat')">Batal</button>
        <button type="submit" class="btn btn-gold"><i class="fas fa-check-double"></i> Tandai Selesai</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
const ACTIVE_TICKET_ID = {{ $activeTicket ? $activeTicket->id : 'null' }};
const MY_ID = {{ auth()->id() }};
const MY_INITIALS = '{{ auth()->user()->initials() }}';
const MY_ROLE = '{{ auth()->user()->role }}';

// Scroll to bottom
function scrollBottom() {
  const msgs = document.getElementById('chat-messages');
  if(msgs) msgs.scrollTop = msgs.scrollHeight;
}
scrollBottom();

// Send message
async function sendMessage() {
  const input = document.getElementById('chat-input-field');
  const text = input.value.trim();
  if(!text || !ACTIVE_TICKET_ID) return;
  input.value = '';

  const headers = { 
    'Content-Type': 'application/json', 
    'X-CSRF-Token': CSRF, 
    'X-Requested-With': 'XMLHttpRequest' 
  };
  if (pusher.connection.socket_id) {
    headers['X-Socket-ID'] = pusher.connection.socket_id;
  }

  const resp = await fetch('/ebk/chat/' + ACTIVE_TICKET_ID + '/send', {
    method: 'POST',
    headers: headers,
    body: JSON.stringify({ pesan: text })
  });

  if(resp.ok) {
    const msg = await resp.json();
    appendMessage(msg);
  }
}

document.getElementById('btn-send')?.addEventListener('click', sendMessage);
document.getElementById('chat-input-field')?.addEventListener('keydown', e => {
  if(e.key === 'Enter') sendMessage();
});

function appendMessage(msg) {
  const msgs = document.getElementById('chat-messages');
  const cls = msg.is_mine ? 'sent' : 'received';
  const bubble = `
    <div class="msg ${cls}">
      <div class="msg-avatar">${msg.sender.initials}</div>
      <div><div class="msg-bubble">${msg.pesan}</div><div class="msg-time">${msg.created_at}</div></div>
    </div>`;
  msgs.insertAdjacentHTML('beforeend', bubble);
  scrollBottom();
}

// Subscribe to Pusher for real-time messages
const chatChannel = pusher.subscribe('private-chat.' + ACTIVE_TICKET_ID);
chatChannel.bind('message.sent', function(data) {
  if(data.sender_id !== MY_ID) {
    if(data.ticket_id === ACTIVE_TICKET_ID) {
      appendMessage({ ...data, is_mine: false });
    }
  }
});

// Real-time sidebar update (via notification channel)
userChannel.bind('notification.sent', function(data) {
  if(data.data && data.data.ticket_id) {
    updateSidebarSnippet(data.data.ticket_id, data.pesan);
  }
});

function updateSidebarSnippet(ticketId, text) {
  const item = document.querySelector(`.chat-item[data-ticket-id="${ticketId}"]`);
  if(item) {
    // Move to top of the list
    const list = item.parentElement;
    list.prepend(item);

    // Update status/snippet if needed (optional, depends on UI)
    // For now, let's just highlight the item and show/increment a badge
    let badge = item.querySelector('.chat-item-info .badge-unread');
    if(!badge) {
      const info = item.querySelector('.chat-item-info div');
      badge = document.createElement('span');
      badge.className = 'badge badge-warning badge-unread';
      badge.style.fontSize = '10px';
      badge.style.marginLeft = '4px';
      info.appendChild(badge);
    }
    const current = parseInt(badge.textContent || 0);
    badge.textContent = current + 1;
    
    // Play a subtle sound or visual cue if not active
    if(ticketId !== ACTIVE_TICKET_ID) {
      item.style.backgroundColor = 'rgba(200,146,58,0.1)';
      setTimeout(() => item.style.backgroundColor = '', 3000);
    }
  }
}

// Select different ticket (reload page)
function selectTicket(id, name, kode, layanan, status) {
  window.location.href = '{{ route("ebk.chat.index") }}?ticket=' + id;
}
</script>
@endpush
@endsection
