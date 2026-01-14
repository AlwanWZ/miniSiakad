@extends('layouts.dosen')

@section('title', 'Pesan Mahasiswa')

@section('content')
<div style="padding: 0 20px;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding-top: 20px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; margin: 0 0 8px 0; color: var(--text-primary, #1f2937); transition: color 0.3s ease;">Pesan</h1>
            <p style="font-size: 14px; color: var(--text-secondary, #6b7280); transition: color 0.3s ease; margin: 0;">Kelola pesan yang dikirim kepada mahasiswa Anda</p>
        </div>
        <a href="{{ route('dosen.messages.create') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 14px; border: none; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
            <i class="fas fa-plus-circle"></i>Pesan Baru
        </a>
    </div>

    <!-- Quick Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <!-- Total Messages -->
        <div style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); padding: 20px; border-radius: 12px; border-left: 4px solid #3b82f6; transition: all 0.3s ease;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="font-size: 12px; color: var(--text-primary, #1e40af); transition: color 0.3s ease; margin: 0 0 8px 0; font-weight: 600; text-transform: uppercase;">Total Pesan</p>
                    <p style="font-size: 28px; font-weight: 700; color: var(--text-primary, #1e40af); transition: color 0.3s ease; margin: 0;">{{ $messages->count() }}</p>
                </div>
                <i class="fas fa-envelope" style="font-size: 24px; color: #3b82f6; opacity: 0.3;"></i>
            </div>
        </div>

        <!-- Individual Messages -->
        <div style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); padding: 20px; border-radius: 12px; border-left: 4px solid #2563eb; transition: all 0.3s ease;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="font-size: 12px; color: var(--text-primary, #1e3a8a); transition: color 0.3s ease; margin: 0 0 8px 0; font-weight: 600; text-transform: uppercase;">Pesan Individu</p>
                    <p style="font-size: 28px; font-weight: 700; color: var(--text-primary, #1e3a8a); transition: color 0.3s ease; margin: 0;">{{ $messages->where('recipient_type', 'student')->count() }}</p>
                </div>
                <i class="fas fa-user" style="font-size: 24px; color: #2563eb; opacity: 0.3;"></i>
            </div>
        </div>

        <!-- Class Messages -->
        <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); padding: 20px; border-radius: 12px; border-left: 4px solid #059669; transition: all 0.3s ease;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="font-size: 12px; color: var(--text-primary, #065f46); transition: color 0.3s ease; margin: 0 0 8px 0; font-weight: 600; text-transform: uppercase;">Pesan Kelas</p>
                    <p style="font-size: 28px; font-weight: 700; color: var(--text-primary, #065f46); transition: color 0.3s ease; margin: 0;">{{ $messages->where('recipient_type', 'class')->count() }}</p>
                </div>
                <i class="fas fa-users" style="font-size: 24px; color: #059669; opacity: 0.3;"></i>
            </div>
        </div>

        <!-- Broadcast Messages -->
        <div style="background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%); padding: 20px; border-radius: 12px; border-left: 4px solid #d97706;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="font-size: 12px; color: #92400e; margin: 0 0 8px 0; font-weight: 600; text-transform: uppercase;">Broadcast</p>
                    <p style="font-size: 28px; font-weight: 700; color: #92400e; margin: 0;">{{ $messages->where('recipient_type', 'all')->count() }}</p>
                </div>
                <i class="fas fa-bullhorn" style="font-size: 24px; color: #d97706; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div style="background: white; padding: 24px; border-radius: 12px; margin-bottom: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: 1px solid #e5e7eb;">
        <h3 style="font-size: 16px; font-weight: 600; margin: 0 0 16px 0; color: var(--text-primary, #1f2937); transition: color 0.3s ease;">Filter Pesan</h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <!-- Search -->
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: var(--text-primary, #374151); transition: color 0.3s ease; margin-bottom: 8px; text-transform: uppercase;">Cari Pesan</label>
                <div style="position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af;"></i>
                    <input type="text" id="searchInput" placeholder="Cari judul atau isi pesan..." style="width: 100%; padding: 10px 12px 10px 36px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#d1d5db'" onmouseout="this.style.borderColor='#e5e7eb'" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)'" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'">
                </div>
            </div>

            <!-- Type Filter -->
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: var(--text-primary, #374151); transition: color 0.3s ease; margin-bottom: 8px; text-transform: uppercase;">Tipe Pesan</label>
                <select id="filterType" style="width: 100%; padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; background-color: white; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#d1d5db'" onmouseout="this.style.borderColor='#e5e7eb'" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)'" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'">
                    <option value="">Semua Tipe</option>
                    <option value="student">Ke Individu</option>
                    <option value="class">Ke Kelas</option>
                    <option value="all">Broadcast</option>
                </select>
            </div>

            <!-- Course Filter -->
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: var(--text-primary, #374151); transition: color 0.3s ease; margin-bottom: 8px; text-transform: uppercase;">Mata Kuliah</label>
                <select id="filterCourse" style="width: 100%; padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; background-color: white; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#d1d5db'" onmouseout="this.style.borderColor='#e5e7eb'" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)'" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'">
                    <option value="">Semua Mata Kuliah</option>
                    @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Messages Grid -->
    @if($messages->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 20px; margin-bottom: 40px;">
            @foreach($messages as $message)
            <div class="message-card" data-course="{{ $message->course_id }}" data-type="{{ $message->recipient_type }}" style="animation: slideIn 0.3s ease forwards;">
                <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: 1px solid #e5e7eb; transition: all 0.3s ease; height: 100%; display: flex; flex-direction: column; hover: box-shadow 0 10px 25px rgba(0,0,0,0.1);" onmouseover="this.style.boxShadow='0 10px 25px rgba(0,0,0,0.1)'; this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                    
                    <!-- Card Header -->
                    <div style="padding: 16px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;">
                        <div style="flex: 1;">
                            @if($message->course)
                                <p style="font-size: 12px; color: var(--text-secondary, #6b7280); transition: color 0.3s ease; margin: 0 0 6px 0; font-weight: 600;">
                                    <i class="fas fa-book" style="margin-right: 6px;"></i>{{ $message->course->code }}
                                </p>
                                <p style="font-size: 13px; color: var(--text-primary, #374151); transition: color 0.3s ease; margin: 0; font-weight: 500;">{{ Str::limit($message->course->name, 30) }}</p>
                            @else
                                <p style="font-size: 12px; color: var(--text-secondary, #6b7280); transition: color 0.3s ease; margin: 0 0 6px 0; font-weight: 600;">
                                    <i class="fas fa-broadcast-tower" style="margin-right: 6px;"></i>Broadcast Umum
                                </p>
                                <p style="font-size: 13px; color: var(--text-primary, #374151); transition: color 0.3s ease; margin: 0; font-weight: 500;">Pesan Broadcast</p>
                            @endif
                        </div>
                        <!-- Type Badge -->
                        @if($message->recipient_type === 'student')
                            <span style="background-color: #dbeafe; color: #1e40af; padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; text-transform: uppercase; white-space: nowrap;">Individu</span>
                        @elseif($message->recipient_type === 'class')
                            <span style="background-color: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; text-transform: uppercase; white-space: nowrap;">Kelas</span>
                        @else
                            <span style="background-color: #fed7aa; color: #92400e; padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; text-transform: uppercase; white-space: nowrap;">Broadcast</span>
                        @endif
                    </div>

                    <!-- Card Body -->
                    <div style="padding: 16px; flex: 1; display: flex; flex-direction: column;">
                        <!-- Message Preview -->
                        <p style="font-size: 14px; line-height: 1.6; color: var(--text-primary, #374151); transition: color 0.3s ease; margin: 0 0 12px 0; flex: 1; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">
                            {{ Str::limit($message->message, 100) }}
                        </p>

                        <!-- Recipient Info -->
                        <div style="background-color: #f3f4f6; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; font-size: 13px; color: var(--text-primary, #4b5563); transition: color 0.3s ease;">
                            <i class="fas fa-user" style="margin-right: 8px; color: var(--text-secondary, #6b7280); transition: color 0.3s ease;"></i>
                            @if($message->recipient_type === 'student')
                                Ke Mahasiswa
                            @elseif($message->recipient_type === 'class')
                                Ke Satu Kelas
                            @else
                                Ke Semua Mahasiswa
                            @endif
                        </div>

                        <!-- Timestamp -->
                        <p style="font-size: 12px; color: var(--text-secondary, #9ca3af); transition: color 0.3s ease; margin: 0; padding-top: 12px; border-top: 1px solid #e5e7eb;">
                            <i class="fas fa-calendar-alt" style="margin-right: 6px;"></i>{{ $message->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <!-- Card Footer -->
                    <div style="padding: 12px 16px; border-top: 1px solid #e5e7eb; display: flex; gap: 8px;">
                        @php
                            $courseLabel = $message->course ? (addslashes($message->course->code) . ' - ' . addslashes($message->course->name)) : 'Broadcast Umum';
                        @endphp
                        <button onclick="openMessageModal({{ $message->id }}, '{{ $courseLabel }}', '{{ $message->recipient_type === 'student' ? 'Ke Individu Mahasiswa' : ($message->recipient_type === 'class' ? 'Ke Satu Kelas' : 'Broadcast ke Semua Mahasiswa') }}', '{{ addslashes($message->message) }}', '{{ $message->created_at->format('d M Y, H:i') }}')" style="flex: 1; padding: 10px; background-color: #f0f9ff; color: #1e40af; border: 1px solid #bfdbfe; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#e0f2fe'; this.style.borderColor='#93c5fd'" onmouseout="this.style.backgroundColor='#f0f9ff'; this.style.borderColor='#bfdbfe'">
                            <i class="fas fa-eye" style="margin-right: 6px;"></i>Lihat
                        </button>
                        <button onclick="if(confirm('Hapus pesan ini?')) { deleteMessage({{ $message->id }}); }" style="flex: 1; padding: 10px; background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#fecaca'; this.style.borderColor='#fca5a5'" onmouseout="this.style.backgroundColor='#fee2e2'; this.style.borderColor='#fecaca'">
                            <i class="fas fa-trash" style="margin-right: 6px;"></i>Hapus
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div style="text-align: center; padding: 80px 20px; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 12px; margin-bottom: 40px;">
            <i class="fas fa-envelope-open-text" style="font-size: 64px; color: #d1d5db; margin-bottom: 20px; display: block;"></i>
            <h3 style="font-size: 20px; font-weight: 600; color: #374151; margin: 0 0 8px 0;">Belum ada pesan</h3>
            <p style="font-size: 14px; color: #6b7280; margin: 0 0 24px 0;">Mulai kirim pesan kepada mahasiswa Anda untuk membangun komunikasi yang lebih baik</p>
            <a href="{{ route('dosen.messages.create') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 14px; border: none; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
                <i class="fas fa-plus-circle"></i>Pesan Baru
            </a>
        </div>
    @endif
</div>

<!-- Message Detail Modal -->
<div id="messageModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0,0,0,0.5); z-index: 1000; animation: fadeIn 0.3s ease;">
    <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; width: 90%; max-width: 500px; max-height: 80vh; overflow-y: auto; box-shadow: 0 20px 25px rgba(0,0,0,0.15); animation: slideUp 0.3s ease;" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div style="padding: 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 18px; font-weight: 700; margin: 0; color: var(--text-primary, #1f2937); transition: color 0.3s ease;">Detail Pesan</h2>
            <button onclick="closeMessageModal()" style="background: none; border: none; font-size: 24px; color: var(--text-secondary, #6b7280); transition: color 0.3s ease; cursor: pointer; padding: 0; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onmouseover="this.style.color='var(--text-primary, #1f2937)'; this.style.backgroundColor='#f3f4f6'" onmouseout="this.style.color='var(--text-secondary, #6b7280)'; this.style.backgroundColor='transparent'">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div style="padding: 20px;">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary, #6b7280); transition: color 0.3s ease; margin-bottom: 8px; text-transform: uppercase;">Mata Kuliah</label>
                <p id="modalCourse" style="font-size: 14px; color: var(--text-primary, #1f2937); transition: color 0.3s ease; margin: 0; font-weight: 500;"></p>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary, #6b7280); transition: color 0.3s ease; margin-bottom: 8px; text-transform: uppercase;">Tipe Penerima</label>
                <p id="modalType" style="font-size: 14px; color: var(--text-primary, #1f2937); transition: color 0.3s ease; margin: 0; font-weight: 500;"></p>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary, #6b7280); transition: color 0.3s ease; margin-bottom: 8px; text-transform: uppercase;">Isi Pesan</label>
                <div style="background-color: #f9fafb; padding: 16px; border-radius: 8px; border: 1px solid #e5e7eb;">
                    <p id="modalMessage" style="font-size: 14px; color: var(--text-primary, #374151); transition: color 0.3s ease; margin: 0; white-space: pre-wrap; line-height: 1.6;"></p>
                </div>
            </div>

            <div style="padding-top: 16px; border-top: 1px solid #e5e7eb;">
                <small style="color: var(--text-secondary, #9ca3af); font-size: 13px; transition: color 0.3s ease;">
                    <i class="fas fa-calendar-alt" style="margin-right: 6px;"></i>
                    <span id="modalTimestamp"></span>
                </small>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 16px 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px; justify-content: flex-end;">
            <button onclick="closeMessageModal()" style="padding: 10px 20px; background-color: var(--bg-secondary, #f3f4f6); color: var(--text-primary, #374151); border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#e5e7eb'" onmouseout="this.style.backgroundColor='var(--bg-secondary, #f3f4f6)'">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Hidden Delete Forms -->
@foreach($messages as $message)
<form id="deleteForm{{ $message->id }}" action="{{ route('dosen.messages.destroy', $message->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endforeach

<style>
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translate(-50%, -40%);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .message-card {
        animation: slideIn 0.3s ease forwards;
    }

    /* ===== DARK MODE SUPPORT ===== */
    html.dark-mode {
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --bg-card: #1e293b;
        --border-color: #334155;
    }

    /* Page Header Dark Mode */
    html.dark-mode h1 {
        color: #f1f5f9 !important;
    }

    html.dark-mode > div > p {
        color: #cbd5e1 !important;
    }

    /* Create Button Dark Mode */
    html.dark-mode a[href*="create"] {
        background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
        color: white !important;
    }

    /* Stat Cards Dark Mode */
    html.dark-mode [style*="background: linear-gradient(135deg, #f0f9ff"] {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(224, 242, 254, 0.1)) !important;
        border-left-color: rgba(59, 130, 246, 0.8) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #dbeafe"] {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(191, 219, 254, 0.1)) !important;
        border-left-color: rgba(37, 99, 235, 0.8) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #d1fae5"] {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(167, 243, 208, 0.1)) !important;
        border-left-color: rgba(5, 150, 105, 0.8) !important;
    }

    html.dark-mode [style*="background: linear-gradient(135deg, #fed7aa"] {
        background: linear-gradient(135deg, rgba(217, 119, 6, 0.15), rgba(253, 186, 116, 0.1)) !important;
        border-left-color: rgba(180, 83, 9, 0.8) !important;
    }

    /* Stat Card Text Dark Mode */
    html.dark-mode [style*="color: #1e40af"] {
        color: #93c5fd !important;
    }

    html.dark-mode [style*="color: #1e3a8a"] {
        color: #93c5fd !important;
    }

    html.dark-mode [style*="color: #065f46"] {
        color: #86efac !important;
    }

    html.dark-mode [style*="color: #92400e"] {
        color: #fbbf24 !important;
    }

    /* Icon Dark Mode */
    html.dark-mode i[style*="color: #3b82f6"],
    html.dark-mode i[style*="color: #2563eb"],
    html.dark-mode i[style*="color: #059669"],
    html.dark-mode i[style*="color: #d97706"] {
        color: inherit !important;
        opacity: 0.6;
    }

    /* Filter Card Dark Mode */
    html.dark-mode [style*="background: white; padding: 24px; border-radius: 12px"] {
        background: #1e293b !important;
        border-color: #334155 !important;
    }

    html.dark-mode .filter-card-title {
        color: #f1f5f9 !important;
    }

    html.dark-mode #searchInput,
    html.dark-mode #filterType,
    html.dark-mode #filterCourse {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html.dark-mode #searchInput:hover,
    html.dark-mode #filterType:hover,
    html.dark-mode #filterCourse:hover {
        border-color: #475569 !important;
    }

    html.dark-mode #searchInput:focus,
    html.dark-mode #filterType:focus,
    html.dark-mode #filterCourse:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3) !important;
    }

    /* Message Card Dark Mode */
    html.dark-mode .message-card > div {
        background: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark-mode .message-card > div:hover {
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2) !important;
    }

    /* Message Card Text Dark Mode */
    html.dark-mode [style*="color: var(--text-secondary"] {
        color: #cbd5e1 !important;
    }

    html.dark-mode [style*="color: var(--text-primary"] {
        color: #f1f5f9 !important;
    }

    /* Badge Dark Mode */
    html.dark-mode span[style*="background-color: #dbeafe"] {
        background-color: rgba(59, 130, 246, 0.3) !important;
        color: #93c5fd !important;
    }

    html.dark-mode span[style*="background-color: #d1fae5"] {
        background-color: rgba(16, 185, 129, 0.3) !important;
        color: #86efac !important;
    }

    html.dark-mode span[style*="background-color: #fed7aa"] {
        background-color: rgba(217, 119, 6, 0.3) !important;
        color: #fbbf24 !important;
    }

    /* Empty State Dark Mode */
    html.dark-mode [style*="background: linear-gradient(135deg, #f8fafc"] {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.6)) !important;
        border-color: rgba(59, 130, 246, 0.3) !important;
    }

    html.dark-mode [style*="color: #d1d5db"] {
        color: #475569 !important;
    }

    html.dark-mode [style*="color: #374151"] {
        color: #cbd5e1 !important;
    }

    html.dark-mode [style*="color: #6b7280"] {
        color: #94a3b8 !important;
    }

    /* Modal Dark Mode */
    html.dark-mode #messageModal {
        background-color: rgba(0, 0, 0, 0.7) !important;
    }

    html.dark-mode #messageModal > div {
        background: #1e293b !important;
    }

    html.dark-mode #messageModal h2 {
        color: #f1f5f9 !important;
    }

    html.dark-mode #messageModal label,
    html.dark-mode #messageModal p {
        color: #cbd5e1 !important;
    }

    html.dark-mode #modalMessage {
        color: #f1f5f9 !important;
    }

    html.dark-mode [style*="background-color: #f9fafb"] {
        background-color: #0f172a !important;
    }

    html.dark-mode button[onclick="closeMessageModal()"] {
        background-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    html.dark-mode button[onclick="closeMessageModal()"]:hover {
        background-color: #475569 !important;
    }

    /* View/Delete Button Dark Mode */
    html.dark-mode button[style*="background-color: #f0f9ff"] {
        background-color: rgba(59, 130, 246, 0.3) !important;
        color: #93c5fd !important;
    }

    html.dark-mode button[style*="background-color: #f0f9ff"]:hover {
        background-color: rgba(59, 130, 246, 0.5) !important;
    }

    html.dark-mode button[style*="background-color: #fee2e2"] {
        background-color: rgba(239, 68, 68, 0.3) !important;
        color: #fca5a5 !important;
    }

    html.dark-mode button[style*="background-color: #fee2e2"]:hover {
        background-color: rgba(239, 68, 68, 0.5) !important;
    }

    /* Search Icon Dark Mode */
    html.dark-mode i[style*="color: #9ca3af"] {
        color: #64748b !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterType = document.getElementById('filterType');
    const filterCourse = document.getElementById('filterCourse');
    const messageCards = document.querySelectorAll('.message-card');

    function filterMessages() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedType = filterType.value;
        const selectedCourse = filterCourse.value;

        messageCards.forEach(card => {
            const textContent = card.textContent.toLowerCase();
            const type = card.dataset.type;
            const course = card.dataset.course;

            const matchSearch = textContent.includes(searchTerm);
            const matchType = !selectedType || type === selectedType;
            const matchCourse = !selectedCourse || course === selectedCourse;

            card.style.display = matchSearch && matchType && matchCourse ? 'grid' : 'none';
        });
    }

    searchInput.addEventListener('input', filterMessages);
    filterType.addEventListener('change', filterMessages);
    filterCourse.addEventListener('change', filterMessages);
});

function openMessageModal(id, course, type, message, timestamp) {
    const modal = document.getElementById('messageModal');
    document.getElementById('modalCourse').textContent = course;
    document.getElementById('modalType').textContent = type;
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('modalTimestamp').textContent = 'Dikirim: ' + timestamp;
    modal.style.display = 'flex';
    modal.style.justifyContent = 'center';
    modal.style.alignItems = 'center';
    document.body.style.overflow = 'hidden';
}

function closeMessageModal() {
    const modal = document.getElementById('messageModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function deleteMessage(messageId) {
    document.getElementById('deleteForm' + messageId).submit();
}

document.getElementById('messageModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeMessageModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeMessageModal();
    }
});
</script>
@endsection
