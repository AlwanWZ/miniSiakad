@extends('layouts.app')

@section('title', 'Pesan dari Dosen')

@section('content')
<div class="container-fluid py-4">
    <!-- Breadcrumb -->
    <nav style="margin-bottom: 24px; font-size: 13px;">
        <a href="{{ route('home') }}" style="color: #06b6d4; text-decoration: none; transition: color 0.3s ease;" onmouseover="this.style.color='#0891b2'" onmouseout="this.style.color='#06b6d4'">Home</a>
        <span style="color: #cbd5e1; margin: 0 8px;">></span>
        <a href="{{ route('messages.index') }}" style="color: #06b6d4; text-decoration: none; transition: color 0.3s ease;" onmouseover="this.style.color='#0891b2'" onmouseout="this.style.color='#06b6d4'">Pesan</a>
        <span style="color: #cbd5e1; margin: 0 8px;">></span>
        <span style="color: #64748b;">Detail Pesan</span>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <!-- Message Card -->
            <div class="card" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(59, 130, 246, 0.03)); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.2); transition: all 0.3s ease;">
                <!-- Header -->
                <div style="background: linear-gradient(135deg, #06b6d4, #22d3ee); padding: 24px; color: white; border-bottom: 2px solid rgba(6, 182, 212, 0.3);">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 16px;">
                        <div style="flex: 1;">
                            <h4 style="margin: 0 0 8px 0; font-weight: 700; font-size: 18px; display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-envelope"></i>Pesan dari Dosen
                            </h4>
                            <p style="margin: 0; opacity: 0.9; font-size: 14px;">{{ $message->dosen->name }}</p>
                        </div>
                        @if(!$readByCurrentUser)
                        <form method="POST" action="{{ route('api.notifications.read', $notification) }}" style="display: inline;">
                            @csrf
                            <button type="button" onclick="markAsRead()" style="padding: 8px 14px; background: rgba(255, 255, 255, 0.2); color: white; border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255, 255, 255, 0.3)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.2)'">
                                <i class="fas fa-check"></i> Tandai Dibaca
                            </button>
                        </form>
                        @else
                        <div style="padding: 8px 14px; background: rgba(34, 197, 94, 0.2); color: white; border: 1px solid rgba(34, 197, 94, 0.5); border-radius: 6px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-check-double"></i> Sudah Dibaca
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Content -->
                <div style="padding: 32px;">
                    <!-- Meta Information -->
                    <div style="background: linear-gradient(135deg, rgba(6, 182, 212, 0.05), rgba(34, 197, 94, 0.05)); padding: 20px; border-radius: 10px; margin-bottom: 28px; border: 1px solid rgba(6, 182, 212, 0.15); display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                        <div>
                            <label style="display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Dari</label>
                            <p style="margin: 0; font-size: 14px; font-weight: 700; color: #0f172a;">{{ $message->dosen->name }}</p>
                        </div>
                        <div>
                            <label style="display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Tipe Penerima</label>
                            <p style="margin: 0; font-size: 14px; font-weight: 700; color: #0f172a;">
                                @if($message->recipient_type === 'student')
                                    Mahasiswa Tertentu
                                @elseif($message->recipient_type === 'class')
                                    Satu Kelas
                                @else
                                    Semua Mahasiswa
                                @endif
                            </p>
                        </div>
                        <div>
                            <label style="display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Tanggal Diterima</label>
                            <p style="margin: 0; font-size: 14px; font-weight: 700; color: #0f172a;">{{ $message->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <!-- Message Content -->
                    <div style="margin-bottom: 28px;">
                        <h5 style="font-size: 12px; font-weight: 700; color: #64748b; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Isi Pesan</h5>
                        <div style="background: #f0f9fa; padding: 20px; border-radius: 10px; border-left: 4px solid #06b6d4; line-height: 1.8; color: #1e293b; word-wrap: break-word; white-space: pre-wrap;">
                            {!! nl2br(e($message->message)) !!}
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 12px; border-top: 1px solid #e2e8f0; padding-top: 20px;">
                        <a href="{{ route('messages.index') }}" style="flex: 1; padding: 12px 20px; background: white; color: #0f172a; border: 2px solid #e2e8f0; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;" onmouseover="this.style.borderColor='#cbd5e1'; this.style.background='#f8fafc'" onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='white'">
                            <i class="fas fa-arrow-left"></i>Kembali ke Daftar Pesan
                        </a>
                        <button onclick="window.print()" style="flex: 1; padding: 12px 20px; background: #f1f5f9; color: #0f172a; border: 2px solid #e2e8f0; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;" onmouseover="this.style.borderColor='#cbd5e1'; this.style.background='#ecf1f6'" onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='#f1f5f9'">
                            <i class="fas fa-print"></i>Cetak Pesan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <div class="card" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.3); margin-bottom: 20px; transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #06b6d4, #22d3ee); padding: 16px; color: white; border-bottom: 1px solid rgba(6, 182, 212, 0.2);">
                    <h6 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-info-circle"></i>Info Pesan
                    </h6>
                </div>
                <div style="padding: 16px;">
                    <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #0f609b; line-height: 1.8;">
                        <li style="margin-bottom: 10px;">Pesan dikirim langsung oleh dosen</li>
                        <li style="margin-bottom: 10px;">Anda bisa melihat pesan kapan saja</li>
                        <li style="margin-bottom: 10px;">Pesan sudah ditandai dibaca</li>
                        <li>Gunakan tombol cetak untuk menyimpan</li>
                    </ul>
                </div>
            </div>

            <div class="card" style="background: linear-gradient(135deg, #f3e8ff, #e9d5ff); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(168, 85, 247, 0.2); border: 1px solid rgba(168, 85, 247, 0.3); transition: all 0.3s ease;">
                <div style="background: linear-gradient(135deg, #a855f7, #d946ef); padding: 16px; color: white; border-bottom: 1px solid rgba(168, 85, 247, 0.2);">
                    <h6 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-envelope-open"></i>Pengirim
                    </h6>
                </div>
                <div style="padding: 16px;">
                    <div style="text-align: center;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #a855f7, #d946ef); border-radius: 50%; margin: 0 auto 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 20px;">
                            {{ strtoupper(substr($message->dosen->name, 0, 1)) }}
                        </div>
                        <p style="margin: 0 0 4px 0; font-weight: 700; color: #4c0519; font-size: 14px;">{{ $message->dosen->name }}</p>
                        <p style="margin: 0; color: #9333ea; font-size: 12px;">{{ $message->dosen->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .breadcrumb, .sidebar, .btn-print, .btn-back {
            display: none;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
    }

    html.dark-mode {
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --bg-card: #1e293b;
        --border-color: #334155;
    }

    html.dark-mode .card {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.9)) !important;
        border-color: #334155 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5) !important;
    }

    html.dark-mode nav a {
        color: #06b6d4 !important;
    }

    html.dark-mode nav span {
        color: #475569 !important;
    }

    html.dark-mode [style*="color: #0f172a"] {
        color: #f1f5f9 !important;
    }

    html.dark-mode [style*="color: #1e293b"] {
        color: #e2e8f0 !important;
    }

    html.dark-mode [style*="background: #f0f9fa"] {
        background: #0f172a !important;
    }

    html.dark-mode [style*="color: #64748b"] {
        color: #94a3b8 !important;
    }

    html.dark-mode [style*="border: 2px solid #e2e8f0"] {
        border-color: #334155 !important;
    }

    html.dark-mode button[style*="background: white"] {
        background: #1e293b !important;
        color: #f1f5f9 !important;
    }

    html.dark-mode button[style*="background: #f1f5f9"] {
        background: #0f172a !important;
        color: #f1f5f9 !important;
    }
</style>

<script>
function markAsRead() {
    // Mark notification as read
    const notification = document.querySelector('[data-notification-id]');
    if (notification) {
        fetch('{{ route("api.notifications.readall") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Auto-mark as read after 2 seconds if not already read
    @if(!$readByCurrentUser)
    setTimeout(function() {
        fetch('{{ route("api.notifications.readall") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
    }, 2000);
    @endif
});
</script>
@endsection
