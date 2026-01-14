@extends('layouts.app')

@section('title', 'Pesan Masuk')

@section('content')
<div style="background: linear-gradient(135deg, #f8fafc, #f1f5f9); min-height: 100vh; padding: 24px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Header -->
        <div style="margin-bottom: 32px; display: flex; align-items: center; justify-content: space-between; gap: 16px;">
            <div>
                <h1 style="font-size: 32px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0; display: flex; align-items: center; gap: 12px; transition: color 0.3s ease;">
                    <i class="fas fa-inbox" style="color: #06b6d4; font-size: 36px;"></i>
                    Pesan Masuk
                </h1>
                <p style="color: #64748b; font-size: 15px; margin: 0; transition: color 0.3s ease;">Kelola semua pesan dari dosen dan admin Anda</p>
            </div>
            <a href="{{ route('home') }}" style="padding: 12px 20px; background: white; color: #64748b; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; font-size: 14px; white-space: nowrap;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='white'">
                <i class="fas fa-arrow-left"></i> Kembali ke Home
            </a>
        </div>

        <!-- Stats -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 28px;">
            <!-- Total Messages -->
            <div style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); border-radius: 12px; padding: 24px; border-left: 5px solid #06b6d4; box-shadow: 0 2px 8px rgba(6, 182, 212, 0.15); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(6, 182, 212, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(6, 182, 212, 0.15)'">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <p style="color: #0f609b; font-size: 12px; font-weight: 700; margin: 0 0 10px 0; text-transform: uppercase; letter-spacing: 0.6px;">Total Pesan</p>
                        <h2 style="color: #0f609b; margin: 0; font-size: 36px; font-weight: 800;">{{ $totalMessages }}</h2>
                    </div>
                    <i class="fas fa-envelope" style="font-size: 44px; color: #06b6d4; opacity: 0.15;"></i>
                </div>
            </div>

            <!-- Unread Messages -->
            <div style="background: linear-gradient(135deg, #fce7f3, #fbcfe8); border-radius: 12px; padding: 24px; border-left: 5px solid #ec4899; box-shadow: 0 2px 8px rgba(236, 72, 153, 0.15); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(236, 72, 153, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(236, 72, 153, 0.15)'">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <p style="color: #831843; font-size: 12px; font-weight: 700; margin: 0 0 10px 0; text-transform: uppercase; letter-spacing: 0.6px;">Belum Dibaca</p>
                        <h2 style="color: #831843; margin: 0; font-size: 36px; font-weight: 800;">{{ $unreadMessages }}</h2>
                    </div>
                    <i class="fas fa-star" style="font-size: 44px; color: #ec4899; opacity: 0.15;"></i>
                </div>
            </div>

            <!-- Read Messages -->
            <div style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); border-radius: 12px; padding: 24px; border-left: 5px solid #10b981; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.15); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(16, 185, 129, 0.15)'">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <p style="color: #065f46; font-size: 12px; font-weight: 700; margin: 0 0 10px 0; text-transform: uppercase; letter-spacing: 0.6px;">Sudah Dibaca</p>
                        <h2 style="color: #065f46; margin: 0; font-size: 36px; font-weight: 800;">{{ $totalMessages - $unreadMessages }}</h2>
                    </div>
                    <i class="fas fa-check-circle" style="font-size: 44px; color: #10b981; opacity: 0.15;"></i>
                </div>
            </div>
        </div>

    <!-- Filter & Actions -->
    <div style="background: linear-gradient(135deg, #ffffff, #f8fafc); padding: 24px; border-radius: 12px; margin-bottom: 28px; border: 1px solid #e2e8f0; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05); display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <button onclick="filterMessages('all')" style="padding: 10px 18px; background: linear-gradient(135deg, #06b6d4, #0891b2); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(6, 182, 212, 0.3);" class="filter-btn" data-filter="all" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(6, 182, 212, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 6px rgba(6, 182, 212, 0.3)'">
            <i class="fas fa-inbox"></i> Semua
        </button>
        <button onclick="filterMessages('unread')" style="padding: 10px 18px; background: white; color: #ec4899; border: 2px solid #fbcfe8; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px;" class="filter-btn" data-filter="unread" onmouseover="this.style.background='#fce7f3'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='white'; this.style.transform='translateY(0)'">
            <i class="fas fa-envelope"></i> Belum Dibaca
        </button>
        <button onclick="filterMessages('read')" style="padding: 10px 18px; background: white; color: #10b981; border: 2px solid #a7f3d0; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px;" class="filter-btn" data-filter="read" onmouseover="this.style.background='#d1fae5'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='white'; this.style.transform='translateY(0)'">
            <i class="fas fa-check-double"></i> Sudah Dibaca
        </button>
        <div style="flex: 1;"></div>
        <button onclick="markAllAsRead()" style="padding: 10px 18px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 6px rgba(16, 185, 129, 0.3)'">
            <i class="fas fa-check-double"></i> Tandai Semua Dibaca
        </button>
        <button onclick="deleteAllNotifications()" style="padding: 10px 18px; background: linear-gradient(135deg, #ef4444, #f87171); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(239, 68, 68, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 6px rgba(239, 68, 68, 0.3)'">
            <i class="fas fa-trash"></i> Hapus Semua
        </button>
    </div>

    <!-- Messages List -->
    <div>
        @forelse($messages as $message)
            @php
                $notification = \App\Models\Notification::where('related_id', $message->id)
                    ->where('related_type', 'DosenMessage')
                    ->where('user_id', auth()->id())
                    ->first();
                $isRead = $notification ? $notification->read : true;
            @endphp
            <a href="{{ route('messages.show', $message->id) }}" style="text-decoration: none; display: block;">
            <div style="background: {{ $isRead ? '#ffffff' : 'linear-gradient(135deg, #f0f9ff, #f8fafc)' }}; padding: 24px; border-radius: 12px; margin-bottom: 16px; border: {{ $isRead ? '1px solid #e2e8f0' : '2px solid #06b6d4' }}; transition: all 0.3s ease; display: flex; gap: 16px; align-items: flex-start; cursor: pointer; box-shadow: {{ $isRead ? '0 1px 3px rgba(0, 0, 0, 0.1)' : '0 2px 8px rgba(6, 182, 212, 0.1)' }};" class="message-item" data-read="{{ $isRead ? 'true' : 'false' }}" onmouseover="this.style.boxShadow='0 8px 16px rgba(6, 182, 212, 0.15)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='{{ $isRead ? '0 1px 3px rgba(0, 0, 0, 0.1)' : '0 2px 8px rgba(6, 182, 212, 0.1)' }}'; this.style.transform='translateY(0)'">
                <!-- Avatar -->
                <div style="width: 56px; height: 56px; background: linear-gradient(135deg, #06b6d4, #22d3ee); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0; font-weight: 800; font-size: 18px; box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);">
                    {{ strtoupper(substr($message->dosen->name, 0, 1)) }}
                </div>

                <!-- Content -->
                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 10px;">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                                <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0;">{{ $message->dosen->name }}</h4>
                                @if(!$isRead)
                                    <span style="width: 8px; height: 8px; background: #ec4899; border-radius: 50%; display: inline-block;"></span>
                                @endif
                            </div>
                            <p style="font-size: 14px; color: #475569; margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                                {{ Str::limit($message->message, 150) }}
                            </p>
                        </div>
                        <span style="font-size: 13px; color: #64748b; white-space: nowrap; padding: 6px 12px; background: #f1f5f9; border-radius: 6px; font-weight: 600;">
                            {{ $message->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <!-- Meta -->
                    <div style="display: flex; gap: 12px; align-items: center; margin-top: 14px; flex-wrap: wrap;">
                        <span style="font-size: 12px; background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #0f609b; padding: 6px 12px; border-radius: 6px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #bfdbfe;">
                            @if($message->recipient_type === 'student')
                                <i class="fas fa-user"></i>Khusus
                            @elseif($message->recipient_type === 'class')
                                <i class="fas fa-users"></i>Kelas
                            @else
                                <i class="fas fa-users"></i>Semua
                            @endif
                        </span>
                        @if(!$isRead)
                        <span style="font-size: 12px; background: linear-gradient(135deg, #fce7f3, #fbcfe8); color: #be185d; padding: 6px 12px; border-radius: 6px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #fbcfe8;">
                            <i class="fas fa-circle" style="font-size: 6px;"></i>Belum Dibaca
                        </span>
                        @else
                        <span style="font-size: 12px; background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46; padding: 6px 12px; border-radius: 6px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #a7f3d0;">
                            <i class="fas fa-check-circle"></i>Dibaca
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Delete Button -->
                @if($notification)
                <form method="POST" action="{{ route('notifications.destroy', $notification) }}" style="display: inline;" onsubmit="event.stopPropagation(); return confirm('Hapus pesan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding: 8px 14px; background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 700; transition: all 0.3s ease;" onmouseover="this.style.background='#fecaca'; this.style.transform='scale(1.05)'" onmouseout="this.style.background='#fee2e2'; this.style.transform='scale(1)'">
                        <i class="fas fa-trash-alt"></i> Hapus
                    </button>
                </form>
                @endif
            </div>
            </a>
        @empty
            <div style="text-align: center; padding: 80px 40px; background: linear-gradient(135deg, #f8fafc, #f1f5f9); border-radius: 16px; border: 2px dashed #cbd5e1;">
                <i class="fas fa-inbox" style="font-size: 64px; color: #cbd5e1; margin-bottom: 20px; display: block;"></i>
                <p style="font-size: 18px; color: #64748b; margin: 0; font-weight: 700;">Tidak Ada Pesan</p>
                <p style="font-size: 14px; color: #94a3b8; margin: 8px 0 0 0;">Anda belum menerima pesan dari dosen. Pesan akan muncul di sini ketika dosen mengirimkan pesan.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($messages instanceof \Illuminate\Pagination\Paginator)
    <div style="margin-top: 32px; display: flex; justify-content: center;">
        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap; justify-content: center;">
            {{ $messages->links() }}
        </div>
    </div>
    @endif
</div>

<style>
    html.dark-mode {
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --bg-card: #1e293b;
        --border-color: #334155;
    }

    html.dark-mode .page-header h1 {
        color: #f1f5f9 !important;
    }

    html.dark-mode .page-header p {
        color: #cbd5e1 !important;
    }

    html.dark-mode [style*="background: white"] {
        background: #1e293b !important;
    }

    html.dark-mode [style*="color: #1e293b"] {
        color: #f1f5f9 !important;
    }

    html.dark-mode [style*="background: #f1f5f9"] {
        background: #0f172a !important;
    }

    html.dark-mode [style*="color: #64748b"] {
        color: #94a3b8 !important;
    }

    html.dark-mode [style*="border: 1px solid #e2e8f0"] {
        border-color: #334155 !important;
    }

    html.dark-mode .message-item {
        background: #1e293b !important;
        border-color: #334155 !important;
    }

    html.dark-mode .message-item[data-read="true"] {
        border-color: #475569 !important;
    }

    html.dark-mode .message-item[data-read="false"] {
        background: rgba(6, 182, 212, 0.1) !important;
        border-color: #06b6d4 !important;
    }

    @media (max-width: 768px) {
        .message-item {
            flex-direction: column !important;
        }

        .message-item > div:last-child {
            align-self: flex-end !important;
        }
    }
</style>

<script>
<style>
    /* Dark Mode Support */
    @media (prefers-color-scheme: dark) {
        /* Main container */
        [class*="messages-container"] {
            background: linear-gradient(135deg, #1a1f36, #1e1e2e) !important;
            color: #e2e8f0;
        }

        /* Headers */
        h1, h2, h3, h4 {
            color: #f1f5f9 !important;
        }

        /* Stats cards - dark variants */
        /* Cyan stats */
        div[style*="linear-gradient(135deg, #dbeafe"] {
            background: linear-gradient(135deg, #0f3a47, #164e63) !important;
        }
        div[style*="linear-gradient(135deg, #dbeafe"] p {
            color: #a5f3fc !important;
        }
        div[style*="linear-gradient(135deg, #dbeafe"] h2 {
            color: #a5f3fc !important;
        }

        /* Pink stats */
        div[style*="linear-gradient(135deg, #fce7f3"] {
            background: linear-gradient(135deg, #3d1d3d, #500a3c) !important;
        }
        div[style*="linear-gradient(135deg, #fce7f3"] p {
            color: #f472b6 !important;
        }
        div[style*="linear-gradient(135deg, #fce7f3"] h2 {
            color: #f472b6 !important;
        }

        /* Green stats */
        div[style*="linear-gradient(135deg, #d1fae5"] {
            background: linear-gradient(135deg, #064e3b, #065f46) !important;
        }
        div[style*="linear-gradient(135deg, #d1fae5"] p {
            color: #86efac !important;
        }
        div[style*="linear-gradient(135deg, #d1fae5"] h2 {
            color: #86efac !important;
        }

        /* Filter section */
        div[style*="linear-gradient(135deg, #ffffff"] {
            background: linear-gradient(135deg, #2d2e3f, #1f2937) !important;
            border-color: #404555 !important;
        }

        /* Message items */
        .message-item {
            background: #1f2937 !important;
            border-color: #404555 !important;
        }

        .message-item p {
            color: #cbd5e1 !important;
        }

        .message-item h4 {
            color: #f1f5f9 !important;
        }

        /* Badge styles - dark mode */
        span[style*="background: linear-gradient(135deg, #dbeafe"] {
            background: linear-gradient(135deg, #0f3a47, #164e63) !important;
            color: #a5f3fc !important;
        }

        span[style*="background: linear-gradient(135deg, #fce7f3"] {
            background: linear-gradient(135deg, #3d1d3d, #500a3c) !important;
            color: #f472b6 !important;
        }

        span[style*="background: linear-gradient(135deg, #d1fae5"] {
            background: linear-gradient(135deg, #064e3b, #065f46) !important;
            color: #86efac !important;
        }

        /* Empty state */
        div[style*="text-align: center; padding: 80px"] {
            background: linear-gradient(135deg, #1f2937, #2d2e3f) !important;
            border-color: #404555 !important;
        }

        div[style*="text-align: center; padding: 80px"] p {
            color: #cbd5e1 !important;
        }

        /* Time badge */
        span[style*="padding: 6px 12px; background: #f1f5f9"] {
            background: #2d3748 !important;
            color: #a0aec0 !important;
        }

        /* Links in message items */
        a[style*="text-decoration: none"] {
            color: inherit;
        }

        /* Delete buttons */
        button[style*="background: #fee2e2"] {
            background: #7f1d1d !important;
            border-color: #991b1b !important;
            color: #fca5a5 !important;
        }

        button[style*="background: #fee2e2"]:hover {
            background: #991b1b !important;
        }
    }

    /* Light mode adjustments for better contrast */
    @media (prefers-color-scheme: light) {
        body {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        }
    }
</style>

function filterMessages(filter) {
    // Update active button
    document.querySelectorAll('.filter-btn').forEach(btn => {
        if (btn.dataset.filter === filter) {
            btn.style.background = 'linear-gradient(135deg, #06b6d4, #0891b2)';
            btn.style.color = 'white';
            btn.style.borderColor = '#0891b2';
        } else {
            btn.style.background = 'white';
            btn.style.color = '#1e293b';
            btn.style.borderColor = '#fbcfe8';
        }
    });

    // Filter messages
    document.querySelectorAll('.message-item').forEach(item => {
        if (filter === 'all') {
            item.style.display = 'flex';
        } else if (filter === 'unread' && item.dataset.read === 'false') {
            item.style.display = 'flex';
        } else if (filter === 'read' && item.dataset.read === 'true') {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}

function markAllAsRead() {
    if (confirm('Tandai semua pesan sebagai dibaca?')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        const token = csrfToken ? csrfToken.getAttribute('content') : '';
        
        fetch('{{ route("api.notifications.readall") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menandai semua pesan sebagai dibaca');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menandai pesan');
        });
    }
}

function deleteAllNotifications() {
    if (confirm('Hapus semua pesan? Tindakan ini tidak dapat dibatalkan!')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        const token = csrfToken ? csrfToken.getAttribute('content') : '';
        
        fetch('{{ url("/api/notifications/delete-all") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menghapus semua pesan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus pesan');
        });
    }
}
</script>
@endsection
